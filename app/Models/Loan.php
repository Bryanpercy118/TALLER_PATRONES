<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loan extends Model
{
    protected $fillable = [
        'user_id','transport_id','origin_station_id','destination_station_id',
        'started_at','ended_at','duration_minutes','cost','payment_method','status'
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at'   => 'datetime',
        'cost'       => 'decimal:2',
    ];

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function transport(): BelongsTo {
        return $this->belongsTo(Transport::class);
    }

    public function originStation(): BelongsTo {
        return $this->belongsTo(Station::class, 'origin_station_id');
    }

    public function destinationStation(): BelongsTo {
        return $this->belongsTo(Station::class, 'destination_station_id');
    }

    // Helpers
    public function markClosed(int $minutes, float $cost): void {
        $this->update([
            'ended_at'         => now(),
            'duration_minutes' => $minutes,
            'cost'             => $cost,
            'status'           => 'closed',
        ]);
    }
}
