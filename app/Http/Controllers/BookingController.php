<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePurchaseRequest;
use App\Models\Event;
use App\Models\TicketOrder;
use App\Models\User;
use App\Models\Voucher;
use App\Mail\NewPaymentUploadMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Midtrans\Config;
use Midtrans\Snap;

class BookingController extends Controller
{
    /**
     * Daftar event yang tersedia untuk peserta + riwayat pembelian
     */
    public function dashboard(): View
    {
        $events = Event::where('kuota_tiket', '>', 0)
            ->orderBy('tanggal_event')
            ->get();

        $myOrders = TicketOrder::with('event')
            ->where('user_id', Auth::id())
            ->latest()
            ->take(5)
            ->get();

        $totalBelumBayar = TicketOrder::where('user_id', Auth::id())
            ->where('status_pembayaran', 'Belum Bayar')
            ->count();

        return view('peserta.dashboard', compact('events', 'myOrders', 'totalBelumBayar'));
    }

    /**
     * Daftar semua event yang tersedia
     */
    public function events(Request $request): View
    {
        $query = Event::where('kuota_tiket', '>', 0);

        if ($request->has('kategori') && $request->kategori !== '') {
            $query->where('kategori', $request->kategori);
        }

        $events = $query->orderBy('tanggal_event')->paginate(9);
        $kategoriAktif = $request->get('kategori', '');

        return view('peserta.events', compact('events', 'kategoriAktif'));
    }

    /**
     * Detail satu event + form pembelian
     */
    public function show(Event $event): View
    {
        // Daftar opsi tambahan yang tersedia
        $addonOptions = is_array($event->addons) ? $event->addons : [];

        return view('peserta.show', compact('event', 'addonOptions'));
    }

    /**
     * Proses pembelian tiket dengan DB Transaction + Logika Kuota
     *
     * Menggunakan DB::transaction() + lockForUpdate() untuk mencegah race condition
     * saat banyak user membeli tiket secara bersamaan.
     */
    public function store(StorePurchaseRequest $request, Event $event): RedirectResponse
    {
        return DB::transaction(function () use ($request, $event): RedirectResponse {
            // Lock row event agar tidak terjadi race condition (oversell)
            $event = Event::lockForUpdate()->findOrFail($event->id);

            // Definisi harga setiap addon dari event
            $addonPriceMap = [];
            if (is_array($event->addons)) {
                foreach ($event->addons as $a) {
                    $addonPriceMap[$a['nama']] = $a['harga'];
                }
            }

            $jumlahTiket = $request->jumlah_tiket;
            $tipeTiket   = $request->tipe_tiket;

            // ── Validasi Kuota ──────────────────────────────────
            if ($tipeTiket === 'VIP') {
                if (!$event->harga_tiket_vip) {
                    return redirect()->back()->with('error', "Maaf, tiket VIP tidak tersedia untuk event ini.");
                }
                if ($event->kuota_tiket_vip < $jumlahTiket) {
                    return redirect()->back()->with('error', "Maaf, kuota tiket VIP tidak mencukupi. Tersisa {$event->kuota_tiket_vip} tiket.");
                }
                $hargaDasar = $event->harga_tiket_vip * $jumlahTiket;
            } else {
                if ($event->kuota_tiket < $jumlahTiket) {
                    return redirect()->back()->with('error', "Maaf, kuota tiket Reguler tidak mencukupi. Tersisa {$event->kuota_tiket} tiket.");
                }
                $hargaDasar = $event->harga_tiket * $jumlahTiket;
            }

            $savedAddons = [];
            $totalAddon  = 0;

            if ($request->has('opsi_tambahan') && is_array($request->opsi_tambahan)) {
                foreach ($request->opsi_tambahan as $addonName) {
                    if (isset($addonPriceMap[$addonName])) {
                        $harga = $addonPriceMap[$addonName];
                        $savedAddons[] = [
                            'nama'  => $addonName,
                            'harga' => $harga,
                        ];
                        $totalAddon += $harga;
                    }
                }
            }

            $totalHarga = $hargaDasar + $totalAddon;

            // ── Terapkan Voucher jika ada ─────────────────────────
            $voucherId     = null;
            $diskonApplied = 0;
            if ($request->filled('voucher_kode')) {
                $voucher = Voucher::where('kode', strtoupper($request->voucher_kode))->first();
                if ($voucher && $voucher->isValid()) {
                    $diskonApplied = $voucher->hitungDiskon($totalHarga);
                    $totalHarga    = max(0, $totalHarga - $diskonApplied);
                    $voucherId     = $voucher->id;
                    // Increment usage count
                    $voucher->increment('jumlah_digunakan');
                }
            }

            // ── 1. Kurangi Kuota Event ────────────────────────────
            if ($tipeTiket === 'VIP') {
                $event->decrement('kuota_tiket_vip', $jumlahTiket);
            } else {
                $event->decrement('kuota_tiket', $jumlahTiket);
            }

            // ── 2. Buat Record Pembelian ──────────────────────────
            $order = TicketOrder::create([
                'user_id'           => Auth::id(),
                'event_id'          => $event->id,
                'jumlah_tiket'      => $jumlahTiket,
                'tipe_tiket'        => $tipeTiket,
                'total_harga'       => $totalHarga,
                'opsi_tambahan'     => !empty($savedAddons) ? $savedAddons : null,
                'metode_pembayaran' => $request->metode_pembayaran,
                'status_pembayaran' => 'Belum Bayar',
                'voucher_id'        => $voucherId,
                'diskon_applied'    => $diskonApplied,
            ]);

            // ── 3. Buat Tiket Individu ────────────────────────────
            $tahun = now()->year;
            // Dapatkan jumlah tiket yang pernah dibuat tahun ini untuk prefix urut
            $lastTicketCount = \App\Models\Ticket::whereYear('created_at', $tahun)->count();
            
            for ($i = 1; $i <= $jumlahTiket; $i++) {
                $nomor = str_pad($lastTicketCount + $i, 5, '0', STR_PAD_LEFT);
                $kodeTiket = "ETK-{$tahun}-{$nomor}";
                
                \App\Models\Ticket::create([
                    'ticket_order_id' => $order->id,
                    'kode_tiket' => $kodeTiket,
                    'status_kehadiran' => 'Belum',
                ]);
            }

            // ── 4. Setup Midtrans jika Total Harga > 0 ─────────────────
            $snapToken = null;
            if ($totalHarga > 0) {
                // Konfigurasi Midtrans
                Config::$serverKey = config('services.midtrans.server_key');
                Config::$isProduction = config('services.midtrans.is_production');
                Config::$isSanitized = config('services.midtrans.is_sanitized');
                Config::$is3ds = config('services.midtrans.is_3ds');

                $params = [
                    'transaction_details' => [
                        'order_id' => 'ETK-' . $order->id . '-' . time(),
                        'gross_amount' => $totalHarga,
                    ],
                    'customer_details' => [
                        'first_name' => Auth::user()->name,
                        'email' => Auth::user()->email,
                    ],
                ];

                try {
                    $snapToken = Snap::getSnapToken($params);
                    $order->update(['snap_token' => $snapToken]);
                } catch (\Exception $e) {
                    \Log::error('Midtrans Error: ' . $e->getMessage());
                }
            } else {
                // Jika total 0 (gratis), langsung lunas
                $order->update(['status_pembayaran' => 'Lunas']);
            }

            return redirect()
                ->route('peserta.history')
                ->with('success', "Pembelian berhasil! Sebanyak {$jumlahTiket} tiket telah dibuat. Silakan selesaikan pembayaran Anda jika diperlukan.");
        });
    }

