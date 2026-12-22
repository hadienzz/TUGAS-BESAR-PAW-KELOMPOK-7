<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Payment;
use App\Models\Renewal;
use App\Services\RecordPayment;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RenewalController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:pending,confirmed,all'],
            'sort' => ['nullable', 'in:newest,oldest'],
        ]);
        $renewals = Renewal::with(['member', 'package', 'payment'])
            ->when($data['q'] ?? null, fn ($query, $search) => $query->whereHas('member', fn ($members) => $members->where('name', 'like', "%{$search}%")))
            ->when(($data['status'] ?? 'all') === 'pending', fn ($query) => $query->whereNull('payment_id'))
            ->when(($data['status'] ?? 'all') === 'confirmed', fn ($query) => $query->whereNotNull('payment_id'))
            ->orderBy('id', ($data['sort'] ?? '') === 'oldest' ? 'asc' : 'desc')
            ->paginate(20)->withQueryString();

        return view('renewals.index', compact('renewals'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'package_id' => ['required', 'integer', Rule::exists('packages', 'id')->where('is_available', true)],
            'method' => ['required', Rule::in(array_keys(Payment::METHODS))],
        ]);
        DB::transaction(function () use ($request, $data) {
            $member = Member::where('user_id', $request->user()->id)->lockForUpdate()->firstOrFail();
            if (Renewal::where('member_id', $member->id)->whereNull('payment_id')->exists()) {
                throw ValidationException::withMessages(['package_id' => 'Masih ada pengajuan yang menunggu pembayaran.']);
            }
            Renewal::create($data + ['member_id' => $member->id, 'request_id' => (string) Str::uuid()]);
        });

        return to_route('dashboard')->with('success', 'Pengajuan perpanjangan dikirim. Bayar melalui staf untuk mengaktifkan periode baru.');
    }

    public function confirm(Request $request, Renewal $renewal, RecordPayment $recorder): RedirectResponse
    {
        if ($renewal->payment_id !== null) {
            return to_route('renewals.index')->with('error', 'Pengajuan ini sudah dikonfirmasi sebelumnya.');
        }
        DB::transaction(function () use ($request, $renewal, $recorder) {
            Member::whereKey($renewal->member_id)->lockForUpdate()->firstOrFail();
            $renewal = Renewal::lockForUpdate()->findOrFail($renewal->id);
            if ($renewal->payment_id !== null) {
                return;
            }
            $payment = $recorder->record($renewal->member, $renewal->package_id, $renewal->method, $renewal->request_id, $request->user()->id);
            $renewal->update(['payment_id' => $payment->id]);
        });

        return to_route('renewals.index')->with('success', 'Pembayaran terkonfirmasi dan membership diperpanjang.');
    }
}
