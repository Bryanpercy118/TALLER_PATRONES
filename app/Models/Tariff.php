<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tariff extends Model
{
    use HasFactory;
    protected $fillable = [
        'transport_type','per_min','daily_cap','starts_at','ends_at','active'
    ];

     public function scopeCurrent(Builder $q, ?string $date = null): Builder
    {
        $d = $date ?: now()->toDateString();

        return $q->where('active', true)
                 ->where(function($qq) use ($d){
                     $qq->whereNull('starts_at')->orWhere('starts_at','<=',$d);
                 })
                 ->where(function($qq) use ($d){
                     $qq->whereNull('ends_at')->orWhere('ends_at','>=',$d);
                 });
    }

    public static function currentForType(string $type, ?string $date = null): ?self
    {
        return static::where('transport_type', $type)
            ->current($date)
            ->latest('starts_at')
            ->first();
    }
}