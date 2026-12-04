<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = ['name', 'duration_days', 'price', 'is_available'];

    protected function casts(): array
    {
        return ['is_available' => 'boolean'];
    }
}