    /**
     * Riwayat pembelian tiket peserta
     */
    public function history(): View
    {
        $orders = TicketOrder::with(['event', 'tickets'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('peserta.history', compact('orders'));
    }

    /**
     * Upload Bukti Pembayaran oleh Peserta
     */
    public function uploadPayment(Request $request, TicketOrder $order): RedirectResponse
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        if (!in_array($order->status_pembayaran, ['Belum Bayar', 'Ditolak'])) {
            return redirect()->back()->with('error', 'Status pesanan tidak mengizinkan upload bukti pembayaran.');
        }

        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $path = $request->file('bukti_pembayaran')->store('payments', 'public');

        $order->update([
            'bukti_pembayaran'   => $path,
            'status_pembayaran'  => 'Menunggu Konfirmasi'
        ]);

        // Kirim email notifikasi ke semua panitia
        try {
            $panitiaEmails = User::where('role', 'panitia')->pluck('email');
            if ($panitiaEmails->isNotEmpty()) {
                Mail::to($panitiaEmails->toArray())
                    ->send(new NewPaymentUploadMail($order->load(['user', 'event'])));
            }
        } catch (\Throwable $e) {
            logger()->error('Gagal kirim email notif panitia: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil diunggah. Panitia akan segera memverifikasi.');
    }

    /**
     * Batalkan pesanan tiket (oleh peserta) dan kembalikan kuota.
     */
    public function cancelOrder(Request $request, TicketOrder $order): RedirectResponse
    {
        // Pastikan tiket ini milik user yang sedang login
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        // Pastikan statusnya masih bisa dibatalkan
        if (!in_array($order->status_pembayaran, ['Belum Bayar', 'Ditolak'])) {
            return redirect()->back()->with('error', 'Status pesanan tidak mengizinkan pembatalan.');
        }

        DB::transaction(function () use ($order) {
            // Kembalikan kuota ke tabel Event
            $event = Event::lockForUpdate()->findOrFail($order->event_id);
            
            if ($order->tipe_tiket === 'VIP') {
                $event->increment('kuota_tiket_vip', $order->jumlah_tiket);
            } else {
                $event->increment('kuota_tiket', $order->jumlah_tiket);
            }

            // Ubah status pesanan menjadi Dibatalkan
            $order->update([
                'status_pembayaran' => 'Dibatalkan'
            ]);
            
            // Hapus tiket individual secara fisik atau logika
            // Karena tiket dibuat di awal tapi belum lunas, kita bisa hapus agar tidak muncul.
            \App\Models\Ticket::where('ticket_order_id', $order->id)->delete();
        });

        return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan dan kuota tiket telah dikembalikan.');
    }

    /**
     * Hapus record pesanan dari daftar tiket peserta.
     * Bisa dilakukan untuk semua status KECUALI 'Menunggu Konfirmasi'
     * (karena sedang diproses panitia, tidak boleh dihapus dulu).
     */
    public function deleteRecord(TicketOrder $order): RedirectResponse
    {
        // Pastikan tiket ini milik user yang sedang login
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        // Tidak boleh hapus saat pesanan sedang direview panitia
        if ($order->status_pembayaran === 'Menunggu Konfirmasi') {
            return redirect()->back()->with('error', 'Pesanan sedang dalam proses review panitia. Tunggu hingga selesai sebelum menghapus.');
        }

        // Hapus tiket individual jika masih ada
        \App\Models\Ticket::where('ticket_order_id', $order->id)->delete();

        // Hapus record pesanan
        $order->delete();

        return redirect()->back()->with('success', 'Tiket berhasil dihapus dari daftar Anda.');
    }
}