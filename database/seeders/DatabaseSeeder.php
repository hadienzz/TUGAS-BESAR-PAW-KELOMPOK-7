<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Member;
use App\Models\Package;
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

        User::updateOrCreate(
            ['email' => 'owner@demo.com'],
            ['name' => 'Pemilik Gym', 'password' => Hash::make('owner123'), 'role' => 'owner']
        );

        User::updateOrCreate(
            ['email' => 'staff@demo.com'],
            ['name' => 'Staf Resepsionis', 'password' => Hash::make('staff123'), 'role' => 'staf']
        );

        $memberUser = User::updateOrCreate(
            ['email' => 'user@demo.com'],
            ['name' => 'Member Demo', 'password' => Hash::make('user123'), 'role' => 'member']
        );

        $member = Member::updateOrCreate(
            ['user_id' => $memberUser->id],
            [
                'name' => 'Member Demo',
                'phone' => '081234567890',
                'email' => 'user@demo.com',
                'joined_on' => today(),
            ]
        );

        $package = Package::where('is_available', true)->orderBy('id')->first();
        if ($package && ! $member->payments()->exists()) {
            $staff = User::where('email', 'staff@demo.com')->firstOrFail();
            $member->payments()->create([
                'request_id' => (string) str()->uuid(),
                'package_id' => $package->id,
                'user_id' => $staff->id,
                'package_name' => $package->name,
                'amount' => $package->price,
                'method' => 'tunai',
                'paid_on' => today(),
                'starts_on' => today(),
                'ends_on' => today()->addDays($package->duration_days - 1),
            ]);
        }
    }
}
