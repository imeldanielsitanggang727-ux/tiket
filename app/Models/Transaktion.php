<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaktion extends Model
{
    protected $fillable = ['user_id', 'event_id', 'quantity', 'total_price', 'addons', 'status'];

    // Cast JSON menjadi Array PHP otomatis
    protected $casts = [
        'addons' => 'array',
    ];

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function event(): BelongsTo {
        return $this->belongsTo(Event::class);
    }
}
