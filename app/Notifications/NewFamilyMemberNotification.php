<?php

namespace App\Notifications;

use App\Models\FamilyMember;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewFamilyMemberNotification extends Notification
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
        $requesterName = $this->familyMember->user ? $this->familyMember->user->name : 'Warga';
        
        return [
            'family_member_nik' => $this->familyMember->nik,
            'name' => $this->familyMember->name,
            'requester_name' => $requesterName,
            'message' => 'Pengajuan anggota keluarga baru: ' . $this->familyMember->name . ' oleh ' . $requesterName,
            'url' => route('admin.family-member-approvals.show', $this->familyMember->nik),
        ];
    }
}
