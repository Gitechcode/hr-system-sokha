<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Overtime extends Model
{
    protected $fillable = [
        'employee_id', 'ot_date', 'start_time', 'end_time', 'hours',
        'ot_type', 'multiplier', 'reason', 'status', 'approved_by',
    ];

    protected function casts(): array
    {
        return [
            'ot_date' => 'date',
            'hours' => 'float',
            'multiplier' => 'float',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function typeLabel(): string
    {
        return match ($this->ot_type) {
            'night_2_0' => 'Night OT (2.0x)',
            'holiday_2_0' => 'Holiday / Sunday (2.0x)',
            default => 'Normal OT (1.5x)',
        };
    }
}
