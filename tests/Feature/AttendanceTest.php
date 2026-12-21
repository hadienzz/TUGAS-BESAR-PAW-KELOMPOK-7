<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Member;
use App\Models\Package;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_active_members_can_check_themselves_in_once_per_day(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 17)->setTime(9, 0));

        $operator = User::factory()->create(['role' => 'staf']);
        $package = Package::create(['name' => 'Bulanan', 'duration_days' => 30, 'price' => 150000]);

        $active = Member::create(['name' => 'Nadia Putri', 'phone' => '081000000002', 'joined_on' => '2026-12-10']);
        $this->addMembership($active, $package, $operator, '2026-12-10', '2027-01-08');

        $expired = Member::create(['name' => 'Arif Hidayat', 'phone' => '081000000003', 'joined_on' => '2026-09-01']);
        $this->addMembership($expired, $package, $operator, '2026-09-01', '2026-09-30');

        $unpaid = Member::create(['name' => 'Maya Kirana', 'phone' => '081000000005', 'joined_on' => '2026-12-17']);

        $this->actingAs($operator);

        $this->get('/kehadiran')->assertOk()->assertSee('Check-in kehadiran');

        $this->get('/kehadiran?q=Nadia')->assertOk()->assertSee('Nadia Putri')->assertSee('Check-in');

        $this->post('/kehadiran', ['member_id' => $active->id])->assertStatus(405);
        $this->post('/membership/check-in', ['member_id' => $active->id])->assertForbidden();
        $this->assertDatabaseCount('attendances', 0);
        $account = User::factory()->create(['role' => 'member']);
        $active->update(['user_id' => $account->id]);
        $this->actingAs($account)->post('/membership/check-in', ['member_id' => $expired->id])->assertRedirect('/');
        $this->assertDatabaseCount('attendances', 1);
        $attendance = Attendance::sole();
        $this->assertSame($account->id, $attendance->user_id);
        $this->assertSame($active->id, $attendance->member_id);
        $this->assertSame('2026-12-17', $attendance->attended_on->toDateString());

        $this->post('/membership/check-in')->assertSessionHasErrors('member_id');
        foreach ([$expired, $unpaid] as $inactive) {
            $inactiveAccount = User::factory()->create(['role' => 'member']);
            $inactive->update(['user_id' => $inactiveAccount->id]);
            $this->actingAs($inactiveAccount)->post('/membership/check-in')->assertSessionHasErrors('member_id');
        }
        $this->actingAs($operator);
        $this->assertDatabaseCount('attendances', 1);

        $this->get('/kehadiran?q=Nadia')->assertOk()->assertSee('Sudah check-in');
        $this->get('/kehadiran?date=2026-12-17')->assertOk()->assertSee('Nadia Putri')->assertSee('09:00');
        $this->get('/kehadiran?date=2026-12-16')->assertOk()->assertDontSee('Nadia Putri');

        $this->delete("/kehadiran/{$attendance->id}")->assertRedirect('/kehadiran');
        $this->assertDatabaseCount('attendances', 0);

        $this->actingAs($account)->post('/membership/check-in')->assertRedirect('/');
        $this->assertDatabaseCount('attendances', 1);
    }

    public function test_check_in_from_previous_day_cannot_be_cancelled(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 17)->setTime(9, 0));

        $operator = User::factory()->create(['role' => 'staf']);
        $package = Package::create(['name' => 'Bulanan', 'duration_days' => 30, 'price' => 150000]);
        $member = Member::create(['name' => 'Rani Safitri', 'phone' => '081000000004', 'joined_on' => '2026-12-01']);
        $this->addMembership($member, $package, $operator, '2026-12-01', '2027-01-15');

        $old = Attendance::create([
            'member_id' => $member->id,
            'user_id' => $operator->id,
            'attended_on' => '2026-12-16',
            'checked_in_at' => '2026-12-16 08:00:00',
        ]);

        $this->actingAs($operator);
        $this->delete("/kehadiran/{$old->id}")->assertSessionHasErrors('attendance');
        $this->assertDatabaseCount('attendances', 1);
    }

    private function addMembership(Member $member, Package $package, User $operator, string $start, string $end): void
    {
        $member->payments()->create([
            'request_id' => (string) Str::uuid(),
            'package_id' => $package->id,
            'user_id' => $operator->id,
            'package_name' => $package->name,
            'amount' => $package->price,
            'method' => 'tunai',
            'paid_on' => $start,
            'starts_on' => $start,
            'ends_on' => $end,
        ]);
    }
}
