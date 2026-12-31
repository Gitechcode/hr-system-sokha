<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shift extends Model
{
    protected $fillable = [
        'code', 'name_en', 'name_km', 'start_time', 'end_time',
        'grace_minutes', 'is_flexible', 'is_default', 'color', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'grace_minutes' => 'integer',
            'is_flexible' => 'boolean',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'default_shift_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function displayHours(): string
    {
        if ($this->is_flexible || !$this->start_time) {
            return 'Flexible / បត់បែន';
        }
        return $this->start_time . ' – ' . ($this->end_time ?? '--:--');
    }

    /**
     * Auto-calculate punctuality status, late_minutes, and early/good/late tag
     * relative to this shift's start time & grace period.
     */
    public function calculatePunctuality(string $checkInHHMM): array
    {
        if ($this->is_flexible || !$this->start_time) {
            return [
                'status' => 'present',
                'late_minutes' => 0,
                'check_in_tag' => 'good',
            ];
        }

        $start = Carbon::createFromFormat('H:i', substr($this->start_time, 0, 5));
        $actual = Carbon::createFromFormat('H:i', substr($checkInHHMM, 0, 5));

        $diffMinutes = $start->diffInMinutes($actual, false); // negative = early, positive = late

        if ($diffMinutes <= -10) {
            return [
                'status' => 'present',
                'late_minutes' => 0,
                'check_in_tag' => 'early',
            ];
        }

        if ($diffMinutes <= $this->grace_minutes) {
            return [
                'status' => 'present',
                'late_minutes' => 0,
                'check_in_tag' => 'good',
            ];
        }

        return [
            'status' => 'late',
            'late_minutes' => (int) $diffMinutes,
            'check_in_tag' => 'late',
        ];
    }

    public static function defaultShift(): ?self
    {
        return static::where('is_default', true)->where('is_active', true)->first()
            ?? static::where('is_active', true)->first();
    }
}
