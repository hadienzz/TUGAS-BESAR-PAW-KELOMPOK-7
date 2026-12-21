<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Package;
use App\Models\Payment;
use App\Models\User;
use App\Services\RecordPayment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:all,active,expired,unsubscribed'],
            'sort' => ['nullable', 'in:newest,oldest,name_asc,name_desc'],
        ]);

        $search = $data['q'] ?? '';
        $status = $data['status'] ?? 'all';
        $today = today()->toDateString();

        $baseQuery = Member::query()->with('latestMembership');

        $applySearch = function (Builder $query) use ($search) {
            $query->when($search !== '', fn (Builder $matches) =>
                $matches->where(function (Builder $filter) use ($search) {
                    $filter->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })
            );
        };

        $countQuery = clone $baseQuery;
        $applySearch($countQuery);

        $counts = [
            'all' => (clone $countQuery)->count(),

            'active' => (clone $countQuery)->active()->count(),

            'expired' => (clone $countQuery)->whereHas(
                'latestMembership',
                fn (Builder $payment) => $payment
                    ->whereDate('ends_on', '<', $today)
            )->count(),

            'unsubscribed' => (clone $countQuery)
                ->whereDoesntHave('payments')
                ->count(),
        ];

        $membersQuery = clone $baseQuery;
        $applySearch($membersQuery);

        if ($status === 'active') {
            $membersQuery->active();
        } elseif ($status === 'expired') {
            $membersQuery->whereHas(
                'latestMembership',
                fn (Builder $payment) => $payment
                    ->whereDate('ends_on', '<', $today)
            );
        } elseif ($status === 'unsubscribed') {
            $membersQuery->whereDoesntHave('payments');
        }

        $members = $membersQuery
            ->orderBy(match ($data['sort'] ?? 'newest') { 'name_asc', 'name_desc' => 'name', default => 'id' }, in_array($data['sort'] ?? 'newest', ['oldest', 'name_asc'], true) ? 'asc' : 'desc')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('members.index', compact(
            'members',
            'search',
            'status',
            'counts'
        ));
    }

    public function create(): View
    {
        return view('members.form', [
            'member' => new Member,
            'packages' => Package::where('is_available', true)->orderBy('duration_days')->get(),
        ]);
    }

    public function store(Request $request, RecordPayment $recorder): RedirectResponse
    {
        $data = $this->validateMember($request);
        $staffId = $request->user()->id;
        $payment = DB::transaction(function () use ($data, $recorder, $staffId) {
            $user = User::create(['name' => $data['name'], 'email' => $data['email'], 'password' => $data['password'], 'role' => 'member']);
            $member = Member::create([
                'name' => $data['name'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'joined_on' => today(),
                'user_id' => $user->id,
            ]);

            return $recorder->record($member, (int) $data['package_id'], $data['method'], (string) Str::uuid(), $staffId);
        });

        return to_route('payments.show', $payment)
            ->with('success', 'Membership aktif. Member sudah bisa masuk dan check-in sendiri.');
    }

    public function show(Member $member): View
    {
        $member->load('latestMembership');

        return view('members.show', [
            'member' => $member,
            'payments' => $member->payments()->with('user')->latest('id')->paginate(10),
            'packages' => Package::where('is_available', true)
                ->orderBy('duration_days')
                ->get(),
            'requestId' => (string) Str::uuid(),
        ]);
    }

    public function edit(Member $member): View
    {
        return view('members.form', compact('member'));
    }

    public function update(Request $request, Member $member): RedirectResponse
    {
        $data = $this->validateMember($request, $member);
        DB::transaction(function () use ($member, $data) {
            $account = $member->user_id ? User::findOrFail($member->user_id) : null;
            if ($account) {
                $account->update(['name' => $data['name'], 'email' => $data['email']] + (empty($data['password']) ? [] : ['password' => $data['password']]));
            } elseif (!empty($data['password'])) {
                $account = User::create(['name' => $data['name'], 'email' => $data['email'], 'password' => $data['password'], 'role' => 'member']);
            }
            $member->update(['name' => $data['name'], 'phone' => $data['phone'], 'email' => $data['email'], 'user_id' => $account?->id]);
        });

        return to_route('members.show', $member)
            ->with('success', 'Data member diperbarui.');
    }

    public function destroy(Member $member): RedirectResponse
    {
        if ($member->payments()->exists() || $member->attendances()->exists() || \App\Models\Renewal::where('member_id', $member->id)->exists()) {
            return back()->with('error', 'Member tidak dapat dihapus karena memiliki riwayat pembayaran, kehadiran, atau perpanjangan.');
        }

        DB::transaction(function () use ($member) {
            $userId = $member->user_id;
            $member->delete();
            if ($userId) {
                User::whereKey($userId)->where('role', 'member')->delete();
            }
        });

        return to_route('members.index')
            ->with('success', 'Data member berhasil dihapus.');
    }

    private function validateMember(Request $request, ?Member $member = null): array
    {
        $registrationRules = $member ? [] : [
            'package_id' => ['required', 'integer', 'min:1'],
            'method' => ['required', Rule::in(array_keys(Payment::METHODS))],
            'paid' => ['accepted'],
        ];

        return $request->validate($registrationRules + [
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'phone' => ['required', 'string', 'max:25', 'regex:/^\+?[0-9][0-9 ()-]{6,24}$/D', Rule::unique('members', 'phone')->ignore($member?->id)],
            'email' => [(!$member || $member->user_id || $request->filled('password')) ? 'required' : 'nullable', 'email', 'max:255', Rule::unique('users')->ignore($member?->user_id)],
            'password' => [$member ? 'nullable' : 'required', 'string', 'min:8', 'max:72'],
        ], [
            'paid.accepted' => 'Konfirmasi bahwa pembayaran sudah diterima.',
            'package_id.required' => 'Pilih paket membership.',
            'method.required' => 'Pilih metode pembayaran.',
        ]);
    }
}
