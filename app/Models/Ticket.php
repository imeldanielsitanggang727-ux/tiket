<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_order_id',
        'kode_tiket',
        'status_kehadiran',
    ];

    public function ticketOrder()
    {
        return $this->belongsTo(TicketOrder::class);
    }
}
