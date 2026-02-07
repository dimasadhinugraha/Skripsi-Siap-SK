<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountActivated extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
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
            ->subject('Akun Anda Telah Diaktifkan - SIAP SK Desa Ciasmara')
            ->view('emails.notification', [
                'greeting' => 'Kepada Yth. ' . $notifiable->name,
                'lines' => [
                    'Terima kasih telah mendaftar pada Sistem Informasi Administrasi Pelayanan Surat Keterangan (SIAP SK) Desa Ciasmara.',
                    '<strong>Akun Anda telah disetujui dan diaktifkan oleh admin.</strong>',
                    'Anda sekarang dapat masuk menggunakan kredensial yang telah Anda daftarkan untuk mengakses layanan kami.',
                ],
                'actionText' => 'Masuk ke Sistem',
                'actionUrl' => config('app.url') . '/login',
                'additionalLines' => [
                    'Jika Anda mengalami kendala dalam mengakses sistem, silakan hubungi kami melalui email <strong>administrasi@siapsk-ciasmara.com</strong>.',
                ],
            ])
            ->text('emails.notification-text', [
                'greeting' => 'Kepada Yth. ' . $notifiable->name,
                'lines' => [
                    'Terima kasih telah mendaftar pada Sistem Informasi Administrasi Pelayanan Surat Keterangan (SIAP SK) Desa Ciasmara.',
                    'Akun Anda telah disetujui dan diaktifkan oleh admin.',
                    'Anda sekarang dapat masuk menggunakan kredensial yang telah Anda daftarkan untuk mengakses layanan kami.',
                ],
                'actionText' => 'Masuk ke Sistem',
                'actionUrl' => config('app.url') . '/login',
                'additionalLines' => [
                    'Jika Anda mengalami kendala dalam mengakses sistem, silakan hubungi kami melalui email administrasi@siapsk-ciasmara.com.',
                ],
            ]);
    }
}
