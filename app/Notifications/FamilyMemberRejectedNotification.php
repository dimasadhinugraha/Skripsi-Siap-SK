<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class FamilyMemberRejectedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $familyMemberName,
        public string $familyMemberNik,
        public string $rejectionReason,
        public ?string $rejectedByName = null,
    ) {
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $lines = [
            'Mohon maaf, pengajuan anggota keluarga berikut ditolak oleh admin:',
            '<strong>Detail Anggota Keluarga:</strong><br>' .
            'Nama: <strong>' . $this->familyMemberName . '</strong><br>' .
            'NIK: <strong>' . $this->familyMemberNik . '</strong>',
            '<strong>Alasan Penolakan:</strong><br>' . $this->rejectionReason,
        ];
        
        $textLines = [
            'Mohon maaf, pengajuan anggota keluarga berikut ditolak oleh admin:',
            'Detail Anggota Keluarga:',
            'Nama: ' . $this->familyMemberName,
            'NIK: ' . $this->familyMemberNik,
            'Alasan Penolakan: ' . $this->rejectionReason,
        ];
        
        if ($this->rejectedByName) {
            $lines[] = 'Ditolak oleh: <strong>' . $this->rejectedByName . '</strong>';
            $textLines[] = 'Ditolak oleh: ' . $this->rejectedByName;
        }
        
        return (new MailMessage)
            ->subject('Pengajuan Anggota Keluarga Ditolak - SIAP SK Desa Ciasmara')
            ->view('emails.notification', [
                'greeting' => 'Kepada Yth. ' . ($notifiable->name ?? 'Warga'),
                'lines' => $lines,
                'actionText' => 'Ajukan Ulang',
                'actionUrl' => config('app.url') . '/family-members/create',
                'additionalLines' => [
                    'Data pengajuan telah dihapus sehingga Anda dapat mengajukan ulang dengan NIK yang sama.',
                    'Pastikan data yang Anda masukkan sudah benar dan lengkap.',
                ],
            ])
            ->text('emails.notification-text', [
                'greeting' => 'Kepada Yth. ' . ($notifiable->name ?? 'Warga'),
                'lines' => $textLines,
                'actionText' => 'Ajukan Ulang',
                'actionUrl' => config('app.url') . '/family-members/create',
                'additionalLines' => [
                    'Data pengajuan telah dihapus sehingga Anda dapat mengajukan ulang dengan NIK yang sama.',
                    'Pastikan data yang Anda masukkan sudah benar dan lengkap.',
                ],
            ]);
    }
}
