<?php

namespace Database\Seeders;

use App\Models\GymProfile;
use App\Models\Member;
use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GymDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            throw new \RuntimeException('Data demo hanya tersedia di lingkungan lokal.');
        }

        DB::transaction(function () {
            if (User::where('email', 'demo@metamorgana.test')->exists()) {
                return;
            }

            if (User::exists() || Member::exists() || Package::exists() || GymProfile::current()->name !== null) {
                throw new \RuntimeException('Data demo hanya dapat dimuat pada database gym yang masih kosong.');
            }

            $operator = User::create([
                'name' => 'Pengelola Demo',
                'email' => 'demo@metamorgana.test',
                'password' => 'MetamorganaDemo!26',
                'role' => 'staf',
            ]);

            GymProfile::current()->fill([
                'name' => 'Metamorgana Fitness',
                'owner' => 'Pengelola Demo',
                'opened_on' => '2023-08-01',
                'staff_count' => 4,
                'services' => 'Akses area latihan beban dan kardio. Sesi personal trainer tersedia sesuai jadwal.',
            ])->save();

            $weekly = Package::create(['name' => 'Mingguan', 'duration_days' => 7, 'price' => 55000]);
            $monthly = Package::create(['name' => 'Bulanan', 'duration_days' => 30, 'price' => 150000]);
            $quarterly = Package::create(['name' => 'Tiga Bulan', 'duration_days' => 90, 'price' => 400000]);

            foreach ([
                ['Dimas Pratama', '081000000001', $weekly, 3, 'tunai'],
                ['Nadia Putri', '081000000002', $monthly, 0, 'qris'],
                ['Arif Hidayat', '081000000003', $monthly, 35, 'transfer'],
                ['Rani Safitri', '081000000004', $quarterly, 1, 'transfer'],
                ['Maya Kirana', '081000000005', null, 0, null],
            ] as $index => [$name, $phone, $package, $daysAgo, $method]) {
                $start = today()->subDays($daysAgo);
                $member = Member::create(['name' => $name, 'phone' => $phone, 'joined_on' => $start]);

                if ($package !== null) {
                    $member->payments()->create([
                        'request_id' => sprintf('f1d00000-0000-4000-8000-%012d', $index),
                        'package_id' => $package->id,
                        'user_id' => $operator->id,
                        'package_name' => $package->name,
                        'amount' => $package->price,
                        'method' => $method,
                        'paid_on' => $start,
                        'starts_on' => $start,
                        'ends_on' => $start->copy()->addDays($package->duration_days - 1),
                    ]);
                }
            }
        });
    }
}
