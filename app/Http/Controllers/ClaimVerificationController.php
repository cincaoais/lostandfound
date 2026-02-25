<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Controllers\AuditLogController;
use App\Models\Item;
use App\Models\User;
use App\Models\Claim;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Services\ClaimService;

class ClaimVerificationController extends Controller {

    /**
     * Display claim verification dashboard for admin
     */
    public function index(Request $request) {
        // Ensure admin is authenticated
        if (!auth()->guard('admin')->check()) {
            return redirect()->route('admin.login');
        }

        $query = Claim::with(['item.user', 'claimer', 'approvedBy', 'verifiedBy'])
                ->orderBy('created_at', 'desc');

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('item_type')) {
            $query->whereHas('item', function ($q) use ($request) {
                $q->where('itemType', $request->item_type);
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $Claims = $query->paginate(15);

        // Add computed properties to each claim for the frontend
        $Claims->getCollection()->transform(function ($claim) {
            $claim->status_color = $this->getStatusColor($claim->status);
            $claim->status_text = $this->getStatusText($claim->status);
            return $claim;
        });

        // Get statistics
        $stats = [
            'total_claims' => Claim::count(),
            'pending_claims' => Claim::where('status', 'pending')->count(),
            'approved_claims' => Claim::where('status', 'approved')->count(),
            'verified_claims' => Claim::where('status', 'verified')->count(),
            'rejected_claims' => Claim::where('status', 'rejected')->count(),
        ];

        return view('admin.claim.index', compact('Claims', 'stats'));
    }

    /**
     * Display QR verification page (accessed by scanning QR code)
     */
    public function showVerification($verificationCode) {
        $claim = Claim::where('verification_code', $verificationCode)
                ->with(['item.user', 'claimer', 'approvedBy'])
                ->first();

        if (!$claim) {
            abort(404, 'Invalid verification code');
        }

        // Check if QR code has expired
        if ($claim->expires_at && $claim->expires_at->isPast()) {
            return view('admin.claim.expired', compact('claim'));
        }

        // Check if already verified
        if ($claim->status === 'verified') {
            return view('admin.claim.already-verified', compact('claim'));
        }

        return view('admin.claim.verify', compact('claim'));
    }

    /**
     * Process QR code verification
     */
    
/**
 * Process QR code verification - FIXED VERSION
 */
public function processVerification(Request $request, $verificationCode) {
    $request->validate([
        'admin_username' => 'required|string',
        'admin_password' => 'required|string',
        'verification_notes' => 'nullable|string|max:500',
    ]);

    try {
        // Authenticate admin credentials
        $credentials = [
            'adminName' => $request->admin_username,
            'password' => $request->admin_password
        ];

        if (!auth()->guard('admin')->attempt($credentials)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid admin credentials.'
            ], 401);
        }

        $admin = auth()->guard('admin')->user();
        $claim = Claim::where('verification_code', $verificationCode)->first();

        if (!$claim) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid verification code.'
            ], 404);
        }

        // Check if expired
        if ($claim->expires_at && $claim->expires_at->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Verification code has expired.'
            ], 400);
        }

        // Check if already verified
        if ($claim->status === 'verified') {
            return response()->json([
                'success' => false,
                'message' => 'This claim has already been verified.'
            ], 400);
        }

        DB::beginTransaction();
        
        $item = $claim->item;
        $foundItemPoster = $item->user; // Get the user who posted the found item
        
        // *** CRITICAL FIX: Check the CURRENT itemType before changing it ***
        // If itemType is 'claimed', it means it was originally 'found' 
        // (since only 'found' items can be claimed and change to 'claimed')
        $wasOriginallyFoundItem = ($item->itemType === 'found') || ($item->itemType === 'claimed');
        
        Log::info('Verification - Item Status Check', [
            'item_id' => $item->itemID,
            'current_item_type' => $item->itemType,
            'was_originally_found' => $wasOriginallyFoundItem,
            'found_item_poster_id' => $foundItemPoster ? $foundItemPoster->userID : null,
            'claimer_id' => $claim->claimer->userID
        ]);

        // Update claim request to verified
        $claim->update([
            'status' => 'verified',
            'verified_by' => $admin->adminID,
            'verified_at' => now(),
            'verification_notes' => $request->verification_notes,
        ]);
        
        // Update item type to claimed (if not already)
        if ($item->itemType !== 'claimed') {
            $item->update(['itemType' => 'claimed']);
        }
        
        // === AWARD POINTS TO FOUND ITEM POSTER ===
        // Award points if:
        // 1. There is a found item poster
        // 2. The item was originally a 'found' item (current type is 'found' or 'claimed')
        // 3. The poster is not the same as the claimer (prevent self-claiming)
        if ($foundItemPoster && 
            $wasOriginallyFoundItem && 
            $foundItemPoster->userID !== $claim->claimer->userID) {
            
            try {
                // Award 15 points to the user who posted the found item
                $pointsAwarded = 15;
                $oldPoints = $foundItemPoster->points;
                $foundItemPoster->points += $pointsAwarded;
                $foundItemPoster->save();
                
                // Verify the points were actually updated
                $foundItemPoster->refresh(); // Reload from database
                $newPoints = $foundItemPoster->points;
                
                Log::info('Points awarded successfully', [
                    'found_item_poster_id' => $foundItemPoster->userID,
                    'found_item_poster_username' => $foundItemPoster->username,
                    'old_points' => $oldPoints,
                    'points_awarded' => $pointsAwarded,
                    'new_points' => $newPoints,
                    'item_id' => $item->itemID,
                    'item_type_was' => $wasOriginallyFoundItem ? 'found' : 'other',
                    'claim_id' => $claim->id,
                    'claimer_id' => $claim->claimer->userID
                ]);
                
                // Log the points award in audit
                AuditLogController::logUserActivity(
                    $foundItemPoster->userID,
                    'Points Awarded - Item Successfully Claimed',
                    "User {$foundItemPoster->username} awarded {$pointsAwarded} points for posting found item '{$item->description}' that was successfully claimed and verified. Previous points: {$oldPoints}, New points: {$newPoints}",
                    null,
                    $item->itemID
                );
                
                // Create notification for the found item poster
                \App\Models\Notification::create([
                    'userID' => $foundItemPoster->userID,
                    'message' => "Congratulations! You've earned {$pointsAwarded} points because your found item '{$item->description}' was successfully claimed by its rightful owner. Thank you for helping reunite people with their belongings!",
                    'timestamp' => now(),
                    'is_read' => false,
                    'data' => json_encode([
                        'type' => 'points_awarded',
                        'points_awarded' => $pointsAwarded,
                        'item_id' => $item->itemID,
                        'item_description' => $item->description,
                        'reason' => 'found_item_successfully_claimed',
                        'old_points' => $oldPoints,
                        'new_points' => $newPoints
                    ])
                ]);
                
            } catch (\Exception $e) {
                Log::error('Failed to award points for successful claim: ' . $e->getMessage(), [
                    'item_id' => $item->itemID,
                    'claim_id' => $claim->id,
                    'found_item_poster_id' => $foundItemPoster->userID,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                // Continue with verification even if points award fails
            }
        } else {
            // Log why points were not awarded for debugging
            Log::info('Points not awarded for claim verification', [
                'item_id' => $item->itemID,
                'claim_id' => $claim->id,
                'was_originally_found' => $wasOriginallyFoundItem,
                'has_found_item_poster' => $foundItemPoster ? true : false,
                'found_item_poster_id' => $foundItemPoster ? $foundItemPoster->userID : null,
                'claimer_id' => $claim->claimer->userID,
                'same_user_check' => $foundItemPoster ? ($foundItemPoster->userID === $claim->claimer->userID) : 'no_poster',
                'reason' => !$foundItemPoster ? 'no_poster' : 
                           (!$wasOriginallyFoundItem ? 'not_found_item' : 
                           ($foundItemPoster->userID === $claim->claimer->userID ? 'same_user' : 'unknown'))
            ]);
        }
        // === END POINTS AWARD ===
        
        // === ADD NOTIFICATIONS ===
        $currentTimestamp = now();
        
        // 1. Notify the claimer that their item has been verified and collected
        \App\Models\Notification::create([
            'userID' => $claim->claimer->userID,
            'message' => "Your claim for '{$item->description}' has been verified and the item has been successfully collected. Thank you for using our Lost & Found system!",
            'timestamp' => $currentTimestamp,
            'is_read' => false,
            'data' => json_encode([
                'type' => 'claim_verified',
                'claim_id' => $claim->id,
                'item_id' => $item->itemID,
                'verification_code' => $verificationCode,
                'verified_by_admin' => $admin->adminName,
                'verified_at' => $currentTimestamp->toISOString()
            ])
        ]);

        // 2. Notify the original item reporter if different from claimer
        if ($foundItemPoster && 
            $foundItemPoster->userID !== $claim->claimer->userID && 
            $wasOriginallyFoundItem) {
            
            \App\Models\Notification::create([
                'userID' => $foundItemPoster->userID,
                'message' => "Great news! The item '{$item->description}' you reported as found has been successfully claimed and collected by its rightful owner. Thank you for helping reunite people with their belongings!",
                'timestamp' => $currentTimestamp,
                'is_read' => false,
                'data' => json_encode([
                    'type' => 'item_successfully_claimed',
                    'claim_id' => $claim->id,
                    'item_id' => $item->itemID,
                    'claimed_by_user' => $claim->claimer->username,
                    'verified_at' => $currentTimestamp->toISOString()
                ])
            ]);
        }

        Log::info('Claim verification notifications created', [
            'claim_id' => $claim->id,
            'item_id' => $item->itemID,
            'claimer_id' => $claim->claimer->userID,
            'item_owner_id' => $foundItemPoster ? $foundItemPoster->userID : null,
            'verified_by' => $admin->adminName
        ]);
        // === END NOTIFICATIONS ===
        
        // Send verification confirmation email to claimer
        $this->sendVerificationConfirmationEmail($claim);

        AuditLogController::logAdminActivity(
            $admin->adminID,
            'Item Status Updated',
            "Item '{$item->description}' status changed to 'claimed' after claim verification by user {$claim->claimer->username}, and verified by Admin: {$admin->adminName}",
            $claim->claimer->userID,
            null,
            $item->itemID
        );

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Claim verification completed successfully. Item has been marked as collected.',
            'claim_id' => $claim->id
        ]);
        
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Failed to process verification: ' . $e->getMessage(), [
            'verification_code' => $verificationCode,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Failed to process verification: ' . $e->getMessage()
        ], 500);
    }
}


    /**
     * Generate unique verification code
     */
    private function generateVerificationCode() {
        do {
            $code = 'CLM-' . strtoupper(Str::random(8)) . '-' . now()->format('Ymd');
        } while (Claim::where('verification_code', $code)->exists());

        return $code;
    }

    /**
     * Generate QR code data
     */
    private function generateQRCodeData($claim, $verificationCode) {
        $verificationUrl = route('admin.claim.verify', $verificationCode);

        $qrData = [
            'verification_code' => $verificationCode,
            'claim_id' => $claim->id,
            'item_id' => $claim->item->itemID,
            'claimer_name' => $claim->claimer->username,
            'item_description' => $claim->item->description,
            'verification_url' => $verificationUrl,
            'expires_at' => $claim->expires_at?->toISOString(),
        ];

        return json_encode($qrData);
    }

    /**
     * Send approval email with QR code
     */
    private function sendApprovalEmail($claim) {
        try {
            // Generate the verification URL
            $verificationUrl = route('admin.claim.verify', $claim->verification_code);

            // Generate QR code as base64 image
            $qrCodeImage = null;
            try {
                // Use the correct QrCode syntax
                $qrCodeImage = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')
                        ->size(200)
                        ->margin(2)
                        ->errorCorrection('M')
                        ->generate($verificationUrl);

                // Convert to base64 for email embedding
                $qrCodeBase64 = base64_encode($qrCodeImage);
            } catch (\Exception $e) {
                Log::warning('Failed to generate QR code for email: ' . $e->getMessage());
                $qrCodeImage = null;
                $qrCodeBase64 = null;
            }

            Mail::send('emails.claim-approved', [
                'claim' => $claim,
                'qrCodeImage' => $qrCodeImage,
                'qrCodeBase64' => $qrCodeBase64 ?? null,
                'verificationUrl' => $verificationUrl
                    ], function ($message) use ($claim) {
                        $message->to($claim->claimer->userEmail)
                                ->subject('Claim Request Approved - ' . config('app.name', 'Lost & Found System'));
                    });
        } catch (\Exception $e) {
            Log::error('Failed to send approval email: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Send rejection email
     */
    private function sendRejectionEmail($claim) {
        try {
            Mail::send('emails.claim-rejected', compact('claim'), function ($message) use ($claim) {
                $message->to($claim->claimer->userEmail)
                        ->subject('Claim Request Update - ' . config('app.name', 'Lost & Found System'));
            });
        } catch (\Exception $e) {
            Log::error('Failed to send rejection email: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Send verification confirmation email
     */
    private function sendVerificationConfirmationEmail($claim) {
        try {
            Mail::send('emails.claim-verified', compact('claim'), function ($message) use ($claim) {
                $message->to($claim->claimer->userEmail)
                        ->subject('Item Collection Confirmed - ' . config('app.name', 'Lost & Found System'));
            });
        } catch (\Exception $e) {
            Log::error('Failed to send verification confirmation email: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get claim verification statistics for dashboard
     */
    public function getStats() {
        $stats = [
            'total_claims' => Claim::count(),
            'pending_claims' => Claim::where('status', 'pending')->count(),
            'approved_claims' => Claim::where('status', 'approved')->count(),
            'verified_claims' => Claim::where('status', 'verified')->count(),
            'rejected_claims' => Claim::where('status', 'rejected')->count(),
            'expired_claims' => Claim::where('expires_at', '<', now())
                    ->whereIn('status', ['approved'])
                    ->count(),
            'today_claims' => Claim::whereDate('created_at', today())->count(),
            'this_week_claims' => Claim::whereBetween('created_at', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])->count(),
        ];

        return response()->json($stats);
    }

//19/6/2025 11.50am

    /**
     * Get claim details for AJAX modal display
     */
    public function getClaimDetails($id) {
        try {
            // Ensure admin is authenticated
            if (!auth()->guard('admin')->check()) {
                return response()->json([
                            'success' => false,
                            'message' => 'Admin authentication required'
                                ], 401);
            }

            $claim = Claim::with(['item.user', 'claimer', 'approvedBy', 'verifiedBy'])
                    ->findOrFail($id);

            // Add computed properties for frontend
            $claim->status_color = $this->getStatusColor($claim->status);
            $claim->status_text = $this->getStatusText($claim->status);

            // Handle evidence_images safely - check if it's already an array or string
            $evidenceImages = [];
            if ($claim->evidence_images) {
                // Check if it's already an array (from JSON casting)
                if (is_array($claim->evidence_images)) {
                    $evidenceImages = $claim->evidence_images;
                } else {
                    // Try to decode as JSON string
                    $decoded = json_decode($claim->evidence_images, true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        $evidenceImages = $decoded;
                    } else {
                        // If not valid JSON, treat as comma-separated string
                        $evidenceImages = array_filter(array_map('trim', explode(',', $claim->evidence_images)));
                    }
                }
            }
            $claim->evidence_images = json_encode($evidenceImages);

            // Ensure item has image_url property
            if ($claim->item) {
                $claim->item->image_url = $claim->item->imageUrl ?? $claim->item->image_url ?? null;
            }

            return response()->json([
                        'success' => true,
                        'data' => $claim
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                        'success' => false,
                        'message' => 'Claim not found'
                            ], 404);
        } catch (\Exception $e) {
            Log::error('Failed to load claim details: ' . $e->getMessage(), [
                'claim_id' => $id,
                'admin_id' => auth()->guard('admin')->id(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                        'success' => false,
                        'message' => 'Failed to load claim details. Please try again.'
                            ], 500);
        }
    }

    /**
     * Get QR code for verification
     */
    public function getQRCode($id) {
        try {
            // Check if user is authenticated as admin
            if (!auth()->guard('admin')->check()) {
                return response()->json([
                            'success' => false,
                            'message' => 'Admin authentication required'
                                ], 401);
            }

            $claim = Claim::findOrFail($id);

            if (!$claim->verification_code) {
                return response()->json([
                            'success' => false,
                            'message' => 'No verification code found for this claim. Please approve the claim first.'
                                ], 400);
            }

            if ($claim->status !== 'approved') {
                return response()->json([
                            'success' => false,
                            'message' => 'QR code is only available for approved claims'
                                ], 400);
            }

            // Check if expired
            if ($claim->expires_at && $claim->expires_at->isPast()) {
                return response()->json([
                            'success' => false,
                            'message' => 'This QR code has expired'
                                ], 400);
            }

            $verificationUrl = route('admin.claim.verify', $claim->verification_code);

            return response()->json([
                        'success' => true,
                        'data' => [
                            'verification_url' => $verificationUrl,
                            'verification_code' => $claim->verification_code,
                            'claim_id' => $claim->id,
                            'expires_at' => $claim->expires_at ? $claim->expires_at->toISOString() : null
                        ]
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                        'success' => false,
                        'message' => 'Claim not found'
                            ], 404);
        } catch (\Exception $e) {
            Log::error('Failed to generate QR code: ' . $e->getMessage(), [
                'claim_id' => $id,
                'admin_id' => auth()->guard('admin')->id(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                        'success' => false,
                        'message' => 'Failed to generate QR code. Please try again.'
                            ], 500);
        }
    }

    public function show($id) {
        $claim = Claim::with(['item.user', 'claimer', 'approvedBy', 'verifiedBy'])
                ->findOrFail($id);

        return view('admin.claim.show', compact('claim'));
    }

    public function approve(Request $request, $id) {
    try {
        DB::beginTransaction();

        $claim = Claim::findOrFail($id);

        if ($claim->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Only pending claims can be approved'
            ], 400);
        }

        // Use ClaimService to handle approval and auto-linking
        $claimService = new ClaimService();
        $claimService->approveClaim($claim);

        // Generate verification code
        $verificationCode = $this->generateVerificationCode();

        $claim->update([
            'verification_code' => $verificationCode,
            'expires_at' => now()->addDays(7), // QR code expires in 7 days
            'admin_notes' => $request->admin_notes,
        ]);

        // Send approval email with QR code
        $this->sendApprovalEmail($claim);

        // Log the approval
        $admin = auth()->guard('admin')->user();
        AuditLogController::logAdminActivity(
            $admin->adminID,
            'Claim Request Approved',
            "Admin approved claim request ID: {$claim->id} for item '{$claim->item->description}' by user {$claim->claimer->username}",
            $claim->claimer->userID,
            null,
            $claim->item->itemID
        );

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Claim approved successfully. Email sent to claimer with QR code. Items auto-linked if matching lost item found.'
        ]);
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Failed to approve claim: ' . $e->getMessage(), [
            'claim_id' => $id,
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Failed to approve claim: ' . $e->getMessage()
        ], 500);
    }
}

    public function reject(Request $request, $id) {
        try {
            DB::beginTransaction();

            $request->validate([
                'rejection_reason' => 'required|string|max:1000'
            ]);

            $claim = Claim::findOrFail($id);

            if ($claim->status !== 'pending') {
                return response()->json([
                            'success' => false,
                            'message' => 'Only pending claims can be rejected'
                                ], 400);
            }

            $claim->update([
                'status' => 'rejected',
                'rejection_reason' => $request->rejection_reason,
                'approved_at' => now(),
                'approved_by' => auth()->guard('admin')->user()->adminID,
            ]);

            // Send rejection email to claimer
            $this->sendRejectionEmail($claim);

            // Log the rejection
            $admin = auth()->guard('admin')->user();
            AuditLogController::logAdminActivity(
                    $admin->adminID, // Changed from $admin->id to $admin->adminID
                    'Claim Request Rejected',
                    "Admin rejected claim request ID: {$claim->id} for item '{$claim->item->description}' by user {$claim->claimer->username}. Reason: {$request->rejection_reason}", // Changed userName to username
                    $claim->claimer->userID, // Changed from id to userID
                    null,
                    $claim->item->itemID  // Changed from id to itemID
            );

            DB::commit();

            return response()->json([
                        'success' => true,
                        'message' => 'Claim rejected successfully. Email sent to claimer.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to reject claim: ' . $e->getMessage(), [
                'claim_id' => $id,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                        'success' => false,
                        'message' => 'Failed to reject claim: ' . $e->getMessage()
                            ], 500);
        }
    }

    private function getStatusColor($status) {
        return match ($status) {
            'pending' => 'yellow',
            'approved' => 'blue',
            'verified' => 'green',
            'rejected' => 'red',
            'expired' => 'gray',
            default => 'gray'
        };
    }

    private function getStatusText($status) {
        return match ($status) {
            'pending' => 'Pending Review',
            'approved' => 'Approved - Awaiting Collection',
            'verified' => 'Verified & Collected',
            'rejected' => 'Rejected',
            'expired' => 'Expired',
            default => 'Unknown'
        };
    }
}
