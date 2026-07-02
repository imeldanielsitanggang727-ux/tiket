<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Field 'role' sudah ditambahkan langsung di migration create_users_table.
 * File ini dipertahankan agar urutan migration tidak berubah.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Role sudah ada di tabel users sejak awal, tidak perlu alter.
    }

    public function down(): void
    {
        // Tidak ada yang perlu di-rollback di sini.
    }
};
