<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use App\Models\Event;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function index()
    {
        $vouchers = Voucher::latest()->paginate(15);
        return view('panitia.vouchers.index', compact('vouchers'));
    }

    public function create()
    {
        $events = Event::latest()->get();
        return view('panitia.vouchers.create', compact('events'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode'           => 'required|string|max:50|unique:vouchers,kode|uppercase',
            'nama'           => 'required|string|max:255',
            'event_id'       => 'nullable|exists:events,id',
            'tipe_diskon'    => 'required|in:persentase,nominal',
            'nilai_diskon'   => 'required|integer|min:1',
            'maks_penggunaan'=> 'required|integer|min:1',
            'berlaku_hingga' => 'nullable|date|after:today',
            'aktif'          => 'boolean',
        ]);

        Voucher::create([
            'event_id'        => $request->event_id,
            'kode'            => strtoupper($request->kode),
            'nama'            => $request->nama,
            'tipe_diskon'     => $request->tipe_diskon,
            'nilai_diskon'    => $request->nilai_diskon,
            'maks_penggunaan' => $request->maks_penggunaan,
            'berlaku_hingga'  => $request->berlaku_hingga,
            'aktif'           => $request->boolean('aktif', true),
        ]);

        return redirect()->route('panitia.vouchers.index')
            ->with('success', 'Voucher berhasil dibuat!');
    }

    public function edit(Voucher $voucher)
    {
        $events = Event::latest()->get();
        return view('panitia.vouchers.edit', compact('voucher', 'events'));
    }

    public function update(Request $request, Voucher $voucher)
    {
        $request->validate([
            'kode'           => 'required|string|max:50|unique:vouchers,kode,' . $voucher->id,
            'nama'           => 'required|string|max:255',
            'event_id'       => 'nullable|exists:events,id',
            'tipe_diskon'    => 'required|in:persentase,nominal',
            'nilai_diskon'   => 'required|integer|min:1',
            'maks_penggunaan'=> 'required|integer|min:1',
            'berlaku_hingga' => 'nullable|date',
            'aktif'          => 'boolean',
        ]);

        $voucher->update([
            'event_id'        => $request->event_id,
            'kode'            => strtoupper($request->kode),
            'nama'            => $request->nama,
            'tipe_diskon'     => $request->tipe_diskon,
            'nilai_diskon'    => $request->nilai_diskon,
            'maks_penggunaan' => $request->maks_penggunaan,
            'berlaku_hingga'  => $request->berlaku_hingga,
            'aktif'           => $request->boolean('aktif'),
        ]);

        return redirect()->route('panitia.vouchers.index')
            ->with('success', 'Voucher berhasil diperbarui!');
    }

    public function destroy(Voucher $voucher)
    {
        $voucher->delete();
        return redirect()->route('panitia.vouchers.index')
            ->with('success', 'Voucher berhasil dihapus.');
    }

    /**
     * AJAX: Validasi kode voucher dari halaman pembelian peserta
     */
    public function check(Request $request)
    {
        $request->validate(['kode' => 'required|string']);

        $voucher = Voucher::where('kode', strtoupper($request->kode))->first();

        if (!$voucher) {
            return response()->json(['valid' => false, 'message' => 'Kode voucher tidak ditemukan.']);
        }

        if ($voucher->event_id && $voucher->event_id != $request->event_id) {
            return response()->json(['valid' => false, 'message' => 'Kode voucher ini tidak berlaku untuk event ini.']);
        }

        if (!$voucher->isValid()) {
            return response()->json(['valid' => false, 'message' => 'Voucher sudah tidak aktif atau telah mencapai batas penggunaan.']);
        }

        return response()->json([
            'valid'        => true,
            'id'           => $voucher->id,
            'nama'         => $voucher->nama,
            'tipe_diskon'  => $voucher->tipe_diskon,
            'nilai_diskon' => $voucher->nilai_diskon,
            'message'      => 'Voucher valid! Diskon ' . ($voucher->tipe_diskon === 'persentase' ? $voucher->nilai_diskon . '%' : 'Rp ' . number_format($voucher->nilai_diskon, 0, ',', '.')),
        ]);
    }
}
