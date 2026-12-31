<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $fillable = [
        'employee_id', 'work_date', 'shift_id', 'is_scheduled', 'status', 'check_in', 'check_out',
        'check_in_tag', 'check_in_method', 'check_in_photo',
        'mood', 'daily_goal', 'goal_done', 'used_late_pass', 'traffic_eta_minutes', 'traffic_note',
        'late_minutes', 'early_departure_unauthorized',
        'report_submitted', 'tasks_completed', 'achieved_daily_kpi', 'notes', 'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'work_date' => 'date',
            'is_scheduled' => 'boolean',
            'early_departure_unauthorized' => 'boolean',
            'report_submitted' => 'boolean',
            'achieved_daily_kpi' => 'boolean',
            'goal_done' => 'boolean',
            'used_late_pass' => 'boolean',
            'traffic_eta_minutes' => 'integer',
            'late_minutes' => 'integer',
            'tasks_completed' => 'integer',
        ];
    }

    public static function moodEmoji(?string $mood): string
    {
        return match ($mood) {
            'happy' => '😊',
            'neutral' => '😐',
            'tired' => '😮‍💨',
            'unwell' => '😷',
            default => '',
        };
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
