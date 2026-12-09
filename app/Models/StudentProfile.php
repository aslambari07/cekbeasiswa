<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudentProfile extends Model
{
    protected $fillable = [
        'user_id',
        'full_name',
        'date_of_birth',
        'education_level_id',
        'institution_name',
        'major',
        'gpa',
        'gpa_scale',
        'graduation_year',
        'province',
        'city',
        'financial_status',
        'is_underprivileged',
        'is_remote_area',
        'has_achievements',
        'bio',
        'completion_percentage',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'gpa' => 'decimal:2',
            'gpa_scale' => 'decimal:2',
            'graduation_year' => 'integer',
            'is_underprivileged' => 'boolean',
            'is_remote_area' => 'boolean',
            'has_achievements' => 'boolean',
            'completion_percentage' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function educationLevel(): BelongsTo
    {
        return $this->belongsTo(EducationLevel::class);
    }

    public function achievements(): HasMany
    {
        return $this->hasMany(StudentAchievement::class);
    }

    public function interests(): HasMany
    {
        return $this->hasMany(StudentInterest::class);
    }

    public function recalculateCompletion(): int
    {
        $fields = [
            !empty($this->full_name),
            !empty($this->date_of_birth),
            !empty($this->education_level_id),
            !empty($this->institution_name),
            !empty($this->major),
            $this->gpa !== null,
            !empty($this->graduation_year),
            !empty($this->province),
            !empty($this->financial_status),
            $this->achievements()->exists() || $this->has_achievements,
        ];

        $filled = count(array_filter($fields));
        $percentage = (int) round(($filled / count($fields)) * 100);
        $this->completion_percentage = $percentage;
        $this->saveQuietly();

        return $percentage;
    }
}
