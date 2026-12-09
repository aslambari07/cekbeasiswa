<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Scholarship extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'provider_id',
        'category_id',
        'title',
        'slug',
        'description',
        'funding_type',
        'icon',
        'opening_date',
        'deadline',
        'registration_url',
        'status',
        'rejection_reason',
        'approved_by',
        'approved_at',
        'published_at',
        'is_featured',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'opening_date' => 'date',
            'deadline' => 'date',
            'approved_at' => 'datetime',
            'published_at' => 'datetime',
            'is_featured' => 'boolean',
            'views_count' => 'integer',
        ];
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ScholarshipCategory::class, 'category_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function requirement(): HasOne
    {
        return $this->hasOne(ScholarshipRequirement::class);
    }

    public function educationLevels(): BelongsToMany
    {
        return $this->belongsToMany(EducationLevel::class, 'scholarship_education_level');
    }

    public function benefits(): HasMany
    {
        return $this->hasMany(ScholarshipBenefit::class)->orderBy('sort_order');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ScholarshipDocument::class)->orderBy('sort_order');
    }

    public function timelines(): HasMany
    {
        return $this->hasMany(ScholarshipTimeline::class)->orderBy('sort_order');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ScholarshipStatusHistory::class)->latest();
    }

    public function eligibilityChecks(): HasMany
    {
        return $this->hasMany(EligibilityCheck::class);
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    public function verificationHistories(): MorphMany
    {
        return $this->morphMany(VerificationHistory::class, 'verifiable');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->published()->whereDate('deadline', '>=', now()->toDateString());
    }

    public function fundingLabel(): string
    {
        return $this->funding_type === 'full_funded' ? 'Full Funded' : 'Partial';
    }

    public function daysLeft(): int
    {
        return max(0, (int) now()->startOfDay()->diffInDays($this->deadline->startOfDay(), false));
    }

    public function isExpired(): bool
    {
        return $this->deadline->isPast();
    }
}
