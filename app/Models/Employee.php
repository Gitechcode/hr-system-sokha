<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = [
        'employee_code', 'full_name', 'full_name_km', 'branch_id', 'department_id',
        'position', 'position_km', 'gender', 'phone', 'email', 'hire_date', 'status',
        'is_scheduled_default', 'late_pass_balance', 'punctuality_streak',
        'xp_points', 'last_spin_date', 'last_spin_prize',
        'default_shift_id', 'shift_start', 'shift_end',
        'base_salary', 'allowance', 'emergency_contact', 'address', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'hire_date' => 'date',
            'is_scheduled_default' => 'boolean',
            'late_pass_balance' => 'integer',
            'punctuality_streak' => 'integer',
            'xp_points' => 'integer',
            'last_spin_date' => 'date',
            'base_salary' => 'float',
            'allowance' => 'float',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function defaultShift(): BelongsTo
    {
        return $this->belongsTo(Shift::class, 'default_shift_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function disciplineCases(): HasMany
    {
        return $this->hasMany(DisciplineCase::class);
    }

    public function coachingSessions(): HasMany
    {
        return $this->hasMany(CoachingSession::class);
    }

    public function overtimes(): HasMany
    {
        return $this->hasMany(Overtime::class);
    }

    public function payrolls(): HasMany
    {
        return $this->hasMany(Payroll::class);
    }

    public function feedbacks(): HasMany
    {
        return $this->hasMany(Feedback::class);
    }

    public function levelInfo(): array
    {
        $xp = (int) $this->xp_points;
        $level = intdiv($xp, 100) + 1;
        $current = $xp % 100;
        $title = match (true) {
            $level >= 10 => 'Legend',
            $level >= 7 => 'Champion',
            $level >= 4 => 'Rising Star',
            $level >= 2 => 'Go-Getter',
            default => 'Starter',
        };
        return [
            'level' => $level,
            'xp' => $xp,
            'current' => $current,
            'next' => 100,
            'percent' => $current,
            'title' => $title,
        ];
    }

    public function kudosReceived(): HasMany
    {
        return $this->hasMany(Kudos::class, 'to_employee_id');
    }

    public function kudosSent(): HasMany
    {
        return $this->hasMany(Kudos::class, 'from_employee_id');
    }
}
