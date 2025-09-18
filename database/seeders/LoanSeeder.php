<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Loan;

class LoanSeeder extends Seeder
{
    public function run(): void
    {
        Loan::create([
            'user_id' => 2, // Juan Perez
            'transport_id' => 1, // B001
            'origin_station_id' => 1,
            'destination_station_id' => 2,
            'started_at' => now()->subHours(2),
            'ended_at' => now()->subHour(),
            'duration_minutes' => 60,
            'cost' => 5000,
            'payment_method' => 'cash',
            'status' => 'closed',
        ]);

        Loan::create([
            'user_id' => 3, // Maria Lopez
            'transport_id' => 3, // E001
            'origin_station_id' => 2,
            'destination_station_id' => null,
            'started_at' => now()->subMinutes(30),
            'ended_at' => null,
            'duration_minutes' => null,
            'cost' => null,
            'payment_method' => 'cash',
            'status' => 'open',
        ]);
    }
}
