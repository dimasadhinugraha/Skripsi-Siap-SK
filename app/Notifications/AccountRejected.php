<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountRejected extends Notification implements ShouldQueue
{
    use Queueable;

    public $reason;

    /**
     * Create a new notification instance.
     */
    public function __construct($reason = null)
    {
        $this->reason = $reason ?? 'Data pendaftaran tidak sesuai atau tidak lengkap.';
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Pendaftaran Akun Ditolak - SIAP SK Desa Ciasmara')
            ->view('emails.notification', [
                'greeting' => 'Kepada Yth. ' . $notifiable->name,
                'lines' => [
                    'Terima kasih atas minat Anda untuk mendaftar pada Sistem Informasi Administrasi Pelayanan Surat Keterangan (SIAP SK) Desa Ciasmara.',
                    'Mohon maaf, pendaftaran akun Anda tidak dapat diproses saat ini.',
                    '<strong>Alasan Penolakan:</strong><br>' . $this->reason,
                    'Jika Anda merasa ini adalah kesalahan atau ingin mengajukan pendaftaran ulang dengan data yang benar, silakan mendaftar kembali dengan data yang valid.',
                ],
                'actionText' => 'Daftar Ulang',
                'actionUrl' => config('app.url') . '/register',
                'additionalLines' => [
                    'Jika Anda memiliki pertanyaan atau memerlukan bantuan, silakan hubungi kami melalui email <strong>administrasi@siapsk-ciasmara.com</strong>.',
                ],
            ])
            ->text('emails.notification-text', [
                'greeting' => 'Kepada Yth. ' . $notifiable->name,
                'lines' => [
                    'Terima kasih atas minat Anda untuk mendaftar pada Sistem Informasi Administrasi Pelayanan Surat Keterangan (SIAP SK) Desa Ciasmara.',
                    'Mohon maaf, pendaftaran akun Anda tidak dapat diproses saat ini.',
                    'Alasan Penolakan: ' . $this->reason,
                    'Jika Anda merasa ini adalah kesalahan atau ingin mengajukan pendaftaran ulang dengan data yang benar, silakan mendaftar kembali dengan data yang valid.',
                ],
                'actionText' => 'Daftar Ulang',
                'actionUrl' => config('app.url') . '/register',
                'additionalLines' => [
                    'Jika Anda memiliki pertanyaan atau memerlukan bantuan, silakan hubungi kami melalui email administrasi@siapsk-ciasmara.com.',
                ],
            ]);
    }
}
