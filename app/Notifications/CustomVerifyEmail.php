<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class CustomVerifyEmail extends VerifyEmail implements ShouldQueue
{
    use Queueable;

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject('Verifikasi Alamat Email - SIAP SK Desa Ciasmara')
            ->view('emails.verify-email', [
                'verificationUrl' => $verificationUrl,
                'userName' => $notifiable->name,
                'userEmail' => $notifiable->email,
            ])
            ->text('emails.verify-email-text', [
                'verificationUrl' => $verificationUrl,
                'userName' => $notifiable->name,
                'userEmail' => $notifiable->email,
            ]);
    }
}
