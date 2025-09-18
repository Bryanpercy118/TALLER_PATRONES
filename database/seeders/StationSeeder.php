<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Station;

class StationSeeder extends Seeder
{
    public function run(): void
    {
        Station::create([
            'name' => 'Estación Central',
            'lat' => 10.4631,
            'lng' => -73.2532,
        ]);

        Station::create([
            'name' => 'Estación Parque',
            'lat' => 10.4645,
            'lng' => -73.2500,
        ]);
    }
}
