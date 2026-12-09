<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bookmark extends Model
{
    protected $fillable = [
        'user_id',
        'scholarship_id',
        'status',
        'notes',
        'submitted_at',
        'reminder_email',
        'reminder_days_before',
        'last_reminded_at',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'reminder_email' => 'boolean',
            'reminder_days_before' => 'integer',
            'last_reminded_at' => 'datetime',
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

    public function applicationDocuments(): HasMany
    {
        return $this->hasMany(ApplicationDocument::class);
    }

    public static function statusLabels(): array
    {
        return [
            'saved' => 'Disimpan',
            'preparing_documents' => 'Siapkan Berkas',
            'ready_to_apply' => 'Siap Daftar',
            'applied' => 'Sudah Mendaftar',
            'under_review' => 'Sedang Direview',
            'interview' => 'Tahap Wawancara',
            'accepted' => 'Lolos / Diterima',
            'rejected' => 'Tidak Lolos',
            'withdrawn' => 'Dibatalkan',
        ];
    }

    public function documentCompletionStats(): array
    {
        $total = $this->scholarship->documents()->count();
        if ($total === 0) {
            return ['completed' => 0, 'total' => 0, 'percentage' => 100];
        }

        $completed = $this->applicationDocuments()->where('is_completed', true)->count();

        return [
            'completed' => $completed,
            'total' => $total,
            'percentage' => (int) round(($completed / $total) * 100),
        ];
    }
}
