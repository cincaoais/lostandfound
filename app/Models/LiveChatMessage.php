<?php

// LiveChatSession.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;



class LiveChatMessage extends Model
{
    use HasFactory;

    protected $table = 'live_chat_messages';
    protected $primaryKey = 'messageID';

    protected $fillable = [
        'sessionID',
        'sender_type',
        'sender_id',
        'message',
        'metadata',
        'is_read',
        'read_at'
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_read' => 'boolean',
        'read_at' => 'datetime'
    ];

    // Relationships
    public function session()
    {
        return $this->belongsTo(LiveChatSession::class, 'sessionID');
    }

    public function sender()
    {
        if ($this->sender_type === 'user') {
            return $this->belongsTo(User::class, 'sender_id', 'userID');
        } elseif ($this->sender_type === 'admin') {
            return $this->belongsTo(Admin::class, 'sender_id', 'adminID');
        }
        return null;
    }

    // Scopes
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeFromUser($query)
    {
        return $query->where('sender_type', 'user');
    }

    public function scopeFromAdmin($query)
    {
        return $query->where('sender_type', 'admin');
    }

    // Helper methods
    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => now()
        ]);
    }

    public function getSenderNameAttribute()
    {
        switch ($this->sender_type) {
            case 'user':
                return $this->sender->username ?? 'User';
            case 'admin':
                return $this->sender->adminName ?? 'Agent';
            case 'system':
                return 'System';
            default:
                return 'Unknown';
        }
    }
}