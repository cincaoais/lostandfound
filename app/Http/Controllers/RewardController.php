<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Controllers\AuditLogController;
use App\Models\RewardItem;
use App\Models\RewardClaims;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Facades\Mail;

class RewardController extends Controller
{
    /**
     * Display the rewards page with available items and user's claim history
     */
    public function index()
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('user.login')->with('error', 'Please login to access the rewards page.');
        }

        $user = Auth::user();
        
        // Get all available reward items
        $rewardItems = RewardItem::orderBy('pointcost', 'asc')->get();
        
        // Get user's claim history with reward item details
        $claimHistory = RewardClaims::where('userID', $user->userID)
            ->with('rewardItem')
            ->orderBy('claimDate', 'desc')
            ->paginate(10);
        
        // Get user's current points
        $userPoints = $user->points;
        
        return view('rewards.index', compact('rewardItems', 'claimHistory', 'userPoints', 'user'));
    }

    /**
     * Claim a reward item (Updated with status system)
     */
    public function claimReward(Request $request, $rewardItemId)
    {
        try {
            // Check if user is authenticated
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please login to claim rewards.'
                ], 401);
            }

            $user = Auth::user();
            
            // Find the reward item
            $rewardItem = RewardItem::find($rewardItemId);
            if (!$rewardItem) {
                return response()->json([
                    'success' => false,
                    'message' => 'Reward item not found.'
                ], 404);
            }

            // Check if user has enough points
            if ($user->points < $rewardItem->pointcost) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient points. You need ' . $rewardItem->pointcost . ' points but only have ' . $user->points . ' points.'
                ], 400);
            }

            // Check if user has already claimed this item and it's still pending verification
            $existingClaim = RewardClaims::where('userID', $user->userID)
                ->where('rewardItemID', $rewardItem->rewarditemID)
                ->where('status', RewardClaims::STATUS_PENDING_VERIFICATION)
                ->first();

            if ($existingClaim) {
                return response()->json([
                    'success' => false,
                    'message' => 'You already have a pending verification for this reward item. Please check your email for the verification code.'
                ], 400);
            }

            // Start database transaction
            DB::beginTransaction();

            try {
                // Deduct points from user temporarily (will be refunded if verification fails)
                $user->points -= $rewardItem->pointcost;
                $user->save();

                // Generate verification code
                $verificationCode = $this->generateVerificationCode();
                $expiresAt = Carbon::now()->addHours(24); // Code expires in 24 hours

                // Create reward claim record with pending verification status
                $rewardClaim = RewardClaims::create([
                    'userID' => $user->userID,
                    'rewardItemID' => $rewardItem->rewarditemID,
                    'claimDate' => Carbon::now(),
                    'status' => RewardClaims::STATUS_PENDING_VERIFICATION,
                    'verification_code' => $verificationCode,
                    'verification_expires_at' => $expiresAt
                ]);

                // Send verification email
                $this->sendVerificationEmail($user, $rewardItem, $verificationCode, $rewardClaim->claimId);

                // Log the reward claim
                AuditLogController::logUserActivity(
                    $user->userID,
                    'Reward Claim Submitted',
                    "User {$user->username} submitted claim for reward '{$rewardItem->name}' for {$rewardItem->pointcost} points. Claim ID: {$rewardClaim->claimId}. Status: Pending verification.",
                    null,
                    null
                );

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Claim submitted for {$rewardItem->name}! Please check your email for the verification code. You have 24 hours to verify your claim.",
                    'remaining_points' => $user->points,
                    'claim_status' => 'pending_verification',
                    'claim_id' => $rewardClaim->claimId,
                    'claimed_item' => [
                        'name' => $rewardItem->name,
                        'description' => $rewardItem->description,
                        'points_cost' => $rewardItem->pointcost,
                        'claim_id' => $rewardClaim->claimId
                    ]
                ]);

            } catch (\Exception $e) {
                DB::rollback();
                throw $e;
            }

        } catch (\Exception $e) {
            Log::error('Error claiming reward: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'reward_item_id' => $rewardItemId,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while claiming the reward. Please try again.'
            ], 500);
        }
    }

    /**
     * Admin approve/reject claim
     */
    public function processClaimStatus(Request $request, $claimId)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_notes' => 'nullable|string|max:500'
        ]);

        try {
            $claim = RewardClaims::with(['user', 'rewardItem'])->findOrFail($claimId);
            
            if (!in_array($claim->status, [RewardClaims::STATUS_PENDING_VERIFICATION, RewardClaims::STATUS_EXPIRED])) {
                return response()->json([
                    'success' => false,
                    'message' => 'This claim has already been processed.'
                ], 400);
            }

            DB::beginTransaction();

            $oldStatus = $claim->status;
            $claim->status = $request->status;
            $claim->admin_notes = $request->admin_notes;
            $claim->approved_by = Auth::guard('admin')->id();
            $claim->processed_at = Carbon::now();
            $claim->verification_code = null; // Clear verification code
            $claim->save();

            // If rejected, refund the points to user
            if ($request->status === RewardClaims::STATUS_REJECTED) {
                $user = $claim->user;
                $user->points += $claim->rewardItem->pointcost;
                $user->save();
            }

            // Log the status change
            AuditLogController::logUserActivity(
                Auth::guard('admin')->id(),
                'Reward Claim Manually Processed',
                "Admin manually processed reward claim ID {$claimId} for user {$claim->user->username}. Status changed from {$oldStatus} to {$request->status}. Reward: {$claim->rewardItem->name}. Notes: {$request->admin_notes}",
                null,
                null
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Claim has been {$request->status} successfully.",
                'new_status' => $request->status
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error processing claim status: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing the claim.'
            ], 500);
        }
    }
    
    public function verifyRewardClaim(Request $request)
    {
        $request->validate([
            'claim_id' => 'required|integer',
            'verification_code' => 'required|string|size:6'
        ]);

        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please login to verify your claim.'
                ], 401);
            }

            $user = Auth::user();
            
            // Find the claim
            $claim = RewardClaims::with('rewardItem')
                ->where('claimId', $request->claim_id)
                ->where('userID', $user->userID)
                ->first();

            if (!$claim) {
                return response()->json([
                    'success' => false,
                    'message' => 'Claim not found or you do not have permission to verify this claim.'
                ], 404);
            }

            // Check if claim is in correct status
            if ($claim->status !== RewardClaims::STATUS_PENDING_VERIFICATION) {
                return response()->json([
                    'success' => false,
                    'message' => 'This claim is not pending verification or has already been processed.'
                ], 400);
            }

            // Check if verification is locked due to too many attempts
            if ($claim->is_verification_locked) {
                $remainingMinutes = $claim->lockout_time_remaining;
                return response()->json([
                    'success' => false,
                    'message' => "Too many incorrect attempts. Please try again in {$remainingMinutes} minutes.",
                    'locked_until' => $claim->verification_locked_until,
                    'lockout_remaining_minutes' => $remainingMinutes,
                    'is_locked' => true
                ], 429);
            }

            // Check if verification code has expired
            if (Carbon::now()->gt($claim->verification_expires_at)) {
                // Refund points and mark as expired
                $user->points += $claim->rewardItem->pointcost;
                $user->save();
                
                $claim->status = RewardClaims::STATUS_EXPIRED;
                $claim->save();

                return response()->json([
                    'success' => false,
                    'message' => 'Verification code has expired. Your points have been refunded. Please submit a new claim.',
                    'refunded_points' => $claim->rewardItem->pointcost
                ], 400);
            }

            // Verify the code
            if ($claim->verification_code !== strtoupper($request->verification_code)) {
                // Increment attempt counter
                $claim->verification_attempts += 1;
                
                // Check if we should lock the verification
                if ($claim->verification_attempts >= RewardClaims::MAX_VERIFICATION_ATTEMPTS) {
                    $claim->verification_locked_until = Carbon::now()->addMinutes(RewardClaims::LOCKOUT_DURATION_MINUTES);
                    $claim->save();
                    
                    // Log security event
                    AuditLogController::logUserActivity(
                        $user->userID,
                        'Verification Locked - Too Many Attempts',
                        "User {$user->username} exceeded verification attempts for claim ID: {$claim->claimId}. Locked for " . RewardClaims::LOCKOUT_DURATION_MINUTES . " minutes.",
                        null,
                        null
                    );
                    
                    return response()->json([
                        'success' => false,
                        'message' => 'Too many incorrect attempts. Verification locked for ' . RewardClaims::LOCKOUT_DURATION_MINUTES . ' minutes. Please contact support if you need assistance.',
                        'attempts_remaining' => 0,
                        'is_locked' => true,
                        'locked_until' => $claim->verification_locked_until,
                        'lockout_remaining_minutes' => RewardClaims::LOCKOUT_DURATION_MINUTES
                    ], 429);
                }
                
                $claim->save();
                
                $attemptsRemaining = $claim->attempts_remaining;
                
                // Log the failed attempt
                Log::warning('Failed verification attempt', [
                    'user_id' => $user->userID,
                    'claim_id' => $claim->claimId,
                    'attempts_made' => $claim->verification_attempts,
                    'attempts_remaining' => $attemptsRemaining,
                    'user_ip' => $request->ip()
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => "Invalid verification code. You have {$attemptsRemaining} attempts remaining.",
                    'attempts_remaining' => $attemptsRemaining,
                    'is_locked' => false
                ], 400);
            }

            // Code is valid - approve the claim
            DB::beginTransaction();

            try {
                $claim->status = RewardClaims::STATUS_APPROVED;
                $claim->verified_at = Carbon::now();
                $claim->verification_code = null; // Clear the code for security
                $claim->verification_attempts = 0; // Reset attempts
                $claim->verification_locked_until = null; // Clear lock
                $claim->save();

                // Log the successful verification
                AuditLogController::logUserActivity(
                    $user->userID,
                    'Reward Claim Verified',
                    "User {$user->username} successfully verified claim for reward '{$claim->rewardItem->name}'. Claim ID: {$claim->claimId}. Attempts used: {$claim->verification_attempts}",
                    null,
                    null
                );

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Reward claim verified successfully! Your {$claim->rewardItem->name} is ready for collection at DSA.",
                    'claim_status' => 'approved',
                    'reward_name' => $claim->rewardItem->name
                ]);

            } catch (\Exception $e) {
                DB::rollback();
                throw $e;
            }

        } catch (\Exception $e) {
            Log::error('Error verifying reward claim: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'claim_id' => $request->claim_id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while verifying the claim. Please try again.'
            ], 500);
        }
    }
    
    public function resendVerificationCode(Request $request, $claimId)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please login to resend verification code.'
                ], 401);
            }

            $user = Auth::user();
            
            $claim = RewardClaims::with('rewardItem')
                ->where('claimId', $claimId)
                ->where('userID', $user->userID)
                ->where('status', RewardClaims::STATUS_PENDING_VERIFICATION)
                ->first();

            if (!$claim) {
                return response()->json([
                    'success' => false,
                    'message' => 'Claim not found or not eligible for code resend.'
                ], 404);
            }

            // Generate new verification code
            $verificationCode = $this->generateVerificationCode();
            $expiresAt = Carbon::now()->addHours(24);

            $claim->verification_code = $verificationCode;
            $claim->verification_expires_at = $expiresAt;
            $claim->save();

            // Send new verification email
            $this->sendVerificationEmail($user, $claim->rewardItem, $verificationCode, $claim->claimId);

            // Log the resend
            AuditLogController::logUserActivity(
                $user->userID,
                'Verification Code Resent',
                "User {$user->username} requested new verification code for claim ID: {$claim->claimId}",
                null,
                null
            );

            return response()->json([
                'success' => true,
                'message' => 'New verification code sent to your email. Please check your inbox.'
            ]);

        } catch (\Exception $e) {
            Log::error('Error resending verification code: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while resending the verification code. Please try again.'
            ], 500);
        }
    }
    
    /**
     * Generate verification code
     */
    private function generateVerificationCode()
    {
        // Generate 6-character alphanumeric code
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $code = '';
        
        for ($i = 0; $i < 6; $i++) {
            $code .= $characters[rand(0, strlen($characters) - 1)];
        }
        
        return $code;
    }

    /**
     * Send verification email
     */
    private function sendVerificationEmail($user, $rewardItem, $verificationCode, $claimId)
    {
        try {
            Mail::to($user->userEmail)->send(new \App\Mail\RewardVerificationMail(
                $user->username,
                $rewardItem->name,
                $verificationCode,
                $claimId
            ));
            
            Log::info('Reward verification email sent', [
                'user_id' => $user->userID,
                'email' => $user->userEmail,
                'claim_id' => $claimId,
                'reward' => $rewardItem->name
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to send reward verification email: ' . $e->getMessage(), [
                'user_id' => $user->userID,
                'email' => $user->userEmail,
                'claim_id' => $claimId
            ]);
            
            throw new \Exception('Failed to send verification email: ' . $e->getMessage());
        }
    }
    
    
    public static function awardPointsForSuccessfulClaim($userId, $itemId, $description = '')
    {
        try {
            $user = User::find($userId);
            if (!$user) {
                Log::error("User not found for points award: {$userId}");
                return false;
            }

            // Award 15 points for successfully posted found item that was claimed
            $pointsToAward = 15;
            
            $user->points += $pointsToAward;
            $user->save();

            // Log the point award
            AuditLogController::logUserActivity(
                $userId,
                'Points Awarded - Successful Claim',
                "User {$user->username} awarded {$pointsToAward} points for posting found item that was successfully claimed by rightful owner. Item: {$description}. Total points: {$user->points}",
                null,
                $itemId
            );

            Log::info("Points awarded for successful claim", [
                'user_id' => $userId,
                'username' => $user->username,
                'item_id' => $itemId,
                'points_awarded' => $pointsToAward,
                'total_points' => $user->points,
                'reason' => 'found_item_successfully_claimed'
            ]);

            return $pointsToAward;

        } catch (\Exception $e) {
            Log::error('Error awarding points for successful claim: ' . $e->getMessage(), [
                'user_id' => $userId,
                'item_id' => $itemId,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Award points to user for posting items (called from ItemController)
     */
    public static function awardPoints($userId, $itemType, $description = '')
    {
        // This method is now deprecated - points are only awarded on successful claims
        Log::info("Legacy awardPoints method called - no points awarded on item creation", [
            'user_id' => $userId,
            'item_type' => $itemType,
            'description' => $description
        ]);
        
        return false; // No points awarded on item creation anymore
    }

    /**
     * Get user's reward statistics
     */
    public function getStats()
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $user = Auth::user();
        
        $stats = [
            'current_points' => $user->points,
            'total_claims' => RewardClaims::where('userID', $user->userID)->count(),
            'total_points_spent' => RewardClaims::where('userID', $user->userID)
                ->join('reward_items', 'reward_claims.rewardItemID', '=', 'reward_items.id')
                ->sum('reward_items.pointcost'),
            'recent_claims' => RewardClaims::where('userID', $user->userID)
                ->with('rewardItem')
                ->orderBy('claimDate', 'desc')
                ->limit(3)
                ->get()
        ];

        return response()->json(['success' => true, 'stats' => $stats]);
    }

    /**
     * Admin function to manage reward items
     */
    public function adminIndex()
    {
        $rewardItems = RewardItem::orderBy('pointcost', 'asc')->get();
        $totalClaims = RewardClaims::count();
        $totalPointsDistributed = User::sum('points');
        
        return view('admin.rewards.index', compact('rewardItems', 'totalClaims', 'totalPointsDistributed'));
    }

    /**
     * Admin function to view reward claims
     */
    public function adminClaims(Request $request)
    {
        $status = $request->get('status', 'all');
        
        $query = RewardClaims::with(['user', 'rewardItem', 'approvedBy'])
            ->orderBy('claimDate', 'desc');
        
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        
        $claims = $query->paginate(20);
        
        // Get counts for tabs
        $allClaimsCount = RewardClaims::count();
        $pendingClaimsCount = RewardClaims::where('status', RewardClaims::STATUS_PENDING)->count();
        $approvedClaimsCount = RewardClaims::where('status', RewardClaims::STATUS_APPROVED)->count();
        $rejectedClaimsCount = RewardClaims::where('status', RewardClaims::STATUS_REJECTED)->count();
        
        return view('admin.rewards.claims', compact(
            'claims', 
            'status',
            'allClaimsCount',
            'pendingClaimsCount', 
            'approvedClaimsCount', 
            'rejectedClaimsCount'
        ));
    }

    /**
     * Admin analytics page
     */
    public function adminAnalytics()
    {
        $analytics = [
            'total_points_awarded' => User::sum('points'),
            'total_points_spent' => RewardClaims::where('status', 'approved')
                ->join('reward_items', 'reward_claims.rewardItemID', '=', 'reward_items.rewarditemID')
                ->sum('reward_items.pointcost'),
            'total_claims' => RewardClaims::count(),
            'pending_claims' => RewardClaims::where('status', 'pending')->count(),
            'approved_claims' => RewardClaims::where('status', 'approved')->count(),
            'rejected_claims' => RewardClaims::where('status', 'rejected')->count(),
            'most_popular_rewards' => RewardItem::withCount(['rewardClaims' => function($query) {
                $query->where('status', 'approved');
            }])->orderBy('reward_claims_count', 'desc')->limit(5)->get(),
            'recent_activity' => RewardClaims::with(['user', 'rewardItem'])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get()
        ];

        return view('admin.rewards.analytics', compact('analytics'));
    }

    /**
     * Admin function to create new reward item
     */
    public function adminStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'required|string|max:500',
            'pointcost' => 'required|integer|min:1',
            'imageUrl' => 'nullable|string|max:500' // Changed from 'url|max:255' to allow longer URLs
        ]);

        try {
            $rewardItem = RewardItem::create([
                'name' => $request->name,
                'description' => $request->description,
                'pointcost' => $request->pointcost,
                'imageUrl' => $request->imageUrl
            ]);

            // Log admin activity
            AuditLogController::logUserActivity(
                Auth::guard('admin')->id(),
                'Reward Item Created',
                "Admin created new reward item: {$rewardItem->name} ({$rewardItem->pointcost} points)",
                null,
                null
            );

            return redirect()->back()->with('success', 'Reward item created successfully!');

        } catch (\Exception $e) {
            Log::error('Error creating reward item: ' . $e->getMessage(), [
                'admin_id' => Auth::guard('admin')->id(),
                'request_data' => $request->all(),
                'error' => $e->getMessage()
            ]);

            return redirect()->back()->with('error', 'An error occurred while creating the reward item. Please try again.');
        }
    }

    /**
     * Admin function to update reward item
     */
    public function adminUpdate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'required|string|max:500',
            'pointcost' => 'required|integer|min:1',
            'imageUrl' => 'nullable|string|max:500' // Updated to match adminStore
        ]);

        try {
            $rewardItem = RewardItem::findOrFail($id);
            
            $oldData = [
                'name' => $rewardItem->name,
                'pointcost' => $rewardItem->pointcost
            ];

            $rewardItem->update([
                'name' => $request->name,
                'description' => $request->description,
                'pointcost' => $request->pointcost,
                'imageUrl' => $request->imageUrl
            ]);

            // Log admin activity
            AuditLogController::logUserActivity(
                Auth::guard('admin')->id(),
                'Reward Item Updated',
                "Admin updated reward item: {$oldData['name']} → {$rewardItem->name} (Points: {$oldData['pointcost']} → {$rewardItem->pointcost})",
                null,
                null
            );

            return response()->json([
                'success' => true,
                'message' => 'Reward item updated successfully!'
            ]);

        } catch (\Exception $e) {
            Log::error('Error updating reward item: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating the reward item.'
            ], 500);
        }
    }

    /**
     * Admin function to delete reward item
     */
    public function adminDestroy($id)
    {
        try {
            $rewardItem = RewardItem::findOrFail($id);
            
            // Check if there are any claims for this reward item
            $claimsCount = RewardClaims::where('rewardItemID', $rewardItem->rewarditemID)->count();
            
            if ($claimsCount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => "Cannot delete this reward item. It has {$claimsCount} associated claims."
                ], 400);
            }

            $rewardName = $rewardItem->name;
            $rewardItem->delete();

            // Log admin activity
            AuditLogController::logUserActivity(
                Auth::guard('admin')->id(),
                'Reward Item Deleted',
                "Admin deleted reward item: {$rewardName}",
                null,
                null
            );

            return response()->json([
                'success' => true,
                'message' => 'Reward item deleted successfully!'
            ]);

        } catch (\Exception $e) {
            Log::error('Error deleting reward item: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while deleting the reward item.'
            ], 500);
        }
    }

    /**
     * Get reward item details for editing
     */
    public function adminEdit($id)
    {
        try {
            $rewardItem = RewardItem::findOrFail($id);
            
            return response()->json([
                'success' => true,
                'reward' => [
                    'id' => $rewardItem->rewarditemID,
                    'name' => $rewardItem->name,
                    'description' => $rewardItem->description,
                    'pointcost' => $rewardItem->pointcost,
                    'imageUrl' => $rewardItem->imageUrl
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Reward item not found.'
            ], 404);
        }
    }
    
    
    
    public function generateReport(Request $request)
{
    // Check if user is authenticated
    if (!Auth::check()) {
        return response()->json([
            'success' => false,
            'message' => 'Please login to generate report.'
        ], 401);
    }

    try {
        $user = Auth::user();
        
        // Get all claim history for the user
        $claimHistory = RewardClaims::with('rewardItem')
            ->where('userID', $user->userID)
            ->orderBy('claimDate', 'desc')
            ->get();
            
        // Calculate summary statistics
        $totalClaims = $claimHistory->count();
        $totalPointsSpent = $claimHistory->where('status', RewardClaims::STATUS_APPROVED)
            ->sum(function($claim) {
                return $claim->rewardItem ? $claim->rewardItem->pointcost : 0;
            });
        $pendingClaims = $claimHistory->where('status', RewardClaims::STATUS_PENDING)->count();
        $approvedClaims = $claimHistory->where('status', RewardClaims::STATUS_APPROVED)->count();
        $rejectedClaims = $claimHistory->where('status', RewardClaims::STATUS_REJECTED)->count();
        
        $data = [
            'user' => $user,
            'claimHistory' => $claimHistory,
            'totalClaims' => $totalClaims,
            'totalPointsSpent' => $totalPointsSpent,
            'pendingClaims' => $pendingClaims,
            'approvedClaims' => $approvedClaims,
            'rejectedClaims' => $rejectedClaims,
            'currentPoints' => $user->points ?? 0,
            'generatedDate' => Carbon::now()
        ];
        
        // Generate PDF
        $pdf = \PDF::loadView('rewards.report', $data);
        $pdf->setPaper('A4', 'portrait');
        
        // Check if this is for preview or download
        $action = $request->input('action', 'download');
        
        if ($action === 'preview') {
            // Log the report preview
            AuditLogController::logUserActivity(
                $user->userID,
                'Reward Report Previewed',
                "User {$user->username} previewed reward claim report. Total claims: {$totalClaims}",
                null,
                null
            );
            
            // Stream the PDF for inline preview
            return $pdf->stream('Reward_Report_Preview_' . $user->username . '.pdf');
        } else {
            // Log the report download
            AuditLogController::logUserActivity(
                $user->userID,
                'Reward Report Downloaded',
                "User {$user->username} downloaded reward claim report. Total claims: {$totalClaims}",
                null,
                null
            );
            
            // Download the PDF
            return $pdf->download('Reward_Report_' . $user->username . '_' . Carbon::now()->format('Y-m-d') . '.pdf');
        }
        
    } catch (\Exception $e) {
        Log::error('Error generating reward report: ' . $e->getMessage(), [
            'user_id' => Auth::id(),
            'error' => $e->getMessage()
        ]);

        return response()->json([
            'success' => false,
            'message' => 'An error occurred while generating the report. Please try again.'
        ], 500);
    }
}

public function previewReport(Request $request)
{
    // Check if user is authenticated
    if (!Auth::check()) {
        return redirect()->route('user.login')->with('error', 'Please login to access reports.');
    }

    try {
        $user = Auth::user();
        
        // Get all claim history for the user
        $claimHistory = RewardClaims::with('rewardItem')
            ->where('userID', $user->userID)
            ->orderBy('claimDate', 'desc')
            ->get();
            
        // Calculate summary statistics
        $totalClaims = $claimHistory->count();
        $totalPointsSpent = $claimHistory->where('status', RewardClaims::STATUS_APPROVED)
            ->sum(function($claim) {
                return $claim->rewardItem ? $claim->rewardItem->pointcost : 0;
            });
        $pendingClaims = $claimHistory->where('status', RewardClaims::STATUS_PENDING)->count();
        $approvedClaims = $claimHistory->where('status', RewardClaims::STATUS_APPROVED)->count();
        $rejectedClaims = $claimHistory->where('status', RewardClaims::STATUS_REJECTED)->count();
        
        $data = [
            'user' => $user,
            'claimHistory' => $claimHistory,
            'totalClaims' => $totalClaims,
            'totalPointsSpent' => $totalPointsSpent,
            'pendingClaims' => $pendingClaims,
            'approvedClaims' => $approvedClaims,
            'rejectedClaims' => $rejectedClaims,
            'currentPoints' => $user->points ?? 0,
            'generatedDate' => Carbon::now()
        ];
        
        // Generate PDF for preview
        $pdf = \PDF::loadView('rewards.report', $data);
        $pdf->setPaper('A4', 'portrait');
        
        // Log the report preview
        AuditLogController::logUserActivity(
            $user->userID,
            'Reward Report Previewed',
            "User {$user->username} previewed reward claim report. Total claims: {$totalClaims}",
            null,
            null
        );
        
        // Stream the PDF for inline preview
        return $pdf->stream('Reward_Report_Preview_' . $user->username . '.pdf');
        
    } catch (\Exception $e) {
        Log::error('Error previewing reward report: ' . $e->getMessage(), [
            'user_id' => Auth::id(),
            'error' => $e->getMessage()
        ]);

        return redirect()->back()->with('error', 'An error occurred while generating the report preview.');
    }
}


public function getClaimDetails($claimId)
{
    try {
        $claim = RewardClaims::with(['user', 'rewardItem', 'approvedBy'])
            ->findOrFail($claimId);
        
        return response()->json([
            'success' => true,
            'claim' => [
                'claimId' => $claim->claimId,
                'status' => $claim->status,
                'claimDate' => $claim->claimDate,
                'verified_at' => $claim->verified_at,
                'processed_at' => $claim->processed_at,
                'admin_notes' => $claim->admin_notes,
                'approved_by' => $claim->approved_by,
                'verification_attempts' => $claim->verification_attempts ?? 0,
                'verification_expires_at' => $claim->verification_expires_at,
                'verification_locked_until' => $claim->verification_locked_until,
                'verification_code' => $claim->verification_code, // Only for admin
                'user' => [
                    'userID' => $claim->user->userID,
                    'username' => $claim->user->username,
                    'userEmail' => $claim->user->userEmail,
                    'points' => $claim->user->points
                ],
                'reward_item' => [
                    'rewarditemID' => $claim->rewardItem->rewarditemID,
                    'name' => $claim->rewardItem->name,
                    'description' => $claim->rewardItem->description,
                    'pointcost' => $claim->rewardItem->pointcost
                ]
            ]
        ]);
        
    } catch (\Exception $e) {
        Log::error('Error fetching claim details: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Claim not found or error loading details.'
        ], 404);
    }
}

}