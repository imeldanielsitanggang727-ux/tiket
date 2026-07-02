<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Tampilkan form registrasi peserta.
     */
    public function showForm(): View
    {
        return view('auth.register');
    }

    /**
     * Proses registrasi akun peserta baru.
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'peserta', // Selalu peserta saat register publik
        ]);

        // Arahkan ke halaman login (tidak auto login)
        return redirect()
            ->route('login')
            ->with('success', "Pendaftaran berhasil, {$user->name}! Silakan login dengan akun yang baru saja dibuat.");
    }
}
