<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class UserOtp extends Model
{
    use HasFactory;

    protected $table = 'user_otps';

    protected $fillable = [
        'user_id',
        'otp_code',
        'purpose',
        'expires_at',
        'is_used',
        'attempt_count',    // NEW
        'locked_until',     // NEW
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'locked_until' => 'datetime',  // NEW
        'is_used' => 'boolean',
    ];

    // Constants
    const MAX_ATTEMPTS = 3;
    const LOCKOUT_DURATION = 30; // minutes

    /**
     * Relationship with User model
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'userID');
    }

    /**
     * Check if OTP is valid - YOUR ORIGINAL
     */
    public function isValid()
    {
        return !$this->is_used && $this->expires_at->isFuture();
    }

    /**
     * Check if OTP is locked - NEW
     */
    public function isLocked()
    {
        return $this->locked_until && $this->locked_until->isFuture();
    }

    /**
     * Mark OTP as used - YOUR ORIGINAL
     */
    public function markAsUsed()
    {
        $this->update(['is_used' => true]);
    }

    /**
     * Generate a random OTP code - YOUR ORIGINAL
     */
    public static function generateOtpCode()
    {
        return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    /**
     * Create OTP for user - YOUR ORIGINAL + NEW FIELDS
     */
    public static function createForUser($userId, $purpose = 'login', $expiryMinutes = 10)
    {
        // Delete any existing unused OTPs for this user and purpose - UNCHANGED
        self::where('user_id', $userId)
            ->where('purpose', $purpose)
            ->where('is_used', false)
            ->delete();

        // ONLY ADD the new fields with default values
        return self::create([
            'user_id' => $userId,
            'otp_code' => self::generateOtpCode(),
            'purpose' => $purpose,
            'expires_at' => Carbon::now()->addMinutes($expiryMinutes),
            'attempt_count' => 0,        // NEW - Default 0
            'locked_until' => null,      // NEW - Default null
        ]);
    }

    /**
     * Verify OTP - EXACTLY YOUR ORIGINAL + increment attempt_count ON THE SAME RECORD
     */
    public static function verify($userId, $otpCode, $purpose = 'login')
    {
        // EXACTLY your original logic - find OTP with exact code match
        $otp = self::where('user_id', $userId)
                   ->where('otp_code', $otpCode)
                   ->where('purpose', $purpose)
                   ->where('is_used', false)
                   ->first();

        // If found and valid - SUCCESS (exactly your original)
        if ($otp && $otp->isValid()) {
            $otp->markAsUsed();
            return true;
        }

        // NEW: If OTP was found but invalid/expired, increment attempt on that same OTP
        if ($otp) {
            $otp->increment('attempt_count');
        }

        // Return false exactly like your original
        return false;
    }

    /**
     * Check if user can request new OTP - MISSING METHOD ADDED
     */
    public static function canRequestNewOtp($userId, $purpose = 'login')
    {
        // Check if user is currently locked out
        $lockoutStatus = self::getLockoutStatus($userId, $purpose);
        return !$lockoutStatus['locked'];
    }

    /**
     * Check if user is currently locked out - NEW
     */
    private static function isUserLockedOut($userId, $purpose)
    {
        return self::where('user_id', $userId)
                  ->where('purpose', $purpose)
                  ->where('locked_until', '>', now())
                  ->exists();
    }

    /**
     * Record failed attempt on ANY active OTP - NEW
     */
    private static function recordFailedAttempt($userId, $purpose)
    {
        // Find any active OTP for this user (separate from the verification logic above)
        $activeOtp = self::where('user_id', $userId)
                        ->where('purpose', $purpose)
                        ->where('is_used', false)
                        ->where('expires_at', '>', now())
                        ->whereNull('locked_until')
                        ->orderBy('created_at', 'desc')
                        ->first();

        if (!$activeOtp) {
            // No active OTP to track attempts on
            return;
        }

        $newAttemptCount = $activeOtp->attempt_count + 1;

        if ($newAttemptCount >= self::MAX_ATTEMPTS) {
            // Lock this OTP
            $activeOtp->update([
                'attempt_count' => $newAttemptCount,
                'locked_until' => now()->addMinutes(self::LOCKOUT_DURATION),
            ]);
        } else {
            // Just increment attempt count
            $activeOtp->update([
                'attempt_count' => $newAttemptCount,
            ]);
        }
    }

    /**
     * Get lockout status - NEW
     */
    public static function getLockoutStatus($userId, $purpose = 'login')
    {
        $otp = self::where('user_id', $userId)
                  ->where('purpose', $purpose)
                  ->where('locked_until', '>', now())
                  ->orderBy('created_at', 'desc')
                  ->first();

        if ($otp && $otp->isLocked()) {
            $remainingMinutes = now()->diffInMinutes($otp->locked_until, false);
            return [
                'locked' => true,
                'remaining_minutes' => max(1, $remainingMinutes),
                'locked_until' => $otp->locked_until
            ];
        }

        return [
            'locked' => false,
            'remaining_minutes' => 0,
            'locked_until' => null
        ];
    }

    /**
     * Get remaining attempts - NEW
     */
    public static function getRemainingAttempts($userId, $purpose = 'login')
    {
        $otp = self::where('user_id', $userId)
                  ->where('purpose', $purpose)
                  ->where('is_used', false)
                  ->where('expires_at', '>', now())
                  ->orderBy('created_at', 'desc')
                  ->first();

        if (!$otp) {
            return self::MAX_ATTEMPTS;
        }

        if ($otp->isLocked()) {
            return 0;
        }

        return max(0, self::MAX_ATTEMPTS - $otp->attempt_count);
    }

    /**
     * Clean up expired OTPs - YOUR ORIGINAL
     */
    public static function cleanupExpired()
    {
        $deletedCount = self::where('expires_at', '<', Carbon::now())->delete();
        return $deletedCount;
    }
}