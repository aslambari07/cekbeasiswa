<?php

namespace App\Notifications;

use App\Models\Scholarship;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DeadlineReminderNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Scholarship $scholarship,
        public int $daysLeft
    ) {}

    public function via(object $notifiable): array
    {
        $channels = ['database'];
        $pref = $notifiable->notificationPreference;

        if (!$pref || $pref->email_deadline_reminder) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Pengingat Deadline ({$this->daysLeft} Hari Lagi): {$this->scholarship->title}")
            ->greeting("Halo {$notifiable->name},")
            ->line("Batas pendaftaran untuk \"{$this->scholarship->title}\" tinggal {$this->daysLeft} hari lagi ({$this->scholarship->deadline->translatedFormat('d F Y')}).")
            ->action('Cek Progres Berkas', route('student.tracker'))
            ->line('Pastikan seluruh dokumen persyaratan Anda sudah lengkap sebelum batas waktu.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'deadline_reminder',
            'scholarship_id' => $this->scholarship->id,
            'title' => "Deadline {$this->daysLeft} Hari Lagi",
            'message' => "Batas pendaftaran {$this->scholarship->title} berakhir pada {$this->scholarship->deadline->format('d M Y')}.",
            'url' => route('student.tracker'),
        ];
    }
}
