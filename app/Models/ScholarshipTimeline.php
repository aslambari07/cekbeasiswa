<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScholarshipTimeline extends Model
{
    protected $fillable = ['scholarship_id', 'phase_name', 'phase_date', 'description', 'sort_order'];

    protected function casts(): array
    {
        return ['phase_date' => 'date'];
    }

    public function scholarship(): BelongsTo
    {
        return $this->belongsTo(Scholarship::class);
    }
}
