<?php

namespace App\Console\Commands;

use App\Models\Bookmark;
use App\Notifications\DeadlineReminderNotification;
use Illuminate\Console\Command;

class SendDeadlineReminders extends Command
{
    protected $signature = 'scholarships:send-reminders';

    protected $description = 'Send deadline reminder notifications for bookmarked scholarships without duplicates';

    public function handle(): int
    {
        $bookmarks = Bookmark::with(['user.notificationPreference', 'scholarship'])
            ->where('reminder_email', true)
            ->whereIn('status', ['saved', 'preparing_documents', 'ready_to_apply'])
            ->whereHas('scholarship', function ($query) {
                $query->published()
                    ->whereDate('deadline', '>=', now()->toDateString())
                    ->whereDate('deadline', '<=', now()->addDays(14)->toDateString());
            })
            ->get();

        $sentCount = 0;

        foreach ($bookmarks as $bookmark) {
            $daysLeft = $bookmark->scholarship->daysLeft();
            $threshold = $bookmark->user->notificationPreference->reminder_days_before ?? $bookmark->reminder_days_before ?? 7;

            if ($daysLeft > $threshold) {
                continue;
            }

            // Avoid duplicate reminder within 24 hours
            if ($bookmark->last_reminded_at && $bookmark->last_reminded_at->gt(now()->subHours(23))) {
                continue;
            }

            $bookmark->user->notify(new DeadlineReminderNotification($bookmark->scholarship, $daysLeft));
            $bookmark->update(['last_reminded_at' => now()]);
            $sentCount++;
        }

        $this->info("Sent {$sentCount} deadline reminder(s).");

        return self::SUCCESS;
    }
}
