<?php

namespace App\Notifications;

use App\Models\Provider;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProviderVerificationNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Provider $provider,
        public string $status,
        public ?string $reason = null
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $verified = $this->status === 'verified';

        return (new MailMessage)
            ->subject($verified ? 'Institusi Mitra Terverifikasi - CEK BEASISWA' : 'Verifikasi Institusi Ditolak - CEK BEASISWA')
            ->greeting("Halo {$notifiable->name},")
            ->line($verified
                ? "Selamat! Institusi \"{$this->provider->institution_name}\" telah terverifikasi resmi di CEK BEASISWA."
                : "Pengajuan verifikasi institusi \"{$this->provider->institution_name}\" ditolak: " . ($this->reason ?: 'Dokumen belum lengkap.'))
            ->action('Buka Portal Mitra', route('provider.dashboard'));
    }

    public function toArray(object $notifiable): array
    {
        $verified = $this->status === 'verified';

        return [
            'type' => 'provider_verification',
            'provider_id' => $this->provider->id,
            'title' => $verified ? 'Akun Mitra Terverifikasi' : 'Verifikasi Mitra Ditolak',
            'message' => $verified
                ? "Institusi {$this->provider->institution_name} kini terverifikasi. Anda dapat mengajukan program beasiswa."
                : "Verifikasi {$this->provider->institution_name} ditolak: " . ($this->reason ?: 'Silakan perbarui dokumen.'),
            'url' => route('provider.profile'),
        ];
    }
}
