<?php

namespace App\Services;

use App\Models\Member;
use App\Models\Package;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RecordPayment
{
    public function record(Member $member, int $packageId, string $method, string $requestId, int $userId): Payment
    {
        return DB::transaction(function () use ($member, $packageId, $method, $requestId, $userId) {
            $member = Member::query()->lockForUpdate()->findOrFail($member->id);
            $existing = Payment::query()->where('request_id', $requestId)->first();

            if ($existing !== null) {
                abort_unless($existing->member_id === $member->id, 409);

                return $existing;
            }

            $package = Package::query()->lockForUpdate()->find($packageId);

            if ($package === null || ! $package->is_available) {
                throw ValidationException::withMessages(['package_id' => 'Pilih paket yang masih tersedia.']);
            }

            $today = today();
            $lastEnd = $member->latestMembership?->ends_on;
            $start = $lastEnd !== null && $lastEnd->gte($today)
                ? $lastEnd->copy()->addDay()
                : $today->copy();

            return $member->payments()->create([
                'request_id' => $requestId,
                'package_id' => $package->id,
                'user_id' => $userId,
                'package_name' => $package->name,
                'amount' => $package->price,
                'method' => $method,
                'paid_on' => $today,
                'starts_on' => $start,
                'ends_on' => $start->copy()->addDays($package->duration_days - 1),
            ]);
        }, attempts: 3);
    }
}
