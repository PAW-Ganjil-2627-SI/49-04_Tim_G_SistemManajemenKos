<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Housekeeper extends Model
{
    public const TASKS = [
        'Kebersihan Kamar',
        'Area Umum & Lorong',
        'Kamar Mandi & Sanitasi',
        'Dapur & Pantry',
        'Taman & Halaman',
        'Lainnya',
    ];

    public const SHIFTS = [
        'Shift Pagi',
        'Shift Siang',
        'Full Time',
    ];

    public const STATUSES = [
        'Aktif',
        'Cuti',
        'Nonaktif',
    ];

    protected $fillable = [
        'name',
        'task',
        'assigned_area',
        'shift',
        'phone',
        'status',
        'joined_date',
        'notes',
    ];

    protected function casts(): array {
        return ['joined_date' => 'date', ];
    }
}
