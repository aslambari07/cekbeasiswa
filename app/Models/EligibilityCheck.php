<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EligibilityCheck extends Model
{
    protected $fillable = [
        'user_id',
        'scholarship_id',
        'match_percentage',
        'is_eligible',
        'criteria_passed',
        'criteria_failed',
        'missing_info',
        'improvement_suggestions',
        'checked_at',
    ];

    protected function casts(): array
    {
        return [
            'match_percentage' => 'integer',
            'is_eligible' => 'boolean',
            'criteria_passed' => 'array',
            'criteria_failed' => 'array',
            'missing_info' => 'array',
            'improvement_suggestions' => 'array',
            'checked_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scholarship(): BelongsTo
    {
        return $this->belongsTo(Scholarship::class);
    }
}
