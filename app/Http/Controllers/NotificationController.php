<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\User;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\AuditLogController;

class NotificationController extends Controller {

    /**
     * Display the notification management dashboard
     */
    public function index(Request $request) {
        // Get filter parameters
        $filters = [
            'status' => $request->get('status', 'all'),
            'user_id' => $request->get('user_id'),
            'date_from' => $request->get('date_from'),
            'date_to' => $request->get('date_to'),
            'search' => $request->get('search'),
            'per_page' => $request->get('per_page', 15)
        ];

        // Build the query
        $query = Notification::with('user')->orderBy('timestamp', 'desc');

        // Apply filters
        if ($filters['user_id']) {
            $query->where('userID', $filters['user_id']);
        }

        if ($filters['date_from']) {
            $query->whereDate('timestamp', '>=', $filters['date_from']);
        }

        if ($filters['date_to']) {
            $query->whereDate('timestamp', '<=', $filters['date_to']);
        }

        if ($filters['search']) {
            $query->where('message', 'LIKE', '%' . $filters['search'] . '%');
        }

        // Get paginated results
        $notifications = $query->paginate($filters['per_page']);

        // Get statistics
        $stats = $this->getNotificationStats();

        // Get users for filter dropdown
        $users = User::select('userID', 'username', 'userEmail')
                ->orderBy('username')
                ->get();

        return view('admin.notifications.index', compact('notifications', 'stats', 'users', 'filters'));
    }

