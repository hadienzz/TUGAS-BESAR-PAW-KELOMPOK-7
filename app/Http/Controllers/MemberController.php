<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Package;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate(['q' => ['nullable', 'string', 'max:100']]);
        $search = $data['q'] ?? '';
        $members = Member::query()->with('latestMembership')
            ->when($search !== '', fn (Builder $query) => $query->where(fn (Builder $matches) => $matches
                ->where('name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")))
            ->latest('id')->paginate(15)->withQueryString();

        return view('members.index', compact('members', 'search'));
    }

    public function create(): View
    {
        return view('members.form', ['member' => new Member]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateMember($request);
        $data['joined_on'] = today();
        $member = Member::create($data);

        return to_route('members.show', $member)->with('success', 'Member terdaftar. Pembayaran dapat dicatat dari halaman ini.');
    }

    public function show(Member $member): View
    {
        $member->load('latestMembership');

        return view('members.show', [
            'member' => $member,
            'payments' => $member->payments()->with('user')->latest('id')->paginate(10),
            'packages' => Package::where('is_available', true)->orderBy('duration_days')->get(),
            'requestId' => (string) Str::uuid(),
        ]);
    }

    public function edit(Member $member): View
    {
        return view('members.form', compact('member'));
    }

    public function update(Request $request, Member $member): RedirectResponse
    {
        $member->update($this->validateMember($request));

        return to_route('members.show', $member)->with('success', 'Data member diperbarui.');
    }

    private function validateMember(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:25', 'regex:/^\+?[0-9][0-9 ()-]{6,24}$/D'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);
    }
}
