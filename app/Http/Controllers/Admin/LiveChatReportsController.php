<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\LiveChatSession;
use App\Models\LiveChatMessage;
use App\Models\AgentAvailability;
use App\Models\Admin;
use Carbon\Carbon;

class LiveChatReportsController extends Controller
{
    /**
     * Display live chat reports dashboard
     */
    public function index(Request $request)
    {
        $dateRange = $request->get('date_range', '30');
        $startDate = $this->getStartDate($dateRange);
        $endDate = now();

        // Get summary statistics
        $stats = $this->getSummaryStats($startDate, $endDate);
        
        // Get chart data
        $chartData = $this->getChartData($startDate, $endDate);
        
        // Get agent performance
        $agentPerformance = $this->getAgentPerformance($startDate, $endDate);
        
        // Get popular escalation reasons
        $escalationReasons = $this->getEscalationReasons($startDate, $endDate);

        return view('admin.livechat.reports.index', compact(
            'stats', 
            'chartData', 
            'agentPerformance', 
            'escalationReasons',
            'dateRange'
        ));
    }

    /**
     * Get analytics data (AJAX endpoint)
     */
    public function analytics(Request $request)
    {
        $dateRange = $request->get('date_range', '30');
        $startDate = $this->getStartDate($dateRange);
        $endDate = now();

        try {
            $analytics = [
                'summary' => $this->getSummaryStats($startDate, $endDate),
                'daily_trends' => $this->getDailyTrends($startDate, $endDate),
                'hourly_distribution' => $this->getHourlyDistribution($startDate, $endDate),
                'response_times' => $this->getResponseTimeAnalytics($startDate, $endDate),
                'satisfaction_ratings' => $this->getSatisfactionRatings($startDate, $endDate),
                'escalation_analysis' => $this->getEscalationAnalysis($startDate, $endDate),
                'agent_workload' => $this->getAgentWorkload($startDate, $endDate)
            ];

            return response()->json([
                'success' => true,
                'analytics' => $analytics,
                'date_range' => [
                    'start' => $startDate->format('Y-m-d'),
                    'end' => $endDate->format('Y-m-d'),
                    'days' => $startDate->diffInDays($endDate)
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error getting live chat analytics: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to load analytics data'
            ], 500);
        }
    }

    /**
     * Export live chat reports
     */
    public function export(Request $request)
    {
        $request->validate([
            'format' => 'required|in:csv,excel,pdf',
            'report_type' => 'required|in:sessions,messages,agents,satisfaction',
            'date_range' => 'required|string'
        ]);

        $format = $request->format;
        $reportType = $request->report_type;
        $dateRange = $request->date_range;
        $startDate = $this->getStartDate($dateRange);
        $endDate = now();

        try {
            switch ($reportType) {
                case 'sessions':
                    return $this->exportSessions($format, $startDate, $endDate);
                case 'messages':
                    return $this->exportMessages($format, $startDate, $endDate);
                case 'agents':
                    return $this->exportAgentPerformance($format, $startDate, $endDate);
                case 'satisfaction':
                    return $this->exportSatisfactionData($format, $startDate, $endDate);
                default:
                    return response()->json(['error' => 'Invalid report type'], 400);
            }

        } catch (\Exception $e) {
            Log::error('Error exporting live chat report: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to export report. Please try again.'
            ], 500);
        }
    }

    /**
     * Get summary statistics
     */
    private function getSummaryStats($startDate, $endDate)
    {
        $totalSessions = LiveChatSession::whereBetween('created_at', [$startDate, $endDate])->count();
        
        $resolvedSessions = LiveChatSession::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'resolved')
            ->count();
        
        $averageWaitTime = LiveChatSession::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', '!=', 'waiting')
            ->avg('waiting_time_seconds') ?? 0;
        
