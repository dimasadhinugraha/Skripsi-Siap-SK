<?php

namespace App\Notifications;

use App\Models\LetterRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewLetterRequestNotification extends Notification
{
    use Queueable;

    protected $letterRequest;

    /**
     * Create a new notification instance.
     */
    public function __construct(LetterRequest $letterRequest)
    {
        $this->letterRequest = $letterRequest;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $letterType = $this->letterRequest->letterType ? $this->letterRequest->letterType->name : 'Surat';
        
        return (new MailMessage)
            ->subject('Pengajuan Surat Baru - SIAP SK Desa Ciasmara')
            ->view('emails.notification', [
                'greeting' => 'Kepada Yth. ' . $notifiable->name,
                'lines' => [
                    '<strong>' . $this->letterRequest->user->name . '</strong> telah mengajukan <strong>' . $letterType . '</strong>.',
                    'Nomor Pengajuan: <strong>' . $this->letterRequest->request_number . '</strong>',
                    'Silakan review dan proses pengajuan surat ini melalui dashboard Anda.',
                ],
                'actionText' => 'Lihat Detail Pengajuan',
                'actionUrl' => config('app.url') . '/approvals/' . $this->letterRequest->id,
                'additionalLines' => [
                    'Terima kasih atas perhatian dan kerjasamanya.',
                ],
            ])
            ->text('emails.notification-text', [
                'greeting' => 'Kepada Yth. ' . $notifiable->name,
                'lines' => [
                    $this->letterRequest->user->name . ' telah mengajukan ' . $letterType . '.',
                    'Nomor Pengajuan: ' . $this->letterRequest->request_number,
                    'Silakan review dan proses pengajuan surat ini melalui dashboard Anda.',
                ],
                'actionText' => 'Lihat Detail Pengajuan',
                'actionUrl' => config('app.url') . '/approvals/' . $this->letterRequest->id,
                'additionalLines' => [
                    'Terima kasih atas perhatian dan kerjasamanya.',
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
            'letter_request_id' => $this->letterRequest->id,
            'request_number' => $this->letterRequest->request_number,
            'letter_type' => $this->letterRequest->letterType->name,
            'requester_name' => $this->letterRequest->user->name,
            'message' => $this->letterRequest->user->name . ' mengajukan ' . $this->letterRequest->letterType->name,
            'url' => route('approvals.show', $this->letterRequest),
        ];
    }
}
