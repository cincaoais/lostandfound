<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Admin;
use App\Models\User;
use App\Models\Item;
use App\Models\Status;
use App\Models\Complaint;
use App\Models\Claim;
use App\Models\AuditLog;
use App\Models\Notification;
use App\Models\RewardItem;
use App\Models\RewardClaims;
use Illuminate\Foundation\Auth\ThrottlesLogins;
use Illuminate\Support\Facades\Log;
use App\Models\LiveChatSession;
use App\Models\AgentAvailability;
use Carbon\Carbon;

class AdminLoginController extends Controller {

    use ThrottlesLogins;

    protected $redirectTo = '/admin/homepage';

    public function __construct() {
        $this->middleware('guest:admin')->except(['logout', 'showLogoutForm', 'homepage', 'dashboard']);
    }

    public function showLoginForm(): View {
        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse {
        $this->validateLogin($request);

        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);
            return $this->sendLockoutResponse($request);
        }

        $admin = Admin::where('adminEmail', $request->email)->first();

        if ($admin && Hash::check($request->password, $admin->adminPassword)) {
            Auth::guard('admin')->login($admin, $request->boolean('remember'));

            $request->session()->regenerate();
            $this->clearLoginAttempts($request);

            try {
                AuditLogController::logAdminActivity(
                        $admin->adminID,
                        'Admin Login',
                        "Admin {$admin->adminName} ({$admin->adminEmail}) logged in successfully from IP: " . $request->ip()
                );
                Log::info('Admin login audit logged', ['admin_id' => $admin->adminID, 'email' => $admin->adminEmail]);
            } catch (\Exception $e) {
                Log::error('Failed to log admin login: ' . $e->getMessage(), ['admin_id' => $admin->adminID]);
            }

            return redirect()->route('admin.homepage')->with('success', 'Welcome back, Admin!');
        }

        $this->incrementLoginAttempts($request);

        try {
            AuditLogController::logSystemActivity(
                    'Failed Admin Login',
                    "Failed login attempt for email: {$request->email} from IP: " . $request->ip()
            );
        } catch (\Exception $e) {
            Log::error('Failed to log admin login failure: ' . $e->getMessage());
        }

