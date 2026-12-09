<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationDocument extends Model
{
    protected $fillable = [
        'bookmark_id',
        'scholarship_document_id',
        'student_document_id',
        'is_completed',
    ];

    protected function casts(): array
    {
        return ['is_completed' => 'boolean'];
    }

    public function bookmark(): BelongsTo
    {
        return $this->belongsTo(Bookmark::class);
    }

    public function scholarshipDocument(): BelongsTo
    {
        return $this->belongsTo(ScholarshipDocument::class);
    }

    public function studentDocument(): BelongsTo
    {
        return $this->belongsTo(StudentDocument::class);
    }
}
