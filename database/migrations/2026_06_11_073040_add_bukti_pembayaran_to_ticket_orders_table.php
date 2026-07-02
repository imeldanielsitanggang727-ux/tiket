<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ticket_orders', function (Blueprint $table) {
            $table->string('bukti_pembayaran')->nullable()->after('status_pembayaran');
        });

        // Ubah struktur ENUM di tabel MySQL secara langsung karena Schema builder bawaan kadang bermasalah dengan alter ENUM
        DB::statement("ALTER TABLE ticket_orders MODIFY COLUMN status_pembayaran ENUM('Belum Bayar', 'Menunggu Konfirmasi', 'Lunas', 'Ditolak') DEFAULT 'Belum Bayar'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ticket_orders', function (Blueprint $table) {
            $table->dropColumn('bukti_pembayaran');
        });

        DB::statement("ALTER TABLE ticket_orders MODIFY COLUMN status_pembayaran ENUM('Belum Bayar', 'Lunas') DEFAULT 'Belum Bayar'");
    }
};