        return back()->withErrors([
                    'email' => 'The provided credentials do not match our records.',
                ])->onlyInput('email')->with('error', 'Invalid login credentials');
    }

    public function logout(Request $request): RedirectResponse {
        $admin = Auth::guard('admin')->user();

        if ($admin) {
            try {
                AuditLogController::logAdminActivity(
                        $admin->adminID,
                        'Admin Logout',
                        "Admin {$admin->adminName} ({$admin->adminEmail}) logged out from IP: " . $request->ip()
                );
                Log::info('Admin logout audit logged', ['admin_id' => $admin->adminID, 'email' => $admin->adminEmail]);
            } catch (\Exception $e) {
                Log::error('Failed to log admin logout: ' . $e->getMessage(), ['admin_id' => $admin->adminID]);
            }
        }

        Auth::guard('admin')->logout();
        $request->session()->regenerateToken();

        return redirect('/')->with('status', 'Successfully logged out!');
    }

    private function getDashboardStats(): array {
        try {
            $now = Carbon::now();
            $weekAgo = $now->copy()->subWeek();
            $monthAgo = $now->copy()->subMonth();

            // Items statistics - including claimed items
            $totalLostItems = Item::where('itemType', 'lost')->count();
            $totalFoundItems = Item::where('itemType', 'found')->count();
            $totalClaimedItems = Item::where('itemType', 'claimed')->count(); // NEW
            // Weekly changes
            $lostItemsThisWeek = Item::where('itemType', 'lost')
                    ->where('created_at', '>=', $weekAgo)
                    ->count();
            $foundItemsThisWeek = Item::where('itemType', 'found')
                    ->where('created_at', '>=', $weekAgo)
                    ->count();
            $claimedItemsThisWeek = Item::where('itemType', 'claimed') // NEW
                    ->where('updated_at', '>=', $weekAgo) // Use updated_at for claimed items
                    ->count();

            // Get pending items - items without status or found items waiting to be claimed
            $pendingItems = Item::where('itemType', 'found')->count(); // Found items waiting to be claimed
            // Claims statistics
            $totalClaims = Claim::count();
            $pendingClaims = Claim::where('status', 'pending')->count();
            $approvedClaims = Claim::where('status', 'approved')->count();
            $verifiedClaims = Claim::where('status', 'verified')->count();
            $completedClaims = Claim::where('status', 'completed')->count();

            // Complaints statistics
            $totalComplaints = Complaint::count();
            $pendingComplaints = Complaint::where('status', 'pending')->count();
            $complaintsToday = Complaint::whereDate('dateSubmit', $now->toDateString())->count();

            // User statistics
            $totalUsers = User::count();
            $activeUsers = User::where('userStatus', 'active')
                    ->orWhere('userStatus', 'Active')
                    ->count();
            $newUsersThisMonth = User::where('created_at', '>=', $monthAgo)->count();

            return [
                'lostItems' => [
                    'total' => $totalLostItems,
                    'weeklyChange' => $lostItemsThisWeek,
                    'changeType' => $lostItemsThisWeek > 0 ? 'positive' : 'neutral'
                ],
                'foundItems' => [
                    'total' => $totalFoundItems,
                    'weeklyChange' => $foundItemsThisWeek,
                    'changeType' => $foundItemsThisWeek > 0 ? 'positive' : 'neutral'
                ],
                'claimedItems' => [// NEW
                    'total' => $totalClaimedItems,
                    'weeklyChange' => $claimedItemsThisWeek,
                    'changeType' => $claimedItemsThisWeek > 0 ? 'positive' : 'neutral'
                ],
                'pendingItems' => [
                    'total' => $pendingItems, // Found items waiting to be claimed
                    'weeklyChange' => 0,
                    'changeType' => $pendingItems > 0 ? 'neutral' : 'positive'
                ],
                'complaints' => [
                    'total' => $totalComplaints,
                    'pending' => $pendingComplaints,
                    'todayChange' => $complaintsToday,
                    'changeType' => $complaintsToday > 0 ? 'negative' : 'neutral'
                ],
                'claims' => [
                    'total' => $totalClaims,
                    'pending' => $pendingClaims,
                    'approved' => $approvedClaims + $verifiedClaims + $completedClaims
                ],
                'users' => [
                    'total' => $totalUsers,
                    'active' => $activeUsers,
                    'newThisMonth' => $newUsersThisMonth
                ]
            ];
        } catch (\Exception $e) {
            Log::error('Error getting dashboard stats: ' . $e->getMessage());
            return $this->getEmptyStats();
        }
    }


