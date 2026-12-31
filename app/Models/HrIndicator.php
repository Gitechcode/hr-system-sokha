<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HrIndicator extends Model
{
    protected $fillable = [
        'code', 'number', 'section_code', 'section_name_km', 'section_name_en',
        'name_km', 'name_en', 'unit_km', 'unit_en', 'direction',
        'default_target', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'default_target' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function values(): HasMany
    {
        return $this->hasMany(DailyHrIndicatorValue::class);
    }
}
