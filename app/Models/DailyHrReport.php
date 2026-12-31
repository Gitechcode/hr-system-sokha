<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DailyHrReport extends Model
{
    protected $fillable = [
        'report_date', 'company_name', 'prepared_by', 'status', 'submitted_at', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'report_date' => 'date',
            'submitted_at' => 'datetime',
        ];
    }

    public function indicatorValues(): HasMany
    {
        return $this->hasMany(DailyHrIndicatorValue::class);
    }

    public function correctiveActions(): HasMany
    {
        return $this->hasMany(CorrectiveAction::class);
    }
}
