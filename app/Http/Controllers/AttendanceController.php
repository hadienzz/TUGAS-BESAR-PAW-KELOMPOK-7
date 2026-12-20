<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'date' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
            'sort' => ['nullable', 'in:newest,oldest'],
        ]);

        $search = trim($data['q'] ?? '');
        $date = isset($data['date'])
            ? Carbon::createFromFormat('Y-m-d', $data['date'])->startOfDay()
            : today();

        $results = $search === ''
            ? collect()
            : Member::query()
                ->with('latestMembership')
                ->where(fn ($query) => $query
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%"))
                ->orderBy('name')
                ->limit(10)
                ->get();

        $checkedInTodayIds = Attendance::whereDate('attended_on', today())
            ->pluck('member_id')
            ->all();

        $attendances = Attendance::query()
            ->with(['member.latestMembership', 'user'])
            ->whereDate('attended_on', $date->toDateString())
            ->when($search !== '', fn ($query) => $query->whereHas('member', fn ($members) => $members->where(fn ($match) => $match->where('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%"))))
            ->orderBy('checked_in_at', ($data['sort'] ?? '') === 'oldest' ? 'asc' : 'desc')
            ->paginate(20)
            ->withQueryString();

        return view('attendances.index', [
            'search' => $search,
            'date' => $date,
            'results' => $results,
            'checkedInTodayIds' => $checkedInTodayIds,
            'attendances' => $attendances,
            'todayCount' => count($checkedInTodayIds),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->user()->isMember()) {
            $request->merge(['member_id' => Member::where('user_id', $request->user()->id)->firstOrFail()->id]);
        }
        $data = $request->validate([
            'member_id' => ['required', 'integer', 'exists:members,id'],
        ]);

        $attendance = DB::transaction(function () use ($data, $request) {
            $member = Member::query()->lockForUpdate()->findOrFail($data['member_id']);
            $today = today();

            $alreadyCheckedIn = Attendance::query()
                ->where('member_id', $member->id)
                ->whereDate('attended_on', $today->toDateString())
                ->exists();

            if ($alreadyCheckedIn) {
                throw ValidationException::withMessages([
                    'member_id' => "{$member->name} sudah check-in hari ini.",
                ]);
            }

            if (! Member::active()->whereKey($member->id)->exists()) {
                throw ValidationException::withMessages([
                    'member_id' => "Membership {$member->name} tidak aktif. Perpanjang membership terlebih dahulu.",
                ]);
            }

            return Attendance::create([
                'member_id' => $member->id,
                'user_id' => $request->user()->id,
                'attended_on' => $today,
                'checked_in_at' => now(),
            ])->setRelation('member', $member);
        });

        return to_route($request->user()->isMember() ? 'dashboard' : 'attendances.index')
            ->with('success', "Check-in {$attendance->member->name} pukul {$attendance->checked_in_at->format('H:i')} tercatat.");
    }

    public function destroy(Attendance $attendance): RedirectResponse
    {
        if (! $attendance->attended_on->isToday()) {
            throw ValidationException::withMessages([
                'attendance' => 'Hanya check-in hari ini yang dapat dibatalkan.',
            ]);
        }

        $attendance->delete();

        return to_route('attendances.index')->with('success', 'Check-in dibatalkan.');
    }
}