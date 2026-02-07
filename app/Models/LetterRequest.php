<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LetterRequest extends Model
{
    use HasFactory;

    protected $primaryKey = 'request_number';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'request_number',
        'user_email',
        'rt_code',
        'rw_code',
        'subject_type', // 'self' or 'family_member'
        'subject_nik',
        'letter_type_name',
        'form_data',
        'status',
        'rejection_reason',
        'submitted_at',
        'rt_processed_at',
        'rw_processed_at',
        'final_processed_at',
    ];

    protected function casts(): array
    {
        return [
            'form_data' => 'array',
            'submitted_at' => 'datetime',
            'rt_processed_at' => 'datetime',
            'rw_processed_at' => 'datetime',
            'final_processed_at' => 'datetime',
        ];
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'user_email', 'email');
    }

    public function letterType()
    {
        return $this->belongsTo(LetterType::class, 'letter_type_name', 'name');
    }

    public function approvals()
    {
        return $this->hasMany(LetterApproval::class, 'letter_request_number', 'request_number');
    }

    public function subject()
    {
        // If subject is family_member, it links via subject_nik
        return $this->belongsTo(FamilyMember::class, 'subject_nik', 'nik');
    }

    // Helper methods
    public function getStatusLabelAttribute()
    {
        $labels = [
            'pending_rt' => 'Menunggu Persetujuan RT',
            'approved_rt' => 'Disetujui RT',
            'rejected_rt' => 'Ditolak RT',
            'pending_rw' => 'Menunggu Persetujuan RW',
            'approved_rw' => 'Disetujui RW',
            'rejected_rw' => 'Ditolak RW',

            'approved_final' => 'Surat Selesai',
            'rejected_final' => 'Ditolak Final',
        ];

        return $labels[$this->status] ?? $this->status;
    }

    public function isApproved()
    {
        return $this->status === 'approved_final';
    }

    public function isRejected()
    {
        return in_array($this->status, ['rejected_rt', 'rejected_rw', 'rejected_final']);
    }

    public function isPending()
    {
        return in_array($this->status, ['pending_rt', 'pending_rw']);
    }

    public function getSubjectNameAttribute()
    {
        if ($this->subject_type === 'self') {
            return $this->user->name;
        } elseif ($this->subject_type === 'family_member' && $this->subject) {
            return $this->subject->name;
        }

        return 'Tidak diketahui';
    }

    public function getSubjectNikAttribute()
    {
        if ($this->subject_type === 'self') {
            return $this->user->nik;
        } elseif ($this->subject_type === 'family_member' && $this->subject) {
            return $this->subject->nik;
        }

        return 'Tidak diketahui';
    }

    public function getSubjectDetailsAttribute()
    {
        if ($this->subject_type === 'self') {
            return [
                'name' => $this->user->name,
                'nik' => $this->user->biodata?->nik,
                'gender' => $this->user->biodata?->gender,
                'birth_date' => $this->user->biodata?->birth_date,
                'address' => $this->user->biodata?->address,
                'phone' => $this->user->biodata?->phone,
                'relationship' => 'Pemohon'
            ];
        } elseif ($this->subject_type === 'family_member' && $this->subject) {
            return [
                'name' => $this->subject->name,
                'nik' => $this->subject->nik,
                'gender' => $this->subject->gender,
                'birth_date' => $this->subject->date_of_birth,
                'address' => $this->user->biodata?->address, // Alamat sama dengan kepala keluarga
                'phone' => $this->user->biodata?->phone, // Phone sama dengan kepala keluarga
                'relationship' => $this->subject->relationship_label
            ];
        }

        return null;
    }

    // Scopes
    public function scopeForUser($query, $userEmail)
    {
        return $query->where('user_email', $userEmail);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopePendingRT($query)
    {
        return $query->where('status', 'pending_rt');
    }

    public function scopePendingRW($query)
    {
        return $query->where('status', 'pending_rw');
    }
}
