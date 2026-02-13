<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransferRequest extends Model
{
    use HasFactory;

    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'family_member_nik',
        'requested_by_email',
        'to_address',
        'to_kk_number',
        'reason',
        'supporting_document',
        'status',
        'approved_by_email',
        'approved_at',
        'rejection_reason',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    /**
     * Set to_address with encryption.
     */
    public function setToAddressAttribute($value)
    {
        $this->attributes['to_address'] = $value ? encrypt($value) : null;
    }

    /**
     * Get to_address with decryption.
     */
    public function getToAddressAttribute($value)
    {
        if (!$value)
            return null;

        try {
            return decrypt($value);
        } catch (\Exception $e) {
            // If decryption fails, return original value (for backward compatibility)
            return $value;
        }
    }

    /**
     * Set to_kk_number with encryption.
     */
    public function setToKkNumberAttribute($value)
    {
        $this->attributes['to_kk_number'] = $value ? encrypt($value) : null;
    }

    /**
     * Get to_kk_number with decryption.
     */
    public function getToKkNumberAttribute($value)
    {
        if (!$value)
            return null;

        try {
            return decrypt($value);
        } catch (\Exception $e) {
            // If decryption fails, return original value (for backward compatibility)
            return $value;
        }
    }

    // Relationships
    public function familyMember()
    {
        return $this->belongsTo(FamilyMember::class, 'family_member_nik', 'nik');
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by_email', 'email');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by_email', 'email');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopeRejected($query)
    {
        return $query->where('status', self::STATUS_REJECTED);
    }

    // Helper methods
    public function isPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved()
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isRejected()
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            self::STATUS_PENDING => 'Menunggu Persetujuan',
            self::STATUS_APPROVED => 'Disetujui',
            self::STATUS_REJECTED => 'Ditolak',
        ];

        return $labels[$this->status] ?? $this->status;
    }

    public function getStatusBadgeColorAttribute()
    {
        $colors = [
            self::STATUS_PENDING => 'bg-warning text-dark',
            self::STATUS_APPROVED => 'bg-success text-white',
            self::STATUS_REJECTED => 'bg-danger text-white',
        ];

        return $colors[$this->status] ?? 'bg-secondary text-white';
    }
}
