<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'chat_uuid',
        'user_email',
        'message',
        'type',
        'file_path',
        'file_name',
        'is_read',
        'read_at',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) \Illuminate\Support\Str::uuid();
            }
        });

        static::created(function ($message) {
            $message->chat->update(['last_message_at' => $message->created_at]);
        });
    }

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'read_at' => 'datetime',
        ];
    }

    // Relationships
    public function chat()
    {
        return $this->belongsTo(Chat::class, 'chat_uuid', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_email', 'email');
    }

    // Helper methods
    public function isText()
    {
        return $this->type === 'text';
    }

    public function isFile()
    {
        return $this->type === 'file';
    }

    public function isImage()
    {
        return $this->type === 'image';
    }

    public function getFileUrl()
    {
        return $this->file_path ? asset('storage/' . $this->file_path) : null;
    }

    public function markAsRead()
    {
        if (!$this->is_read) {
            $this->update([
                'is_read' => true,
                'read_at' => now()
            ]);
        }
    }



    // Scopes
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeForUser($query, $userEmail)
    {
        return $query->where('user_email', $userEmail);
    }
}
