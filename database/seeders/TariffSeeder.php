<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tariff;

class TariffSeeder extends Seeder
{
    public function run(): void
    {
        Tariff::query()->delete();

        Tariff::create([
            'transport_type' => 'bike',
            'per_min'        => 20,
            'daily_cap'      => 15000,
            'starts_at'      => now()->toDateString(),
            'ends_at'        => null,
            'active'         => true,
        ]);

        Tariff::create([
            'transport_type' => 'escooter',
            'per_min'        => 35,
            'daily_cap'      => 30000,
            'starts_at'      => now()->toDateString(),
            'ends_at'        => null,
            'active'         => true,
        ]);
    }
}
