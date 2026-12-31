<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HrOperationLog extends Model
{
    protected $table = 'hr_operations_logs';

    protected $fillable = [
        'log_date', 'category', 'title', 'reference_person', 'status', 'notes', 'recorded_by',
    ];

    protected function casts(): array
    {
        return ['log_date' => 'date'];
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
