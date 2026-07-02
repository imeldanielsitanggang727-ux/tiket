<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use SoftDeletes;
    /**
     * Nama tabel di database.
     */
    protected $table = 'events';

    /**
     * Field yang dapat diisi secara massal.
     *
     * @var array<string>
     */
    protected $fillable = [
        'nama_event',
        'kategori',
        'deskripsi',
        'tanggal_event',
        'lokasi',
        'harga_tiket',
        'kuota_tiket',
        'harga_tiket_vip',
        'kuota_tiket_vip',
        'poster_event',
        'addons',
    ];

    /**
     * Cast tipe data.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_event' => 'date',
            'harga_tiket'   => 'integer',
            'kuota_tiket'   => 'integer',
            'addons'        => 'array',
        ];
    }

    /**
     * Relasi: Event memiliki banyak TicketOrder
     */
    public function ticketOrders()
    {
        return $this->hasMany(TicketOrder::class);
    }

    /**
     * Accessor: format harga tiket ke Rupiah
     */
    public function getHargaFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->harga_tiket, 0, ',', '.');
    }

    /**
     * Accessor: apakah tiket masih tersedia
     */
    public function getIsTersediaAttribute(): bool
    {
        return $this->kuota_tiket > 0;
    }

    /**
     * Accessor: URL poster event
     */
    public function getPosterUrlAttribute(): string
    {
        return $this->poster_event
            ? asset('storage/' . $this->poster_event)
            : asset('images/default-poster.png');
    }
}
