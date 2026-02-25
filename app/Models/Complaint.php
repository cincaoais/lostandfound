<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    protected $table = 'complaints';
    protected $primaryKey = 'complaintID';

    protected $fillable = [
        'userID',
        'subject',
        'description',
        'reason',
        'dateSubmit',
        'status',
        'admin_response',
        'resolved_at',
        'resolved_by',
        'blacklist_checked',
        'blacklist_status',
        'blacklist_entry_id'
    ];

    protected $casts = [
        'dateSubmit' => 'datetime',
        'resolved_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'blacklist_checked' => 'boolean',
    ];

    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_RESOLVED = 'resolved';
    const STATUS_CLOSED = 'closed';

    // Blacklist status constants
    const BLACKLIST_CLEAN = 'clean';
    const BLACKLIST_FLAGGED = 'flagged';
    const BLACKLIST_BLOCKED = 'blocked';

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'userID', 'userID');
    }

    public function resolvedBy()
    {
        return $this->belongsTo(\App\Models\Admin::class, 'resolved_by', 'adminID');
    }

    public function blacklistEntry()
    {
        return $this->belongsTo(Blacklist::class, 'blacklist_entry_id', 'blacklistID');
    }

    // Accessor methods
    public function getStatusBadgeAttribute()
    {
        switch ($this->status) {
            case self::STATUS_PENDING:
                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Pending</span>';
            case self::STATUS_IN_PROGRESS:
                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">In Progress</span>';
            case self::STATUS_RESOLVED:
                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Resolved</span>';
            case self::STATUS_CLOSED:
                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Closed</span>';
            default:
                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Unknown</span>';
        }
    }

    public function getStatusColorAttribute()
    {
        switch ($this->status) {
            case self::STATUS_PENDING:
                return 'border-yellow-500';
            case self::STATUS_IN_PROGRESS:
                return 'border-blue-500';
            case self::STATUS_RESOLVED:
                return 'border-green-500';
            case self::STATUS_CLOSED:
                return 'border-gray-500';
            default:
                return 'border-gray-500';
        }
    }

    public function getBlacklistStatusBadgeAttribute()
    {
        switch ($this->blacklist_status) {
            case self::BLACKLIST_CLEAN:
                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Clean</span>';
            case self::BLACKLIST_FLAGGED:
                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Flagged</span>';
            case self::BLACKLIST_BLOCKED:
                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Blocked</span>';
            default:
                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Unknown</span>';
        }
    }

    // Scope methods
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', self::STATUS_IN_PROGRESS);
    }

    public function scopeResolved($query)
    {
        return $query->where('status', self::STATUS_RESOLVED);
    }

    public function scopeClosed($query)
    {
        return $query->where('status', self::STATUS_CLOSED);
    }

    public function scopeFlagged($query)
    {
        return $query->where('blacklist_status', self::BLACKLIST_FLAGGED);
    }

    public function scopeBlocked($query)
    {
        return $query->where('blacklist_status', self::BLACKLIST_BLOCKED);
    }

    public function scopeClean($query)
    {
        return $query->where('blacklist_status', self::BLACKLIST_CLEAN);
    }
}