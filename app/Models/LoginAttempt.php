<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class LoginAttempt extends Model
{
    protected $fillable = [
        'email',
        'ip_address',
        'attempt_count',
        'last_attempt_at',
        'locked_until',
        'lockout_level',
    ];

    protected $casts = [
        'last_attempt_at' => 'datetime',
        'locked_until' => 'datetime',
    ];

    /**
     * Progressive lockout durations (in minutes)
     */
    const LOCKOUT_DURATIONS = [
        0 => 10,    // First lockout: 10 minutes
        1 => 30,    // Second lockout: 30 minutes
        2 => 60,    // Third lockout: 1 hour
        3 => 180,   // Fourth lockout: 3 hours
        4 => 720,   // Fifth lockout: 12 hours
        5 => 1440,  // Sixth+ lockout: 24 hours
    ];

    /**
     * Number of attempts before lockout
     */
    const ATTEMPTS_BEFORE_LOCKOUT = 3;

    /**
     * Get or create login attempt record for email and IP
     */
    public static function getOrCreate($email, $ipAddress)
    {
        $attempt = static::where('email', $email)
                        ->where('ip_address', $ipAddress)
                        ->first();

        if (!$attempt) {
            $attempt = static::create([
                'email' => $email,
                'ip_address' => $ipAddress,
                'attempt_count' => 0,
                'lockout_level' => 0
            ]);
            
            Log::info('Created new login attempt record', [
                'email' => $email,
                'ip' => $ipAddress
            ]);
        }

        return $attempt;
    }

    /**
     * Check if the account is currently locked
     */
    public function isLocked()
    {
        if (!$this->locked_until) {
            return false;
        }

        if (Carbon::now()->greaterThan($this->locked_until)) {
            // Lock has expired, clear it
            $this->clearLock();
            return false;
        }

        return true;
    }

    /**
     * Get remaining lock time in minutes
     */
    public function getRemainingLockTime()
    {
        if (!$this->isLocked()) {
            return 0;
        }

        return ceil(Carbon::now()->diffInMinutes($this->locked_until, false));
    }

    /**
     * Get remaining lock time formatted as human readable
     */
    public function getRemainingLockTimeFormatted()
    {
        if (!$this->isLocked()) {
            return null;
        }

        $minutes = $this->getRemainingLockTime();
        
        if ($minutes < 60) {
            return $minutes . ' minute' . ($minutes != 1 ? 's' : '');
        }
        
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;
        
        $formatted = $hours . ' hour' . ($hours != 1 ? 's' : '');
        if ($remainingMinutes > 0) {
            $formatted .= ' and ' . $remainingMinutes . ' minute' . ($remainingMinutes != 1 ? 's' : '');
        }
        
        return $formatted;
    }

    /**
     * Record a failed login attempt
     */
    public function recordFailedAttempt()
    {
        // Increment attempt count
        $newAttemptCount = $this->attempt_count + 1;
        
        $this->update([
            'attempt_count' => $newAttemptCount,
            'last_attempt_at' => Carbon::now()
        ]);

        Log::info('Recorded failed login attempt', [
            'email' => $this->email,
            'ip' => $this->ip_address,
            'attempt_count' => $newAttemptCount,
            'lockout_threshold' => self::ATTEMPTS_BEFORE_LOCKOUT
        ]);

        // Check if we need to lock the account
        if ($newAttemptCount >= self::ATTEMPTS_BEFORE_LOCKOUT) {
            $this->lockAccount();
        }
    }

    /**
     * Lock the account with progressive duration
     */
    public function lockAccount()
    {
        $lockoutLevel = min($this->lockout_level, count(self::LOCKOUT_DURATIONS) - 1);
        $lockoutDuration = self::LOCKOUT_DURATIONS[$lockoutLevel];
        $lockedUntil = Carbon::now()->addMinutes($lockoutDuration);
        
        $this->update([
            'locked_until' => $lockedUntil,
            'lockout_level' => $this->lockout_level + 1
        ]);

        Log::warning('Account locked due to failed attempts', [
            'email' => $this->email,
            'ip' => $this->ip_address,
            'attempt_count' => $this->attempt_count,
            'lockout_level' => $this->lockout_level,
            'locked_until' => $lockedUntil->format('Y-m-d H:i:s'),
            'duration_minutes' => $lockoutDuration
        ]);
    }

    /**
     * Clear the lock and reset attempt count (when lock expires)
     */
    public function clearLock()
    {
        $this->update([
            'attempt_count' => 0,
            'locked_until' => null
        ]);
        
        Log::info('Login attempt lock cleared (expired)', [
            'email' => $this->email,
            'ip' => $this->ip_address
        ]);
        
        // Don't reset lockout_level - it should persist to increase future lockout durations
    }

    /**
     * Reset all attempts and lockout level (for successful login)
     */
    public function resetAttempts()
    {
        $this->update([
            'attempt_count' => 0,
            'locked_until' => null,
            'lockout_level' => 0  // Reset lockout level on successful login
        ]);

        Log::info('Login attempts reset (successful login)', [
            'email' => $this->email,
            'ip' => $this->ip_address
        ]);
    }

    /**
     * Clean up old expired records (can be run via scheduled job)
     */
    public static function cleanupExpiredRecords()
    {
        $count = static::where('locked_until', '<', Carbon::now())
                      ->where('last_attempt_at', '<', Carbon::now()->subHours(24))
                      ->count();
                      
        static::where('locked_until', '<', Carbon::now())
              ->where('last_attempt_at', '<', Carbon::now()->subHours(24))
              ->delete();
              
        return $count;
    }

    /**
     * Get the next lockout duration for this attempt record
     */
    public function getNextLockoutDuration()
    {
        $nextLevel = min($this->lockout_level, count(self::LOCKOUT_DURATIONS) - 1);
        return self::LOCKOUT_DURATIONS[$nextLevel];
    }

    /**
     * Get remaining attempts before lockout
     */
    public function getRemainingAttempts()
    {
        return max(0, self::ATTEMPTS_BEFORE_LOCKOUT - $this->attempt_count);
    }
}