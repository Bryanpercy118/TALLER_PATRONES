<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transport;

class TransportSeeder extends Seeder
{
    public function run(): void
    {

        Transport::create([
            'code' => 'B001',
            'type' => 'bike',
            'status' => 'available',
            'station_id' => 1,
        ]);

        Transport::create([
            'code' => 'B002',
            'type' => 'bike',
            'status' => 'available',
            'station_id' => 1,
        ]);

        Transport::create([
            'code' => 'E001',
            'type' => 'escooter',
            'status' => 'available',
            'station_id' => 2,
        ]);
    }
}
