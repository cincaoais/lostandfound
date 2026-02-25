<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;


class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'users';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'userID';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'userEmail',
        'userPhoneNumber',
        'userGender',
        'userDateOfBirth',
        'userPassword',
        'role',
        'userStatus',
        'securityQuestion1',
        'securityAnswer1',
        'securityQuestion2',
        'securityAnswer2',
        'points',
        'email_verified_at',
        'email_verification_token',
        'profile_picture',  // Add this
        'bio',              // Add this
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'userPassword',
        'remember_token',
        'securityAnswer1',
        'securityAnswer2',
        'email_verification_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'userDateOfBirth' => 'date',
            'email_verified_at' => 'datetime',
        ];
    }
    
    
    /**
     * Boot method to add model events
     */
    protected static function boot()
    {
        parent::boot();

        // Add validation before saving/updating
        static::saving(function ($user) {
            // Validate phone number format
            if (isset($user->userPhoneNumber)) {
                if (!preg_match('/^01[0-9]{8,9}$/', $user->userPhoneNumber)) {
                    throw new \InvalidArgumentException(
                        'Phone number must start with 01 and contain 10-11 digits (e.g., 0123456789 or 01234567890).'
                    );
                }
            }
        });
    }

    /**
     * Set phone number with validation
     */
    public function setUserPhoneNumberAttribute($value)
    {
        // Remove any spaces or dashes
        $cleanPhone = preg_replace('/[\s\-]/', '', $value);
        
        // Validate Malaysian phone number format
        if (!preg_match('/^01[0-9]{8,9}$/', $cleanPhone)) {
            throw new \InvalidArgumentException(
                'Phone number must start with 01 and contain 10-11 digits (e.g., 0123456789 or 01234567890).'
            );
        }
        
        $this->attributes['userPhoneNumber'] = $cleanPhone;
    }

    /**
     * Get formatted phone number
     */
    public function getFormattedPhoneNumberAttribute()
    {
        if (!$this->userPhoneNumber) {
            return null;
        }
        
        // Format as XXX-XXX XXXX or XXX-XXXX XXXX depending on length
        $phone = $this->userPhoneNumber;
        if (strlen($phone) == 10) {
            return substr($phone, 0, 3) . '-' . substr($phone, 3, 3) . ' ' . substr($phone, 6);
        } elseif (strlen($phone) == 11) {
            return substr($phone, 0, 3) . '-' . substr($phone, 3, 4) . ' ' . substr($phone, 7);
        }
        
        return $phone;
    }

    /**
     * Validate Malaysian phone number
     */
    public static function isValidMalaysianPhoneNumber($phoneNumber)
    {
        // Remove any spaces or dashes
        $cleanPhone = preg_replace('/[\s\-]/', '', $phoneNumber);
        
        // Check if it matches Malaysian mobile format (starts with 01, 10-11 digits total)
        return preg_match('/^01[0-9]{8,9}$/', $cleanPhone);
    }

    /**
     * Get the name of the unique identifier for the user.
     *
     * @return string
     */
    public function getAuthIdentifierName()
    {
        return 'userID';
    }

    /**
     * Get the unique identifier for the user.
     *
     * @return mixed
     */
    public function getAuthIdentifier()
    {
        return $this->{$this->getAuthIdentifierName()};
    }

    /**
     * Get the password for the user.
     *
     * @return string
     */
    public function getAuthPassword()
    {
        return $this->userPassword;
    }

    /**
     * Get the token value for the "remember me" session.
     *
     * @return string|null
     */
    public function getRememberToken()
    {
        if (! empty($this->getRememberTokenName())) {
            return (string) $this->{$this->getRememberTokenName()};
        }
    }

    /**
     * Set the token value for the "remember me" session.
     *
     * @param  string  $value
     * @return void
     */
    public function setRememberToken($value)
    {
        if (! empty($this->getRememberTokenName())) {
            $this->{$this->getRememberTokenName()} = $value;
        }
    }

    /**
     * Get the column name for the "remember me" token.
     *
     * @return string
     */
    public function getRememberTokenName()
    {
        return 'remember_token';
    }

    /**
     * Get the email attribute name for password resets.
     *
     * @return string
     */
    public function getEmailForPasswordReset()
    {
        return $this->userEmail;
    }

    /**
     * Override the email attribute for notifications.
     *
     * @return string
     */
    public function routeNotificationForMail()
    {
        return $this->userEmail;
    }

   

    /**
     * Scope a query to only include verified users.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeVerified($query)
    {
        return $query->whereNotNull('email_verified_at');
    }

    /**
     * Get the user's full name attribute.
     *
     * @return string
     */
    public function getNameAttribute()
    {
        return $this->username;
    }

    /**
     * Get the user's email attribute.
     *
     * @return string
     */
    public function getEmailAttribute()
    {
        return $this->userEmail;
    }

    /**
     * Check if user's email is verified
     *
     * @return bool
     */
    public function hasVerifiedEmail()
    {
        return !is_null($this->email_verified_at);
    }

    /**
     * Mark the user's email as verified
     *
     * @return bool
     */
    public function markEmailAsVerified()
    {
        return $this->forceFill([
            'email_verified_at' => now(),
            'email_verification_token' => null,
        ])->save();
    }

    /**
     * Generate email verification token
     *
     * @return string
     */
    public function generateEmailVerificationToken()
    {
        $token = Str::random(60);
        $this->update(['email_verification_token' => $token]);
        return $token;
    }

    /**
     * Relationship with OTPs
     */
    public function otps()
    {
        return $this->hasMany(UserOtp::class, 'user_id', 'userID');
    }

    /**
     * Send OTP for login
     *
     * @return UserOtp
     */
    public function sendLoginOtp()
    {
        $otp = UserOtp::createForUser($this->userID, 'login', 10); // 10 minutes expiry
        
        try {
            // Send email with OTP using Mail class
            Mail::to($this->userEmail)->send(new \App\Mail\LoginOtpMail($otp->otp_code, $this->username));
            
            Log::info('Login OTP sent to: ' . $this->userEmail . ' - OTP: ' . $otp->otp_code);
            
        } catch (\Exception $e) {
            Log::error('Failed to send login OTP to ' . $this->userEmail . ': ' . $e->getMessage());
            throw new \Exception('Failed to send OTP email: ' . $e->getMessage());
        }
        
        return $otp;
    }

    /**
     * Send email verification
     */
    public function sendEmailVerification()
    {
        try {
            $token = $this->generateEmailVerificationToken();
            
            // Send email verification using Laravel's Mail facade
            Mail::to($this->userEmail)->send(new \App\Mail\EmailVerificationMail($token, $this->username));
            
            Log::info('Email verification sent to: ' . $this->userEmail . ' with token: ' . substr($token, 0, 10) . '...');
            
            return true;
            
        } catch (\Exception $e) {
            Log::error('Failed to send email verification to ' . $this->userEmail . ': ' . $e->getMessage());
            Log::error('Email error details: ' . $e->getTraceAsString());
            throw new \Exception('Failed to send verification email: ' . $e->getMessage());
        }
    }
    
    /**
     * Relationship with Search Bookmarks
     * Add this method to your existing User model
     */
    public function searchBookmarks()
    {
        return $this->hasMany(SearchBookmark::class, 'user_id', 'userID');
    }

    /**
     * Get the user's recent bookmarks
     */
    public function getRecentBookmarksAttribute()
    {
        return $this->searchBookmarks()
                   ->orderBy('created_at', 'desc')
                   ->limit(5)
                   ->get();
    }
    /**
 * Get the reward claims for the user.
 */
