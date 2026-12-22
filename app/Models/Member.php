<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Member extends Model
{
    public const MEMBERSHIP_EXPIRY_WARNING_DAYS = 7;

    protected $fillable = ['name', 'phone', 'email', 'joined_on', 'user_id'];

    protected function casts(): array
    {
        return ['joined_on' => 'date'];
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function latestMembership(): HasOne
    {
        return $this->hasOne(Payment::class)->ofMany('ends_on', 'max');
    }

    public function scopeActive(Builder $query): Builder
    {
        $today = today()->toDateString();

        return $query->whereHas('payments', fn (Builder $payments) => $payments
            ->whereDate('starts_on', '<=', $today)
            ->whereDate('ends_on', '>=', $today));
    }

    public function scopeExpiringSoon(Builder $query): Builder
    {
        $today = today();
        $warningEnd = $today->copy()->addDays(self::MEMBERSHIP_EXPIRY_WARNING_DAYS);

        return $query->whereHas('latestMembership', fn (Builder $membership) => $membership
            ->whereDate('ends_on', '>=', $today)
            ->whereDate('ends_on', '<=', $warningEnd));
    }

    public function getMembershipStatusAttribute(): string
    {
        $membership = $this->latestMembership;
        $endsOn = $membership?->ends_on;

        if ($endsOn === null) {
            return 'Belum berlangganan';
        }

        $today = today();

        if ($endsOn->lt($today)) {
            return 'Berakhir';
        }

        return $endsOn->lte($today->copy()->addDays(self::MEMBERSHIP_EXPIRY_WARNING_DAYS))
            ? 'Segera Berakhir'
            : 'Aktif';
    }
}
