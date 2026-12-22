<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Payment;
use App\Services\RecordPayment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function store(Request $request, Member $member, RecordPayment $recorder): RedirectResponse
    {
        $data = $request->validate([
            'package_id' => ['required', 'integer', 'min:1'],
            'method' => ['required', Rule::in(array_keys(Payment::METHODS))],
            'request_id' => ['required', 'uuid'],
        ]);

        $payment = $recorder->record($member, (int) $data['package_id'], $data['method'], $data['request_id'], $request->user()->id);

        return to_route('payments.show', $payment)->with('success', 'Pembayaran tercatat dan masa aktif diperbarui.');
    }

    public function show(Payment $payment): View
    {
        $payment->load('member', 'user');
        abort_if(auth()->user()->isMember() && $payment->member->user_id !== auth()->id(), 403);

        return view('payments.show', compact('payment'));
    }
}
