<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class AgentAvailability extends Model
{
    use HasFactory;

    protected $table = 'agent_availability';

    protected $fillable = [
        'adminID',
        'status',
        'current_chats',
        'max_concurrent_chats',
        'last_activity',
        'skills'
    ];

    protected $casts = [
        'skills' => 'array',
        'last_activity' => 'datetime'
    ];

    // Relationships
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'adminID');
    }

    // Scopes
    public function scopeOnline($query)
    {
        return $query->where('status', 'online');
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'online')
                    ->whereColumn('current_chats', '<', 'max_concurrent_chats');
    }

    // Helper methods
    public function isAvailable()
    {
        return $this->status === 'online' && 
               $this->current_chats < $this->max_concurrent_chats;
    }


    public static function getNextAvailableAgent($skills = [])
    {
        $query = static::available()->with('admin');

        // If specific skills are required, filter by skills
        if (!empty($skills)) {
            $query->where(function($q) use ($skills) {
                foreach ($skills as $skill) {
                    $q->orWhereJsonContains('skills', $skill);
                }
            });
        }

        // Order by current workload (least busy first)
        return $query->orderBy('current_chats')
                    ->orderBy('last_activity')
                    ->first();
    }
    
    public function incrementCurrentChats()
{
    // FIXED: Count actual active sessions instead of just incrementing
    $actualActiveSessions = LiveChatSession::where('adminID', $this->adminID)
        ->where('status', 'active')
        ->count();
    
    $this->update([
        'current_chats' => $actualActiveSessions,
        'last_activity' => now()
    ]);
}

public function decrementCurrentChats()
{
    // FIXED: Count actual active sessions instead of just decrementing
    $actualActiveSessions = LiveChatSession::where('adminID', $this->adminID)
        ->where('status', 'active')
        ->count();
    
    $this->update([
        'current_chats' => max(0, $actualActiveSessions), // Ensure never negative
        'last_activity' => now()
    ]);
}

// Add this new method to sync the count
public function syncCurrentChats()
{
    $actualActiveSessions = LiveChatSession::where('adminID', $this->adminID)
        ->where('status', 'active')
        ->count();
    
    $this->update([
        'current_chats' => $actualActiveSessions,
        'last_activity' => now()
    ]);
    
    return $actualActiveSessions;
}
}
