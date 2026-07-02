<?php

namespace Database\Seeders; // Pastikan 'Seeders' diawali huruf kapital

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Jalankan database seeder.
     *
     * CATATAN: Model User sudah punya cast 'password' => 'hashed',
     * jadi cukup tulis password plain text — Laravel otomatis hash.
     * JANGAN pakai Hash::make() di sini, nanti password di-hash 2x!
     */
    public function run(): void
    {
        // 1. Akun panitia (daniel)
        User::updateOrCreate(
            ['email' => 'daniel@tokokita.com'],
            [
                'name'     => 'daniel',
                'password' => 'daniel123', // di-hash otomatis oleh model cast
                'role'     => 'panitia',
            ]
        );

        // 2. Akun peserta (arum)
        User::updateOrCreate(
            ['email' => 'arum@tokokita.com'],
            [
                'name'     => 'arum',
                'password' => 'arum123', // di-hash otomatis oleh model cast
                'role'     => 'peserta',
            ]
        );
    }
}