<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        // Demo data is loaded explicitly with GymDemoSeeder.

        User::firstOrCreate(
            ['email' => 'owner@metamorgana.test'],
            ['name' => 'Pemilik Gym', 'password' => Hash::make('password'), 'role' => 'owner']
        );

        User::firstOrCreate(
            ['email' => 'staf@metamorgana.test'],
            ['name' => 'Staf Resepsionis', 'password' => Hash::make('password'), 'role' => 'staf']
        );
    }
}