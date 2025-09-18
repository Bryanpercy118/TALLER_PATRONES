<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\User;
use Illuminate\Support\Facades\Hash;   

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Default credentials
        \App\Models\User::insert([
            [ 
                'name' => 'Admin User',
                'email' => 'admin@ecomove.com',
                'password' => Hash::make('pass123'),
                'document' => '123456789',
                'email_verified_at' => now(),
                'gender' => 'male',
                'active' => 1,
                'remember_token' => Str::random(10)
            ]
        ]);
         \App\Models\User::insert([
            [ 
                'name' => 'Juan Perez',
                'email' => 'juan@ecomove.com',
                'password' => Hash::make('password123'),
                'document' => '987654321',
                'email_verified_at' => now(),
                'gender' => 'male',
                'active' => 1,
                'remember_token' => Str::random(10)
            ]
        ]);

         \App\Models\User::insert([
            [ 
                'name' => 'Maria Lopez',
                'email' => 'maria@ecomove.com',
                'password' => Hash::make('pass123'),
                'document' => '123456777',
                'email_verified_at' => now(),
                'gender' => 'female',
                'active' => 1,
                'remember_token' => Str::random(10)
            ]
        ]);

        // Fake users
        User::factory()->times(9)->create();
    }
}
