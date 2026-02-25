<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\AuditLogController;
use App\Models\Blacklist;
use App\Models\User;
use App\Services\BlacklistService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BlacklistController extends Controller
{
    protected $blacklistService;

    public function __construct(BlacklistService $blacklistService)
    {
        $this->blacklistService = $blacklistService;
    }

    /**
     * Display blacklist management page
     */
    // In your BlacklistController@index method

public function index(Request $request)
    {
        $status = $request->get('status', 'active'); // Default to 'active' instead of 'all'
        $type = $request->get('type', 'all');
        $search = $request->get('search', '');

        // Build the query
        $query = Blacklist::with(['user', 'createdBy']);

        // Status filtering - exclude inactive by default
        if ($status === 'active') {
            $query->where('status', 'active');
        } elseif ($status === 'appealed') {
            $query->where('status', 'appealed');
        } elseif ($status === 'all_including_inactive') {
            // Show all statuses including inactive
            // No additional where clause needed
        } else {
            // Default: only show active and appealed (exclude inactive)
            $query->whereIn('status', ['active', 'appealed']);
        }

        // Type filtering
        if ($type !== 'all') {
            $query->where('type', $type);
        }

        // Search filtering
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('email', 'like', "%{$search}%")
                  ->orWhere('reason', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('username', 'like', "%{$search}%");
                  });
            });
        }

        $blacklistEntries = $query->orderBy('created_at', 'desc')->paginate(10);

        // Update stats to exclude inactive from main counts
        $stats = [
            'total' => Blacklist::whereIn('status', ['active', 'appealed'])->count(),
            'active' => Blacklist::where('status', 'active')->count(),
            'inactive' => Blacklist::where('status', 'inactive')->count(),
            'appealed' => Blacklist::where('status', 'appealed')->count(),
            'expired' => Blacklist::where('status', 'active')
                                 ->where('expiry_date', '<', now())
                                 ->count(),
        ];

        // Your existing flagged users logic
        $flaggedUsers = []; // Replace with your actual flagged users logic

        return view('admin.blacklist.index', compact(
            'blacklistEntries', 
            'stats', 
            'status', 
            'type', 
            'search',
            'flaggedUsers'
        ));
    }


    /**
     * Show form to add user to blacklist
     */
    public function create(Request $request)
    {
        $userId = $request->get('user_id');
        $user = null;

        if ($userId) {
            $user = User::find($userId);
        }

        return view('admin.blacklist.create', compact('user'));
    }

    /**
     * Store new blacklist entry
     */
    public function store(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,userID',
        'blacklist_type' => 'required|in:complaint_abuse,false_claims,harassment,fraud,system_abuse',
        'reason' => 'required|string|max:1000',
        'expiry_date' => 'nullable|date|after:today',
        'evidence_url' => 'nullable|url',
        'evidence_base64' => 'nullable|string', // Add validation for base64
    ]);

    try {
        DB::beginTransaction();

        $user = User::findOrFail($request->user_id);

        // Check if user is already blacklisted
        $existingEntry = $this->blacklistService->isBlacklisted(
            $user->userID,
            $user->userEmail
        );

        if ($existingEntry) {
            return back()->with('error', 'User is already blacklisted.');
        }

        // Handle evidence file upload
        $evidenceFilePath = null;
        if ($request->filled('evidence_base64')) {
            $evidenceFilePath = $this->saveEvidenceFile($request->evidence_base64, $user->userID);
        }

        // Add to blacklist
        $blacklistEntry = $this->blacklistService->addToBlacklist(
            [
                'userID' => $user->userID,
                'email' => $user->userEmail,
                'phone' => $user->userPhone ?? null,
                'ip_address' => null
            ],
            $request->blacklist_type,
            $request->reason,
            Auth::guard('admin')->id(),
            $request->expiry_date,
            $request->evidence_url,
            $evidenceFilePath // Pass the file path
        );

        // Log the action
        AuditLogController::logUserActivity(
            Auth::guard('admin')->id(),
            'User Blacklisted',
            "Admin blacklisted user {$user->username} (ID: {$user->userID}). Type: {$request->blacklist_type}. Reason: {$request->reason}",
            null,
            null
        );

        DB::commit();

        return redirect()->route('admin.blacklist.index')
            ->with('success', "User {$user->username} has been added to the blacklist successfully.");

    } catch (\Exception $e) {
        DB::rollback();
        Log::error('Error adding user to blacklist: ' . $e->getMessage());
        return back()->withInput()->with('error', 'An error occurred while adding the user to blacklist.');
    }
}


