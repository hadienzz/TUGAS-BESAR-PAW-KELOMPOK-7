<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\Package;
use App\Models\Renewal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_registers_member_and_confirms_self_service_renewal(): void
    {
        $staff = User::factory()->create(['role' => 'staf']);
        $owner = User::factory()->create(['role' => 'owner']);
        $package = Package::create(['name' => 'Bulanan', 'duration_days' => 30, 'price' => 100000]);
        $this->actingAs($staff)->get('/member/create')->assertOk()->assertSee('Bulanan')->assertSee('Rp100.000');
        $registration = [
            'name' => 'Member Uji', 'phone' => '081234567890', 'email' => 'member@example.test',
            'password' => 'Member123!', 'package_id' => $package->id, 'method' => 'tunai',
        ];
        $this->post('/member', $registration)->assertSessionHasErrors('paid');
        $registration['paid'] = '1';
        $package->update(['is_available' => false]);
        $this->post('/member', $registration)->assertSessionHasErrors('package_id');
        $this->assertDatabaseMissing('users', ['email' => $registration['email']]);
        $this->assertDatabaseCount('members', 0);
        $package->update(['is_available' => true]);
        $this->post('/member', $registration)->assertSessionHasNoErrors()->assertRedirect();
        $member = Member::sole();
        $account = User::findOrFail($member->user_id);
        $this->assertSame('member', $account->role);
        $this->actingAs($owner)->get('/member')->assertOk()->assertDontSee('Daftarkan member');
        $this->post('/member', [])->assertForbidden();
        $this->post('/membership/check-in')->assertForbidden();
        $this->post('/paket', [])->assertForbidden();
        $this->post('/makanan', [])->assertForbidden();
        $this->put('/profil', [])->assertForbidden();
        $this->delete("/member/{$member->id}")->assertForbidden();
        $this->post('/keluar')->assertRedirect('/masuk');
        $this->post('/masuk', ['email' => $registration['email'], 'password' => $registration['password']])->assertRedirect('/');
        $this->assertAuthenticatedAs($account);
        $this->get('/')->assertOk()->assertSee('Perpanjang membership')->assertSee('Check-in sekarang');
        $this->get('/member')->assertForbidden();
        $this->get('/laporan')->assertForbidden();
        $this->post('/membership/check-in')->assertRedirect('/');
        $this->post('/membership/perpanjangan', ['package_id' => $package->id, 'method' => 'tunai'])->assertRedirect('/');
        $this->assertDatabaseCount('payments', 1);
        $renewal = Renewal::sole();
        $this->actingAs($owner)->get('/perpanjangan?status=pending&q=Member&sort=oldest')->assertOk()->assertSee('Member Uji');
        $this->post("/perpanjangan/{$renewal->id}/konfirmasi")->assertForbidden();
        $this->actingAs($staff)->post("/perpanjangan/{$renewal->id}/konfirmasi")->assertRedirect('/perpanjangan');
        $this->post("/perpanjangan/{$renewal->id}/konfirmasi")->assertRedirect('/perpanjangan');
        $this->assertDatabaseCount('payments', 2);
        $this->actingAs($account);
        $this->post('/membership/check-in')->assertSessionHasErrors('member_id');
        $this->assertDatabaseCount('attendances', 1);
        $otherAccount = User::factory()->create(['role' => 'member']);
        $otherMember = Member::create([
            'name' => 'Z Member', 'phone' => '081234567891', 'email' => $otherAccount->email,
            'joined_on' => today(), 'user_id' => $otherAccount->id,
        ]);
        $this->actingAs($otherAccount)->get('/pembayaran/'.$renewal->fresh()->payment_id)->assertForbidden();
        $this->post('/membership/check-in', ['member_id' => $member->id])->assertSessionHasErrors('member_id');
        $this->assertDatabaseCount('attendances', 1);
        $this->actingAs($staff)->get('/member?sort=name_desc')->assertOk()->assertSeeInOrder(['Z Member', 'Member Uji']);
        $this->get('/member?status=active')->assertOk()->assertSee('Member Uji')->assertDontSee('Z Member');
        $this->actingAs($owner)->get('/kehadiran?q=Member&sort=oldest')->assertOk()->assertSee('Member Uji');
    }
}
