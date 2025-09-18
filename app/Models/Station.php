<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Station extends Model
{
    protected $fillable = ['name','lat','lng'];

    public function transports(): HasMany {
        return $this->hasMany(Transport::class);
    }

    public function originLoans(): HasMany {
        return $this->hasMany(Loan::class, 'origin_station_id');
    }

    public function destinationLoans(): HasMany {
        return $this->hasMany(Loan::class, 'destination_station_id');
    }
}
