<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Biodata extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_email',
        'nik',
        'name',
        'kk_number',
        'gender',
        'agama',
        'birth_date',
        'address',
        'phone',
        'rt_code',
        'rw_code',
        'ktp_photo',
        'kk_photo',
        'is_verified',
        'verified_at',
        'verified_by_email',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'birth_date' => 'date',
    ];

    /**
     * Encrypted attributes for security.
     */
    protected $encrypted = ['nik', 'kk_number', 'address', 'phone'];

    /**
     * Set NIK with encryption.
     */
    public function setNikAttribute($value)
    {
        $this->attributes['nik'] = $value ? encrypt($value) : null;
    }

    /**
     * Get NIK with decryption.
     */
    public function getNikAttribute($value)
    {
        if (!$value) return null;
        
        try {
            return decrypt($value);
        } catch (\Exception $e) {
            // If decryption fails, return original value (for backward compatibility)
            return $value;
        }
    }

    /**
     * Set KK Number with encryption.
     */
    public function setKkNumberAttribute($value)
    {
        $this->attributes['kk_number'] = $value ? encrypt($value) : null;
    }

    /**
     * Get KK Number with decryption.
     */
    public function getKkNumberAttribute($value)
    {
        if (!$value) return null;
        
        try {
            return decrypt($value);
        } catch (\Exception $e) {
            // If decryption fails, return original value (for backward compatibility)
            return $value;
        }
    }

    /**
     * Set Address with encryption.
     */
    public function setAddressAttribute($value)
    {
        $this->attributes['address'] = $value ? encrypt($value) : null;
    }

    /**
     * Get Address with decryption.
     */
    public function getAddressAttribute($value)
    {
        if (!$value) return null;
        
        try {
            return decrypt($value);
        } catch (\Exception $e) {
            // If decryption fails, return original value (for backward compatibility)
            return $value;
        }
    }

    /**
     * Set Phone with encryption.
     */
    public function setPhoneAttribute($value)
    {
        $this->attributes['phone'] = $value ? encrypt($value) : null;
    }

    /**
     * Get Phone with decryption.
     */
    public function getPhoneAttribute($value)
    {
        if (!$value) return null;
        
        try {
            return decrypt($value);
        } catch (\Exception $e) {
            // If decryption fails, return original value (for backward compatibility)
            return $value;
        }
    }

    /**
     * Get the user that owns the biodata.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the RT user associated with this biodata.
     */
    public function rt()
    {
        return $this->belongsTo(RtRwOfficial::class, 'rt_id');
    }

    /**
     * Get the RW user associated with this biodata.
     */
    public function rw()
    {
        return $this->belongsTo(RtRwOfficial::class, 'rw_id');
    }

    /**
     * Get the user who verified this biodata.
     */
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
