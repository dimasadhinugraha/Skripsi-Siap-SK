<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\ResetPasswordNotification;
use App\Notifications\CustomVerifyEmail;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Send the email verification notification.
     *
     * @return void
     */
    public function sendEmailVerificationNotification()
    {
        $this->notify(new CustomVerifyEmail);
    }

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
        'rt',
        'rw',
        'is_verified',
        'is_approved',
        'email_verified_at',
        'profile_photo',
        'last_seen',
        'has_onboarded',
    ];

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'email';

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The "type" of the primary key.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'username';
    }

    /**
     * The biodata associated with the user.
     */
    public function biodata()
    {
        return $this->hasOne(Biodata::class, 'user_email', 'email');
    }

    /**
     * Get the name of the unique identifier for the user.
     *
     * @return string
     */
    public function getAuthIdentifierName()
    {
        return 'email';
    }

    /**
     * Get the unique identifier for the user.
     *
     * @return mixed
     */
    public function getAuthIdentifier()
    {
        return $this->getAttribute('email');
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = ['name', 'nik'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_seen' => 'datetime',
        ];
    }

    /**
     * Get the user's name from biodata.
     */
    public function getNameAttribute()
    {
        return $this->biodata?->name ?? 'User';
    }

    /**
     * Get the user's NIK from biodata.
     */
    public function getNikAttribute()
    {
        // Accessor dari Biodata model sudah otomatis mendekripsi
        return $this->biodata?->nik;
    }

    // Relationships
    public function letterRequests()
    {
        return $this->hasMany(LetterRequest::class, 'user_email', 'email');
    }

    public function letterApprovals()
    {
        return $this->hasMany(LetterApproval::class, 'approved_by_email', 'email');
    }

    public function news()
    {
        return $this->hasMany(News::class, 'author_email', 'email');
    }

    /**
     * Get the biodatas that this user has verified.
     */
    public function verifiedBiodatas()
    {
        return $this->hasMany(Biodata::class, 'verified_by_email', 'email');
    }

    public function familyMembers()
    {
        return $this->hasMany(FamilyMember::class, 'user_email', 'email');
    }

    public function activeFamilyMembers()
    {
        return $this->hasMany(FamilyMember::class, 'user_email', 'email')->where('is_active', true);
    }



    public function approvedFamilyMembers()
    {
        return $this->hasMany(FamilyMember::class, 'user_email', 'email')
            ->where('is_active', true)
            ->where('approval_status', 'approved');
    }

    public function chats()
    {
        return $this->belongsToMany(Chat::class, 'chat_participants', 'user_email', 'chat_uuid', 'email', 'id');
    }

    public function chatMessages()
    {
        return $this->hasMany(ChatMessage::class, 'user_email', 'email');
    }

    public function createdChats()
    {
        return $this->hasMany(Chat::class, 'created_by_email', 'email');
    }

    public function official()
    {
        return $this->hasOne(RtRwOfficial::class, 'user_email', 'email');
    }

    // Helper methods
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isRT()
    {
        return $this->role === 'rt';
    }

    public function isRW()
    {
        return $this->role === 'rw';
    }

    public function isUser()
    {
        return $this->role === 'user';
    }

    public function canApproveLetters()
    {
        return in_array($this->role, ['rt', 'rw', 'kades', 'admin']);
    }

    public function getInitialsAttribute()
    {
        return strtoupper(substr($this->name, 0, 2));
    }

    public function getRoleLabelAttribute()
    {
        $roles = [
            'admin' => 'Administrator',
            'rt' => 'Ketua RT',
            'rw' => 'Ketua RW',
            'kades' => 'Kepala Desa',
            'user' => 'Warga'
        ];

        return $roles[$this->role] ?? 'Unknown';
    }

    public function getRtRwAttribute()
    {
        if ($this->biodata) {
            $rt = $this->biodata->rt_code ?? '';
            $rw = $this->biodata->rw_code ?? '';

            if ($rt && $rw) {
                return "$rt / $rw";
            }
            return $rt ?: ($rw ?: '-');
        }

        if ($this->rt && $this->rw) {
            return "RT {$this->rt} / RW {$this->rw}";
        } elseif ($this->rw) {
            return "RW {$this->rw}";
        }
        return '-';
    }

    /**
     * Check if user is online (last seen within 5 minutes)
     */
    public function isOnline()
    {
        if (!$this->last_seen) {
            return false;
        }

        return $this->last_seen->greaterThan(now()->subMinutes(5));
    }

    /**
     * Get human readable last active text
     */
    public function getLastActiveTextAttribute()
    {
        if (!$this->last_seen) {
            return 'Belum pernah aktif';
        }

        if ($this->isOnline()) {
            return 'Online';
        }

        return 'Terakhir aktif ' . $this->last_seen->diffForHumans();
    }
}
