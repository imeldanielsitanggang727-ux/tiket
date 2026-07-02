<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\EventController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\TiketController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\HomeController;

// ============================================================
// MIDTRANS WEBHOOK
// ============================================================
Route::post('/midtrans/webhook', [MidtransWebhookController::class, 'handler']);

// ============================================================
// ROOT — Public Landing Page
// ============================================================
Route::get('/', [HomeController::class, 'index'])->name('home');

// ============================================================
// AUTENTIKASI — Login & Logout
// ============================================================

// Login
Route::get('/login', function () {
    if (Auth::check()) {
        return Auth::user()->isPanitia()
            ? redirect()->route('panitia.dashboard')
            : redirect()->route('peserta.dashboard');
    }
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();

        return Auth::user()->isPanitia()
            ? redirect()->intended(route('panitia.dashboard'))
            : redirect()->intended(route('peserta.dashboard'));
    }

    return back()
        ->withErrors(['email' => 'Email atau password salah!'])
        ->onlyInput('email');
})->name('login.post');

// Logout
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

// ============================================================
// REGISTER PESERTA
// ============================================================
Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

// ============================================================
// LUPA PASSWORD (RESET PASSWORD)
// ============================================================
Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

// ============================================================
// ROUTES TERPROTEKSI — Butuh Login
// ============================================================
Route::middleware(['auth'])->group(function () {
    
    // Profil Pengguna (Dapat diakses peserta & panitia)
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [\App\Http\Controllers\ProfileController::class, 'password'])->name('profile.password');

    // --------------------------------------------------------
    // PANITIA (ADMIN) — Hanya role 'panitia'
    // --------------------------------------------------------
    Route::middleware(['cekrole:panitia'])
        ->prefix('panitia')
        ->name('panitia.')
        ->group(function () {

            // Dashboard Admin
            Route::get('/dashboard', [EventController::class, 'dashboard'])
                ->name('dashboard');

            // CRUD Event
            Route::get('/events', [EventController::class, 'index'])
                ->name('events.index');
            Route::get('/events/create', [EventController::class, 'create'])
                ->name('events.create');
            Route::post('/events', [EventController::class, 'store'])
                ->name('events.store');
            Route::get('/events/{event}', [EventController::class, 'show'])
                ->name('events.show');
            Route::get('/events/{event}/edit', [EventController::class, 'edit'])
                ->name('events.edit');
            Route::put('/events/{event}', [EventController::class, 'update'])
                ->name('events.update');
            Route::delete('/events/{event}', [EventController::class, 'destroy'])
                ->name('events.destroy');

            // Manajemen Tiket & Status Pembayaran
            Route::get('/tickets', [EventController::class, 'ticketIndex'])
                ->name('tickets.index');
            Route::get('/tickets/export', [EventController::class, 'exportTickets'])
                ->name('tickets.export');
            Route::get('/tickets/export-pdf', [EventController::class, 'exportPdfTickets'])
                ->name('tickets.exportPdf');
            Route::post('/tickets/{order}/lunas', [EventController::class, 'updateStatus'])
                ->name('tickets.lunas');
            Route::post('/tickets/{order}/tolak', [EventController::class, 'rejectPayment'])
                ->name('tickets.tolak');
            Route::post('/tickets/{order}/cancel', [EventController::class, 'cancelOrder'])
                ->name('tickets.cancel');

            // Scanner QR Code
            Route::get('/scan', [ScanController::class, 'index'])
                ->name('scan.index');
            Route::post('/scan/process', [ScanController::class, 'process'])
                ->name('scan.process');

            // Manajemen Voucher
            Route::resource('vouchers', VoucherController::class);
        });

    // --------------------------------------------------------
    // PESERTA — Hanya role 'peserta'
    // --------------------------------------------------------
    Route::middleware(['cekrole:peserta'])
        ->prefix('peserta')
        ->name('peserta.')
        ->group(function () {

            // Dashboard Peserta
            Route::get('/dashboard', [BookingController::class, 'dashboard'])
                ->name('dashboard');

            // Daftar Event
            Route::get('/events', [BookingController::class, 'events'])
                ->name('events');

            // Detail Event + Form Beli
            Route::get('/events/{event}', [BookingController::class, 'show'])
                ->name('events.show');

            // Proses Pembelian Tiket
            Route::post('/events/{event}/beli', [BookingController::class, 'store'])
                ->name('events.beli');

            // Riwayat Pembelian
            Route::get('/history', [BookingController::class, 'history'])
                ->name('history');

            // Upload Bukti Pembayaran
            Route::post('/ticket/{order}/upload-payment', [BookingController::class, 'uploadPayment'])
                ->name('ticket.upload-payment');

            // Batalkan Pesanan
            Route::post('/ticket/{order}/cancel', [BookingController::class, 'cancelOrder'])
                ->name('ticket.cancel');

            // Hapus record pesanan dari riwayat (hanya status Dibatalkan)
            Route::delete('/ticket/{order}/delete', [BookingController::class, 'deleteRecord'])
                ->name('ticket.delete');


            // Download E-Ticket PDF
            Route::get('/ticket/{order}/download', [TiketController::class, 'downloadTicket'])
                ->name('ticket.download');

            // Cek Voucher (AJAX)
            Route::post('/voucher/check', [VoucherController::class, 'check'])
                ->name('voucher.check');
        });
});