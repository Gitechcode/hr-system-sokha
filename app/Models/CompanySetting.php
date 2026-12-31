<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    protected $fillable = [
        'company_name', 'company_name_km', 'company_code', 'default_prepared_by',
        'default_work_start', 'default_work_end', 'late_grace_minutes',
        'phone', 'email', 'address',
    ];

    public static function current(): self
    {
        return static::firstOrCreate([], [
            'company_name' => 'Sokha HR Company',
            'company_name_km' => 'ក្រុមហ៊ុន សុខា',
            'company_code' => 'SHR-2026',
            'default_prepared_by' => 'HR Officer',
            'default_work_start' => '08:00',
            'default_work_end' => '17:00',
            'late_grace_minutes' => 0,
        ]);
    }
}
