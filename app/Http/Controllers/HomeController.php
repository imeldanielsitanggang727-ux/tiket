<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman landing publik dengan event mendatang.
     */
    public function index()
    {
        $upcomingEvents = Event::where('tanggal_event', '>=', now()->toDateString())
            ->orderBy('tanggal_event', 'asc')
            ->take(6)
            ->get();

        $totalEvents  = Event::count();
        $totalPeserta = \App\Models\TicketOrder::where('status_pembayaran', 'Lunas')->count();

        return view('welcome', compact('upcomingEvents', 'totalEvents', 'totalPeserta'));
    }
}
