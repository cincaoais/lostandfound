<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class RewardClaims extends Model 
{
    use HasFactory;

    protected $table = 'reward_claims';
    protected $primaryKey = 'claimId';

    protected $fillable = [
        'userID',
        'rewardItemID',
        'claimDate',
        'status',
        'admin_notes',
        'approved_by',
        'processed_at',
        'verification_code',
        'verification_expires_at',
        'verified_at',
        'verification_attempts',        // NEW: Add this
        'verification_locked_until'     // NEW: Add this
    ];

    protected $casts = [
        'claimDate' => 'datetime',
        'processed_at' => 'datetime',
        'verification_expires_at' => 'datetime',
        'verified_at' => 'datetime',
        'verification_locked_until' => 'datetime',  // NEW: Add this
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Status constants
    const STATUS_PENDING_VERIFICATION = 'pending_verification';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_EXPIRED = 'expired';
    
    // Legacy status for backward compatibility
    const STATUS_PENDING = 'pending'; // Keep for old claims

    // NEW: Verification attempt limits
    const MAX_VERIFICATION_ATTEMPTS = 5;
    const LOCKOUT_DURATION_MINUTES = 30;

    // Relationships
    public function user() 
    {
        return $this->belongsTo(User::class, 'userID', 'userID');
    }

    public function rewardItem() 
    {
        return $this->belongsTo(RewardItem::class, 'rewardItemID', 'rewarditemID');
    }

    public function approvedBy()
    {
        return $this->belongsTo(Admin::class, 'approved_by', 'adminID');
    }

    // NEW: Check if verification is currently locked
    public function getIsVerificationLockedAttribute()
    {
        if (!$this->verification_locked_until) {
            return false;
        }
        
        return Carbon::now()->lt($this->verification_locked_until);
    }

    // NEW: Get remaining lockout time in minutes
    public function getLockoutTimeRemainingAttribute()
{
    if (!$this->is_verification_locked) {
        return 0;
    }
    
    $remaining = Carbon::now()->diffInMinutes($this->verification_locked_until, false);
    return max(0, $remaining);
}

    // NEW: Get remaining attempts
    public function getAttemptsRemainingAttribute()
    {
        return max(0, self::MAX_VERIFICATION_ATTEMPTS - $this->verification_attempts);
    }

    // UPDATED: Check if verification code is still valid (not expired and not locked)
    public function getIsVerificationValidAttribute()
{
    if ($this->status !== self::STATUS_PENDING_VERIFICATION) {
        return false;
    }
    
    if (!$this->verification_expires_at) {
        return false;
    }
    
    // Check if expired first
    if (Carbon::now()->gt($this->verification_expires_at)) {
        return false;
    }
    
    // Then check if locked (this is different from expired)
    if ($this->is_verification_locked) {
        return false; // Locked but not expired
    }
    
    return true;
}

    public function getVerificationTimeRemainingAttribute()
{
    if (!$this->is_verification_valid) {
        return 0;
    }
    
    // Calculate remaining hours and round to 1 decimal place
    $remainingHours = now()->diffInHours($this->verification_expires_at, false);
    
    // If less than 1 hour, show in minutes
    if ($remainingHours < 1) {
        $remainingMinutes = now()->diffInMinutes($this->verification_expires_at, false);
        return max(0, $remainingMinutes) . ' minutes';
    }
    
    // Round to 1 decimal place for hours
    return round(max(0, $remainingHours), 1) . ' hours';
}

public function getVerificationStatusAttribute()
{
    if ($this->status !== self::STATUS_PENDING_VERIFICATION) {
        return null;
    }
    
    // Check if expired first
    if (Carbon::now()->gt($this->verification_expires_at)) {
        return 'expired';
    }
    
    // Check if locked
    if ($this->is_verification_locked) {
        return 'locked';
    }
    
    // Valid and ready for verification
    return 'valid';
}

// Also add this method for better time formatting:
public function getFormattedTimeRemainingAttribute()
{
    if ($this->status !== self::STATUS_PENDING_VERIFICATION || !$this->verification_expires_at) {
        return 'N/A';
    }
    
    $expiresAt = Carbon::parse($this->verification_expires_at);
    $now = Carbon::now();
    
    if ($now->gte($expiresAt)) {
        return 'Expired';
    }
    
    $diffInHours = $now->diffInHours($expiresAt, false);
    $diffInMinutes = $now->diffInMinutes($expiresAt, false);
    
    if ($diffInHours >= 24) {
        $days = floor($diffInHours / 24);
        $hours = $diffInHours % 24;
        return $days . 'd ' . $hours . 'h';
    } elseif ($diffInHours >= 1) {
        $hours = floor($diffInHours);
        $minutes = $diffInMinutes % 60;
        return $hours . 'h ' . $minutes . 'm';
    } else {
        return $diffInMinutes . ' minutes';
    }
}

public function getDetailedStatusAttribute()
{
    switch ($this->verificationStatus) {
        case 'valid':
            return "Ready for verification (expires in {$this->formattedTimeRemaining})";
        case 'locked':
            if ($this->lockoutTimeRemaining > 0) {
                return "Locked for {$this->lockoutTimeRemaining} more minutes";
            } else {
                return "Lock expired, ready to try again";
            }
        case 'expired':
            return "Verification code expired";
        default:
            return ucfirst(str_replace('_', ' ', $this->status));
    }
}

    // UPDATED: Status badge with lock indicator
    public function getStatusBadgeAttribute()
    {
        switch ($this->status) {
            case self::STATUS_PENDING_VERIFICATION:
                if ($this->is_verification_locked) {
                    return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">🔒 Verification Locked</span>';
                }
                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Pending Verification</span>';
            case self::STATUS_PENDING:
                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Pending</span>';
            case self::STATUS_APPROVED:
                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Approved</span>';
            case self::STATUS_REJECTED:
                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Rejected</span>';
            case self::STATUS_EXPIRED:
                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Expired</span>';
            default:
                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Unknown</span>';
        }
    }

    // UPDATED: Status color with lock indicator
    public function getStatusColorAttribute()
    {
        switch ($this->status) {
            case self::STATUS_PENDING_VERIFICATION:
                return $this->is_verification_locked ? 'border-red-500' : 'border-blue-500';
            case self::STATUS_PENDING:
                return 'border-yellow-500';
            case self::STATUS_APPROVED:
                return 'border-green-500';
            case self::STATUS_REJECTED:
                return 'border-red-500';
            case self::STATUS_EXPIRED:
                return 'border-gray-500';
            default:
                return 'border-gray-500';
        }
    }

    public function getStatusTextAttribute()
    {
        switch ($this->status) {
            case self::STATUS_PENDING_VERIFICATION:
                if ($this->is_verification_locked) {
                    return 'Verification Locked';
                }
                return 'Pending Verification';
            case self::STATUS_PENDING:
                return 'Pending Admin Review';
            case self::STATUS_APPROVED:
                return 'Approved - Ready for Collection';
            case self::STATUS_REJECTED:
                return 'Rejected';
            case self::STATUS_EXPIRED:
                return 'Verification Expired';
            default:
                return 'Unknown Status';
        }
    }

    // Scope methods
    public function scopePendingVerification($query)
    {
        return $query->where('status', self::STATUS_PENDING_VERIFICATION);
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopeRejected($query)
    {
        return $query->where('status', self::STATUS_REJECTED);
    }

    public function scopeExpired($query)
    {
        return $query->where('status', self::STATUS_EXPIRED);
    }

    // Scope for claims that need verification
    public function scopeNeedsVerification($query)
    {
        return $query->where('status', self::STATUS_PENDING_VERIFICATION)
                    ->where('verification_expires_at', '>', now());
    }

    // Scope for expired verifications
    public function scopeExpiredVerifications($query)
    {
        return $query->where('status', self::STATUS_PENDING_VERIFICATION)
                    ->where('verification_expires_at', '<=', now());
    }

    // NEW: Scope for locked verifications
    public function scopeVerificationLocked($query)
    {
        return $query->where('status', self::STATUS_PENDING_VERIFICATION)
                    ->where('verification_locked_until', '>', Carbon::now());
    }
}