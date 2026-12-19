<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GymProfile extends Model
{
    public const QUESTIONS = [
        6 => 'Bagaimana proses pendaftaran member baru di gym ini?',
        7 => 'Bagaimana cara pencatatan dan penyimpanan data member saat ini?',
        8 => 'Bagaimana proses pembayaran dan pencatatan transaksi membership?',
        9 => 'Bagaimana cara mengetahui masa aktif membership setiap member?',
        10 => 'Bagaimana proses pembuatan laporan pendapatan gym?',
        11 => 'Apa kendala yang paling sering dihadapi dalam mengelola operasional gym?',
        12 => 'Apakah pernah terjadi kesalahan atau kehilangan data member maupun pembayaran?',
        13 => 'Bagian pengelolaan apa yang paling membutuhkan waktu atau masih sulit dilakukan?',
        14 => 'Dari berbagai kendala tersebut, masalah apa yang paling ingin segera diperbaiki?',
    ];

    protected $fillable = [
        'name',
        'owner',
        'opened_on',
        'staff_count',
        'operational_hours',
        'services',
        'interview_answers',
    ];

    protected function casts(): array
    {
        return [
            'opened_on' => 'date',
            'interview_answers' => 'array',
        ];
    }

    public function getFormattedOperationalHoursAttribute(): string
    {
        $hours = trim((string) ($this->operational_hours ?? ''));

        return $hours !== '' ? $hours : 'Belum diatur';
    }

    public static function current(): self
    {
        $profile = static::findOrNew(1);
        $profile->id = 1;

        return $profile;
    }
}