<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Chat extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'title',
        'type',
        'created_by_email',
        'participants',
        'is_active',
        'last_message_at',
    ];

    protected function casts(): array
    {
        return [
            'participants' => 'array',
            'last_message_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by_email', 'email');
    }

    public function messages()
    {
        return $this->hasMany(ChatMessage::class, 'chat_uuid', 'id')->orderBy('created_at', 'asc');
    }

    public function latestMessage()
    {
        return $this->hasOne(ChatMessage::class, 'chat_uuid', 'id')->latestOfMany();
    }

    public function unreadMessages()
    {
        return $this->hasMany(ChatMessage::class, 'chat_uuid', 'id')->where('is_read', false);
    }

    // Helper methods
    public function isParticipant($userId)
    {
        return in_array($userId, $this->participants ?? []);
    }

    public function addParticipant($userId)
    {
        $participants = $this->participants ?? [];
        if (!in_array($userId, $participants)) {
            $participants[] = $userId;
            $this->update(['participants' => $participants]);
        }
    }

    public function removeParticipant($userId)
    {
        $participants = $this->participants ?? [];
        $participants = array_filter($participants, fn($id) => $id != $userId);
        $this->update(['participants' => array_values($participants)]);
    }

    public function getParticipantUsers()
    {
        return User::whereIn('email', $this->participants ?? [])->get();
    }

    public function getUnreadCount($userEmail)
    {
        return $this->messages()
            ->where('user_email', '!=', $userEmail)
            ->where('is_read', false)
            ->count();
    }

    public function markAsRead($userEmail)
    {
        $this->messages()
            ->where('user_email', '!=', $userEmail)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);
    }

    // Scopes
    public function scopeForUser($query, $userEmail)
    {
        return $query->whereJsonContains('participants', $userEmail);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    // Static methods
    public static function createPrivateChat($user1Email, $user2Email, $title = null)
    {
        // Check if private chat already exists
        $existingChat = self::where('type', 'private')
            ->whereJsonContains('participants', $user1Email)
            ->whereJsonContains('participants', $user2Email)
            ->first();

        if ($existingChat) {
            return $existingChat;
        }

        $user2 = User::where('email', $user2Email)->with('biodata')->first();
        $targetName = $user2 ? $user2->name : 'User';

        return self::create([
            'title' => $title ?: "Chat dengan {$targetName}",
            'type' => 'private',
            'created_by_email' => $user1Email,
            'participants' => [$user1Email, $user2Email],
            'is_active' => true,
        ]);
    }

    // Helper method to get chat title for current user
    public function getTitleForUser($userEmail)
    {
        if ($this->type === 'private') {
            // For private chat, show the other participant's name
            $otherParticipantEmail = collect($this->participants)->first(fn($email) => $email != $userEmail);
            if ($otherParticipantEmail) {
                $otherUser = User::find($otherParticipantEmail);
                return $otherUser ? $otherUser->name : $this->title;
            }
        }

        return $this->title;
    }

    public static function createGroupChat($creatorEmail, $participantEmails, $title)
    {
        $participants = array_unique(array_merge([$creatorEmail], $participantEmails));

        return self::create([
            'title' => $title,
            'type' => 'group',
            'created_by_email' => $creatorEmail,
            'participants' => $participants,
        ]);
    }

    public static function createAnnouncementChat($creatorEmail, $title)
    {
        // For announcements, initially only creator is participant
        // Others will be added when they join
        return self::create([
            'title' => $title,
            'type' => 'announcement',
            'created_by_email' => $creatorEmail,
            'participants' => [$creatorEmail],
        ]);
    }
}