private function saveEvidenceFile($base64Data, $userId)
{
    try {
        // Extract file data and extension
        if (preg_match('/^data:image\/(\w+);base64,/', $base64Data, $type)) {
            $base64Data = substr($base64Data, strpos($base64Data, ',') + 1);
            $type = strtolower($type[1]); // jpg, png, gif
            
            if (!in_array($type, ['jpg', 'jpeg', 'png', 'gif'])) {
                throw new \Exception('Invalid image type');
            }
        } else {
            throw new \Exception('Invalid base64 string');
        }

        $base64Data = base64_decode($base64Data);

        if ($base64Data === false) {
            throw new \Exception('Base64 decode failed');
        }

        // Create directory if it doesn't exist
        $directory = storage_path('app/public/blacklist-evidence');
        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }

        // Generate unique filename
        $filename = 'evidence_' . $userId . '_' . time() . '.' . $type;
        $filePath = $directory . '/' . $filename;

        // Save file
        if (file_put_contents($filePath, $base64Data)) {
            return 'blacklist-evidence/' . $filename;
        } else {
            throw new \Exception('Failed to save file');
        }

    } catch (\Exception $e) {
        Log::error('Error saving evidence file: ' . $e->getMessage());
        throw $e;
    }
}

    /**
     * Show blacklist entry details
     */
    
public function show($blacklistId)
{
    try {
        $blacklistEntry = Blacklist::with(['user', 'createdBy', 'complaints'])->findOrFail($blacklistId);
        
        // Get user's complaint history
        $userComplaints = $blacklistEntry->user ? $blacklistEntry->user->complaints()
            ->orderBy('dateSubmit', 'desc')
            ->paginate(10) : collect();

        // Get suspicious activity patterns
        $suspiciousPatterns = $this->blacklistService->detectSuspiciousActivity($blacklistEntry->userID);

        // IMPORTANT: Check if this is an AJAX request for modal
        if (request()->ajax()) {
            // Return ONLY the modal content, not the full page
            return response()->json([
                'success' => true,
                'html' => view('admin.blacklist.modal-content', compact(
                    'blacklistEntry',
                    'userComplaints',
                    'suspiciousPatterns'
                ))->render()
            ]);
        }

        // Return full page for direct access
        return view('admin.blacklist.show', compact(
            'blacklistEntry',
            'userComplaints',
            'suspiciousPatterns'
        ));
        
    } catch (\Exception $e) {
        \Log::error('Error in BlacklistController@show: ' . $e->getMessage(), [
            'blacklist_id' => $blacklistId,
            'line' => $e->getLine(),
            'file' => $e->getFile()
        ]);
        
        if (request()->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading blacklist details: ' . $e->getMessage()
            ], 500);
        }
        
        return back()->with('error', 'Error loading blacklist details.');
    }
}

// 2. ADD this new method to BlacklistController.php

/**
 * Get appeal data with message for modal
 */
