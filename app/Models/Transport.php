<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transport extends Model
{
    protected $fillable = ['code','type','status','station_id'];

    public function station(): BelongsTo {
        return $this->belongsTo(Station::class);
    }

    public function loans(): HasMany {
        return $this->hasMany(Loan::class);
    }

    // Scopes útiles
    public function scopeAvailable($q) {
        return $q->where('status', 'available');
    }

    public function isAvailable(): bool {
        return $this->status === 'available';
    }
}
