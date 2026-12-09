<?php

namespace App\Notifications;

use App\Models\Bookmark;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationStatusUpdatedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Bookmark $bookmark,
        public string $newStatusLabel
    ) {}

    public function via(object $notifiable): array
    {
        $channels = ['database'];
        $pref = $notifiable->notificationPreference;

        if (!$pref || $pref->email_status_update) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Pembaruan Status Lamaran: {$this->bookmark->scholarship->title}")
            ->greeting("Halo {$notifiable->name},")
            ->line("Penyedia beasiswa {$this->bookmark->scholarship->provider->institution_name} memperbarui status lamaran Anda pada program \"{$this->bookmark->scholarship->title}\" menjadi: {$this->newStatusLabel}.")
            ->action('Lihat Tracker Lamaran', route('student.tracker'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'application_status_updated',
            'scholarship_id' => $this->bookmark->scholarship_id,
            'title' => 'Pembaruan Status Lamaran',
            'message' => "Status lamaran Anda pada {$this->bookmark->scholarship->title} diperbarui menjadi {$this->newStatusLabel}.",
            'url' => route('student.tracker'),
        ];
    }
}
