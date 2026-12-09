<?php

namespace App\Notifications;

use App\Models\Scholarship;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ScholarshipModerationNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Scholarship $scholarship,
        public string $decision,
        public ?string $reason = null
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $isApproved = $this->decision === 'published' || $this->decision === 'approved';
        $mail = (new MailMessage)
            ->subject($isApproved
                ? "Beasiswa Disetujui: {$this->scholarship->title}"
                : "Beasiswa Ditolak: {$this->scholarship->title}")
            ->greeting("Halo {$notifiable->name},");

        if ($isApproved) {
            $mail->line("Program beasiswa \"{$this->scholarship->title}\" telah lolos verifikasi admin dan kini dipublikasikan.")
                ->action('Lihat Program', route('scholarships.show', $this->scholarship->slug));
        } else {
            $mail->line("Program beasiswa \"{$this->scholarship->title}\" belum dapat disetujui.")
                ->line('Alasan: ' . ($this->reason ?: 'Persyaratan belum lengkap.'))
                ->action('Perbarui Program', route('provider.scholarships.edit', $this->scholarship));
        }

        return $mail;
    }

    public function toArray(object $notifiable): array
    {
        $isApproved = $this->decision === 'published' || $this->decision === 'approved';

        return [
            'type' => 'scholarship_moderation',
            'scholarship_id' => $this->scholarship->id,
            'title' => $isApproved ? 'Program Beasiswa Dipublikasikan' : 'Program Beasiswa Ditolak',
            'message' => $isApproved
                ? "Program \"{$this->scholarship->title}\" telah disetujui admin dan tampil di katalog."
                : "Program \"{$this->scholarship->title}\" ditolak: " . ($this->reason ?: 'Perlu perbaikan data.'),
            'url' => route('provider.scholarships.index'),
        ];
    }
}
