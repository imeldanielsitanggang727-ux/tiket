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
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique(); // e.g. EARLYBIRD20
            $table->string('nama');           // Deskripsi voucher
            $table->enum('tipe_diskon', ['persentase', 'nominal']); // persentase = %, nominal = Rp
            $table->unsignedInteger('nilai_diskon');  // e.g. 20 (%) atau 50000 (Rp)
            $table->unsignedInteger('maks_penggunaan')->default(100); // max pemakaian total
            $table->unsignedInteger('jumlah_digunakan')->default(0);
            $table->timestamp('berlaku_hingga')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
