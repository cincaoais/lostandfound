<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Chatbot extends Model
{
    use HasFactory;

    protected $table = 'chatbots';
    protected $primaryKey = 'chatID';

    // Disable Laravel's automatic timestamps since we're using our own
    public $timestamps = false;

    protected $fillable = [
        'userID',
        'message',
        'timestamp',
        'sessionId',
        'is_user_message',
        'ai_response',
        'context_data'
    ];

    protected $casts = [
        'timestamp' => 'datetime', // Ensure this is cast to datetime
        'is_user_message' => 'boolean',
        'context_data' => 'array'
    ];

    // Mutator to ensure timestamp is always current when creating new records
    public function setTimestampAttribute($value)
    {
        // If no value provided, use current time
        if (is_null($value)) {
            $this->attributes['timestamp'] = now();
        } else {
            $this->attributes['timestamp'] = Carbon::parse($value);
        }
    }

    // Accessor to ensure proper timestamp formatting
    public function getTimestampAttribute($value)
    {
        return Carbon::parse($value);
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'userID');
    }

    // Scopes
    public function scopeForSession($query, $sessionId)
    {
        return $query->where('sessionId', $sessionId);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('userID', $userId);
    }

    public function scopeRecent($query, $limit = 10)
    {
        return $query->orderBy('timestamp', 'desc')->limit($limit);
    }

    public function scopeUserMessages($query)
    {
        return $query->where('is_user_message', true);
    }

    public function scopeAiMessages($query)
    {
        return $query->where('is_user_message', false);
    }

    // Accessor for AI provider information
    public function getAiProviderAttribute()
    {
        return 'gemini';
    }

    // Method to get conversation context
    public function getConversationContext($limit = 5)
    {
        return static::where('sessionId', $this->sessionId)
            ->where('userID', $this->userID)
            ->orderBy('timestamp', 'desc')
            ->limit($limit)
            ->get()
            ->reverse()
            ->values();
    }
}