    /**
     * Get notification statistics
     */
    private function getNotificationStats() {
        return [
            'total' => Notification::count(),
            'today' => Notification::whereDate('timestamp', Carbon::today())->count(),
            'this_week' => Notification::whereBetween('timestamp', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ])->count(),
            'this_month' => Notification::whereMonth('timestamp', Carbon::now()->month)
                    ->whereYear('timestamp', Carbon::now()->year)
                    ->count(),
            'recent_users' => Notification::select('userID')
                    ->distinct()
                    ->whereDate('timestamp', Carbon::today())
                    ->count()
        ];
    }

    /**
     * Show notification details
     */
    public function show($id) {
        $notification = Notification::with('user')->findOrFail($id);

        return response()->json([
                    'success' => true,
                    'notification' => [
                        'id' => $notification->id,
                        'message' => $notification->message,
                        'timestamp' => $notification->timestamp->format('Y-m-d H:i:s'),
                        'user' => [
                            'id' => $notification->user->userID ?? null,
                            'name' => $notification->user->username ?? 'Unknown User',
                            'email' => $notification->user->userEmail ?? 'No Email'
                        ]
                    ]
        ]);
    }

    /**
     * Show emergency notification form
     */
    public function showEmergencyForm() {
        // Get real-time count of active users
        $activeUsers = User::where('userStatus', 'active')->count();

        // Get recent emergency notifications for display
        $recentEmergencyNotifications = Notification::with('user')
                ->where('message', 'like', '%[EMERGENCY%')
                ->orderBy('timestamp', 'desc')
                ->limit(5)
                ->get()
                ->map(function ($notification) {
            return [
        'id' => $notification->id,
        'message' => $notification->message,
        'timestamp' => $notification->timestamp,
        'user_name' => $notification->user->username ?? 'System Admin',
        'priority' => $this->extractPriorityFromMessage($notification->message),
        'recipients_count' => $this->getNotificationRecipientsCount($notification->timestamp)
            ];
        });

        return view('admin.notifications.emergency', compact('activeUsers', 'recentEmergencyNotifications'));
    }

    /**
     * Send emergency notification to all users
     */
    public function sendEmergencyNotification(Request $request) {
        // Add more detailed logging
        Log::info('Emergency notification request received', $request->all());

        try {
            $request->validate([
                'message' => 'required|string|max:1000',
                'priority' => 'required|in:low,medium,high,critical',
                'confirm_send' => 'required|boolean'
            ]);

            Log::info('Validation passed');

            // Get all active users
            $activeUsers = User::where('userStatus', 'active')->get();
            Log::info('Active users found: ' . $activeUsers->count());

            if ($activeUsers->isEmpty()) {
                Log::warning('No active users found');
                return response()->json([
                            'success' => false,
                            'message' => 'No active users found to send notification to.'
                                ], 400);
            }

            // Format the emergency message with priority
            $formattedMessage = "[EMERGENCY - " . strtoupper($request->priority) . "] " . $request->message;
            Log::info('Formatted message: ' . $formattedMessage);

            // Create notifications for all active users
            $notifications = [];
            $currentTimestamp = Carbon::now();

            foreach ($activeUsers as $user) {
                $notifications[] = [
                    'userID' => $user->userID,
                    'message' => $formattedMessage,
                    'timestamp' => $currentTimestamp,
                    'created_at' => $currentTimestamp,
                    'updated_at' => $currentTimestamp
                ];
            }

            Log::info('Prepared ' . count($notifications) . ' notifications for bulk insert');

            // Bulk insert notifications
            $insertResult = DB::table('notifications')->insert($notifications);
            Log::info('Bulk insert result: ' . ($insertResult ? 'success' : 'failed'));

            // Verify the insert worked
            $insertedCount = Notification::where('message', $formattedMessage)
                    ->where('timestamp', $currentTimestamp)
                    ->count();
            Log::info('Verified inserted count: ' . $insertedCount);


            try {
                $admin = Auth::guard('admin')->user();
                AuditLogController::logAdminActivity(
                        $admin->adminID,
                        'Emergency Notification Sent',
                        "Admin {$admin->adminName} sent emergency notification with priority " . strtoupper($request->priority) . " to " . count($notifications) . " users. Message: {$request->message}",
                        null, // No specific user ID since it's sent to all
                        null, // No status ID
                        null  // No item ID
                );
                Log::info('Emergency notification audit logged', [
                    'admin_id' => $admin->adminID,
                    'admin_name' => $admin->adminName,
                    'recipients_count' => count($notifications),
                    'priority' => $request->priority
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to log emergency notification audit: ' . $e->getMessage(), [
                    'admin_id' => $admin->adminID,
                    'admin_name' => $admin->adminName
                ]);

                // Fallback to the existing logging method
                $this->logAdminActivity([
                    'action' => 'emergency_notification_sent',
                    'priority' => $request->priority,
                    'message' => $request->message,
                    'recipients_count' => count($notifications)
                        ], 'Emergency notification sent to ' . count($notifications) . ' users');
            }

            $response = [
                'success' => true,
                'message' => 'Emergency notification sent successfully to ' . count($notifications) . ' active users.',
                'recipients_count' => count($notifications),
                'timestamp' => $currentTimestamp->toISOString(),
                'debug_info' => [
                    'bulk_insert_result' => $insertResult,
                    'verified_count' => $insertedCount,
                    'expected_count' => count($notifications)
                ]
            ];

            Log::info('Sending success response', $response);
            return response()->json($response);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation error: ', $e->errors());
            return response()->json([
                        'success' => false,
                        'message' => 'Validation failed: ' . implode(', ', array_flatten($e->errors())),
                        'errors' => $e->errors()
                            ], 422);
        } catch (\Exception $e) {
            Log::error('Error sending emergency notification: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                        'success' => false,
                        'message' => 'An error occurred while sending the emergency notification: ' . $e->getMessage(),
                        'debug_info' => [
                            'error_class' => get_class($e),
                            'error_file' => $e->getFile(),
                            'error_line' => $e->getLine()
                        ]
                            ], 500);
        }
    }

    /**
     * Helper function to log admin activities with fallback
     */
    private function logAdminActivity(array $properties, string $description) {
        try {
            // Check if Spatie Activity Log is available
            if (class_exists('\Spatie\Activitylog\Facades\Activity')) {
                \Spatie\Activitylog\Facades\Activity::causedBy(Auth::guard('admin')->user())
                        ->withProperties($properties)
                        ->log($description);
            } else {
                // Fallback: Log to Laravel's default log
                Log::info('Admin Activity: ' . $description, array_merge([
                    'admin_user_id' => Auth::guard('admin')->id(),
                    'admin_user_email' => Auth::guard('admin')->user()->email ?? 'unknown'
                                ], $properties));
            }
        } catch (\Exception $e) {
            // Fallback to regular logging if activity logging fails
            Log::warning('Activity logging failed, using fallback: ' . $e->getMessage());
            Log::info('Admin Activity (fallback): ' . $description, array_merge([
                'admin_user_id' => Auth::guard('admin')->id() ?? 'unknown',
                'timestamp' => Carbon::now()->toISOString()
                            ], $properties));
        }
    }

    /**
     * Get current active users count (AJAX endpoint)
     */
    public function getActiveUsersCount() {
        try {
            $count = User::where('userStatus', 'active')->count();

            return response()->json([
                        'success' => true,
                        'count' => $count,
                        'timestamp' => Carbon::now()->toISOString()
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting active users count: ' . $e->getMessage());

            return response()->json([
                        'success' => false,
                        'message' => 'Error retrieving user count',
                        'count' => 0
                            ], 500);
        }
    }

    /**
     * Get recent emergency notifications for the dashboard
     */
    public function getRecentEmergencyNotifications() {
        try {
            $recentNotifications = Notification::with('user')
                    ->where('message', 'like', '%[EMERGENCY%')
                    ->orderBy('timestamp', 'desc')
                    ->limit(10)
                    ->get()
                    ->map(function ($notification) {
                return [
            'id' => $notification->id,
            'message' => $this->cleanEmergencyMessage($notification->message),
            'full_message' => $notification->message,
            'timestamp' => $notification->timestamp->diffForHumans(),
            'timestamp_formatted' => $notification->timestamp->format('Y-m-d H:i:s'),
            'priority' => $this->extractPriorityFromMessage($notification->message),
            'recipients_count' => $this->getNotificationRecipientsCount($notification->timestamp),
            'sent_by' => $notification->user->username ?? 'System Admin'
                ];
            });

            return response()->json([
                        'success' => true,
                        'notifications' => $recentNotifications
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting recent emergency notifications: ' . $e->getMessage());

            return response()->json([
                        'success' => false,
                        'message' => 'Error retrieving recent notifications'
                            ], 500);
        }
    }

    /**
     * Extract priority level from emergency message
     */
    private function extractPriorityFromMessage($message) {
        if (preg_match('/\[EMERGENCY - (LOW|MEDIUM|HIGH|CRITICAL)\]/', $message, $matches)) {
            return strtolower($matches[1]);
        }
        return 'unknown';
    }

    /**
     * Clean emergency message by removing the priority prefix
     */
    private function cleanEmergencyMessage($message) {
        return preg_replace('/\[EMERGENCY - (LOW|MEDIUM|HIGH|CRITICAL)\]\s*/', '', $message);
    }

    /**
     * Get recipients count for a notification sent at specific timestamp
     */
    private function getNotificationRecipientsCount($timestamp) {
        return Notification::where('timestamp', $timestamp)->count();
    }

    /**
     * Get real-time notification updates
     */
    public function getRealTimeUpdates(Request $request) {
        $lastUpdate = $request->get('last_update');

        $query = Notification::with('user')
                ->orderBy('timestamp', 'desc');

        if ($lastUpdate) {
            $query->where('updated_at', '>', $lastUpdate);
        } else {
            // Get last 10 notifications if no timestamp provided
            $query->limit(10);
        }

        $notifications = $query->get();

        return response()->json([
                    'success' => true,
                    'notifications' => $notifications->map(function ($notification) {
                        return [
                    'id' => $notification->id,
                    'message' => $notification->message,
                    'timestamp' => $notification->timestamp->format('Y-m-d H:i:s'),
                    'user_name' => $notification->user->username ?? 'Unknown User',
                    'user_email' => $notification->user->userEmail ?? 'No Email'
                        ];
                    }),
                    'last_update' => Carbon::now()->toISOString()
        ]);
    }

    /**
     * Delete notification
     */
    public function destroy($id) {
        try {
            $notification = Notification::findOrFail($id);
            $notification->delete();
            $admin = Auth::guard('admin')->user();
            if ($admin) {
                AuditLogController::logAdminActivity(
                        $admin->adminID,
                        'Notification Deleted',
                        "Admin {$admin->adminName} deleted notification (ID: {$id}): {$notification->message}",
                        $notification->userID // Include the user who received the notification
                );
            }
            return response()->json([
                        'success' => true,
                        'message' => 'Notification deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                        'success' => false,
                        'message' => 'Failed to delete notification: ' . $e->getMessage()
                            ], 500);
        }
    }

    /**
     * Bulk delete notifications
     */
    public function bulkDelete(Request $request) {
        $request->validate([
            'notification_ids' => 'required|array',
            'notification_ids.*' => 'exists:notifications,id'
        ]);

        try {
            $deletedCount = Notification::whereIn('id', $request->notification_ids)->delete();
            $admin = Auth::guard('admin')->user();
            if ($admin) {
                AuditLogController::logAdminActivity(
                        $admin->adminID,
                        'Bulk Notification Delete',
                        "Admin {$admin->adminName} bulk deleted {$deletedCount} notifications. IDs: " . implode(', ', $request->notification_ids)
                );
            }

            return response()->json([
                        'success' => true,
                        'message' => $deletedCount . ' notifications deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                        'success' => false,
                        'message' => 'Failed to delete notifications: ' . $e->getMessage()
                            ], 500);
        }
    }

    /**
     * Export notifications to CSV
     */
    public function export(Request $request) {
        $query = Notification::with('user')->orderBy('timestamp', 'desc');

        // Apply same filters as index
        if ($request->get('user_id')) {
            $query->where('userID', $request->get('user_id'));
        }

        if ($request->get('date_from')) {
            $query->whereDate('timestamp', '>=', $request->get('date_from'));
        }

        if ($request->get('date_to')) {
            $query->whereDate('timestamp', '<=', $request->get('date_to'));
        }

        if ($request->get('search')) {
            $query->where('message', 'LIKE', '%' . $request->get('search') . '%');
        }

        $notifications = $query->get();

        $filename = 'notifications_export_' . Carbon::now()->format('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($notifications) {
            $file = fopen('php://output', 'w');

            // CSV headers
            fputcsv($file, [
                'ID',
                'User ID',
                'User Name',
                'User Email',
                'Message',
            ]);

            // CSV data
            foreach ($notifications as $notification) {
                fputcsv($file, [
                    $notification->id,
                    $notification->userID,
                    $notification->user->username ?? 'Unknown',
                    $notification->user->userEmail ?? 'No Email',
                    $notification->message,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Mark individual notification as read
     */

    public function markAsRead($notificationId)
    {
        try {
            if (!Auth::check()) {
                return response()->json(['success' => false, 'message' => 'Not authenticated']);
            }

            $notification = Notification::where('id', $notificationId)
                ->where('userID', Auth::user()->userID)
                ->first();

            if (!$notification) {
                return response()->json(['success' => false, 'message' => 'Notification not found']);
            }

            $notification->is_read = true;
            $notification->save();

            return response()->json(['success' => true, 'message' => 'Notification marked as read']);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark notification as read'
            ]);
        }
    }

    /**
     * Mark all notifications as read for the current user
     */

    public function markAllAsRead()
    {
        try {
            if (!Auth::check()) {
                return response()->json(['success' => false, 'message' => 'Not authenticated']);
            }

            Notification::where('userID', Auth::user()->userID)
                ->where('is_read', false)
                ->update(['is_read' => true]);

            return response()->json(['success' => true, 'message' => 'All notifications marked as read']);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark notifications as read'
            ]);
        }
    }

    /**
     * Redirect to item from notification click
     */
    public function redirectToItem($id) {
        try {
             
            $notification = Notification::findOrFail($id);

            // Check if user owns this notification or is admin
            if ($notification->userID !== Auth::id() && !Auth::guard('admin')->check()) {
                abort(403, 'Unauthorized');
            }

            // Parse notification data to get item ID
            $notification->is_read = true;
            //$data = json_decode($notification->data, true);

            $data = is_array($notification->data) ? $notification->data : json_decode($notification->data ?? '{}', true);

            if (!$data || !isset($data['item_id'])) {
                // Fallback: redirect to appropriate items page based on message content
                if (str_contains($notification->message, 'Lost')) {
                    return redirect()->route('items.lost')->with('info', 'Item details not available');
                } else {
                    return redirect()->route('items.found')->with('info', 'Item details not available');
                }
            }

            $itemId = $data['item_id'];
            $itemType = $data['item_type'] ?? 'lost';

            // Mark notification as read
            $this->markAsRead($id);

            // Check if item still exists
            $item = Item::find($itemId);
            if (!$item) {
                return redirect()->route('items.' . $itemType)->with('error', 'Item no longer exists');
            }

            // Redirect to the specific item page or items list with highlight
            if ($itemType === 'lost') {
                return redirect()->route('items.lost', ['highlight' => $itemId])
                                ->with('success', 'Item found! Highlighted below.');
            } else {
                return redirect()->route('items.found', ['highlight' => $itemId])
                                ->with('success', 'Item found! Highlighted below.');
            }
        } catch (\Exception $e) {
            Log::error('Error redirecting to item from notification: ' . $e->getMessage());
            return redirect()->route('items.lost')->with('error', 'Unable to find the item');
        }
    }

    /**
     * Get notification count for AJAX requests
     */

    
    public function getNotificationCount()
    {
        try {
            if (!Auth::check()) {
                return response()->json(['success' => false, 'message' => 'Not authenticated']);
            }

            $count = Notification::where('userID', Auth::user()->userID)
                ->where('is_read', false)
                ->where('timestamp', '>=', Carbon::now()->subDays(30))
                ->count();

            return response()->json([
                'success' => true,
                'count' => $count
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get notification count'
            ]);
        }
    }
    
    

// Add these methods to your NotificationController.php

/**
 * Get admin notification count (for AJAX requests)
 */
public function getAdminNotificationCount()
{
    try {
        if (!Auth::guard('admin')->check()) {
            return response()->json(['success' => false, 'message' => 'Not authenticated as admin']);
        }

        // Count urgent items that need admin attention
        $urgentItems = Item::where('created_at', '>=', Carbon::now()->subHours(24))
            ->where(function($query) {
                $query->whereNotNull('claimed_by')
                      ->orWhere('itemType', 'found');
            })
            ->count();

        // Count recent emergency/important notifications
        $emergencyCount = Notification::where('timestamp', '>=', Carbon::now()->subDays(1))
            ->where(function($query) {
                $query->where('message', 'like', '%EMERGENCY%')
                      ->orWhere('message', 'like', '%claimed%')
                      ->orWhere('message', 'like', '%urgent%');
            })
            ->count();

        $totalCount = $urgentItems + $emergencyCount;

        return response()->json([
            'success' => true,
            'count' => $totalCount,
            'breakdown' => [
                'urgent_items' => $urgentItems,
                'emergency_notifications' => $emergencyCount
            ]
        ]);
    } catch (\Exception $e) {
        Log::error('Error getting admin notification count: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to get admin notification count'
        ]);
    }
}

/**
 * View specific notification for admin
 */
public function viewAdminNotification($id)
{
    try {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin.login')->with('error', 'Admin access required');
        }

        $notification = Notification::with('user')->findOrFail($id);
        
        // Parse notification data to determine redirect
        $data = is_array($notification->data) ? $notification->data : json_decode($notification->data ?? '{}', true);
        
        // Log admin viewing notification
        $admin = Auth::guard('admin')->user();
        AuditLogController::logAdminActivity(
            $admin->adminID,
            'Admin Viewed Notification',
            "Admin {$admin->adminName} viewed notification (ID: {$id}): {$notification->message}",
            $notification->userID
        );

        // Determine where to redirect based on notification type
        if (str_contains($notification->message, 'claimed')) {
            return redirect()->route('admin.verification')->with('info', 'Notification: ' . $notification->message);
        } elseif (str_contains($notification->message, 'EMERGENCY')) {
            return redirect()->route('admin.notifications.emergency')->with('info', 'Emergency notification viewed');
        } elseif (isset($data['item_id'])) {
            // Redirect to item verification if item ID is available
            return redirect()->route('admin.verification', ['item_id' => $data['item_id']])
                ->with('info', 'Item from notification: ' . $notification->message);
        } else {
            // Default to notification management
            return redirect()->route('admin.notifications.index')->with('info', 'Notification viewed');
        }
        
    } catch (\Exception $e) {
        Log::error('Error viewing admin notification: ' . $e->getMessage());
        return redirect()->route('admin.notifications.index')->with('error', 'Unable to view notification');
    }
}

/**
 * Get admin notification summary for dashboard
 */
public function getAdminNotificationSummary()
{
    try {
        if (!Auth::guard('admin')->check()) {
            return response()->json(['success' => false, 'message' => 'Not authenticated as admin']);
        }

        // Get counts for different notification types
        $today = Carbon::today();
        $thisWeek = Carbon::now()->startOfWeek();

        $summary = [
            'urgent_claims' => Item::whereNotNull('claimed_by')
                ->where('created_at', '>=', $today)
                ->count(),
            
            'new_found_items' => Item::where('itemType', 'found')
                ->where('created_at', '>=', $today)
                ->count(),
            
            'emergency_notifications' => Notification::where('message', 'like', '%EMERGENCY%')
                ->where('timestamp', '>=', $thisWeek)
                ->count(),
            
            'total_users_notified_today' => Notification::where('timestamp', '>=', $today)
                ->distinct('userID')
                ->count('userID'),
            
            'recent_activity' => Notification::with('user')
                ->where('timestamp', '>=', $today)
                ->orderBy('timestamp', 'desc')
                ->limit(5)
                ->get()
                ->map(function($notification) {
                    return [
                        'id' => $notification->id,
                        'message' => $notification->message,
                        'user' => $notification->user->userName ?? 'System',
                        'time' => $notification->timestamp->diffForHumans(),
                        'type' => $this->getNotificationType($notification->message)
                    ];
                })
        ];

        return response()->json([
            'success' => true,
            'summary' => $summary,
            'timestamp' => Carbon::now()->toISOString()
        ]);
        
    } catch (\Exception $e) {
        Log::error('Error getting admin notification summary: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to get admin notification summary'
        ]);
    }
}

/**
 * Helper method to determine notification type
 */
private function getNotificationType($message)
{
    if (str_contains($message, 'EMERGENCY')) {
        return 'emergency';
    } elseif (str_contains($message, 'claimed')) {
        return 'claim';
    } elseif (str_contains($message, 'found')) {
        return 'found_item';
    } elseif (str_contains($message, 'lost')) {
        return 'lost_item';
    } else {
        return 'general';
    }
}

/**
 * Create system notification for admin alerts
 */
public static function createAdminAlert($message, $priority = 'medium', $data = [])
{
    try {
        // This method creates notifications that admins should see
        // You might want to create a separate admin_notifications table for this
        
        $adminAlertData = array_merge($data, [
            'priority' => $priority,
            'created_by' => 'system',
            'for_admin' => true
        ]);

        // For now, we'll create a special notification that admins can filter
//        Notification::create([
//            'userID' => null, 
//            'message' => "[ADMIN ALERT - " . strtoupper($priority) . "] " . $message,
//            'timestamp' => Carbon::now(),
//            'data' => json_encode($adminAlertData)
//        ]);

        return true;
        
    } catch (\Exception $e) {
        Log::error('Error creating admin alert: ' . $e->getMessage());
        return false;
    }
}

/**
 * Mark admin notification as acknowledged
 */
public function acknowledgeAdminNotification($id)
{
    try {
        if (!Auth::guard('admin')->check()) {
            return response()->json(['success' => false, 'message' => 'Not authenticated as admin']);
        }

        $notification = Notification::findOrFail($id);
        
        // Add acknowledged timestamp to data
        $data = is_array($notification->data) ? $notification->data : json_decode($notification->data ?? '{}', true);
        $data['acknowledged_by'] = Auth::guard('admin')->user()->adminID;
        $data['acknowledged_at'] = Carbon::now()->toISOString();
        
        $notification->update(['data' => json_encode($data)]);

        // Log the acknowledgment
        $admin = Auth::guard('admin')->user();
        AuditLogController::logAdminActivity(
            $admin->adminID,
            'Admin Acknowledged Notification',
            "Admin {$admin->adminName} acknowledged notification (ID: {$id}): {$notification->message}",
            $notification->userID
        );

        return response()->json(['success' => true, 'message' => 'Notification acknowledged']);
        
    } catch (\Exception $e) {
        Log::error('Error acknowledging admin notification: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to acknowledge notification'
        ]);
    }
}
}