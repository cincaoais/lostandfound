<?php

namespace App\Services;

use App\Models\Blacklist;
use App\Models\User;
use App\Models\Complaint;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class BlacklistService
{
    /**
     * Check if a user is blacklisted (for any restrictions)
     */
    public function isBlacklisted($userId, $email = null, $phone = null, $ipAddress = null)
    {
        // FIXED: Check for both 'active' AND 'appealed' status
        // Users with appealed status should still be restricted until admin approves
        $query = Blacklist::where(function($q) {
            $q->where('status', Blacklist::STATUS_ACTIVE)
              ->orWhere('status', Blacklist::STATUS_APPEALED); // IMPORTANT: Keep restrictions during appeal
        })->where(function($q) {
            $q->whereNull('expiry_date')
              ->orWhere('expiry_date', '>', Carbon::now());
        });

        // Check by user ID first (most reliable)
        if ($userId) {
            $blacklistEntry = $query->where('userID', $userId)->first();
            if ($blacklistEntry) {
                return $blacklistEntry;
            }
        }

        // Check by email
        if ($email) {
            $blacklistEntry = $query->where('email', $email)->first();
            if ($blacklistEntry) {
                return $blacklistEntry;
            }
        }

        // Check by phone
        if ($phone) {
            $blacklistEntry = $query->where('phone', $phone)->first();
            if ($blacklistEntry) {
                return $blacklistEntry;
            }
        }

        // Check by IP address
        if ($ipAddress) {
            $blacklistEntry = $query->where('ip_address', $ipAddress)->first();
            if ($blacklistEntry) {
                return $blacklistEntry;
            }
        }

        return null;
    }

    /**
     * Check if user is blacklisted for item operations (reporting/claiming)
     * This should have the same logic as the general blacklist check
     */
    public function isBlacklistedForItems($userId, $email = null, $phone = null, $ipAddress = null)
    {
        return $this->isBlacklisted($userId, $email, $phone, $ipAddress);
    }

    /**
     * Add user to blacklist
     */
    public function addToBlacklist($userData, $type, $reason, $adminId, $expiryDate = null, $evidenceUrl = null, $evidenceFilePath = null)
{
    try {
        $blacklistEntry = Blacklist::create([
            'userID' => $userData['userID'],
            'email' => $userData['email'],
            'phone' => $userData['phone'] ?? null,
            'ip_address' => $userData['ip_address'] ?? null,
            'blacklist_type' => $type,
            'reason' => $reason,
            'evidence_url' => $evidenceUrl,
            'evidence_file_path' => $evidenceFilePath, // Add this line
            'created_by' => $adminId,
            'status' => Blacklist::STATUS_ACTIVE,
            'expiry_date' => $expiryDate
        ]);

        Log::info("User blacklisted", [
            'user_id' => $userData['userID'],
            'email' => $userData['email'],
            'type' => $type,
            'admin_id' => $adminId,
            'blacklist_id' => $blacklistEntry->blacklistID,
            'evidence_file' => $evidenceFilePath
        ]);

        return $blacklistEntry;

    } catch (\Exception $e) {
        Log::error("Failed to add user to blacklist: " . $e->getMessage(), [
            'user_data' => $userData,
            'type' => $type,
            'admin_id' => $adminId
        ]);
        throw $e;
    }
}

    /**
     * Remove from blacklist (set to inactive)
     */
    public function removeFromBlacklist($blacklistId, $adminId)
    {
        try {
            $blacklistEntry = Blacklist::findOrFail($blacklistId);
            $blacklistEntry->update([
                'status' => Blacklist::STATUS_INACTIVE,
                'updated_at' => Carbon::now()
            ]);

            Log::info("User removed from blacklist", [
                'blacklist_id' => $blacklistId,
                'user_id' => $blacklistEntry->userID,
                'admin_id' => $adminId
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error("Failed to remove user from blacklist: " . $e->getMessage(), [
                'blacklist_id' => $blacklistId,
                'admin_id' => $adminId
            ]);
            throw $e;
        }
    }

    /**
     * Process complaint appeal
     */
    public function processAppeal($blacklistId, $appealReason)
    {
        try {
            $blacklistEntry = Blacklist::findOrFail($blacklistId);
            
            // IMPORTANT: Only allow appeal if currently active
            if ($blacklistEntry->status !== Blacklist::STATUS_ACTIVE) {
                throw new \Exception('Can only appeal active blacklist entries');
            }
            
            $blacklistEntry->update([
                'status' => Blacklist::STATUS_APPEALED,
                'appeal_date' => Carbon::now(),
                'appeal_reason' => $appealReason
            ]);

            Log::info("Blacklist appeal submitted", [
                'blacklist_id' => $blacklistId,
                'user_id' => $blacklistEntry->userID,
                'previous_status' => 'active',
                'new_status' => 'appealed'
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error("Failed to process blacklist appeal: " . $e->getMessage(), [
                'blacklist_id' => $blacklistId
            ]);
            throw $e;
        }
    }

    /**
     * ADMIN: Approve appeal (removes blacklist)
     */
    public function approveAppeal($blacklistId, $adminId, $adminNotes = null)
    {
        try {
            $blacklistEntry = Blacklist::findOrFail($blacklistId);
            
            if ($blacklistEntry->status !== Blacklist::STATUS_APPEALED) {
                throw new \Exception('Can only approve appeals with appealed status');
            }
            
            $blacklistEntry->update([
                'status' => Blacklist::STATUS_INACTIVE,
                'updated_at' => Carbon::now(),
                'admin_notes' => $adminNotes
            ]);

            Log::info("Blacklist appeal approved", [
                'blacklist_id' => $blacklistId,
                'user_id' => $blacklistEntry->userID,
                'admin_id' => $adminId,
                'admin_notes' => $adminNotes
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error("Failed to approve blacklist appeal: " . $e->getMessage(), [
                'blacklist_id' => $blacklistId,
                'admin_id' => $adminId
            ]);
            throw $e;
        }
    }

    /**
     * ADMIN: Reject appeal (keeps blacklist active)
     */
    public function rejectAppeal($blacklistId, $adminId, $adminNotes = null)
    {
        try {
            $blacklistEntry = Blacklist::findOrFail($blacklistId);
            
            if ($blacklistEntry->status !== Blacklist::STATUS_APPEALED) {
                throw new \Exception('Can only reject appeals with appealed status');
            }
            
            $blacklistEntry->update([
                'status' => Blacklist::STATUS_ACTIVE, // Back to active (still blacklisted)
                'updated_at' => Carbon::now(),
                'admin_notes' => $adminNotes
            ]);

            Log::info("Blacklist appeal rejected", [
                'blacklist_id' => $blacklistId,
                'user_id' => $blacklistEntry->userID,
                'admin_id' => $adminId,
                'admin_notes' => $adminNotes
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error("Failed to reject blacklist appeal: " . $e->getMessage(), [
                'blacklist_id' => $blacklistId,
                'admin_id' => $adminId
            ]);
            throw $e;
        }
    }

    /**
     * Check for suspicious complaint patterns
     */
    public function detectSuspiciousActivity($userId)
    {
        $suspiciousPatterns = [];

        // Check complaint frequency (more than 5 complaints in 30 days)
        $recentComplaints = Complaint::where('userID', $userId)
            ->where('dateSubmit', '>=', Carbon::now()->subDays(30))
            ->count();

        if ($recentComplaints >= 5) {
            $suspiciousPatterns[] = [
                'type' => 'excessive_complaints',
                'details' => "User submitted {$recentComplaints} complaints in the last 30 days",
                'severity' => $recentComplaints >= 10 ? 'high' : 'medium'
            ];
        }

        // Check for similar complaint subjects (potential spam)
        $similarComplaints = Complaint::where('userID', $userId)
            ->where('dateSubmit', '>=', Carbon::now()->subDays(7))
            ->get()
            ->groupBy('subject')
            ->filter(function ($group) {
                return $group->count() > 2;
            });

        if ($similarComplaints->count() > 0) {
            $suspiciousPatterns[] = [
                'type' => 'duplicate_complaints',
                'details' => "User submitted multiple complaints with identical subjects",
                'severity' => 'medium'
            ];
        }

        // Check for rapid-fire submissions (multiple complaints within 1 hour)
        $rapidComplaints = Complaint::where('userID', $userId)
            ->where('dateSubmit', '>=', Carbon::now()->subHour())
            ->count();

        if ($rapidComplaints >= 3) {
            $suspiciousPatterns[] = [
                'type' => 'rapid_submissions',
                'details' => "User submitted {$rapidComplaints} complaints within 1 hour",
                'severity' => 'high'
            ];
        }

        return $suspiciousPatterns;
    }

    /**
     * Auto-flag users for review based on patterns
     */
    public function autoFlagSuspiciousUsers()
    {
        // Get users with excessive complaints
        $suspiciousUsers = Complaint::selectRaw('userID, COUNT(*) as complaint_count')
            ->where('dateSubmit', '>=', Carbon::now()->subDays(30))
            ->groupBy('userID')
            ->having('complaint_count', '>=', 5)
            ->with('user')
            ->get();

        $flaggedUsers = [];

        foreach ($suspiciousUsers as $userData) {
            $user = User::find($userData->userID);
            if (!$user) continue;

            // Check if already blacklisted
            if ($this->isBlacklisted($user->userID, $user->userEmail)) {
                continue;
            }

            $patterns = $this->detectSuspiciousActivity($user->userID);
            
            if (!empty($patterns)) {
                $flaggedUsers[] = [
                    'user' => $user,
                    'complaint_count' => $userData->complaint_count,
                    'patterns' => $patterns
                ];

                Log::warning("User flagged for suspicious complaint activity", [
                    'user_id' => $user->userID,
                    'email' => $user->userEmail,
                    'complaint_count' => $userData->complaint_count,
                    'patterns' => $patterns
                ]);
            }
        }

        return $flaggedUsers;
    }

    /**
     * Clean up expired blacklist entries
     */
    public function cleanupExpiredEntries()
    {
        // Only look for entries that are active or appealed but have passed expiry
        $expiredEntries = Blacklist::whereIn('status', [Blacklist::STATUS_ACTIVE, Blacklist::STATUS_APPEALED])
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<=', Carbon::now())
            ->get();
        
        foreach ($expiredEntries as $entry) {
            $entry->update(['status' => Blacklist::STATUS_INACTIVE]);
            
            Log::info("Blacklist entry automatically expired", [
                'blacklist_id' => $entry->blacklistID,
                'user_id' => $entry->userID,
                'expiry_date' => $entry->expiry_date,
                'previous_status' => $entry->status
            ]);
        }

        return $expiredEntries->count();
    }

    /**
     * Get blacklist statistics
     */
    public function getBlacklistStats()
    {
        return [
            'total_active' => Blacklist::where('status', Blacklist::STATUS_ACTIVE)
                ->where(function($q) {
                    $q->whereNull('expiry_date')
                      ->orWhere('expiry_date', '>', Carbon::now());
                })->count(),
            'total_inactive' => Blacklist::where('status', Blacklist::STATUS_INACTIVE)->count(),
            'pending_appeals' => Blacklist::where('status', Blacklist::STATUS_APPEALED)->count(),
            'expired_today' => Blacklist::where('expiry_date', Carbon::today())->count(),
            'by_type' => Blacklist::whereIn('status', [Blacklist::STATUS_ACTIVE, Blacklist::STATUS_APPEALED])
                ->where(function($q) {
                    $q->whereNull('expiry_date')
                      ->orWhere('expiry_date', '>', Carbon::now());
                })
                ->selectRaw('blacklist_type, COUNT(*) as count')
                ->groupBy('blacklist_type')
                ->pluck('count', 'blacklist_type')
                ->toArray()
        ];
    }
}