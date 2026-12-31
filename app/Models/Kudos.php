<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kudos extends Model
{
    protected $table = 'kudos';

    protected $fillable = [
        'from_employee_id',
        'to_employee_id',
        'badge',
        'message',
        'kudos_date',
    ];

    protected function casts(): array
    {
        return [
            'kudos_date' => 'date',
        ];
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'from_employee_id');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'to_employee_id');
    }

    public static function badgeEmoji(string $badge): string
    {
        return match ($badge) {
            'helper' => '🤝',
            'star' => '⭐',
            'teamwork' => '💪',
            default => '☕',
        };
    }
}
