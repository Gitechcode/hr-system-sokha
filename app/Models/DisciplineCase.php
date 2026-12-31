<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DisciplineCase extends Model
{
    protected $fillable = [
        'employee_id', 'incident_date', 'category', 'severity', 'hr_procedure',
        'warning_ref', 'meeting_date', 'description', 'action_taken',
        'expected_improvement', 'status', 'followed_up_date', 'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'incident_date' => 'date',
            'meeting_date' => 'date',
            'followed_up_date' => 'date',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
