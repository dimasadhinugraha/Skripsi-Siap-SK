<?php

namespace App\Notifications;

use App\Models\TransferRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TransferApprovedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $transferRequest;

    /**
     * Create a new notification instance.
     */
    public function __construct(TransferRequest $transferRequest)
    {
        $this->transferRequest = $transferRequest;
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
        $familyMember = $this->transferRequest->familyMember;
        
        return (new MailMessage)
            ->subject('Pengajuan Perpindahan Anggota Keluarga Disetujui - SIAP SK Desa Ciasmara')
            ->view('emails.notification', [
                'greeting' => 'Kepada Yth. ' . $notifiable->name,
                'lines' => [
                    'Pengajuan perpindahan anggota keluarga Anda telah disetujui oleh admin.',
                    '<strong>Detail Anggota Keluarga:</strong><br>' .
                    'Nama: <strong>' . $familyMember->name . '</strong><br>' .
                    'NIK: <strong>' . $familyMember->nik . '</strong>',
                    '<strong>Alamat Tujuan:</strong><br>' . $this->transferRequest->to_address,
                    'Anggota keluarga tersebut telah dipindahkan dari daftar anggota keluarga Anda.',
                ],
                'actionText' => 'Lihat Detail',
                'actionUrl' => config('app.url') . '/transfer-requests/' . $this->transferRequest->id,
                'additionalLines' => [
                    'Terima kasih telah menggunakan layanan kami!',
                ],
            ])
            ->text('emails.notification-text', [
                'greeting' => 'Kepada Yth. ' . $notifiable->name,
                'lines' => [
                    'Pengajuan perpindahan anggota keluarga Anda telah disetujui oleh admin.',
                    'Detail Anggota Keluarga:',
                    'Nama: ' . $familyMember->name,
                    'NIK: ' . $familyMember->nik,
                    'Alamat Tujuan: ' . $this->transferRequest->to_address,
                    'Anggota keluarga tersebut telah dipindahkan dari daftar anggota keluarga Anda.',
                ],
                'actionText' => 'Lihat Detail',
                'actionUrl' => config('app.url') . '/transfer-requests/' . $this->transferRequest->id,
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
            'transfer_request_id' => $this->transferRequest->id,
            'family_member_nik' => $this->transferRequest->family_member_nik,
            'family_member_name' => $this->transferRequest->familyMember->name,
            'to_address' => $this->transferRequest->to_address,
            'status' => 'approved',
            'message' => 'Pengajuan perpindahan anggota keluarga ' . $this->transferRequest->familyMember->name . ' telah disetujui.',
            'url' => route('transfer-requests.show', $this->transferRequest->id),
        ];
    }
}
