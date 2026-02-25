<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feedback;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class AdminFeedbackController extends Controller
{
    /**
     * Display admin feedback dashboard
     */
    public function index(Request $request)
    {
        // Get feedback with user relationship
        $query = Feedback::with('user');
        
        // Simple search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('comment', 'like', "%{$search}%");
        }
        
        // Date filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        // Get paginated feedback
        $feedback = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Get basic statistics using your existing structure
        $stats = [
            'total_feedback' => Feedback::count(),
            'today_feedback' => Feedback::whereDate('created_at', today())->count(),
            'this_week_feedback' => Feedback::whereBetween('created_at', [
                now()->startOfWeek(), 
                now()->endOfWeek()
            ])->count(),
            'this_month_feedback' => Feedback::whereMonth('created_at', now()->month)
                                           ->whereYear('created_at', now()->year)
                                           ->count(),
            'unique_users' => Feedback::distinct('userID')->count(),
            'average_length' => round(Feedback::selectRaw('AVG(LENGTH(comment)) as avg_length')->first()->avg_length ?? 0),
        ];
        
        return view('admin.feedback.index', compact('feedback', 'stats'));
    }
    
    /**
     * Show individual feedback details
     */
    public function show($feedbackId)
    {
        $feedback = Feedback::with('user')->findOrFail($feedbackId);
        
        // Get user's other feedback for context
        $userOtherFeedback = Feedback::where('userID', $feedback->userID)
                                   ->where('feedbackID', '!=', $feedbackId)
                                   ->orderBy('created_at', 'desc')
                                   ->limit(5)
                                   ->get();
        
        return view('admin.feedback.show', compact('feedback', 'userOtherFeedback'));
    }
    
    /**
     * Delete feedback (admin action)
     */
    public function destroy($feedbackId)
    {
        try {
            $feedback = Feedback::findOrFail($feedbackId);
            $feedback->delete();
            
            Log::info('Admin deleted feedback', [
                'feedback_id' => $feedbackId,
                'admin_id' => auth('admin')->id()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Feedback deleted successfully.'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error deleting feedback: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Failed to delete feedback.'
            ], 500);
        }
    }
    
    /**
     * Export feedback data as CSV
     */
    public function export(Request $request)
    {
        $query = Feedback::with('user');
        
        // Apply same filters as index
        if ($request->filled('search')) {
            $query->where('comment', 'like', "%{$request->search}%");
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $feedback = $query->orderBy('created_at', 'desc')->get();
        
        $filename = 'feedback_export_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];
        
        $callback = function() use ($feedback) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'Feedback ID',
                'User ID', 
                'Username',
                'Email',
                'Feedback Comment',
                'Character Count',
                'Date Submitted',
                'Time Submitted'
            ]);
            
            foreach ($feedback as $item) {
                fputcsv($file, [
                    $item->feedbackID,
                    $item->userID,
                    $item->user->username ?? 'Deleted User',
                    $item->user->userEmail ?? 'N/A',
                    $item->comment,
                    strlen($item->comment),
                    $item->created_at->format('Y-m-d'),
                    $item->created_at->format('H:i:s')
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Get feedback statistics for AJAX requests
     */
    public function getStats()
    {
        $stats = [
            'total_feedback' => Feedback::count(),
            'today_feedback' => Feedback::whereDate('created_at', today())->count(),
            'this_week_feedback' => Feedback::whereBetween('created_at', [
                now()->startOfWeek(), 
                now()->endOfWeek()
            ])->count(),
            'this_month_feedback' => Feedback::whereMonth('created_at', now()->month)
                                           ->whereYear('created_at', now()->year)
                                           ->count(),
            'unique_users' => Feedback::distinct('userID')->count(),
            'average_length' => round(Feedback::selectRaw('AVG(LENGTH(comment)) as avg_length')->first()->avg_length ?? 0),
            
            // Get recent feedback for quick preview
            'recent_feedback' => Feedback::with('user')
                                       ->orderBy('created_at', 'desc')
                                       ->limit(5)
                                       ->get()
                                       ->map(function($item) {
                                           return [
                                               'id' => $item->feedbackID,
                                               'comment' => substr($item->comment, 0, 50) . (strlen($item->comment) > 50 ? '...' : ''),
                                               'username' => $item->user->username ?? 'Deleted User',
                                               'date' => $item->created_at->format('M j, Y'),
                                               'time_ago' => $item->created_at->diffForHumans()
                                           ];
                                       })
        ];
        
        return response()->json($stats);
    }
    
    /**
     * Get daily feedback data for the last 30 days (for charts)
     */
    public function getDailyStats()
    {
        $dailyStats = Feedback::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                             ->whereDate('created_at', '>=', now()->subDays(30))
                             ->groupBy('date')
                             ->orderBy('date')
                             ->get();
        
        // Fill in missing dates with 0 count
        $result = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $count = $dailyStats->where('date', $date)->first()->count ?? 0;
            $result[] = [
                'date' => $date,
                'count' => $count,
                'formatted_date' => now()->subDays($i)->format('M j')
            ];
        }
        
        return response()->json($result);
    }
}