<?php

namespace App\Notifications;

use App\Models\FamilyMember;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class FamilyMemberApprovedNotification extends Notification
{
    use Queueable;

    public function __construct(public FamilyMember $familyMember)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'family_member_nik' => $this->familyMember->nik,
            'name' => $this->familyMember->name,
            'nik' => $this->familyMember->nik,
            'status' => 'approved',
            'message' => 'Anggota keluarga ' . $this->familyMember->name . ' telah disetujui.',
            'url' => route('family-members.show', $this->familyMember->nik),
        ];
    }
}
