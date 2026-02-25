<?php

// LiveChatSession.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class LiveChatSession extends Model
{
    use HasFactory;

    protected $table = 'live_chat_sessions';
    protected $primaryKey = 'sessionID';

    protected $fillable = [
        'userID',
        'adminID',
        'chatbot_session_id',
        'status',
        'priority',
        'escalation_reason',
        'chatbot_context',
        'escalated_at',
        'agent_joined_at',
        'resolved_at',
        'waiting_time_seconds',
        'chat_duration_seconds',
        'satisfaction_rating',
        'user_feedback'
    ];

    protected $casts = [
        'chatbot_context' => 'array',
        'escalated_at' => 'datetime',
        'agent_joined_at' => 'datetime',
        'resolved_at' => 'datetime',
        'satisfaction_rating' => 'decimal:1'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'userID');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'adminID');
    }

    public function messages()
    {
        return $this->hasMany(LiveChatMessage::class, 'sessionID');
    }

    public function latestMessage()
    {
        return $this->hasOne(LiveChatMessage::class, 'sessionID')->latest();
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeWaiting($query)
    {
        return $query->where('status', 'waiting');
    }

    public function scopeForAgent($query, $adminID)
    {
        return $query->where('adminID', $adminID);
    }

    public function scopeByPriority($query, $priority = 'high')
    {
        return $query->where('priority', $priority);
    }

    // Helper methods
    public function assignAgent($adminID)
    {
        $this->update([
            'adminID' => $adminID,
            'status' => 'active',
            'agent_joined_at' => now(),
            'waiting_time_seconds' => $this->escalated_at ? 
                now()->diffInSeconds($this->escalated_at) : 0
        ]);

        // Add system message
        $this->messages()->create([
            'sender_type' => 'system',
            'message' => 'Agent has joined the chat. How can I help you today?'
        ]);
    }

    public function resolve($feedback = null, $rating = null)
    {
        $this->update([
            'status' => 'resolved',
            'resolved_at' => now(),
            'chat_duration_seconds' => $this->agent_joined_at ? 
                now()->diffInSeconds($this->agent_joined_at) : null,
            'user_feedback' => $feedback,
            'satisfaction_rating' => $rating
        ]);
    }

    public function getWaitingTimeAttribute()
    {
        if ($this->status === 'waiting' && $this->escalated_at) {
            return now()->diffInSeconds($this->escalated_at);
        }
        return $this->waiting_time_seconds;
    }

    public function getFormattedWaitingTimeAttribute()
    {
        $seconds = $this->waiting_time;
        $minutes = floor($seconds / 60);
        $remainingSeconds = $seconds % 60;
        
        if ($minutes > 0) {
            return "{$minutes}m {$remainingSeconds}s";
        }
        return "{$remainingSeconds}s";
    }
}