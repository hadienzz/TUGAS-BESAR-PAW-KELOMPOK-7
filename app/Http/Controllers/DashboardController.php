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
