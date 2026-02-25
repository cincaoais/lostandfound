<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Controllers\AuditLogController;
use App\Models\Complaint;
use App\Models\User;
use App\Services\BlacklistService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ComplaintController extends Controller
{
    protected $blacklistService;

    public function __construct(BlacklistService $blacklistService)
    {
        $this->blacklistService = $blacklistService;
    }

    /**
     * Display complaint form for users
     */
    public function create()
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('user.login')->with('error', 'Please login to submit a complaint.');
        }

        $user = Auth::user();

        // NEW: Check if user has pending or in-progress complaints
        $pendingComplaint = Complaint::where('userID', $user->userID)
            ->whereIn('status', [Complaint::STATUS_PENDING, Complaint::STATUS_IN_PROGRESS])
            ->first();

        if ($pendingComplaint) {
            return view('complaints.pending-complaint', [
                'pending_complaint' => $pendingComplaint
            ]);
        }

        return view('complaints.create');
    }

    /**
     * Store a new complaint
     */
    public function store(Request $request)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('user.login')->with('error', 'Please login to submit a complaint.');
        }

        $user = Auth::user();
        $ipAddress = $request->ip();

        // NEW: Check if user has pending or in-progress complaints
        $pendingComplaint = Complaint::where('userID', $user->userID)
            ->whereIn('status', [Complaint::STATUS_PENDING, Complaint::STATUS_IN_PROGRESS])
            ->first();

        if ($pendingComplaint) {
            return redirect()->route('complaints.create')->with('error', 'You already have a pending complaint. Please wait for it to be resolved before submitting a new one.');
        }

        $request->validate([
            'subject' => 'required|string|max:100',
            'description' => 'required|string|max:500',
            'reason' => 'required|string|in:service,lost_item,found_item,system,other'
        ]);

        try {
            DB::beginTransaction();

            // Create the complaint
            $complaint = Complaint::create([
                'userID' => $user->userID,
                'subject' => $request->subject,
                'description' => $request->description,
                'reason' => $request->reason,
                'dateSubmit' => Carbon::now('Asia/Kuala_Lumpur'),
                'status' => Complaint::STATUS_PENDING,
                'blacklist_checked' => true,
                'blacklist_status' => 'clean'
            ]);

            // Check for suspicious activity patterns
            $suspiciousPatterns = $this->blacklistService->detectSuspiciousActivity($user->userID);
            
            if (!empty($suspiciousPatterns)) {
                Log::warning("Suspicious complaint activity detected", [
                    'user_id' => $user->userID,
                    'complaint_id' => $complaint->complaintID,
                    'patterns' => $suspiciousPatterns
                ]);

                // Flag for admin review if high severity
                $highSeverityPatterns = array_filter($suspiciousPatterns, function($pattern) {
                    return $pattern['severity'] === 'high';
                });

                if (!empty($highSeverityPatterns)) {
                    $complaint->update(['blacklist_status' => 'flagged']);
                }
            }

            // Log the complaint submission
            AuditLogController::logUserActivity(
                $user->userID,
                'Complaint Submitted',
                "User {$user->username} submitted a complaint: {$request->subject}. Complaint ID: {$complaint->complaintID}. Blacklist status: clean",
                null,
                null
            );

            DB::commit();

            return redirect()->route('complaints.success')->with('success', 'Your complaint has been submitted successfully. We will review it and get back to you soon.');

        } catch (\Exception $e) {
            DB::rollback();
            
            // Enhanced error logging
            Log::error('Error submitting complaint: ' . $e->getMessage(), [
                'user_id' => $user->userID,
                'request_data' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->withInput()->with('error', 'An error occurred while submitting your complaint. Please try again. Error: ' . $e->getMessage());
        }
    }

    /**
     * Show blocked user page
     */
    public function blocked()
    {
        if (!Auth::check()) {
            return redirect()->route('user.login');
        }

        $user = Auth::user();
        $blacklistEntry = $this->blacklistService->isBlacklisted(
            $user->userID,
            $user->userEmail,
            $user->userPhone ?? null,
            request()->ip()
        );

        return view('complaints.blocked', [
            'blacklist_entry' => $blacklistEntry
        ]);
    }

    /**
     * Submit blacklist appeal
     */
    public function submitAppeal(Request $request)
    {
        $request->validate([
            'blacklist_id' => 'required|exists:blacklist,blacklistID',
            'appeal_reason' => 'required|string|max:1000'
        ]);

        try {
            $this->blacklistService->processAppeal(
                $request->blacklist_id,
                $request->appeal_reason
            );

            return redirect()->back()->with('success', 'Your appeal has been submitted successfully. We will review it and contact you soon.');

        } catch (\Exception $e) {
            Log::error('Error submitting blacklist appeal: ' . $e->getMessage());
            return back()->with('error', 'An error occurred while submitting your appeal. Please try again.');
        }
    }

    /**
     * Show success page after complaint submission
     */
    public function success()
    {
        return view('complaints.success');
    }

    /**
     * Show user's complaint history
     */
    public function userComplaints()
    {
        if (!Auth::check()) {
            return redirect()->route('user.login')->with('error', 'Please login to view your complaints.');
        }

        $complaints = Complaint::where('userID', Auth::user()->userID)
            ->orderBy('dateSubmit', 'desc')
            ->paginate(10);

        return view('complaints.user-history', compact('complaints'));
    }

    /**
     * Admin view - Display all complaints
     */
    public function adminIndex(Request $request)
    {
        $status = $request->get('status', 'all');
        $blacklistStatus = $request->get('blacklist_status');
        
        $query = Complaint::with(['user', 'resolvedBy'])
            ->orderBy('dateSubmit', 'desc');
        
        // Existing status filter
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        
        // Add blacklist status filter
        if ($blacklistStatus) {
            $query->where('blacklist_status', $blacklistStatus);
        }
        
        $complaints = $query->paginate(20);
        
        // Get counts for tabs
        $allComplaintsCount = Complaint::count();
        $pendingComplaintsCount = Complaint::where('status', Complaint::STATUS_PENDING)->count();
        $inProgressComplaintsCount = Complaint::where('status', Complaint::STATUS_IN_PROGRESS)->count();
        $resolvedComplaintsCount = Complaint::where('status', Complaint::STATUS_RESOLVED)->count();
        $closedComplaintsCount = Complaint::where('status', Complaint::STATUS_CLOSED)->count();
        $flaggedComplaintsCount = Complaint::where('blacklist_status', 'flagged')->count();
        
        return view('admin.complaints.index', compact(
            'complaints', 
            'status',
            'blacklistStatus',
            'allComplaintsCount',
            'pendingComplaintsCount', 
            'inProgressComplaintsCount',
            'resolvedComplaintsCount',
            'closedComplaintsCount',
            'flaggedComplaintsCount'
        ));
    }

    /**
     * Admin update complaint status
     */
    public function updateStatus(Request $request, $complaintId)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,resolved,closed',
            'admin_response' => 'nullable|string|max:1000'
        ]);

        try {
            $complaint = Complaint::with(['user'])->findOrFail($complaintId);
            
            $oldStatus = $complaint->status;
            $complaint->status = $request->status;
            $complaint->admin_response = $request->admin_response;
            
            // If resolving or closing, set resolved details
            if (in_array($request->status, ['resolved', 'closed'])) {
                $complaint->resolved_at = Carbon::now();
                $complaint->resolved_by = Auth::guard('admin')->id();
            }
            
            $complaint->save();

            // Log the status change
            AuditLogController::logUserActivity(
                Auth::guard('admin')->id(),
                'Complaint Status Updated',
                "Admin updated complaint #{$complaintId} status from '{$oldStatus}' to '{$request->status}'. User: {$complaint->user->username}. Response: {$request->admin_response}",
                null,
                null
            );

            return response()->json([
                'success' => true,
                'message' => "Complaint status updated to {$request->status} successfully.",
                'new_status' => $request->status
            ]);

        } catch (\Exception $e) {
            Log::error('Error updating complaint status: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating the complaint status.'
            ], 500);
        }
    }

    /**
     * Admin view complaint details
     */
    public function show($complaintId)
    {
        $complaint = Complaint::with(['user', 'resolvedBy'])->findOrFail($complaintId);
        
        return view('admin.complaints.show', compact('complaint'));
    }

    /**
     * Admin analytics for complaints
     */
    public function adminAnalytics()
    {
        $analytics = [
            'total_complaints' => Complaint::count(),
            'pending_complaints' => Complaint::where('status', Complaint::STATUS_PENDING)->count(),
            'in_progress_complaints' => Complaint::where('status', Complaint::STATUS_IN_PROGRESS)->count(),
            'resolved_complaints' => Complaint::where('status', Complaint::STATUS_RESOLVED)->count(),
            'closed_complaints' => Complaint::where('status', Complaint::STATUS_CLOSED)->count(),
            'recent_complaints' => Complaint::with(['user'])
                ->orderBy('dateSubmit', 'desc')
                ->limit(10)
                ->get(),
            'monthly_complaints' => Complaint::selectRaw('DATE_FORMAT(dateSubmit, "%Y-%m") as month, COUNT(*) as count')
                ->groupBy('month')
                ->orderBy('month', 'desc')
                ->limit(6)
                ->get(),
            'complaints_by_user' => Complaint::select('userID')
                ->selectRaw('COUNT(*) as complaint_count')
                ->with('user')
                ->groupBy('userID')
                ->orderBy('complaint_count', 'desc')
                ->limit(10)
                ->get(),
            'blacklist_stats' => $this->blacklistService->getBlacklistStats(),
            'flagged_complaints' => Complaint::where('blacklist_status', 'flagged')->count(),
            'blocked_complaints' => Complaint::where('blacklist_status', 'blocked')->count()
        ];

        return view('admin.complaints.analytics', compact('analytics'));
    }
    
    public function clearFlag($complaintId)
    {
        try {
            $complaint = Complaint::findOrFail($complaintId);
            
            // Update blacklist status from 'flagged' to 'clean'
            $complaint->update(['blacklist_status' => 'clean']);
            
            // Log the action
            AuditLogController::logUserActivity(
                Auth::guard('admin')->id(),
                'Complaint Flag Cleared',
                "Admin cleared flagged status from complaint #{$complaintId} by {$complaint->user->username}",
                null,
                null
            );
            
            return response()->json([
                'success' => true,
                'message' => 'Flag cleared successfully'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error clearing complaint flag: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error clearing flag'
            ], 500);
        }
    }
}