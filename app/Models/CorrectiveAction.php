<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CorrectiveAction extends Model
{
    protected $fillable = [
        'daily_hr_report_id', 'employee_id', 'report_date', 'problem_action', 'owner',
        'deadline', 'status', 'priority', 'hr_procedure', 'warning_ref',
        'resolution_notes', 'created_by',
    ];

    protected function casts(): array
    {
        return ['report_date' => 'date'];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(DailyHrReport::class, 'daily_hr_report_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
