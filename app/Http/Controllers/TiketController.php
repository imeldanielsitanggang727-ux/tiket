<?php

namespace App\Http\Controllers;

use App\Models\TicketOrder;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class TiketController extends Controller
{
    /**
     * Generate dan download E-Ticket sebagai PDF.
     *
     * Hanya tersedia jika status_pembayaran = 'Lunas'.
     * Peserta hanya bisa download tiket miliknya sendiri.
     */
    public function downloadTicket(TicketOrder $order): Response|\Illuminate\Http\RedirectResponse
    {
        // Pastikan tiket ini milik user yang sedang login
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak. Tiket ini bukan milik Anda.');
        }

        // Pastikan status sudah lunas
        if ($order->status_pembayaran !== 'Lunas') {
            return redirect()->back()
                ->with('error', 'E-Ticket hanya dapat diunduh setelah pembayaran Lunas.');
        }

        // Load relasi yang dibutuhkan untuk PDF
        $order->load(['user', 'event', 'tickets']);

        // Generate PDF menggunakan barryvdh/laravel-dompdf
        $pdf = app('dompdf.wrapper')
            ->loadView('pdf.e-ticket', ['order' => $order])
            ->setPaper('a4', 'portrait');

        $filename = "E-Ticket-Order-{$order->id}.pdf";

        return $pdf->download($filename);
    }
}