public function getAppealData($blacklistId)
{
    try {
        $blacklistEntry = Blacklist::with('user')->findOrFail($blacklistId);
        
        return response()->json([
            'success' => true,
            'blacklist_id' => $blacklistEntry->blacklistID,
            'status' => $blacklistEntry->status,
            'appeal_reason' => $blacklistEntry->appeal_reason ?? '',
            'appeal_date' => $blacklistEntry->appeal_date ? $blacklistEntry->appeal_date->format('M d, Y H:i') : null,
            'user' => [
                'username' => $blacklistEntry->user->username ?? 'Unknown',
                'email' => $blacklistEntry->email
            ]
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to fetch appeal data.'
        ], 500);
    }
}

    /**
     * Remove user from blacklist
     */
    public function destroy($blacklistId)
    {
        try {
            $blacklistEntry = Blacklist::with('user')->findOrFail($blacklistId);
            
            $this->blacklistService->removeFromBlacklist(
                $blacklistId,
                Auth::guard('admin')->id()
            );

            // Log the action
            AuditLogController::logUserActivity(
                Auth::guard('admin')->id(),
                'User Removed from Blacklist',
                "Admin removed user {$blacklistEntry->user->username} (ID: {$blacklistEntry->userID}) from blacklist",
                null,
                null
            );

            return response()->json([
                'success' => true,
                'message' => 'User has been removed from blacklist successfully.'
            ]);

        } catch (\Exception $e) {
            Log::error('Error removing user from blacklist: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while removing the user from blacklist.'
            ], 500);
        }
    }

    /**
     * Handle blacklist appeals
     */
    public function handleAppeal(Request $request, $blacklistId)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'admin_notes' => 'nullable|string|max:500'
        ]);

        try {
            $blacklistEntry = Blacklist::with('user')->findOrFail($blacklistId);

            // Check if entry is in appealed status
            if ($blacklistEntry->status !== Blacklist::STATUS_APPEALED) {
                return response()->json([
                    'success' => false,
                    'message' => 'This entry is not in appealed status.'
                ], 400);
            }

            if ($request->action === 'approve') {
                // Approve appeal - remove from blacklist using service
                $this->blacklistService->approveAppeal(
                    $blacklistId,
                    Auth::guard('admin')->id(),
                    $request->admin_notes
                );

                $message = "Appeal approved and user removed from blacklist";
                $logMessage = "Admin approved blacklist appeal for user {$blacklistEntry->user->username}. User can now access all features.";
                
            } else {
                // Reject appeal - keep blacklisted using service
                $this->blacklistService->rejectAppeal(
                    $blacklistId,
                    Auth::guard('admin')->id(),
                    $request->admin_notes
                );

                $message = "Appeal rejected - user remains blacklisted";
                $logMessage = "Admin rejected blacklist appeal for user {$blacklistEntry->user->username}. Restrictions remain in place.";
            }

            // Log the action
            AuditLogController::logUserActivity(
                Auth::guard('admin')->id(),
                'Blacklist Appeal Processed',
                $logMessage . " Admin notes: " . ($request->admin_notes ?? 'None'),
                null,
                null
            );

            return response()->json([
                'success' => true,
                'message' => $message
            ]);

        } catch (\Exception $e) {
            Log::error('Error handling blacklist appeal: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing the appeal.'
            ], 500);
        }
    }

    /**
     * Bulk blacklist users from flagged list
     */
    public function bulkBlacklist(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,userID',
            'blacklist_type' => 'required|in:complaint_abuse,false_claims,harassment,fraud,system_abuse',
            'reason' => 'required|string|max:1000'
        ]);

        try {
            DB::beginTransaction();

            $blacklistedCount = 0;
            $skippedCount = 0;

            foreach ($request->user_ids as $userId) {
                $user = User::find($userId);
                if (!$user) continue;

                // Check if already blacklisted
                $existingEntry = $this->blacklistService->isBlacklisted(
                    $user->userID,
                    $user->userEmail
                );

                if ($existingEntry) {
                    $skippedCount++;
                    continue;
                }

                // Add to blacklist
                $this->blacklistService->addToBlacklist(
                    [
                        'userID' => $user->userID,
                        'email' => $user->userEmail,
                        'phone' => $user->userPhone ?? null,
                        'ip_address' => null
                    ],
                    $request->blacklist_type,
                    $request->reason,
                    Auth::guard('admin')->id()
                );

                $blacklistedCount++;
            }

            // Log the bulk action
            AuditLogController::logUserActivity(
                Auth::guard('admin')->id(),
                'Bulk Blacklist Action',
                "Admin blacklisted {$blacklistedCount} users. Skipped {$skippedCount} already blacklisted users. Type: {$request->blacklist_type}",
                null,
                null
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Successfully blacklisted {$blacklistedCount} users. {$skippedCount} users were already blacklisted."
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error in bulk blacklist operation: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred during the bulk blacklist operation.'
            ], 500);
        }
    }

    /**
     * Export blacklist data
     */
    public function export()
    {
        $blacklistEntries = Blacklist::with(['user', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->get();

        $csvData = [];
        $csvData[] = [
            'ID',
            'User ID',
            'Username',
            'Email',
            'Type',
            'Reason',
            'Status',
            'Created Date',
            'Expiry Date',
            'Created By'
        ];

        foreach ($blacklistEntries as $entry) {
            $csvData[] = [
                $entry->blacklistID,
                $entry->userID,
                $entry->user->username ?? 'N/A',
                $entry->email,
                ucwords(str_replace('_', ' ', $entry->blacklist_type)),
                $entry->reason,
                ucfirst($entry->status),
                $entry->created_at->format('Y-m-d H:i:s'),
                $entry->expiry_date ? $entry->expiry_date->format('Y-m-d') : 'Permanent',
                $entry->createdBy->adminName ?? 'System'
            ];
        }

        $filename = 'blacklist_export_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($csvData) {
            $file = fopen('php://output', 'w');
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Run automated suspicious activity detection
     */
    public function runDetection()
    {
        try {
            $flaggedUsers = $this->blacklistService->autoFlagSuspiciousUsers();
            $cleanedUp = $this->blacklistService->cleanupExpiredEntries();

            return response()->json([
                'success' => true,
                'message' => "Detection completed. Found {" . count($flaggedUsers) . "} flagged users. Cleaned up {$cleanedUp} expired entries.",
                'flagged_users' => $flaggedUsers
            ]);

        } catch (\Exception $e) {
            Log::error('Error running automated detection: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while running automated detection.'
            ], 500);
        }
    }
    
    public function clearFlags(Request $request)
{
    try {
        $action = $request->get('action', 'all');
        
        switch ($action) {
            case 'all':
                // Clear all flagged complaints
                \App\Models\Complaint::where('blacklist_status', 'flagged')
                    ->update(['blacklist_status' => 'clean']);
                $message = 'All flagged complaints have been cleared';
                break;
                
            case 'resolved':
                // Clear only resolved/closed flagged complaints
                \App\Models\Complaint::where('blacklist_status', 'flagged')
                    ->whereIn('status', ['resolved', 'closed'])
                    ->update(['blacklist_status' => 'clean']);
                $message = 'Flagged status cleared for resolved complaints';
                break;
                
            case 'old':
                // Clear flagged complaints older than 30 days
                \App\Models\Complaint::where('blacklist_status', 'flagged')
                    ->where('dateSubmit', '<', now()->subDays(30))
                    ->update(['blacklist_status' => 'clean']);
                $message = 'Flagged status cleared for old complaints';
                break;
        }
        
        return response()->json([
            'success' => true,
            'message' => $message
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error clearing flags: ' . $e->getMessage()
        ], 500);
    }
}
}