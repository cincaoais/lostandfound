<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Claim extends Model {

    use HasFactory;

    protected $fillable = [
        'item_id',
        'claimer_id',
        'claim_message',
        'evidence_description',
        'evidence_images',
        'status',
        'approved_by',
        'approved_at',
        'verified_by',
        'verified_at',
        'verification_code',
        'qr_code_data',
        'admin_notes',
        'rejection_reason',
        'verification_notes',
        'expires_at',
    ];
    protected $casts = [
        'evidence_images' => 'array',
        'approved_at' => 'datetime',
        'verified_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_VERIFIED = 'verified';
    const STATUS_COMPLETED = 'completed';
    const STATUS_EXPIRED = 'expired';

    /**
     * Get the item being claimed
     */
    public function item() {
        return $this->belongsTo(Item::class, 'item_id', 'itemID');
    }

    /**
     * Get the user who is claiming the item
     */
    public function claimer() {
        return $this->belongsTo(User::class, 'claimer_id', 'userID');
    }

    /**
     * Get the admin who approved the claim
     */
    public function approvedBy() {
        return $this->belongsTo(Admin::class, 'approved_by', 'adminID');
    }

    /**
     * Get the admin who verified the claim
     */
    public function verifiedBy() {
        return $this->belongsTo(Admin::class, 'verified_by', 'adminID');
    }

    /**
     * Check if claim request is expired
     */
    public function isExpired() {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute() {
        return match ($this->status) {
            'pending' => 'yellow',
            'approved' => 'blue',
            'rejected' => 'red',
            'verified' => 'green',
            'completed' => 'green',
            'expired' => 'gray',
            default => 'gray'
        };
    }

    /**
     * Get formatted status text
     */
    public function getStatusTextAttribute() {
        return match ($this->status) {
            'pending' => 'Pending Review',
            'approved' => 'Approved - Awaiting Collection',
            'rejected' => 'Rejected',
            'verified' => 'Collected & Verified',
            'completed' => 'Completed',
            'expired' => 'Expired',
            default => ucfirst($this->status)
        };
    }

    /**
     * Scope for pending claims
     */
    public function scopePending($query) {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Scope for approved claims
     */
    public function scopeApproved($query) {
        return $query->where('status', self::STATUS_APPROVED);
    }

    /**
     * Scope for verified claims
     */
    public function scopeVerified($query) {
        return $query->where('status', self::STATUS_VERIFIED);
    }

    /**
     * Scope for expired claims
     */
    public function scopeExpired($query) {
        return $query->where('expires_at', '<', now())
                        ->whereIn('status', [self::STATUS_APPROVED]);
    }
}