        $averageChatDuration = LiveChatSession::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'resolved')
            ->whereNotNull('chat_duration_seconds')
            ->avg('chat_duration_seconds') ?? 0;
        
        $averageSatisfaction = LiveChatSession::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'resolved')
            ->whereNotNull('satisfaction_rating')
            ->avg('satisfaction_rating') ?? 0;
        
        $totalMessages = LiveChatMessage::whereHas('session', function ($query) use ($startDate, $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        })->count();

        return [
            'total_sessions' => $totalSessions,
            'resolved_sessions' => $resolvedSessions,
            'resolution_rate' => $totalSessions > 0 ? round(($resolvedSessions / $totalSessions) * 100, 1) : 0,
            'average_wait_time' => round($averageWaitTime / 60, 1), // Convert to minutes
            'average_chat_duration' => round($averageChatDuration / 60, 1), // Convert to minutes
            'average_satisfaction' => round($averageSatisfaction, 1),
            'total_messages' => $totalMessages,
            'messages_per_session' => $totalSessions > 0 ? round($totalMessages / $totalSessions, 1) : 0
        ];
    }

    /**
     * Get chart data for dashboard
     */
    private function getChartData($startDate, $endDate)
    {
        // Daily session counts
        $dailyData = LiveChatSession::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Status distribution
        $statusData = LiveChatSession::selectRaw('status, COUNT(*) as count')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('status')
            ->get();

        // Priority distribution
        $priorityData = LiveChatSession::selectRaw('priority, COUNT(*) as count')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('priority')
            ->get();

        return [
            'daily_sessions' => $dailyData,
            'status_distribution' => $statusData,
            'priority_distribution' => $priorityData
        ];
    }

    /**
     * Get agent performance data
     */
    private function getAgentPerformance($startDate, $endDate)
    {
        return DB::table('live_chat_sessions as lcs')
            ->join('admins as a', 'lcs.adminID', '=', 'a.adminID')
            ->select([
                'a.adminID',
                'a.adminName',
                DB::raw('COUNT(lcs.sessionID) as total_sessions'),
                DB::raw('COUNT(CASE WHEN lcs.status = "resolved" THEN 1 END) as resolved_sessions'),
                DB::raw('AVG(lcs.waiting_time_seconds) as avg_wait_time'),
                DB::raw('AVG(lcs.chat_duration_seconds) as avg_chat_duration'),
                DB::raw('AVG(lcs.satisfaction_rating) as avg_satisfaction')
            ])
            ->whereBetween('lcs.created_at', [$startDate, $endDate])
            ->whereNotNull('lcs.adminID')
            ->groupBy('a.adminID', 'a.adminName')
            ->orderByDesc('total_sessions')
            ->get()
            ->map(function ($agent) {
                return [
                    'agent_id' => $agent->adminID,
                    'agent_name' => $agent->adminName,
                    'total_sessions' => $agent->total_sessions,
                    'resolved_sessions' => $agent->resolved_sessions,
                    'resolution_rate' => $agent->total_sessions > 0 ? 
                        round(($agent->resolved_sessions / $agent->total_sessions) * 100, 1) : 0,
                    'avg_wait_time' => round(($agent->avg_wait_time ?? 0) / 60, 1),
                    'avg_chat_duration' => round(($agent->avg_chat_duration ?? 0) / 60, 1),
                    'avg_satisfaction' => round($agent->avg_satisfaction ?? 0, 1)
                ];
            });
    }

    /**
     * Get escalation reasons analysis
     */
    private function getEscalationReasons($startDate, $endDate)
    {
        return LiveChatSession::selectRaw('escalation_reason, COUNT(*) as count')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('escalation_reason')
            ->groupBy('escalation_reason')
            ->orderByDesc('count')
            ->limit(10)
            ->get();
    }

    /**
     * Get daily trends
     */
    private function getDailyTrends($startDate, $endDate)
    {
        return LiveChatSession::selectRaw('
                DATE(created_at) as date,
                COUNT(*) as total_sessions,
                COUNT(CASE WHEN status = "resolved" THEN 1 END) as resolved_sessions,
                AVG(waiting_time_seconds) as avg_wait_time,
                AVG(satisfaction_rating) as avg_satisfaction
            ')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(function ($day) {
                return [
                    'date' => $day->date,
                    'total_sessions' => $day->total_sessions,
                    'resolved_sessions' => $day->resolved_sessions,
                    'resolution_rate' => $day->total_sessions > 0 ? 
                        round(($day->resolved_sessions / $day->total_sessions) * 100, 1) : 0,
                    'avg_wait_time' => round(($day->avg_wait_time ?? 0) / 60, 1),
                    'avg_satisfaction' => round($day->avg_satisfaction ?? 0, 1)
                ];
            });
    }

    /**
     * Get hourly distribution
     */
    private function getHourlyDistribution($startDate, $endDate)
    {
        return LiveChatSession::selectRaw('
                HOUR(created_at) as hour,
                COUNT(*) as session_count,
                AVG(waiting_time_seconds) as avg_wait_time
            ')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('hour')
            ->orderBy('hour')
            ->get()
            ->map(function ($hour) {
                return [
                    'hour' => $hour->hour,
                    'session_count' => $hour->session_count,
                    'avg_wait_time' => round(($hour->avg_wait_time ?? 0) / 60, 1)
                ];
            });
    }

    /**
     * Get response time analytics
     */
    private function getResponseTimeAnalytics($startDate, $endDate)
    {
        $sessions = LiveChatSession::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', '!=', 'waiting')
            ->get(['waiting_time_seconds']);

        $waitTimes = $sessions->pluck('waiting_time_seconds')->filter();

        if ($waitTimes->isEmpty()) {
            return [
                'average' => 0,
                'median' => 0,
                'min' => 0,
                'max' => 0,
                'under_1_min' => 0,
                'under_5_min' => 0,
                'over_5_min' => 0
            ];
        }

        return [
            'average' => round($waitTimes->avg() / 60, 1),
            'median' => round($waitTimes->median() / 60, 1),
            'min' => round($waitTimes->min() / 60, 1),
            'max' => round($waitTimes->max() / 60, 1),
            'under_1_min' => $waitTimes->filter(fn($time) => $time <= 60)->count(),
            'under_5_min' => $waitTimes->filter(fn($time) => $time <= 300)->count(),
            'over_5_min' => $waitTimes->filter(fn($time) => $time > 300)->count()
        ];
    }

    /**
     * Get satisfaction ratings analysis
     */
    private function getSatisfactionRatings($startDate, $endDate)
    {
        $ratings = LiveChatSession::whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('satisfaction_rating')
            ->get(['satisfaction_rating', 'user_feedback']);

        if ($ratings->isEmpty()) {
            return [
                'average' => 0,
                'total_responses' => 0,
                'distribution' => [],
                'feedback_highlights' => []
            ];
        }

        $distribution = $ratings->groupBy('satisfaction_rating')
            ->map(fn($group) => $group->count())
            ->sortKeys();

        $feedbackHighlights = $ratings->filter(fn($session) => !empty($session->user_feedback))
            ->take(5)
            ->map(fn($session) => [
                'rating' => $session->satisfaction_rating,
                'feedback' => $session->user_feedback
            ]);

        return [
            'average' => round($ratings->avg('satisfaction_rating'), 1),
            'total_responses' => $ratings->count(),
            'distribution' => $distribution,
            'feedback_highlights' => $feedbackHighlights
        ];
    }

    /**
     * Get escalation analysis
     */
    private function getEscalationAnalysis($startDate, $endDate)
    {
        $totalSessions = LiveChatSession::whereBetween('created_at', [$startDate, $endDate])->count();
        $escalatedSessions = LiveChatSession::whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('chatbot_session_id')
            ->count();

        $escalationReasons = LiveChatSession::whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('escalation_reason')
            ->selectRaw('escalation_reason, COUNT(*) as count')
            ->groupBy('escalation_reason')
            ->orderByDesc('count')
            ->get();

        return [
            'total_sessions' => $totalSessions,
            'escalated_sessions' => $escalatedSessions,
            'escalation_rate' => $totalSessions > 0 ? round(($escalatedSessions / $totalSessions) * 100, 1) : 0,
            'top_reasons' => $escalationReasons
        ];
    }

    /**
     * Get agent workload distribution
     */
    private function getAgentWorkload($startDate, $endDate)
    {
        return AgentAvailability::with('admin')
            ->get()
            ->map(function ($availability) use ($startDate, $endDate) {
                $sessionsHandled = LiveChatSession::where('adminID', $availability->adminID)
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->count();

                return [
                    'agent_id' => $availability->adminID,
                    'agent_name' => $availability->admin->adminName ?? 'Unknown',
                    'current_status' => $availability->status,
                    'max_concurrent' => $availability->max_concurrent_chats,
                    'current_chats' => $availability->current_chats,
                    'sessions_handled' => $sessionsHandled,
                    'last_activity' => $availability->last_activity ? 
                        $availability->last_activity->format('M j, H:i') : 'Never'
                ];
            });
    }

    /**
     * Export sessions data
     */
    private function exportSessions($format, $startDate, $endDate)
    {
        $sessions = LiveChatSession::with(['user', 'admin'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        if ($format === 'csv') {
            $filename = 'livechat_sessions_' . now()->format('Y-m-d') . '.csv';
            
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];

            $callback = function() use ($sessions) {
                $file = fopen('php://output', 'w');
                
                fputcsv($file, [
                    'Session ID', 'User', 'Agent', 'Status', 'Priority', 
                    'Escalation Reason', 'Wait Time (min)', 'Chat Duration (min)', 
                    'Satisfaction', 'Created At', 'Resolved At'
                ]);

                foreach ($sessions as $session) {
                    fputcsv($file, [
                        $session->sessionID,
                        $session->user->username ?? 'Unknown',
                        $session->admin->adminName ?? 'Unassigned',
                        $session->status,
                        $session->priority,
                        $session->escalation_reason,
                        round($session->waiting_time_seconds / 60, 1),
                        round(($session->chat_duration_seconds ?? 0) / 60, 1),
                        $session->satisfaction_rating,
                        $session->created_at->format('Y-m-d H:i:s'),
                        $session->resolved_at ? $session->resolved_at->format('Y-m-d H:i:s') : ''
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        return response()->json([
            'success' => true,
            'sessions' => $sessions,
            'exported_at' => now()->toISOString()
        ]);
    }

    /**
     * Export messages data
     */
    private function exportMessages($format, $startDate, $endDate)
    {
        $messages = LiveChatMessage::with(['session.user', 'session.admin'])
            ->whereHas('session', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->get();

        if ($format === 'csv') {
            $filename = 'livechat_messages_' . now()->format('Y-m-d') . '.csv';
            
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];

            $callback = function() use ($messages) {
                $file = fopen('php://output', 'w');
                
                fputcsv($file, [
                    'Message ID', 'Session ID', 'Sender Type', 'Message', 
                    'User', 'Agent', 'Sent At'
                ]);

                foreach ($messages as $message) {
                    fputcsv($file, [
                        $message->messageID,
                        $message->sessionID,
                        $message->sender_type,
                        $message->message,
                        $message->session->user->username ?? 'Unknown',
                        $message->session->admin->adminName ?? 'Unassigned',
                        $message->created_at->format('Y-m-d H:i:s')
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        return response()->json([
            'success' => true,
            'messages' => $messages,
            'exported_at' => now()->toISOString()
        ]);
    }

    /**
     * Export agent performance data
     */
    private function exportAgentPerformance($format, $startDate, $endDate)
    {
        $agentData = $this->getAgentPerformance($startDate, $endDate);

        if ($format === 'csv') {
            $filename = 'agent_performance_' . now()->format('Y-m-d') . '.csv';
            
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];

            $callback = function() use ($agentData) {
                $file = fopen('php://output', 'w');
                
                fputcsv($file, [
                    'Agent ID', 'Agent Name', 'Total Sessions', 'Resolved Sessions', 
                    'Resolution Rate %', 'Avg Wait Time (min)', 'Avg Chat Duration (min)', 
                    'Avg Satisfaction'
                ]);

                foreach ($agentData as $agent) {
                    fputcsv($file, [
                        $agent['agent_id'],
                        $agent['agent_name'],
                        $agent['total_sessions'],
                        $agent['resolved_sessions'],
                        $agent['resolution_rate'],
                        $agent['avg_wait_time'],
                        $agent['avg_chat_duration'],
                        $agent['avg_satisfaction']
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        return response()->json([
            'success' => true,
            'agent_performance' => $agentData,
            'exported_at' => now()->toISOString()
        ]);
    }

    /**
     * Export satisfaction data
     */
    private function exportSatisfactionData($format, $startDate, $endDate)
    {
        $satisfactionData = LiveChatSession::with(['user', 'admin'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('satisfaction_rating')
            ->get();

        if ($format === 'csv') {
            $filename = 'satisfaction_data_' . now()->format('Y-m-d') . '.csv';
            
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];

            $callback = function() use ($satisfactionData) {
                $file = fopen('php://output', 'w');
                
                fputcsv($file, [
                    'Session ID', 'User', 'Agent', 'Rating', 'Feedback', 'Session Date'
                ]);

                foreach ($satisfactionData as $session) {
                    fputcsv($file, [
                        $session->sessionID,
                        $session->user->username ?? 'Unknown',
                        $session->admin->adminName ?? 'Unassigned',
                        $session->satisfaction_rating,
                        $session->user_feedback,
                        $session->created_at->format('Y-m-d H:i:s')
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        return response()->json([
            'success' => true,
            'satisfaction_data' => $satisfactionData,
            'exported_at' => now()->toISOString()
        ]);
    }

    /**
     * Get start date based on range string
     */
    private function getStartDate($range)
    {
        switch ($range) {
            case '7':
                return now()->subDays(7);
            case '30':
                return now()->subDays(30);
            case '90':
                return now()->subDays(90);
            case 'this_month':
                return now()->startOfMonth();
            case 'last_month':
                return now()->subMonth()->startOfMonth();
            case 'this_year':
                return now()->startOfYear();
            default:
                return now()->subDays(30);
        }
    }
}