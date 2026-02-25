<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use App\Models\Item;
use App\Models\Admin;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class AuditLogController extends Controller {

    /**
     * Display the audit logs page
     */
    public function index(Request $request) {
        // Start with base query
        $query = AuditLog::with(['user', 'admin', 'status']);

        // Check if any filters are applied OR if we're on a paginated page
        $hasFilters = $request->hasAny(['log_type', 'action', 'user_id', 'admin_id', 'status_id', 'date_from', 'date_to', 'item_type', 'item_status']) || $request->has('page');

        $auditLogs = null;

        if ($hasFilters) {
            // Apply filters
            if ($request->filled('log_type')) {
                switch ($request->log_type) {
                    case 'user_activity':
                        $query->whereNotNull('userID');
                        break;
                    case 'admin_activity':
                        $query->whereNotNull('adminID');
                        break;

                    case 'item_status':
                    // FIXED: More precise filtering without problematic joins
                    $query->where(function ($q) {
                        $q->where('audit_logs.action', 'LIKE', '%Item%')
                          ->orWhere('audit_logs.action', 'LIKE', '%Status%')
                          ->orWhereNotNull('audit_logs.itemID')
                          ->orWhereNotNull('audit_logs.clientID');
                    });
                    
                    // Add item relationship for additional filtering, but don't join in main query
                    $query->with(['item']);
                    break;
                }
            }

            // NEW: Filter by item type (lost/found) when viewing item status
            if ($request->filled('item_type') && $request->log_type === 'item_status') {
                $query->whereHas('item', function ($q) use ($request) {
                    $q->where('itemType', $request->item_type);
                });
            }

            // NEW: Filter by item status
            if ($request->filled('item_status') && $request->log_type === 'item_status') {
                $query->whereHas('item', function ($q) use ($request) {
                    $q->where('status_id', $request->item_status);
                });
            }

            if ($request->filled('action')) {
                $query->where('action', $request->action);
            }

            if ($request->filled('user_id')) {
                $query->where('userID', $request->user_id);
            }

            if ($request->filled('admin_id')) {
                $query->where('adminID', $request->admin_id);
            }

            if ($request->filled('status_id')) {
                $query->where('statusID', $request->status_id);
            }

            if ($request->filled('date_from')) {
                $query->whereDate('timestamp', '>=', $request->date_from);
            }

            if ($request->filled('date_to')) {
                $query->whereDate('timestamp', '<=', $request->date_to);
            }

            // Order by timestamp descending and paginate (10 per page)
            $auditLogs = $query->orderBy('timestamp', 'desc')->paginate(10);

            // Preserve all query parameters in pagination links
            $auditLogs->appends($request->query());
        }

        // Get data for filters and statistics
        $actions = AuditLog::distinct()->pluck('action')->filter()->sort();

        // Fixed: Use correct column names for your database schema
        $users = User::select('userID', 'username')->orderBy('username')->get();
        $admins = Admin::select('adminID', 'adminName')->orderBy('adminName')->get();
        $statuses = Status::select('id', 'name', 'color')
                ->whereNotNull('name')
                ->orderBy('name')
                ->get();

        // NEW: Get item types and statuses for item status filter
        $itemTypes = Item::select('itemType')->distinct()->pluck('itemType');
        $itemStatuses = Status::select('id', 'name')->whereIn('id', function ($query) {
                    $query->select('status_id')->from('items')->whereNotNull('status_id');
                })->get();

        // Get statistics
        $stats = $this->getStatistics();

        return view('audit-logs.index', compact(
                        'auditLogs',
                        'actions',
                        'users',
                        'admins',
                        'statuses',
                        'itemTypes',
                        'itemStatuses',
                        'stats',
                        'hasFilters'
        ));
    }

    /**
     * Show specific audit log details
     */
    public function show($id): JsonResponse {
        try {
            $auditLog = AuditLog::with(['user', 'admin', 'status', 'item.user'])->findOrFail($id);

            return response()->json([
                        'success' => true,
                        'data' => $auditLog
            ]);
        } catch (\Exception $e) {
            return response()->json([
                        'success' => false,
                        'message' => 'Audit log not found'
                            ], 404);
        }
    }

    /**
     * Export audit logs to CSV
     */
    public function export(Request $request) {
        // Get the same filtered results as the index page
        $query = AuditLog::with(['user', 'admin', 'status', 'item.user']);

        // Apply the same filters
        if ($request->filled('log_type')) {
            switch ($request->log_type) {
                case 'user_activity':
                    $query->whereNotNull('userID');
                    break;
                case 'admin_activity':
                    $query->whereNotNull('adminID');
                    break;

                case 'item_status':
                // FIXED: Remove the problematic join
                $query->where(function ($q) {
                    $q->where('audit_logs.action', 'LIKE', '%Item%')
                      ->orWhere('audit_logs.action', 'LIKE', '%Status%')
                      ->orWhereNotNull('audit_logs.itemID')
                      ->orWhereNotNull('audit_logs.clientID');
                });
                break;
            }
        }

        if ($request->filled('item_type') && $request->log_type === 'item_status') {
            $query->whereHas('item', function ($q) use ($request) {
                $q->where('itemType', $request->item_type);
            });
        }

        if ($request->filled('item_status') && $request->log_type === 'item_status') {
            $query->whereHas('item', function ($q) use ($request) {
                $q->where('status_id', $request->item_status);
            });
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('user_id')) {
            $query->where('userID', $request->user_id);
        }

        if ($request->filled('admin_id')) {
            $query->where('adminID', $request->admin_id);
        }
        if ($request->filled('status_id')) {
            $query->where('statusID', $request->status_id);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('timestamp', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('timestamp', '<=', $request->date_to);
        }

        // Get all results for export (not paginated)
        $auditLogs = $query->orderBy('timestamp', 'desc')->get();

        // Create CSV content
        $csvData = [];
        $csvData[] = [
            'Timestamp',
            'Type',
            'Action',
            'User/Admin',
            'User/Admin ID',
            'Item ID',
            'Item Type',
            'Item Description',
            'Item Location',
            'Item Posted By',
            'Status',
            'Comment'
        ];

        foreach ($auditLogs as $log) {
            $type = 'System';
            $username = 'System';
            $userId = '';

            if ($log->user) {
                $type = 'User';
                $username = $log->user->username;
                $userId = $log->user->userID;
            } elseif ($log->admin) {
                $type = 'Admin';
                $username = $log->admin->adminName;
                $userId = $log->admin->adminID;
            }

            // Get item information
            $itemType = '';
            $itemDescription = '';
            $itemLocation = '';
            $itemPostedBy = '';

            if ($log->item) {
                $itemType = ucfirst($log->item->itemType);
                $itemDescription = $log->item->description;
                $itemLocation = $log->item->location;
                $itemPostedBy = $log->item->user ? $log->item->user->username : 'Unknown';
            }

            $csvData[] = [
                $log->timestamp ? $log->timestamp->format('Y-m-d H:i:s') : '',
                $type,
                $log->action,
                $username,
                $userId,
                $log->clientID ?? '',
                $itemType,
                $itemDescription,
                $itemLocation,
                $itemPostedBy,
                $log->status ? $log->status->name : '',
                $log->comment ?? ''
            ];
        }

        // Generate CSV file
        $filename = 'audit_logs_' . date('Y-m-d_H-i-s') . '.csv';

        $callback = function () use ($csvData) {
            $file = fopen('php://output', 'w');

            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, [
                    'Content-Type' => 'text/csv',
                    'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * FIXED: Cleanup old audit logs
     */
    public function cleanup(Request $request) {
        // Validate input
        $request->validate([
            'days' => 'required|integer|min:1|max:365'
                ], [
            'days.required' => 'Number of days is required.',
            'days.integer' => 'Days must be a valid number.',
            'days.min' => 'Days must be at least 1.',
            'days.max' => 'Days cannot exceed 365.'
        ]);

        try {
            // Calculate cutoff date
            $cutoffDate = Carbon::now()->subDays($request->days);

            // Count logs that will be deleted (for reporting)
            $logsToDelete = AuditLog::where('timestamp', '<', $cutoffDate)->count();

            if ($logsToDelete === 0) {
                return redirect()->route('admin.auditlogs')
                                ->with('success', 'No logs found older than ' . $request->days . ' days.');
            }

            // Delete old logs
            $deletedCount = AuditLog::where('timestamp', '<', $cutoffDate)->delete();

            // Log this cleanup action for audit purposes
            $adminId = auth()->guard('admin')->check() ? auth()->guard('admin')->user()->adminID : null;
            $this->logAdminActivity(
                    $adminId,
                    'Audit Log Cleanup',
                    "Deleted {$deletedCount} audit logs older than {$request->days} days"
            );

            return redirect()->route('admin.auditlogs')
                            ->with('success', "Successfully deleted {$deletedCount} old audit log entries.");
        } catch (\Exception $e) {
            // Log the error
            Log::error('Audit log cleanup failed: ' . $e->getMessage());

            return redirect()->route('admin.auditlogs')
                            ->with('error', 'Error occurred while cleaning up audit logs. Please try again.');
        }
    }

    /**
     * AJAX endpoint for cleanup (alternative approach)
     */
    public function cleanupAjax(Request $request): JsonResponse {
        // Validate input
        $request->validate([
            'days' => 'required|integer|min:1|max:365'
        ]);

        try {
            // Calculate cutoff date
            $cutoffDate = Carbon::now()->subDays($request->days);

            // Count logs that will be deleted
            $logsToDelete = AuditLog::where('timestamp', '<', $cutoffDate)->count();

            if ($logsToDelete === 0) {
                return response()->json([
                            'success' => true,
                            'message' => 'No logs found older than ' . $request->days . ' days.',
                            'deleted_count' => 0
                ]);
            }

            // Delete old logs
            $deletedCount = AuditLog::where('timestamp', '<', $cutoffDate)->delete();

            // Log this cleanup action
            $adminId = auth()->guard('admin')->check() ? auth()->guard('admin')->user()->adminID : null;
            $this->logAdminActivity(
                    $adminId,
                    'Audit Log Cleanup',
                    "Deleted {$deletedCount} audit logs older than {$request->days} days"
            );

            return response()->json([
                        'success' => true,
                        'message' => "Successfully deleted {$deletedCount} old audit log entries.",
                        'deleted_count' => $deletedCount
            ]);
        } catch (\Exception $e) {
            Log::error('Audit log cleanup failed: ' . $e->getMessage());

            return response()->json([
                        'success' => false,
                        'message' => 'Error occurred while cleaning up audit logs.',
                        'error' => $e->getMessage()
                            ], 500);
        }
    }

    /**
     * Get audit log statistics
     */
    private function getStatistics() {
        $today = Carbon::today();
        $weekAgo = Carbon::now()->subDays(7);

        return [
            'today_logs' => AuditLog::whereDate('timestamp', $today)->count(),
            'total_logs' => AuditLog::count(),
            'user_activities' => AuditLog::whereNotNull('userID')->count(),
            'admin_activities' => AuditLog::whereNotNull('adminID')->count(),
            'item_activities' => AuditLog::whereNotNull('clientID')->count(), // NEW: Item activities
            'recent_actions' => AuditLog::select('action', DB::raw('count(*) as count'))
                    ->where('timestamp', '>=', $weekAgo)
                    ->groupBy('action')
                    ->orderBy('count', 'desc')
                    ->limit(10)
                    ->get()
        ];
    }

    /**
     * Create a new audit log entry
     */
    public static function createLog($action, $comment = null, $userID = null, $adminID = null, $clientID = null, $statusID = null) {
        try {
            AuditLog::create([
                'action' => $action,
                'comment' => $comment,
                'userID' => $userID,
                'adminID' => $adminID,
                'itemID' => $itemID,
                'clientID' => $itemID,
                'statusID' => $statusID,
                'timestamp' => Carbon::now()
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to create audit log: ' . $e->getMessage());
        }
    }

    /**
     * Log user activity
     */
    public static function logUserActivity($userID, $action, $comment = null, $statusID = null, $clientID = null,$itemID = null) {
        try {
            AuditLog::create([
            'userID' => $userID,
            'action' => $action,
            'comment' => $comment,
            'timestamp' => now(),
            'statusID' => $statusID,
            'itemID' => $itemID,      
            'clientID' => $itemID     
        ]);
        } catch (\Exception $e) {
            Log::error('Failed to log user activity: ' . $e->getMessage());
        }
    }

    /**
     * Log admin activity
     */
public static function logAdminActivity($adminID, $action, $comment = null, $userID = null, $statusID = null, $itemID = null) {
    try {
        AuditLog::create([
            'adminID' => $adminID,
            'userID' => $userID,
            'action' => $action,
            'comment' => $comment,
            'timestamp' => now(),
            'statusID' => $statusID,
            'itemID' => $itemID,      // Fixed: Use the parameter instead of undefined variable
            'clientID' => $itemID     // Map to clientID for compatibility
        ]);
    } catch (\Exception $e) {
        Log::error('Failed to log admin activity: ' . $e->getMessage());
    }
}

    /**
     * Log item status change
     */
    public static function logItemStatusChange($itemID, $oldStatusID, $newStatusID, $userID = null, $adminID = null, $comment = null) {
    try {
        $oldStatus = Status::find($oldStatusID);
        $newStatus = Status::find($newStatusID);

        $comment = $comment ?: "Status changed from '" . ($oldStatus ? $oldStatus->name : 'Unknown') . "' to '{$newStatus->name}' for item ID: {$itemID}";

        AuditLog::create([
            'userID' => $userID,
            'adminID' => $adminID,
            'action' => 'Status Change',
            'comment' => $comment,
            'timestamp' => now(),
            'statusID' => $newStatusID,
            'itemID' => $itemID,      // Use itemID consistently
            'clientID' => $itemID     // Map to clientID for compatibility
        ]);
        
        \Log::info('Status change logged successfully', [
            'item_id' => $itemID,
            'old_status_id' => $oldStatusID,
            'new_status_id' => $newStatusID,
            'user_id' => $userID,
            'admin_id' => $adminID
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Failed to log item status change: ' . $e->getMessage(), [
            'item_id' => $itemID,
            'old_status_id' => $oldStatusID, 
            'new_status_id' => $newStatusID,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
    }
}

    /**
     * Log system activity
     */
    public static function logSystemActivity($action, $comment = null) {
        try {
            AuditLog::create([
                'action' => $action,
                'comment' => $comment,
                'timestamp' => now()
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to log system activity: ' . $e->getMessage());
        }
    }

    /**
     * FIXED: Generate formal audit report
     */
    public function generateReport(Request $request) {
        try {
            // FIXED: Better validation that handles checkbox values properly
            $request->validate([
                'report_title' => 'required|string|max:255',
                'report_format' => 'required|in:pdf,html',
                'additional_notes' => 'nullable|string|max:1000',
                    ], [
                'report_title.required' => 'Report title is required.',
                'report_title.max' => 'Report title cannot exceed 255 characters.',
                'report_format.required' => 'Please select a report format.',
                'report_format.in' => 'Invalid report format selected.',
                'additional_notes.max' => 'Additional notes cannot exceed 1000 characters.',
            ]);

            // FIXED: Handle checkboxes properly (unchecked = false, checked = true)
            $options = [
                'include_summary' => $request->has('include_summary'),
                'include_statistics' => $request->has('include_statistics'),
                'include_charts' => $request->has('include_charts'),
                'include_detailed_logs' => $request->has('include_detailed_logs'),
                'include_recommendations' => $request->has('include_recommendations'),
            ];

            // Ensure at least one section is selected
            if (!array_filter($options)) {
                return redirect()->back()
                                ->withErrors(['sections' => 'Please select at least one section to include in the report.'])
                                ->withInput()
                                ->with('error', 'Please select at least one section to include in the report.');
            }

            // Build the same query as index method with filters
            $query = AuditLog::with(['user', 'admin', 'status', 'item.user']);

            // Apply the same filters
            if ($request->filled('log_type')) {
                switch ($request->log_type) {
                    case 'user_activity':
                        $query->whereNotNull('userID');
                        break;
                    case 'admin_activity':
                        $query->whereNotNull('adminID');
                        break;
                    case 'item_status':
                // FIXED: Remove problematic join
                $query->where(function ($q) {
                    $q->where('audit_logs.action', 'LIKE', '%Item%')
                      ->orWhere('audit_logs.action', 'LIKE', '%Status%')
                      ->orWhereNotNull('audit_logs.itemID')
                      ->orWhereNotNull('audit_logs.clientID');
                });
                break;
                }
            }
// Apply other filters using whereHas instead of joins...
    if ($request->filled('item_type') && $request->log_type === 'item_status') {
        $query->whereHas('item', function ($q) use ($request) {
            $q->where('itemType', $request->item_type);
        });
    }

    if ($request->filled('item_status') && $request->log_type === 'item_status') {
        $query->whereHas('item', function ($q) use ($request) {
            $q->where('status_id', $request->item_status);
        });
    }
            if ($request->filled('action')) {
                $query->where('action', $request->action);
            }

            if ($request->filled('user_id')) {
                $query->where('userID', $request->user_id);
            }

            if ($request->filled('admin_id')) {
                $query->where('adminID', $request->admin_id);
            }

            if ($request->filled('date_from')) {
                $query->whereDate('timestamp', '>=', $request->date_from);
            }

            if ($request->filled('date_to')) {
                $query->whereDate('timestamp', '<=', $request->date_to);
            }

            // Get all matching logs (not paginated for report)
            $auditLogs = $query->orderBy('timestamp', 'desc')->get();

            // Check if we have data to report on
            if ($auditLogs->isEmpty()) {
                return redirect()->back()
                                ->with('error', 'No audit logs found matching your filters. Please adjust your criteria and try again.')
                                ->withInput();
            }

            // Generate statistics for the report
            $reportStats = $this->generateReportStatistics($auditLogs, $request);

            // Get additional data
            $users = User::select('userID', 'username as name')->orderBy('username')->get();
            $admins = Admin::select('adminID', 'adminName as name')->orderBy('adminName')->get();

            // FIXED: Get prepared_by name correctly
            $preparedBy = 'System Administrator';
            if (auth()->guard('admin')->check()) {
                $admin = auth()->guard('admin')->user();
                // Try different possible column names for admin name
                $preparedBy = $admin->adminName ?? $admin->name ?? $admin->username ?? 'System Administrator';
            }

            // Prepare report data
            $reportData = [
                'title' => $request->report_title,
                'prepared_by' => $preparedBy,
                'department' => 'IT Department',
                'purpose' => 'System Audit Review',
                'generated_at' => now(),
                'date_range' => [
                    'from' => $request->date_from,
                    'to' => $request->date_to
                ],
                'filters_applied' => $this->getAppliedFilters($request, $users, $admins),
                'audit_logs' => $auditLogs,
                'statistics' => $reportStats,
                'additional_notes' => $request->additional_notes,
                'options' => $options
            ];

            // Log the report generation activity
            $adminId = auth()->guard('admin')->check() ? auth()->guard('admin')->user()->adminID : null;
            $this->logAdminActivity(
                    $adminId,
                    'Report Generated',
                    "Generated audit report: '{$request->report_title}' in {$request->report_format} format"
            );

            if ($request->report_format === 'pdf') {
                return $this->generatePDFReport($reportData);
            } else {
                return $this->generateHTMLReport($reportData);
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Report generation validation failed: ' . json_encode($e->errors()));

            return redirect()->back()
                            ->withErrors($e->errors())
                            ->withInput()
                            ->with('error', 'Please check the form fields and try again.');
        } catch (\Exception $e) {
            Log::error('Report generation failed: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Report generation failed: ' . $e->getMessage());
        }
    }

    /**
     * Generate report statistics
     */
    private function generateReportStatistics($auditLogs, $request) {
        $stats = [];

        // Basic counts
        $stats['total_entries'] = $auditLogs->count();
        $stats['date_range'] = [
            'from' => $request->date_from ?: ($auditLogs->isNotEmpty() ? $auditLogs->min('timestamp')?->format('Y-m-d') : null),
            'to' => $request->date_to ?: ($auditLogs->isNotEmpty() ? $auditLogs->max('timestamp')?->format('Y-m-d') : null)
        ];

        // Activity breakdown
        $stats['activity_breakdown'] = [
            'user_activities' => $auditLogs->whereNotNull('userID')->count(),
            'admin_activities' => $auditLogs->whereNotNull('adminID')->count(),
            'system_activities' => $auditLogs->whereNull('userID')->whereNull('adminID')->count(),
            'item_activities' => $auditLogs->whereNotNull('clientID')->count() // NEW
        ];

        // Action frequency
        $stats['action_frequency'] = $auditLogs->groupBy('action')
                ->map(function ($group) {
                    return $group->count();
                })
                ->sortDesc()
                ->take(10);

        // Daily activity (last 30 days or filtered range)
        $stats['daily_activity'] = $auditLogs->groupBy(function ($item) {
                    return $item->timestamp ? $item->timestamp->format('Y-m-d') : 'unknown';
                })
                ->map(function ($group) {
                    return $group->count();
                })
                ->sortKeys();

        // Top users/admins
        $stats['top_users'] = $auditLogs->whereNotNull('userID')
                ->groupBy('userID')
                ->map(function ($group) {
                    return [
                'count' => $group->count(),
                'user' => $group->first()->user
                    ];
                })
                ->sortByDesc('count')
                ->take(10);

        $stats['top_admins'] = $auditLogs->whereNotNull('adminID')
                ->groupBy('adminID')
                ->map(function ($group) {
                    return [
                'count' => $group->count(),
                'admin' => $group->first()->admin
                    ];
                })
                ->sortByDesc('count')
                ->take(10);

        // Peak activity hours
        $stats['hourly_activity'] = $auditLogs->groupBy(function ($item) {
                    return $item->timestamp ? $item->timestamp->format('H') : '00';
                })
                ->map(function ($group) {
                    return $group->count();
                })
                ->sortKeys();

        return $stats;
    }

    /**
     * Get applied filters for report
     */
    private function getAppliedFilters($request, $users, $admins) {
        $filters = [];

        if ($request->filled('log_type')) {
            $filters['Log Type'] = ucfirst(str_replace('_', ' ', $request->log_type));
        }

        if ($request->filled('action')) {
            $filters['Action'] = $request->action;
        }

        if ($request->filled('user_id')) {
            $user = $users->where('userID', $request->user_id)->first();
            $filters['User'] = $user ? $user->username : 'Unknown';
        }

        if ($request->filled('admin_id')) {
            $admin = $admins->where('adminID', $request->admin_id)->first();
            $filters['Admin'] = $admin ? $admin->adminName : 'Unknown';
        }

        if ($request->filled('status_id')) {
            $status = Status::find($request->status_id);
            $filters['Status'] = $status ? $status->name : 'Unknown';
        }

        if ($request->filled('item_type')) {
            $filters['Item Type'] = ucfirst($request->item_type);
        }

        if ($request->filled('item_status')) {
            $status = Status::find($request->item_status);
            $filters['Item Status'] = $status ? $status->name : 'Unknown';
        }

        if ($request->filled('date_from')) {
            $filters['Date From'] = $request->date_from;
        }

        if ($request->filled('date_to')) {
            $filters['Date To'] = $request->date_to;
        }

        return $filters;
    }

    /**
     * FIXED: Generate PDF report
     */
    private function generatePDFReport($reportData) {
        try {
            // Create PDF instance with error handling
            $pdf = PDF::loadView('audit-logs.report-template-pdf', $reportData);
            $pdf->setPaper('A4', 'portrait');

            // Configure PDF options for better compatibility
            $pdf->setOptions([
                'isHtml5ParserEnabled' => true,
                'isPhpEnabled' => true,
                'defaultFont' => 'Arial',
                'tempDir' => storage_path('app/temp')
            ]);

            $filename = 'Audit_Report_' . now()->format('Y-m-d_H-i-s') . '.pdf';

            // Return PDF download
            return $pdf->download($filename);
        } catch (\Exception $e) {
            Log::error('PDF generation failed: ' . $e->getMessage());
            Log::error('PDF generation stack trace: ' . $e->getTraceAsString());
            throw new \Exception('PDF generation failed: ' . $e->getMessage());
        }
    }

    /**
     * Generate HTML report
     */
    private function generateHTMLReport($reportData) {
        return view('audit-logs.report-template', $reportData);
    }
}
