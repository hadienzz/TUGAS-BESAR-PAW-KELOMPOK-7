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

    public function test_gym_operator_can_manage_memberships_and_report_received_payments(): void
    {
        $this->travelTo(now()->setDate(2026, 11, 12)->setTime(10, 0));
        $operator = User::factory()->create(['password' => 'SandiOperator1!']);
        $this->get('/laporan')->assertRedirect('/masuk');
        $this->post('/masuk', ['email' => $operator->email, 'password' => 'salah'])
            ->assertSessionHasErrors('email');
        $this->post('/masuk', ['email' => $operator->email, 'password' => 'SandiOperator1!'])
            ->assertRedirect('/laporan');
        $this->get('/')->assertOk();

        $this->put('/profil', [
            'name' => 'Gym Uji',
            'owner' => 'Ayu',
            'opened_on' => '2024-01-02',
            'staff_count' => 3,
            'services' => 'Kelas angkat beban',
        ])->assertRedirect('/profil');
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
        $this->post('/member', ['name' => 'Ari', 'phone' => '081234567891'])->assertRedirect('/member/1');
        $member = Member::sole();
        $this->get('/profil')->assertOk()->assertSee('1 member')->assertSee('Harian');
        $this->get('/member?q=Ari')->assertOk()->assertSee('Belum berlangganan');
        $this->get('/member/1')->assertOk()->assertSee('Catat pembayaran');
        $this->get('/member/1/edit')->assertOk();
        $this->put('/member/1', ['name' => 'Ari Uji', 'phone' => '081234567891'])->assertRedirect('/member/1');

        $paymentData = ['package_id' => $package->id, 'method' => 'qris', 'request_id' => (string) Str::uuid()];
        $this->post('/member/1/pembayaran', $paymentData + ['amount' => 1])->assertRedirect('/pembayaran/1');
        $this->post('/member/1/pembayaran', $paymentData)->assertRedirect('/pembayaran/1');
        $this->assertDatabaseCount('payments', 1);
        $first = Payment::sole();
        $this->assertSame(25000, $first->amount);
        $this->assertSame('2026-11-12', $first->starts_on->toDateString());
        $this->assertSame('2026-11-12', $first->ends_on->toDateString());
        $this->assertSame(1, Member::active()->count());
        $this->get('/')->assertOk()->assertSee('Ari Uji')->assertSee('Rp25.000');
        $this->get('/pembayaran/1')->assertOk()->assertSee('TRX-00001')->assertSee('Rp25.000');

        $this->get('/paket/1/edit')->assertOk();
        $this->put('/paket/1', ['name' => 'Harian Baru', 'duration_days' => 2, 'price' => 30000, 'is_available' => 1])
            ->assertRedirect('/paket');
        $paymentData['request_id'] = (string) Str::uuid();
        $paymentData['method'] = 'tunai';
        $this->post('/member/1/pembayaran', $paymentData)->assertRedirect('/pembayaran/2');
        $renewal = Payment::latest('id')->firstOrFail();
        $this->assertSame('2026-11-13', $renewal->starts_on->toDateString());
        $this->assertSame('2026-11-14', $renewal->ends_on->toDateString());
        $this->assertSame('Harian', $first->fresh()->package_name);

        $this->get('/laporan?from=2026-11-12&to=2026-11-12')
            ->assertOk()->assertSee('Rp55.000')->assertSee('Rp25.000')->assertSee('Rp30.000');
        $this->get('/laporan?from=2026-11-13&to=2026-11-13')
            ->assertOk()->assertSee('Tidak ada pembayaran pada periode ini.');

        $this->travel(3)->days();
        $this->assertSame('Berakhir', $member->fresh()->membership_status);
        $this->assertSame(0, Member::active()->count());
        $package->update(['is_available' => false]);
        $paymentData['request_id'] = (string) Str::uuid();
        $this->post('/member/1/pembayaran', $paymentData)->assertSessionHasErrors('package_id');
        $this->assertDatabaseCount('payments', 2);

        $this->post('/keluar')->assertRedirect('/masuk');
        $this->get('/member')->assertRedirect('/masuk');
    }
}
