<?php

namespace App\Notifications;

use App\Models\LetterRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LetterApprovedNotification extends Notification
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
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $letterType = $this->letterRequest->letterType ? $this->letterRequest->letterType->name : '-';
        $approvedDate = $this->letterRequest->rw_processed_at ? $this->letterRequest->rw_processed_at->format('d F Y H:i') : date('d F Y H:i');
        
        return (new MailMessage)
            ->subject('Surat Anda Telah Disetujui - SIAP SK Desa Ciasmara')
            ->view('emails.notification', [
                'greeting' => 'Kepada Yth. ' . $notifiable->name,
                'lines' => [
                    'Surat Anda telah disetujui dan siap digunakan!',
                    '<strong>Detail Surat:</strong>',
                    'Nomor Surat: <strong>' . $this->letterRequest->request_number . '</strong><br>' .
                    'Jenis Surat: <strong>' . $letterType . '</strong><br>' .
                    'Tanggal Disetujui: <strong>' . $approvedDate . '</strong>',
                    'Anda dapat mengunduh surat dalam format PDF melalui dashboard Anda.',
                ],
                'actionText' => 'Lihat & Download Surat',
                'actionUrl' => config('app.url') . '/letter-requests/' . $this->letterRequest->id,
                'additionalLines' => [
                    'Terima kasih telah menggunakan layanan kami!',
                ],
            ])
            ->text('emails.notification-text', [
                'greeting' => 'Kepada Yth. ' . $notifiable->name,
                'lines' => [
                    'Surat Anda telah disetujui dan siap digunakan!',
                    'Detail Surat:',
                    'Nomor Surat: ' . $this->letterRequest->request_number,
                    'Jenis Surat: ' . $letterType,
                    'Tanggal Disetujui: ' . $approvedDate,
                    'Anda dapat mengunduh surat dalam format PDF melalui dashboard Anda.',
                ],
                'actionText' => 'Lihat & Download Surat',
                'actionUrl' => config('app.url') . '/letter-requests/' . $this->letterRequest->id,
                'additionalLines' => [
                    'Terima kasih telah menggunakan layanan kami!',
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
            'letter_type' => $this->letterRequest->letterType ? $this->letterRequest->letterType->name : '-',
            'status' => 'approved',
            'message' => 'Surat Anda dengan nomor ' . $this->letterRequest->request_number . ' telah disetujui dan siap digunakan.',
            'url' => route('letter-requests.show', $this->letterRequest->id),
        ];
    }
}