private function getRecentActivity(): array {
    try {
        $activities = [];
        
        // Recent items reported - using your Item model structure
        $recentItems = Item::with('user')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
        
        foreach ($recentItems as $item) {
            $activities[] = [
                'id' => $item->itemID, // Add ID for consistency
                'type' => $item->itemType === 'lost' ? 'item_lost' : 'item_found',
                'title' => ucfirst($item->itemType) . ' Item Reported',
                'description' => $item->description . ' in ' . $item->location,
                'time' => $item->created_at, // Keep as Carbon instance
                'user' => $item->user->username ?? 'Unknown User',
                'priority' => $item->itemType === 'lost' ? 'medium' : 'low'
            ];
        }
        
        // Recent claims - using your Claim model structure
        $recentClaims = Claim::with(['item', 'claimer'])
                ->orderBy('created_at', 'desc')
                ->limit(3)
                ->get();
        
        foreach ($recentClaims as $claim) {
            $activities[] = [
                'id' => $claim->claimID, // Add ID for consistency
                'type' => 'claim',
                'title' => 'New Claim Submitted',
                'description' => 'Claim for ' . ($claim->item->description ?? 'item'),
                'time' => $claim->created_at, // Keep as Carbon instance
                'user' => $claim->claimer->username ?? 'Unknown User',
                'priority' => $claim->status === 'pending' ? 'high' : 'medium'
            ];
        }
        
        // Recent complaints - using your Complaint model structure
        $recentComplaints = Complaint::with('user')
                ->orderBy('dateSubmit', 'desc')
                ->limit(2)
                ->get();
        
        foreach ($recentComplaints as $complaint) {
            $activities[] = [
                'id' => $complaint->complaintID, // Add ID for consistency
                'type' => 'complaint',
                'title' => 'New Complaint Filed',
                'description' => $complaint->subject,
                'time' => Carbon::parse($complaint->dateSubmit), // Ensure it's Carbon
                'user' => $complaint->user->username ?? 'Unknown User',
                'priority' => $complaint->status === 'pending' ? 'high' : 'medium'
            ];
        }
        
        // Use Collection sort instead of usort to avoid potential issues
        $activities = collect($activities)->sortByDesc('time')->values()->all();
        
        return array_slice($activities, 0, 10);
        
    } catch (\Exception $e) {
        Log::error('Error getting recent activity: ' . $e->getMessage());
        return [];
    }
}
    private function getAdminManagementData(): array {
        try {
            $admins = Admin::orderBy('created_at', 'desc')->get();

            return $admins->map(function ($admin) {
                        return [
                    'id' => $admin->adminID,
                    'name' => $admin->adminName,
                    'email' => $admin->adminEmail,
                    'role' => $admin->role,
                    'isOnline' => $this->isAdminOnline($admin->adminID),
                    'lastLogin' => $admin->updated_at,
                    'phone' => $admin->adminPhoneNumber
                        ];
                    })->toArray();
        } catch (\Exception $e) {
            Log::error('Error getting admin management data: ' . $e->getMessage());
            return [];
        }
    }

    private function getRecentNotifications(): array {
        try {
            return Notification::with('user')
                            ->orderBy('timestamp', 'desc')
                            ->limit(10)
                            ->get()
                            ->map(function ($notification) {
                                $priority = 'info';
                                if (str_contains(strtolower($notification->message), 'urgent') ||
                                        str_contains(strtolower($notification->message), 'emergency')) {
                                    $priority = 'urgent';
                                } elseif (str_contains(strtolower($notification->message), 'claim')) {
                                    $priority = 'warning';
                                } elseif (str_contains(strtolower($notification->message), 'success') ||
                                        str_contains(strtolower($notification->message), 'returned')) {
                                    $priority = 'success';
                                }

                                return [
                            'id' => $notification->id,
                            'title' => $this->generateNotificationTitle($notification->message),
                            'message' => $notification->message,
                            'time' => $notification->timestamp,
                            'user' => $notification->user->username ?? 'System',
                            'priority' => $priority,
                            'is_read' => $notification->is_read
                                ];
                            })->toArray();
        } catch (\Exception $e) {
            Log::error('Error getting recent notifications: ' . $e->getMessage());
            return [];
        }
    }

    private function getRecentAuditLogs(): array {
        try {
            return AuditLog::with(['admin', 'user'])
                            ->orderBy('timestamp', 'desc')
                            ->limit(10)
                            ->get()
                            ->map(function ($log) {
                                $status = 'info';
                                if (str_contains(strtolower($log->action), 'login') ||
                                        str_contains(strtolower($log->action), 'approved')) {
                                    $status = 'success';
                                } elseif (str_contains(strtolower($log->action), 'blocked') ||
                                        str_contains(strtolower($log->action), 'rejected')) {
                                    $status = 'warning';
                                } elseif (str_contains(strtolower($log->action), 'failed') ||
                                        str_contains(strtolower($log->action), 'error')) {
                                    $status = 'error';
                                }

                                return [
                            'id' => $log->id,
                            'time' => $log->timestamp ? Carbon::parse($log->timestamp)->format('H:i') : 'N/A',
                            'admin' => $log->admin->adminName ?? ($log->user->username ?? 'System'),
                            'action' => $log->action,
                            'details' => $log->comment,
                            'status' => $status
                                ];
                            })->toArray();
        } catch (\Exception $e) {
            Log::error('Error getting recent audit logs: ' . $e->getMessage());
            return [];
        }
    }

    private function isAdminOnline($adminId): bool {
        try {
            // Check if admin has an active session within last 15 minutes
            $onlineThreshold = Carbon::now()->subMinutes(15)->timestamp;

            $isOnline = DB::table('sessions')
                    ->join('admins', 'sessions.user_id', '=', 'admins.adminID')
                    ->where('admins.adminID', $adminId)
                    ->where('sessions.last_activity', '>=', $onlineThreshold)
                    ->exists();

            return $isOnline;
        } catch (\Exception $e) {
            return false;
        }
    }

    private function generateNotificationTitle($message): string {
        if (str_contains(strtolower($message), 'complaint')) {
            return 'New Complaint Received';
        } elseif (str_contains(strtolower($message), 'claim')) {
            return 'Item Claim Submitted';
        } elseif (str_contains(strtolower($message), 'found')) {
            return 'Item Found';
        } elseif (str_contains(strtolower($message), 'lost')) {
            return 'Item Reported Lost';
        } elseif (str_contains(strtolower($message), 'returned')) {
            return 'Item Successfully Returned';
        } else {
            return 'System Notification';
        }
    }

    private function getEmptyStats(): array {
        return [
            'lostItems' => ['total' => 0, 'weeklyChange' => 0, 'changeType' => 'neutral'],
            'foundItems' => ['total' => 0, 'weeklyChange' => 0, 'changeType' => 'neutral'],
            'pendingItems' => ['total' => 0, 'weeklyChange' => 0, 'changeType' => 'neutral'],
            'complaints' => ['total' => 0, 'pending' => 0, 'todayChange' => 0, 'changeType' => 'neutral'],
            'claims' => ['total' => 0, 'pending' => 0, 'approved' => 0],
            'users' => ['total' => 0, 'active' => 0, 'newThisMonth' => 0]
        ];
    }

    protected function validateLogin(Request $request): void {
        $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:6|max:255',
                ], [
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 6 characters.',
        ]);
    }

    protected function guard() {
        return Auth::guard('admin');
    }

    public function username() {
        return 'email';
    }

    public function showLogoutForm(): View {
        return view('admin.logout');
    }

    // Keep existing methods for blocking users, approving items, etc.
    public function blockUser(Request $request, $id) {
        try {
            $user = User::findOrFail($id);
            $admin = Auth::guard('admin')->user();

            // Use your User model's field structure
            $user->update(['userStatus' => 'blocked']);

            AuditLogController::logAdminActivity(
                    $admin->adminID,
                    'User Blocked',
                    "Admin {$admin->adminName} blocked user: {$user->username}. Reason: {$request->reason}",
                    $user->userID
            );

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Error blocking user: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function approveItem(Request $request, $id) {
        try {
            $item = Item::findOrFail($id);
            $admin = Auth::guard('admin')->user();
            $oldStatusId = $item->statusID;

            // Find approved status or create a simple status update
            $approvedStatus = Status::where('name', 'like', '%approved%')
                    ->orWhere('status', 'approved')
                    ->first();

            if ($approvedStatus) {
                $item->update(['statusID' => $approvedStatus->id]);
            }

            AuditLogController::logAdminActivity(
                    $admin->adminID,
                    'Item Approved',
                    "Admin {$admin->adminName} approved item: {$item->description} (ID: {$item->itemID})",
                    $item->userID,
                    $approvedStatus->id ?? null,
                    $item->itemID
            );

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Error approving item: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function rejectItem(Request $request, $id) {
        try {
            $item = Item::findOrFail($id);
            $admin = Auth::guard('admin')->user();
            $oldStatusId = $item->statusID;

            // Find rejected status or create a simple status update
            $rejectedStatus = Status::where('name', 'like', '%rejected%')
                    ->orWhere('status', 'rejected')
                    ->first();

            if ($rejectedStatus) {
                $item->update(['statusID' => $rejectedStatus->id]);
            }

            AuditLogController::logAdminActivity(
                    $admin->adminID,
                    'Item Rejected',
                    "Admin {$admin->adminName} rejected item: {$item->description}. Reason: {$request->reason}",
                    $item->userID,
                    $rejectedStatus->id ?? null,
                    $item->itemID
            );

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Error rejecting item: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function testAuditLog() {
        try {
            $admin = Auth::guard('admin')->user();

            if (!$admin) {
                return response()->json(['success' => false, 'error' => 'Admin not authenticated']);
            }

            AuditLogController::logAdminActivity(
                    $admin->adminID,
                    'Test Action',
                    "This is a test audit log entry by admin {$admin->adminName}"
            );

            return response()->json([
                        'success' => true,
                        'message' => 'Test audit log created successfully',
                        'admin_id' => $admin->adminID,
                        'admin_name' => $admin->adminName
            ]);
        } catch (\Exception $e) {
            return response()->json([
                        'success' => false,
                        'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Get dashboard statistics via AJAX
     */
    public function getDashboardStatsAjax(Request $request) {
        try {
            if (!$request->ajax()) {
                return response()->json(['error' => 'Invalid request'], 400);
            }

            $stats = $this->getDashboardStats();

            return response()->json([
                        'success' => true,
                        'stats' => $stats,
                        'timestamp' => now()->toISOString()
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting dashboard stats via AJAX: ' . $e->getMessage());
            return response()->json([
                        'success' => false,
                        'error' => 'Failed to load dashboard statistics'
                            ], 500);
        }
    }

    /**
     * Get recent activity via AJAX
     */
    public function getRecentActivityAjax(Request $request) {
        try {
            if (!$request->ajax()) {
                return response()->json(['error' => 'Invalid request'], 400);
            }

            $activity = $this->getRecentActivity();

            return response()->json([
                        'success' => true,
                        'activity' => $activity,
                        'count' => count($activity)
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting recent activity via AJAX: ' . $e->getMessage());
            return response()->json([
                        'success' => false,
                        'error' => 'Failed to load recent activity'
                            ], 500);
        }
    }

    /**
     * Get recent notifications via AJAX
     */
    public function getRecentNotificationsAjax(Request $request) {
        try {
            if (!$request->ajax()) {
                return response()->json(['error' => 'Invalid request'], 400);
            }

            $notifications = $this->getRecentNotifications();
            $unreadCount = Notification::where('is_read', false)->count();

            return response()->json([
                        'success' => true,
                        'notifications' => $notifications,
                        'unreadCount' => $unreadCount,
                        'hasNewNotifications' => $unreadCount > 0
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting recent notifications via AJAX: ' . $e->getMessage());
            return response()->json([
                        'success' => false,
                        'error' => 'Failed to load notifications'
                            ], 500);
        }
    }

    /**
     * Get recent audit logs via AJAX
     */
    public function getRecentAuditLogsAjax(Request $request) {
        try {
            if (!$request->ajax()) {
                return response()->json(['error' => 'Invalid request'], 400);
            }

            $auditLogs = $this->getRecentAuditLogs();

            return response()->json([
                        'success' => true,
                        'auditLogs' => $auditLogs,
                        'count' => count($auditLogs)
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting recent audit logs via AJAX: ' . $e->getMessage());
            return response()->json([
                        'success' => false,
                        'error' => 'Failed to load audit logs'
                            ], 500);
        }
    }

    /**
     * Get real-time updates for dashboard
     */
    public function getRealTimeUpdates(Request $request) {
        try {
            if (!$request->ajax()) {
                return response()->json(['error' => 'Invalid request'], 400);
            }

            $lastUpdate = $request->input('last_update');
            $lastUpdateTime = $lastUpdate ? Carbon::parse($lastUpdate) : Carbon::now()->subMinutes(5);

            // Get new items since last update
            $newItems = Item::where('created_at', '>', $lastUpdateTime)->count();

            // Get new claims since last update
            $newClaims = Claim::where('created_at', '>', $lastUpdateTime)->count();

            // Get new complaints since last update
            $newComplaints = Complaint::where('created_at', '>', $lastUpdateTime)->count();

            // Get new notifications since last update
            $newNotifications = Notification::where('timestamp', '>', $lastUpdateTime)->count();

            // Get urgent notifications
            $urgentNotifications = Notification::where('timestamp', '>', $lastUpdateTime)
                    ->where(function ($query) {
                        $query->where('message', 'like', '%urgent%')
                        ->orWhere('message', 'like', '%emergency%');
                    })
                    ->get()
                    ->map(function ($notification) {
                return [
            'id' => $notification->id,
            'message' => $notification->message,
            'timestamp' => $notification->timestamp->toISOString()
                ];
            });

            return response()->json([
                        'success' => true,
                        'updates' => [
                            'newItems' => $newItems,
                            'newClaims' => $newClaims,
                            'newComplaints' => $newComplaints,
                            'newNotifications' => $newNotifications
                        ],
                        'urgentNotifications' => $urgentNotifications,
                        'hasUpdates' => ($newItems + $newClaims + $newComplaints + $newNotifications) > 0,
                        'timestamp' => now()->toISOString()
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting real-time updates: ' . $e->getMessage());
            return response()->json([
                        'success' => false,
                        'error' => 'Failed to get updates'
                            ], 500);
        }
    }

    /**
     * Quick block user action
     */
    public function quickBlockUser(Request $request) {
        try {
            $request->validate([
                'user_id' => 'required|exists:users,userID',
                'reason' => 'required|string|max:255'
            ]);

            $user = User::findOrFail($request->user_id);
            $admin = Auth::guard('admin')->user();

            // Use your User model's field structure
            $user->update([
                'userStatus' => 'blocked'
            ]);

            // Log the action
            AuditLogController::logAdminActivity(
                    $admin->adminID,
                    'Quick User Block',
                    "Admin {$admin->adminName} blocked user: {$user->username}. Reason: {$request->reason}",
                    $user->userID
            );

            return response()->json([
                        'success' => true,
                        'message' => 'User blocked successfully',
                        'user' => [
                            'id' => $user->userID,
                            'name' => $user->username,
                            'status' => $user->userStatus
                        ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error in quick block user: ' . $e->getMessage());
            return response()->json([
                        'success' => false,
                        'error' => 'Failed to block user'
                            ], 500);
        }
    }

    /**
     * Enhanced homepage method to handle AJAX requests
     */
   public function homepage(Request $request): mixed {
    try {
        // If it's an AJAX request for stats only
        if ($request->ajax() && $request->has('ajax')) {
            return $this->getDashboardStatsAjax($request);
        }

        // Get dashboard statistics
        $stats = $this->getDashboardStats();

        // Live Chat Statistics
        $liveChatStats = [
            'activeSessions' => LiveChatSession::where('status', 'active')->count(),
            'waitingSessions' => LiveChatSession::where('status', 'waiting')->count(),
            'onlineAgents' => AgentAvailability::where('status', 'online')->count(),
            'totalAgents' => AgentAvailability::count(),
            'todaySessions' => LiveChatSession::whereDate('created_at', today())->count(),
            'weeklyChange' => LiveChatSession::whereBetween('created_at', [
                now()->subWeek()->startOfWeek(),
                now()->subWeek()->endOfWeek()
            ])->count()
        ];

        // Add live chat stats to existing stats array
        $stats['liveChat'] = $liveChatStats;

        // Get recent activity data
        $recentActivity = collect($this->getRecentActivity());

        // FIXED: Add live chat activities with proper relationship loading
        try {
            $liveChatActivities = LiveChatSession::with(['user'])
                ->where('created_at', '>=', Carbon::now()->subDays(7))
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get()
                ->map(function ($session) {
                    // Get admin name safely
                    $adminName = 'System';
                    if ($session->adminID) {
                        $admin = Admin::find($session->adminID);
                        $adminName = $admin ? $admin->adminName : 'System';
                    }

                    return [
                        'id' => $session->sessionID,
                        'type' => 'live_chat',
                        'title' => 'Live Chat Session ' . ($session->status === 'resolved' ? 'Completed' : ucfirst($session->status)),
                        'description' => 'Session with ' . ($session->user->username ?? 'Unknown User') . 
                                       ' handled by ' . $adminName,
                        'time' => $session->created_at,
                        'user' => $adminName,
                        'priority' => $session->status === 'waiting' ? 'high' : 'low',
                        'status' => ucfirst($session->status)
                    ];
                });

            // Merge with existing activities and sort by time
            $recentActivity = $recentActivity->concat($liveChatActivities)->sortByDesc('time')->take(10);
        } catch (\Exception $e) {
            Log::error('Error loading live chat activities: ' . $e->getMessage());
            // Continue without live chat activities if there's an error
        }

        // Get admin management data
        $adminData = $this->getAdminManagementData();

        // Get recent notifications
        $notifications = $this->getRecentNotifications();

        // Get audit logs
        $auditLogs = $this->getRecentAuditLogs();

        return view('admin.adminhomepage', compact(
            'stats',
            'recentActivity',
            'adminData',
            'notifications',
            'auditLogs'
        ));
    } catch (\Exception $e) {
        Log::error('Error loading admin homepage: ' . $e->getMessage());

        // For AJAX requests, return JSON error
        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to load dashboard data'
            ], 500);
        }

        // For regular requests, return with empty data
        return view('admin.adminhomepage', [
            'stats' => $this->getEmptyStats(),
            'recentActivity' => [],
            'adminData' => [],
            'notifications' => [],
            'auditLogs' => []
        ]);
    }
}

    /**
     * Get system health status
     */
    public function getSystemHealth(Request $request) {
        try {
            $health = [
                'database' => $this->checkDatabaseHealth(),
                'storage' => $this->checkStorageHealth(),
                'cache' => $this->checkCacheHealth(),
                'overall' => 'healthy'
            ];

            // Determine overall health
            $unhealthyServices = array_filter($health, function ($status, $key) {
                return $key !== 'overall' && $status !== 'healthy';
            }, ARRAY_FILTER_USE_BOTH);

            if (!empty($unhealthyServices)) {
                $health['overall'] = 'degraded';
            }

            return response()->json([
                        'success' => true,
                        'health' => $health,
                        'timestamp' => now()->toISOString()
            ]);
        } catch (\Exception $e) {
            Log::error('Error checking system health: ' . $e->getMessage());
            return response()->json([
                        'success' => false,
                        'health' => ['overall' => 'unhealthy'],
                        'error' => 'Health check failed'
                            ], 500);
        }
    }

    /**
     * Private helper methods for system health checks
     */
    private function checkDatabaseHealth(): string {
        try {
            DB::connection()->getPdo();
            DB::table('users')->limit(1)->get();
            return 'healthy';
        } catch (\Exception $e) {
            Log::error('Database health check failed: ' . $e->getMessage());
            return 'unhealthy';
        }
    }

    private function checkStorageHealth(): string {
        try {
            $testFile = storage_path('app/health-check-' . time() . '.txt');
            file_put_contents($testFile, 'health check');
            $content = file_get_contents($testFile);
            unlink($testFile);

            return $content === 'health check' ? 'healthy' : 'unhealthy';
        } catch (\Exception $e) {
            Log::error('Storage health check failed: ' . $e->getMessage());
            return 'unhealthy';
        }
    }

    private function checkCacheHealth(): string {
        try {
            $key = 'health-check-' . time();
            $value = 'test-value';

            cache()->put($key, $value, 60);
            $retrieved = cache()->get($key);
            cache()->forget($key);

            return $retrieved === $value ? 'healthy' : 'degraded';
        } catch (\Exception $e) {
            Log::error('Cache health check failed: ' . $e->getMessage());
            return 'degraded';
        }
    }

    /**
     * Get advanced dashboard analytics
     */
    public function getAdvancedAnalytics(Request $request) {
        try {
            $period = $request->input('period', '7d'); // 7d, 30d, 90d
            $days = match ($period) {
                '30d' => 30,
                '90d' => 90,
                default => 7
            };

            $startDate = Carbon::now()->subDays($days);

            // Item trends
            $itemTrends = DB::table('items')
                    ->select(
                            DB::raw('DATE(created_at) as date'),
                            DB::raw('COUNT(*) as total'),
                            DB::raw('SUM(CASE WHEN itemType = "lost" THEN 1 ELSE 0 END) as lost'),
                            DB::raw('SUM(CASE WHEN itemType = "found" THEN 1 ELSE 0 END) as found')
                    )
                    ->where('created_at', '>=', $startDate)
                    ->groupBy(DB::raw('DATE(created_at)'))
                    ->orderBy('date')
                    ->get();

            // Claim success rates
            $claimStats = [
                'total' => Claim::where('created_at', '>=', $startDate)->count(),
                'approved' => Claim::where('created_at', '>=', $startDate)->where('status', 'approved')->count(),
                'rejected' => Claim::where('created_at', '>=', $startDate)->where('status', 'rejected')->count(),
                'pending' => Claim::where('created_at', '>=', $startDate)->where('status', 'pending')->count()
            ];

            $claimStats['success_rate'] = $claimStats['total'] > 0 ? round(($claimStats['approved'] / $claimStats['total']) * 100, 2) : 0;

            // Top categories
            $topCategories = DB::table('items')
                    ->select('category', DB::raw('COUNT(*) as count'))
                    ->where('created_at', '>=', $startDate)
                    ->groupBy('category')
                    ->orderBy('count', 'desc')
                    ->limit(5)
                    ->get();

            // User activity
            $userActivity = [
                'new_users' => User::where('created_at', '>=', $startDate)->count(),
                'active_users' => User::where('updated_at', '>=', Carbon::now()->subDays(7))->count(),
                'blocked_users' => User::where('userStatus', 'blocked')->count()
            ];

            return response()->json([
                        'success' => true,
                        'analytics' => [
                            'period' => $period,
                            'item_trends' => $itemTrends,
                            'claim_stats' => $claimStats,
                            'top_categories' => $topCategories,
                            'user_activity' => $userActivity
                        ],
                        'generated_at' => now()->toISOString()
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting advanced analytics: ' . $e->getMessage());
            return response()->json([
                        'success' => false,
                        'error' => 'Failed to generate analytics'
                            ], 500);
        }
    }
}