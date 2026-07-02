<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ticket_orders', function (Blueprint $table) {
            $table->dropColumn(['kode_tiket', 'status_kehadiran']);
            $table->string('snap_token')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ticket_orders', function (Blueprint $table) {
            $table->dropColumn('snap_token');
            $table->string('kode_tiket')->unique()->nullable();
            $table->enum('status_kehadiran', ['Belum', 'Hadir'])->default('Belum');
        });
    }
};
