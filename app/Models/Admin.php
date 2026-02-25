<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class Admin extends Authenticatable {

    use HasFactory,
        Notifiable;

    protected $guard = 'admin';
    // Specify the primary key
    protected $primaryKey = 'adminID';
    protected $fillable = [
        'adminName',
        'adminEmail',
        'adminPhoneNumber',
        'adminPassword',
        'role'
    ];
    protected $hidden = [
        'adminPassword',
        'remember_token',
    ];


    // Override the authentication identifier to return the PRIMARY KEY (not email)
    public function getAuthIdentifier() {
        return $this->getKey(); // This returns the primary key value (adminID)
    }

    // Override the authentication identifier name to return the PRIMARY KEY COLUMN
    public function getAuthIdentifierName() {
        return $this->getKeyName(); // This returns 'adminID'
    }

    // Override the default password field
    public function getAuthPassword() {
        return $this->adminPassword;
    }

    // Override the primary key
    public function getKeyName() {
        return 'adminID';
    }

    // Override the username field for authentication
    public function username() {
        return 'adminEmail';
    }

    // Relationships
    public function auditLogs() {
        return $this->hasMany(AuditLog::class, 'adminID');
    }

    public function feedbacks() {
        return $this->hasMany(Feedback2::class, 'userID');
    }

    /**
     * Check if admin account is active
     */
    public function isActive() {
        return ($this->status ?? 'Active') === 'Active';
    }

    /**
     * Check if admin account is locked
     */
    public function isLocked() {
        return $this->account_locked_until && $this->account_locked_until->isFuture();
    }

    /**
     * Get admin role with proper formatting
     */
    public function getRoleDisplay() {
        return $this->role ?? 'Admin';
    }

    /**
     * Get admin status with proper formatting
     */
    public function getStatusDisplay() {
        return $this->status ?? 'Active';
    }

    /**
     * Check if admin has specific role
     */
    public function hasRole($role) {
        return $this->role === $role;
    }

    /**
     * Check if admin can manage users
     */
    public function canManageUsers() {
        return in_array($this->role, ['admin']);
    }

    /**
     * Check if admin can access audit logs
     */
    public function canAccessAuditLogs() {
        return in_array($this->role, ['admin']);
    }

    /**
     * Check if admin can verify claims
     */
    public function canVerifyClaims() {
        return in_array($this->role, ['admin']);
    }

    /**
     * Check if admin can send emergency notifications
     */
    public function canSendEmergencyNotifications() {
        return in_array($this->role, [ 'admin']);
    }

    /**
     * Reset login attempts
     */
    public function resetLoginAttempts() {
        $this->update([
            'login_attempts' => 0,
            'account_locked_until' => null,
        ]);
    }

    /**
     * Increment login attempts
     */
    public function incrementLoginAttempts() {
        $attempts = $this->login_attempts + 1;
        $updateData = ['login_attempts' => $attempts];

        // Lock account after 5 failed attempts for 15 minutes
        if ($attempts >= 5) {
            $updateData['account_locked_until'] = now()->addMinutes(15);
        }

        $this->update($updateData);
    }

    /**
     * Update last login timestamp
     */
    public function updateLastLogin() {
        $this->update([
            'last_login_at' => now(),
            'login_attempts' => 0,
            'account_locked_until' => null,
        ]);
    }

    /**
     * Get admin initials for avatar
     */
    public function getInitials() {
        $name = $this->adminName ?? 'admin';
        $nameParts = explode(' ', $name);

        if (count($nameParts) > 1) {
            return strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1));
        }

        return strtoupper(substr($name, 0, 2));
    }

    /**
     * Get role color for badges
     */
//    public function getRoleColor() {
//        return match ($this->role) {
//            'Super Admin' => 'red',
//            'Admin' => 'purple',
//            'Moderator' => 'blue',
//            default => 'gray'
//        };
//    }



    /**
     * Relationships
     */

    /**
     * Get claims approved by this admin
     */
    public function approvedClaims() {
        return $this->hasMany(Claim::class, 'approved_by', 'adminID');
    }

    /**
     * Get claims verified by this admin
     */
    public function verifiedClaims() {
        return $this->hasMany(Claim::class, 'verified_by', 'adminID');
    }


    /**
     * Scope to get admins by role
     */
    public function scopeWithRole($query, $role) {
        return $query->where('role', $role);
    }

    /**
     * Scope to get admins who can manage users
     */
    public function scopeCanManageUsers($query) {
        return $query->whereIn('role', [ 'admin']);
    }

    
}
