<?php

namespace App\Http\Controllers;

use App\Models\GymProfile;
use App\Models\Member;
use App\Models\Payment;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        if (auth()->user()->isMember()) {
            $member = Member::where('user_id', auth()->id())->with('latestMembership')->firstOrFail();
            return view('members.portal', [
                'member' => $member,
                'packages' => \App\Models\Package::where('is_available', true)->orderBy('duration_days')->get(),
                'renewals' => \App\Models\Renewal::where('member_id', $member->id)->with(['package', 'payment'])->latest()->get(),
                'attendances' => $member->attendances()->latest('checked_in_at')->paginate(15),
                'payments' => $member->payments()->with('user')->latest('id')->get(),
                'checkedIn' => $member->attendances()->whereDate('attended_on', today())->exists(),
            ]);
        }
        $today = today();
        $expiring = Member::query()->with('latestMembership')
            ->expiringSoon()
            ->get()
            ->sortBy(fn (Member $member) => $member->latestMembership->ends_on);

        return view('dashboard', [
            'profile' => GymProfile::current(),
            'memberCount' => Member::count(),
            'activeCount' => Member::active()->count(),
            'monthIncome' => Payment::whereDate('paid_on', '>=', $today->copy()->startOfMonth())
                ->whereDate('paid_on', '<=', $today)->sum('amount'),
            'expiring' => $expiring,
            'recent' => Payment::with('member')->orderByDesc('paid_on')->orderByDesc('id')->limit(5)->get(),
        ]);
    }
}
