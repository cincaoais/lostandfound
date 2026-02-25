<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Blacklist extends Model
{
    use HasFactory;

    protected $table = 'blacklist';
    protected $primaryKey = 'blacklistID';

    protected $fillable = [
        'userID',
        'email',
        'phone',
        'ip_address',
        'blacklist_type',
        'reason',
        'evidence_url',
        'evidence_file_path', // Add this line
        'created_by',
        'status',
        'expiry_date',
        'appeal_date',
        'appeal_reason',
        'admin_notes'
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'appeal_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Status constants
    const STATUS_ACTIVE = 'active';
    const STATUS_INACTIVE = 'inactive';
    const STATUS_APPEALED = 'appealed';

    // Type constants
    const TYPE_COMPLAINT_ABUSE = 'complaint_abuse';
    const TYPE_FALSE_CLAIMS = 'false_claims';
    const TYPE_HARASSMENT = 'harassment';
    const TYPE_FRAUD = 'fraud';
    const TYPE_SYSTEM_ABUSE = 'system_abuse';

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'userID', 'userID');
    }

    public function createdBy()
    {
        return $this->belongsTo(\App\Models\Admin::class, 'created_by', 'adminID');
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class, 'blacklist_entry_id', 'blacklistID');
    }

    // FIXED: Scopes to properly handle blacklist restrictions
    
    /**
     * Scope for entries that are currently enforcing restrictions
     * This includes both 'active' and 'appealed' status
     */
    public function scopeActive($query)
    {
        return $query->where(function($q) {
            $q->where('status', self::STATUS_ACTIVE)
              ->orWhere('status', self::STATUS_APPEALED); // IMPORTANT: Appeals should still be restricted
        })->where(function($q) {
            $q->whereNull('expiry_date')
              ->orWhere('expiry_date', '>', Carbon::now());
        });
    }

    /**
     * Scope for entries that are strictly active (not appealed)
     */
    public function scopeStrictlyActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE)
                    ->where(function($q) {
                        $q->whereNull('expiry_date')
                          ->orWhere('expiry_date', '>', Carbon::now());
                    });
    }

    /**
     * Scope for expired entries that should be cleaned up
     */
    public function scopeExpired($query)
    {
        return $query->whereIn('status', [self::STATUS_ACTIVE, self::STATUS_APPEALED])
                    ->whereNotNull('expiry_date')
                    ->where('expiry_date', '<=', Carbon::now());
    }

    /**
     * Scope for entries with pending appeals
     */
    public function scopePendingAppeals($query)
    {
        return $query->where('status', self::STATUS_APPEALED);
    }

    // Accessor methods
    public function getStatusBadgeAttribute()
    {
        switch ($this->status) {
            case self::STATUS_ACTIVE:
                $color = $this->isExpired() ? 'red' : 'red'; // Active is always red
                $text = $this->isExpired() ? 'Expired' : 'Active';
                break;
            case self::STATUS_INACTIVE:
                $color = 'gray';
                $text = 'Inactive';
                break;
            case self::STATUS_APPEALED:
                $color = 'yellow'; // Yellow for under review
                $text = 'Under Appeal (Still Restricted)';
                break;
            default:
                $color = 'gray';
                $text = 'Unknown';
        }

        return "<span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{$color}-100 text-{$color}-800\">{$text}</span>";
    }

    public function getTypeBadgeAttribute()
    {
        $colors = [
            self::TYPE_COMPLAINT_ABUSE => 'red',
            self::TYPE_FALSE_CLAIMS => 'orange',
            self::TYPE_HARASSMENT => 'purple',
            self::TYPE_FRAUD => 'red',
            self::TYPE_SYSTEM_ABUSE => 'indigo'
        ];

        $labels = [
            self::TYPE_COMPLAINT_ABUSE => 'Complaint Abuse',
            self::TYPE_FALSE_CLAIMS => 'False Claims',
            self::TYPE_HARASSMENT => 'Harassment',
            self::TYPE_FRAUD => 'Fraud',
            self::TYPE_SYSTEM_ABUSE => 'System Abuse'
        ];

        $color = $colors[$this->blacklist_type] ?? 'gray';
        $label = $labels[$this->blacklist_type] ?? 'Unknown';

        return "<span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{$color}-100 text-{$color}-800\">{$label}</span>";
    }

    // Helper methods
    public function isExpired()
    {
        return $this->expiry_date && Carbon::now()->gt($this->expiry_date);
    }

    /**
     * Check if blacklist is currently enforcing restrictions
     * This includes both active and appealed entries
     */
    public function isEnforcing()
    {
        return in_array($this->status, [self::STATUS_ACTIVE, self::STATUS_APPEALED]) && !$this->isExpired();
    }

    /**
     * Check if blacklist is strictly active (not appealed)
     */
    public function isStrictlyActive()
    {
        return $this->status === self::STATUS_ACTIVE && !$this->isExpired();
    }

    // FIXED: Remove decimals from days calculation
    public function getDaysUntilExpiry()
    {
        if (!$this->expiry_date) {
            return null; // Permanent blacklist
        }

        $days = Carbon::now()->diffInDays($this->expiry_date, false);
        return (int) $days; // Convert to integer to remove decimals
    }

    /**
     * Check if user can submit an appeal
     */
    public function canSubmitAppeal()
    {
        return $this->status === self::STATUS_ACTIVE && !$this->isExpired();
    }

    /**
     * Check if appeal is pending admin review
     */
    public function hasePendingAppeal()
    {
        return $this->status === self::STATUS_APPEALED;
    }

    // FIXED: Add method to get evidence image URL
    public function getEvidenceImageUrlAttribute()
    {
        if ($this->evidence_file_path) {
            return route('admin.blacklist.evidence', basename($this->evidence_file_path));
        }
        return null;
    }

    // FIXED: Check if evidence is an image
    public function hasEvidenceImage()
    {
        if (!$this->evidence_file_path) {
            return false;
        }

        $extension = strtolower(pathinfo($this->evidence_file_path, PATHINFO_EXTENSION));
        return in_array($extension, ['jpg', 'jpeg', 'png', 'gif']);
    }
}