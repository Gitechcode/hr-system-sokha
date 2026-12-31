<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payroll extends Model
{
    protected $fillable = [
        'payroll_month', 'employee_id', 'base_salary', 'allowance', 'ot_hours', 'ot_pay',
        'bonus', 'late_minutes_total', 'late_deduction', 'unpaid_leave_days',
        'unpaid_leave_deduction', 'other_deduction', 'net_salary', 'status',
        'paid_date', 'notes', 'generated_by',
    ];

    protected function casts(): array
    {
        return [
            'base_salary' => 'float',
            'allowance' => 'float',
            'ot_hours' => 'float',
            'ot_pay' => 'float',
            'bonus' => 'float',
            'late_minutes_total' => 'integer',
            'late_deduction' => 'float',
            'unpaid_leave_days' => 'float',
            'unpaid_leave_deduction' => 'float',
            'other_deduction' => 'float',
            'net_salary' => 'float',
            'paid_date' => 'date',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function generator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
