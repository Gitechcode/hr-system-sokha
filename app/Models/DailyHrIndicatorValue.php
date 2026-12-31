<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyHrIndicatorValue extends Model
{
    protected $fillable = [
        'daily_hr_report_id', 'hr_indicator_id', 'target_value',
        'actual_value', 'is_manual_override', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'target_value' => 'float',
            'actual_value' => 'float',
            'is_manual_override' => 'boolean',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(DailyHrReport::class, 'daily_hr_report_id');
    }

    public function indicator(): BelongsTo
    {
        return $this->belongsTo(HrIndicator::class, 'hr_indicator_id');
    }
}
