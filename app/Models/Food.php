<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    public const CATEGORIES = ['Makanan berat', 'Snack', 'Minuman', 'Suplemen'];

    protected $table = 'foods';

    protected $fillable = ['name', 'category', 'price', 'description', 'is_available'];

    protected function casts(): array
    {
        return ['is_available' => 'boolean'];
    }
}