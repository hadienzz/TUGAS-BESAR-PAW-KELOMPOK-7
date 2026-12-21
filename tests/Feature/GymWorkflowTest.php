<?php

namespace Tests\Feature;

use App\Models\GymProfile;
use App\Models\Member;
use App\Models\Package;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class GymWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_manage_operations_but_cannot_open_reports(): void
    {
        $staff = User::factory()->create(['role' => 'staf']);

        $this->actingAs($staff)->get('/')->assertOk()->assertDontSee('Lihat laporan');
        $this->get('/member')->assertOk();
        $this->get('/makanan')->assertOk();
        $this->get('/kehadiran')->assertOk();
        $this->get('/profil')->assertOk()->assertSee('Nama gym');
        $this->get('/paket')->assertOk();
        $this->get('/laporan')->assertForbidden();
        $this->get('/laporan/export')->assertForbidden();
        $this->get('/wawancara')->assertOk();
    }

    public function test_gym_operator_can_manage_memberships_and_report_received_payments(): void
    {
        $this->travelTo(now()->setDate(2026, 11, 12)->setTime(10, 0));
        $operator = User::factory()->create(['password' => 'SandiOperator1!', 'role' => 'staf']);
        $this->get('/paket')->assertRedirect('/masuk');
        $this->post('/masuk', ['email' => $operator->email, 'password' => 'salah'])
            ->assertSessionHasErrors('email');
        $this->post('/masuk', ['email' => $operator->email, 'password' => 'SandiOperator1!'])
            ->assertRedirect('/paket');
        $this->get('/')->assertOk();

        $this->put('/profil', [
            'name' => 'Gym Uji',
            'owner' => 'Ayu',
            'opened_on' => '2024-01-02',
            'staff_count' => 3,
            'operational_hours' => 'Senin · 06:00 - 22:00',
            'services' => 'Kelas angkat beban',
        ])->assertSessionHasNoErrors()->assertRedirect('/profil');
        $this->assertSame('Gym Uji', GymProfile::current()->name);
        $this->assertSame('Ayu', GymProfile::current()->owner);
        $this->put('/wawancara', ['answers' => [6 => 'Daftar di meja depan.', 14 => 'Laporan bulanan.']])
            ->assertRedirect('/wawancara');
        $this->assertSame('Laporan bulanan.', GymProfile::current()->interview_answers[14]);
        $this->get('/wawancara')->assertOk()->assertSee('Laporan bulanan.');

        $this->get('/paket')->assertOk();
        $this->post('/paket', ['name' => 'Harian', 'duration_days' => 1, 'price' => 25000, 'is_available' => 1])
            ->assertRedirect('/paket');
        $package = Package::sole();

        $this->get('/member/create')->assertOk();
        $this->post('/member', ['name' => 'Ari', 'phone' => 'huruf'])->assertSessionHasErrors('phone');
        $this->post('/member', [
            'name' => 'Ari', 'phone' => '081234567891', 'email' => 'ari@example.test', 'password' => 'Member123!',
            'package_id' => $package->id, 'method' => 'qris', 'paid' => '1', 'amount' => 1,
        ])->assertRedirect('/pembayaran/'.Payment::sole()->id);
        $member = Member::sole();
        $this->get('/profil')->assertOk()->assertSee('1 member')->assertSee('Harian');
        $this->get('/member?q=Ari')->assertOk()->assertSee('Segera Berakhir');
        $this->get("/member/{$member->id}")->assertOk()->assertSee('Catat pembayaran');
        $this->get("/member/{$member->id}/edit")->assertOk();
        $this->put("/member/{$member->id}", ['name' => 'Ari Uji', 'phone' => '081234567891', 'email' => 'ari@example.test'])->assertRedirect();

        $paymentData = ['package_id' => $package->id, 'method' => 'qris', 'request_id' => (string) Str::uuid()];
        $this->assertDatabaseCount('payments', 1);
        $first = Payment::sole();
        $this->assertSame(25000, $first->amount);
        $this->assertSame('2026-11-12', $first->starts_on->toDateString());
        $this->assertSame('2026-11-12', $first->ends_on->toDateString());
        $this->assertSame(1, Member::active()->count());
        $this->get("/member/{$member->id}")
            ->assertOk()
            ->assertSee('Periode membership')
            ->assertSee('Aktif dari')
            ->assertSee('12 November 2026')
            ->assertSee('Sampai');
        $this->get('/')->assertOk()->assertSee('Ari Uji')->assertSee('Rp25.000')->assertDontSee('Profil gym');
        $this->get("/pembayaran/{$first->id}")->assertOk()->assertSee($first->reference)->assertSee('Rp25.000');

        $this->get("/paket/{$package->id}/edit")->assertOk();
        $this->put("/paket/{$package->id}", ['name' => 'Harian Baru', 'duration_days' => 2, 'price' => 30000, 'is_available' => 1])
            ->assertRedirect('/paket');
        $paymentData['method'] = 'tunai';
        $this->post("/member/{$member->id}/pembayaran", $paymentData + ['amount' => 1])->assertRedirect();
        $this->post("/member/{$member->id}/pembayaran", $paymentData)->assertRedirect();
        $this->assertDatabaseCount('payments', 2);
        $renewal = Payment::latest('id')->firstOrFail();
        $this->assertSame('2026-11-13', $renewal->starts_on->toDateString());
        $this->assertSame('2026-11-14', $renewal->ends_on->toDateString());
        $this->assertSame('Harian', $first->fresh()->package_name);

        $owner = User::factory()->create(['role' => 'owner']);
        $this->actingAs($owner);
        $this->get('/')->assertOk()->assertDontSee('Profil gym');
        $this->get('/laporan?from=2026-11-12&to=2026-11-12')
            ->assertOk()->assertSee('Rp55.000')->assertSee('Rp25.000')->assertSee('Rp30.000');
        $this->get('/laporan?from=2026-11-13&to=2026-11-13')
            ->assertOk()->assertSee('Tidak ada pembayaran pada periode ini.');

        $this->actingAs($operator);
        $this->travel(3)->days();
        $this->assertSame('Berakhir', $member->fresh()->membership_status);
        $this->assertSame(0, Member::active()->count());
        $package->update(['is_available' => false]);
        $paymentData['request_id'] = (string) Str::uuid();
        $this->post("/member/{$member->id}/pembayaran", $paymentData)->assertSessionHasErrors('package_id');
        $this->assertDatabaseCount('payments', 2);

        $this->post('/keluar')->assertRedirect('/masuk');
        $this->get('/member')->assertRedirect('/masuk');
    }

    public function test_member_status_badges_match_dashboard_expiry_window_and_active_filter(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 16)->startOfDay());
        $operator = User::factory()->create(['role' => 'owner']);
        $package = Package::create([
            'name' => 'Paket Uji Status',
            'duration_days' => 30,
            'price' => 30000,
            'is_available' => true,
        ]);
        $today = today();

        $createMemberWithExpiry = function (string $name, int $daysUntilExpiry) use ($operator, $package, $today): Member {
            $member = Member::create([
                'name' => $name,
                'phone' => '08123456789',
                'joined_on' => $today,
            ]);

            $member->payments()->create([
                'request_id' => (string) Str::uuid(),
                'package_id' => $package->id,
                'user_id' => $operator->id,
                'package_name' => $package->name,
                'amount' => $package->price,
                'method' => 'tunai',
                'paid_on' => $today,
                'starts_on' => $today,
                'ends_on' => $today->copy()->addDays($daysUntilExpiry),
            ]);

            return $member;
        };

        $createMemberWithExpiry('Berakhir Kemarin', -1);
        $createMemberWithExpiry('Segera Hari Ini', 0);
        $createMemberWithExpiry('Segera Hari Ketujuh', 7);
        $createMemberWithExpiry('Aktif Lebih dari Tujuh Hari', 8);
        Member::create([
            'name' => 'Belum Berlangganan',
            'phone' => '08123456780',
            'joined_on' => $today,
        ]);

        $this->actingAs($operator)
            ->get('/member?status=all')
            ->assertOk()
            ->assertSee('Berakhir Kemarin')
            ->assertSee('Berakhir')
            ->assertSee('Segera Hari Ini')
            ->assertSee('Segera Hari Ketujuh')
            ->assertSee('Segera Berakhir')
            ->assertSee('Aktif Lebih dari Tujuh Hari')
            ->assertSee('Belum Berlangganan');

        $this->get('/member?status=active')
            ->assertOk()
            ->assertSee('3 member terdaftar')
            ->assertSee('Segera Hari Ini')
            ->assertSee('Segera Hari Ketujuh')
            ->assertSee('Aktif Lebih dari Tujuh Hari')
            ->assertDontSee('Berakhir Kemarin');

        $this->get('/member?status=expired')
            ->assertOk()
            ->assertSee('1 member terdaftar')
            ->assertSee('Berakhir Kemarin');

        $this->get('/member?status=unsubscribed')
            ->assertOk()
            ->assertSee('1 member terdaftar')
            ->assertSee('Belum Berlangganan');

        $expiringNames = Member::query()->expiringSoon()->pluck('name')->all();
        $this->assertEqualsCanonicalizing(
            ['Segera Hari Ini', 'Segera Hari Ketujuh'],
            $expiringNames
        );
    }

    public function test_income_report_csv_has_excel_metadata_formatted_rows_and_filtered_summary(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 16)->startOfDay());
        $operator = User::factory()->create(['role' => 'owner']);
        $package = Package::create([
            'name' => 'Paket Export',
            'duration_days' => 30,
            'price' => 55000,
            'is_available' => true,
        ]);
        $member = Member::create([
            'name' => 'Maya, Export',
            'phone' => '08123456789',
            'joined_on' => today(),
        ]);

        foreach ([
            ['2026-12-16', 55000],
            ['2026-12-15', 10000],
        ] as [$paidOn, $amount]) {
            $member->payments()->create([
                'request_id' => (string) Str::uuid(),
                'package_id' => $package->id,
                'user_id' => $operator->id,
                'package_name' => $package->name,
                'amount' => $amount,
                'method' => 'transfer',
                'paid_on' => $paidOn,
                'starts_on' => $paidOn,
                'ends_on' => $paidOn,
            ]);
        }

        $response = $this->actingAs($operator)
            ->get('/laporan/export?from=2026-12-16&to=2026-12-16')
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $this->assertStringContainsString(
            'laporan-pendapatan-2026-12-16-sampai-2026-12-16.csv',
            $response->headers->get('content-disposition')
        );

        $csv = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $rows = array_map(
            static fn (string $line) => str_getcsv($line, ',', '"', ''),
            explode("\r\n", rtrim(substr($csv, 3), "\r\n"))
        );

        $this->assertCount(7, $rows);
        foreach ($rows as $row) {
            $this->assertCount(7, $row);
        }
        $this->assertSame('Laporan Pendapatan - Metamorgana Fitness', $rows[0][0]);
        $this->assertSame('Periode: 16 Des 2026 s/d 16 Des 2026', $rows[1][0]);
        $this->assertSame(['Transaksi', 'Tanggal', 'Member', 'Paket', 'Metode', 'Petugas', 'Nominal (Rp)'], $rows[3]);
        $this->assertSame([
            Payment::whereDate('paid_on', '2026-12-16')->sole()->reference,
            '16 Des 2026', 'Maya, Export', 'Paket Export', 'Transfer bank', $operator->name, '55000',
        ], $rows[4]);
        $this->assertSame(['Total Pendapatan', '1 transaksi', '', '', '', '', '55000'], $rows[6]);
    }
}
