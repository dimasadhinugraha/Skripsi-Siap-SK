<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * The password reset token.
     *
     * @var string
     */
    public $token;

    /**
     * Create a new notification instance.
     */
    public function __construct($token)
    {
        $this->token = $token;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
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
        $url = config('app.url') . '/password/reset/' . $this->token . '?email=' . urlencode($notifiable->getEmailForPasswordReset());

        return (new MailMessage)
            ->subject('Reset Password - SIAP SK Desa Ciasmara')
            ->view('emails.notification', [
                'greeting' => 'Kepada Yth. ' . $notifiable->name,
                'lines' => [
                    'Anda menerima email ini karena kami menerima permintaan reset password untuk akun Anda.',
                    'Silakan klik tombol di bawah ini untuk melakukan reset password:',
                ],
                'actionText' => 'Reset Password',
                'actionUrl' => $url,
                'additionalLines' => [
                    '<strong>⚠️ Link reset password ini akan kedaluwarsa dalam 60 menit.</strong>',
                    'Jika Anda tidak melakukan permintaan reset password, mohon abaikan email ini. Password Anda tidak akan berubah.',
                    'Untuk keamanan akun Anda, jangan bagikan link ini kepada siapa pun.',
                ],
            ])
            ->text('emails.notification-text', [
                'greeting' => 'Kepada Yth. ' . $notifiable->name,
                'lines' => [
                    'Anda menerima email ini karena kami menerima permintaan reset password untuk akun Anda.',
                    'Silakan klik link di bawah ini untuk melakukan reset password:',
                ],
                'actionText' => 'Reset Password',
                'actionUrl' => $url,
                'additionalLines' => [
                    'Link reset password ini akan kedaluwarsa dalam 60 menit.',
                    'Jika Anda tidak melakukan permintaan reset password, mohon abaikan email ini. Password Anda tidak akan berubah.',
                    'Untuk keamanan akun Anda, jangan bagikan link ini kepada siapa pun.',
                ],
            ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
