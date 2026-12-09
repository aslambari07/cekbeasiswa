<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationPreference extends Model
{
    protected $fillable = [
        'user_id',
        'email_new_match',
        'email_deadline_reminder',
        'email_status_update',
        'reminder_days_before',
    ];

    protected function casts(): array
    {
        return [
            'email_new_match' => 'boolean',
            'email_deadline_reminder' => 'boolean',
            'email_status_update' => 'boolean',
            'reminder_days_before' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
