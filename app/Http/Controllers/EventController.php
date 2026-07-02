<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Event;
use App\Models\TicketOrder;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\TicketApprovedMail;
use App\Mail\TicketRejectedMail;
use Illuminate\View\View;

class EventController extends Controller
{
    // ============================================================
    // DASHBOARD PANITIA
    // ============================================================

    /**
     * Dashboard utama panitia — ringkasan statistik + tabel transaksi
     */
    public function dashboard(): View
    {
        $totalEvents       = Event::count();
        $totalOrders       = TicketOrder::count();
        $totalPendapatan   = TicketOrder::where('status_pembayaran', 'Lunas')->sum('total_harga');
        $totalBelumBayar   = TicketOrder::where('status_pembayaran', 'Belum Bayar')->count();

        // Data untuk Grafik Penjualan (Pendapatan per Event)
        $salesData = TicketOrder::selectRaw('event_id, sum(total_harga) as total_revenue')
            ->where('status_pembayaran', 'Lunas')
            ->groupBy('event_id')
            ->with('event')
            ->get()
            ->map(function ($item) {
                return [
                    'label' => $item->event ? $item->event->nama_event : 'Unknown',
                    'data'  => $item->total_revenue
                ];
            });

        $recentOrders = TicketOrder::with(['user', 'event'])
            ->latest()
            ->paginate(10);

        return view('panitia.dashboard', compact(
            'totalEvents',
            'totalOrders',
            'totalPendapatan',
            'totalBelumBayar',
            'recentOrders',
            'salesData'
        ));
    }

    // ============================================================
    // CRUD EVENT
    // ============================================================

    /**
     * Daftar semua event
     */
    public function index(): View
    {
        $events = Event::latest()->paginate(10);
        return view('panitia.events.index', compact('events'));
    }

    /**
     * Form tambah event baru
     */
    public function create(): View
    {
        return view('panitia.events.create');
    }

    /**
     * Simpan event baru ke database
     */
    public function store(StoreEventRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Upload poster ke storage/app/public/posters/
        if ($request->hasFile('poster_event')) {
            $data['poster_event'] = $request->file('poster_event')
                ->store('posters', 'public');
        }

        // Clean addons
        if (isset($data['addons']) && is_array($data['addons'])) {
            $data['addons'] = array_values(array_filter($data['addons'], function($addon) {
                return !empty($addon['nama']) && isset($addon['harga']);
            }));
        }

        Event::create($data);

        return redirect()
            ->route('panitia.events.index')
            ->with('success', 'Event berhasil ditambahkan!');
    }

    /**
     * Detail event
     */
    public function show(Event $event): View
    {
        $orders = $event->ticketOrders()->with('user')->latest()->get();
        return view('panitia.events.show', compact('event', 'orders'));
    }

    /**
     * Form edit event
     */
    public function edit(Event $event): View
    {
        return view('panitia.events.edit', compact('event'));
    }

    /**
     * Update event di database
     */
    public function update(UpdateEventRequest $request, Event $event): RedirectResponse
    {
        $data = $request->validated();

        // Upload poster baru jika ada
        if ($request->hasFile('poster_event')) {
            // Hapus poster lama dari storage
            if ($event->poster_event) {
                Storage::disk('public')->delete($event->poster_event);
            }
            $data['poster_event'] = $request->file('poster_event')
                ->store('posters', 'public');
        } else {
            // Pertahankan poster lama jika tidak ada file baru
            unset($data['poster_event']);
        }

        // Clean addons
        if (isset($data['addons']) && is_array($data['addons'])) {
            $data['addons'] = array_values(array_filter($data['addons'], function($addon) {
                return !empty($addon['nama']) && isset($addon['harga']);
            }));
        } else {
            $data['addons'] = null;
        }

        $event->update($data);

        return redirect()
            ->route('panitia.events.index')
            ->with('success', 'Event berhasil diperbarui!');
    }

    /**
     * Hapus event dari database
     */
    public function destroy(Event $event): RedirectResponse
    {
        // Hapus poster dari storage jika ada
        if ($event->poster_event) {
            Storage::disk('public')->delete($event->poster_event);
        }

        $event->delete();

        return redirect()
            ->route('panitia.events.index')
            ->with('success', 'Event berhasil dihapus!');
    }

    // ============================================================
    // MANAJEMEN STATUS PEMBAYARAN
    // ============================================================

