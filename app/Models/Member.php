<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Member extends Model
{
    protected $fillable = ['name', 'phone', 'email', 'joined_on'];

    protected function casts(): array
    {
        return ['joined_on' => 'date'];
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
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

    public function getMembershipStatusAttribute(): string
    {
        $endsOn = $this->latestMembership?->ends_on;

        if ($endsOn === null) {
            return 'Belum berlangganan';
        }

        return $endsOn->lt(today()) ? 'Berakhir' : 'Aktif';
    }
}