public function rewardClaims()
{
    return $this->hasMany(RewardClaims::class, 'userID', 'userID');
}

/**
 * Get user's total points spent on rewards
 */
public function getTotalPointsSpentAttribute()
{
    return $this->rewardClaims()
        ->where('status', 'approved')
        ->join('reward_items', 'reward_claims.rewardItemID', '=', 'reward_items.rewarditemID')
        ->sum('reward_items.pointcost') ?? 0;
}

/**
 * Get user's reward claim count
 */
public function getRewardClaimCountAttribute()
{
    return $this->rewardClaims()
        ->where('status', 'approved')  // Only count successfully approved claims
        ->count();
}

// Also add this for more detailed statistics:
public function getRewardClaimStatisticsAttribute()
{
    $claims = $this->rewardClaims();
    
    return [
        'total_claims' => $claims->count(),
        'approved_claims' => $claims->where('status', 'approved')->count(),
        'pending_verification' => $claims->where('status', 'pending_verification')->count(),
        'rejected_claims' => $claims->where('status', 'rejected')->count(),
        'expired_claims' => $claims->where('status', 'expired')->count(),
    ];
}
/**
     * Scope to get active users
     */
    public function scopeActive($query)
    {
        return $query->where('userStatus', 'active')
                    ->orWhere('userStatus', 'Active');
    }
    
    /**
     * Scope to get blocked users
     */
    public function scopeBlocked($query)
    {
        return $query->where('userStatus', 'blocked')
                    ->orWhere('userStatus', 'Blocked');
    }
    
    /**
 * Get all complaints for this user
 */
public function complaints()
{
    return $this->hasMany(Complaint::class, 'userID', 'userID');
}

public function feedback()
{
    return $this->hasMany(Feedback::class, 'userID', 'userID');
}







}