    /**
     * Halaman daftar semua pembelian tiket (untuk admin)
     */
    public function ticketIndex(): View
    {
        $orders = TicketOrder::with(['user', 'event'])
            ->latest()
            ->paginate(15);

        return view('panitia.tickets.index', compact('orders'));
    }

    /**
     * Ubah status pembayaran menjadi "Lunas"
     * Hanya admin/panitia yang boleh akses (dijaga middleware)
     */
    public function updateStatus(TicketOrder $order): RedirectResponse
    {
        if ($order->status_pembayaran === 'Lunas') {
            return redirect()->back()->with('info', 'Status sudah Lunas.');
        }

        $order->update(['status_pembayaran' => 'Lunas']);

        // Kirim email notifikasi ke peserta
        try {
            Mail::to($order->user->email)->send(new TicketApprovedMail($order->load(['user', 'event'])));
        } catch (\Throwable $e) {
            // Email gagal kirim, jangan sampai merusak proses utama
            logger()->error('Gagal kirim email tiket: ' . $e->getMessage());
        }

        return redirect()->back()
            ->with('success', "Pembayaran order #{$order->kode_tiket} berhasil ditandai Lunas! Email konfirmasi telah dikirim ke peserta.");
    }

    /**
     * Ubah status pembayaran menjadi "Ditolak"
     */
    public function rejectPayment(TicketOrder $order): RedirectResponse
    {
        if ($order->status_pembayaran === 'Ditolak') {
            return redirect()->back()->with('info', 'Status sudah Ditolak.');
        }

        $order->update(['status_pembayaran' => 'Ditolak']);

        // Kirim email notifikasi ke peserta bahwa buktinya ditolak
        try {
            Mail::to($order->user->email)
                ->send(new TicketRejectedMail($order->load(['user', 'event'])));
        } catch (\Throwable $e) {
            logger()->error('Gagal kirim email penolakan: ' . $e->getMessage());
        }

        return redirect()->back()
            ->with('success', "Pembayaran order #{$order->id} telah Ditolak. Email notifikasi sudah dikirim ke peserta.");
    }

    /**
     * Batalkan pesanan tiket secara permanen oleh admin (kembalikan kuota)
     */
    public function cancelOrder(TicketOrder $order): RedirectResponse
    {
        if ($order->status_pembayaran === 'Dibatalkan') {
            return redirect()->back()->with('info', 'Pesanan sudah Dibatalkan sebelumnya.');
        }
        
        \Illuminate\Support\Facades\DB::transaction(function () use ($order) {
            $event = Event::lockForUpdate()->find($order->event_id);
            if ($event) {
                if ($order->tipe_tiket === 'VIP') {
                    $event->increment('kuota_tiket_vip', $order->jumlah_tiket);
                } else {
                    $event->increment('kuota_tiket', $order->jumlah_tiket);
                }
            }
            $order->update(['status_pembayaran' => 'Dibatalkan']);
            \App\Models\Ticket::where('ticket_order_id', $order->id)->delete();
        });

        return redirect()->back()->with('success', "Pesanan order #{$order->kode_tiket} berhasil Dibatalkan secara paksa. Kuota tiket telah dikembalikan.");
    }

    /**
     * Export daftar tiket ke CSV
     */
    public function exportTickets()
    {
        $orders = TicketOrder::with(['user', 'event'])->latest()->get();

        $csvFileName = 'laporan-penjualan-tiket-' . date('Ymd_His') . '.csv';
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$csvFileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($orders) {
            $file = fopen('php://output', 'w');
            
            // CSV Header
            fputcsv($file, ['Kode Tiket', 'Nama Pembeli', 'Email', 'Event', 'Tanggal Event', 'Jml Tiket', 'Total Harga', 'Status Pembayaran', 'Tanggal Beli']);
            
            // Data
            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->kode_tiket,
                    $order->user->name,
                    $order->user->email,
                    $order->event->nama_event,
                    $order->event->tanggal_event->format('Y-m-d'),
                    $order->jumlah_tiket,
                    $order->total_harga,
                    $order->status_pembayaran,
                    $order->created_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export daftar tiket ke PDF
     */
    public function exportPdfTickets()
    {
        $orders = TicketOrder::with(['user', 'event'])->latest()->get();

        $pdf = app('dompdf.wrapper')
            ->loadView('pdf.laporan-tiket', compact('orders'))
            ->setPaper('a4', 'landscape');

        $pdfFileName = 'laporan-penjualan-tiket-' . date('Ymd_His') . '.pdf';

        return $pdf->download($pdfFileName);
    }
}
