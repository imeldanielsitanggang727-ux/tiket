<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Voucher extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'event_id',
        'kode',
        'nama',
        'tipe_diskon',
        'nilai_diskon',
        'maks_penggunaan',
        'jumlah_digunakan',
        'berlaku_hingga',
        'aktif',
    ];

    protected $casts = [
        'berlaku_hingga' => 'datetime',
        'aktif'          => 'boolean',
    ];

    /**
     * Cek apakah voucher masih valid untuk digunakan
     */
    public function isValid(): bool
    {
        if (!$this->aktif) return false;
        if ($this->jumlah_digunakan >= $this->maks_penggunaan) return false;
        if ($this->berlaku_hingga && $this->berlaku_hingga->isPast()) return false;
        return true;
    }

    /**
     * Hitung nominal diskon dari harga tertentu
     */
    public function hitungDiskon(int $harga): int
    {
        if ($this->tipe_diskon === 'persentase') {
            return (int) round($harga * $this->nilai_diskon / 100);
        }
        // nominal: diskon tidak melebihi harga
        return min($this->nilai_diskon, $harga);
    }

    public function orders()
    {
        return $this->hasMany(TicketOrder::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
