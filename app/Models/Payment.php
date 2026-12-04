<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    public const METHODS = [
        'tunai' => 'Tunai',
        'transfer' => 'Transfer bank',
        'qris' => 'QRIS',
    ];

    protected $fillable = [
        'request_id', 'package_id', 'user_id', 'package_name',
        'amount', 'method', 'paid_on', 'starts_on', 'ends_on',
    ];

    protected function casts(): array
    {
        return ['paid_on' => 'date', 'starts_on' => 'date', 'ends_on' => 'date'];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getReferenceAttribute(): string
    {
        return sprintf('TRX-%05d', $this->id);
    }
}
