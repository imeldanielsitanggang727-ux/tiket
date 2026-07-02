<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class TicketOrder extends Model
{
    use SoftDeletes;
    /**
     * Nama tabel di database.
     */
    protected $table = 'ticket_orders';

    /**
     * Field yang dapat diisi secara massal.
     *
     * @var array<string>
     */
    protected $fillable = [
        'user_id',
        'event_id',
        'jumlah_tiket',
        'tipe_tiket',
        'total_harga',
        'opsi_tambahan',
        'metode_pembayaran',
        'status_pembayaran',
        'bukti_pembayaran',
        'voucher_id',
        'diskon_applied',
        'snap_token',
    ];

    /**
     * Cast tipe data — opsi_tambahan otomatis dikonversi array ↔ JSON.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'opsi_tambahan'  => 'array',
        'total_harga'    => 'integer',
        'jumlah_tiket'   => 'integer',
        'diskon_applied' => 'integer',
    ];

    // ==========================================
    // RELASI
    // ==========================================

    /**
     * Relasi: TicketOrder dimiliki oleh User (Peserta)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: TicketOrder dimiliki oleh Event
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Relasi: TicketOrder memiliki banyak Ticket
     */
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * Relasi: TicketOrder menggunakan Voucher
     */
    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    // ==========================================
    // HELPERS / ACCESSORS
    // ==========================================

    /**
     * Accessor: cek apakah status sudah lunas
     */
    public function getIsLunasAttribute(): bool
    {
        return $this->status_pembayaran === 'Lunas';
    }

    /**
     * Accessor: format total harga ke Rupiah
     */
    public function getTotalHargaFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }

    /**
     * Accessor: total harga addons saja
     */
    public function getTotalAddonAttribute(): int
    {
        if (empty($this->opsi_tambahan)) {
            return 0;
        }
        return collect($this->opsi_tambahan)->sum('harga');
    }
}
