<?php

namespace App\Http\Controllers;

use App\Models\TicketOrder;
use Illuminate\Http\Request;

class ScanController extends Controller
{
    /**
     * Tampilkan UI Scanner
     */
    public function index()
    {
        return view('panitia.scan.index');
    }

    /**
     * Proses validasi QR Code
     */
    public function process(Request $request)
    {
        $request->validate([
            'kode_tiket' => 'required|string',
        ]);

        $ticket = \App\Models\Ticket::with(['ticketOrder.event', 'ticketOrder.user'])->where('kode_tiket', $request->kode_tiket)->first();

        if (!$ticket) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tiket tidak ditemukan dalam sistem.'
            ], 404);
        }

        if ($ticket->ticketOrder->status_pembayaran !== 'Lunas') {
            return response()->json([
                'status' => 'warning',
                'message' => 'Pesanan tiket ini belum lunas / belum diverifikasi.'
            ], 400);
        }

        if ($ticket->status_kehadiran === 'Hadir') {
            return response()->json([
                'status' => 'error',
                'message' => 'Tiket SUDAH DIGUNAKAN sebelumnya!'
            ], 400);
        }

        // Tandai hadir
        $ticket->update(['status_kehadiran' => 'Hadir']);

        return response()->json([
            'status' => 'success',
            'message' => 'Check-in Berhasil!',
            'data' => [
                'pembeli' => $ticket->ticketOrder->user->name,
                'event'   => $ticket->ticketOrder->event->nama_event,
                'tipe'    => $ticket->ticketOrder->tipe_tiket,
                'jumlah'  => 1
            ]
        ]);
    }
}
