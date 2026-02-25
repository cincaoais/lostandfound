<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\EscalationTrigger;

class EscalationTriggerController extends Controller
{
    /**
     * Display escalation triggers management page
     */
    public function index()
    {
        $triggers = EscalationTrigger::orderBy('trigger_type')
            ->orderBy('priority', 'desc')
            ->get();
        
        $stats = [
            'total_triggers' => $triggers->count(),
            'active_triggers' => $triggers->where('is_active', true)->count(),
            'keyword_triggers' => $triggers->where('trigger_type', 'keyword')->count(),
            'sentiment_triggers' => $triggers->where('trigger_type', 'sentiment')->count(),
        ];
        
        return view('admin.escalation.index', compact('triggers', 'stats'));
    }

    /**
     * Store a new escalation trigger
     */
    public function store(Request $request)
    {
        $request->validate([
            'trigger_type' => 'required|in:keyword,intent,sentiment,manual',
            'trigger_value' => 'required|string|max:255',
            'priority' => 'required|in:low,medium,high,urgent',
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean'
        ]);

        try {
            // Check for duplicates
            $existing = EscalationTrigger::where('trigger_type', $request->trigger_type)
                ->where('trigger_value', strtolower($request->trigger_value))
                ->first();

            if ($existing) {
                return response()->json([
                    'success' => false,
                    'error' => 'A trigger with this type and value already exists.'
                ], 400);
            }

            $trigger = EscalationTrigger::create([
                'trigger_type' => $request->trigger_type,
                'trigger_value' => strtolower($request->trigger_value),
                'priority' => $request->priority,
                'description' => $request->description,
                'is_active' => $request->boolean('is_active', true)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Escalation trigger created successfully.',
                'trigger' => [
                    'id' => $trigger->id,
                    'trigger_type' => $trigger->trigger_type,
                    'trigger_value' => $trigger->trigger_value,
                    'priority' => $trigger->priority,
                    'description' => $trigger->description,
                    'is_active' => $trigger->is_active,
                    'trigger_count' => $trigger->trigger_count,
                    'created_at' => $trigger->created_at->format('M j, Y')
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error creating escalation trigger: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to create escalation trigger. Please try again.'
            ], 500);
        }
    }

    /**
     * Update an existing escalation trigger
     */
    public function update(Request $request, $triggerId)
    {
        $request->validate([
            'trigger_type' => 'required|in:keyword,intent,sentiment,manual',
            'trigger_value' => 'required|string|max:255',
            'priority' => 'required|in:low,medium,high,urgent',
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean'
        ]);

        try {
            $trigger = EscalationTrigger::findOrFail($triggerId);

            // Check for duplicates (excluding current trigger)
            $existing = EscalationTrigger::where('trigger_type', $request->trigger_type)
                ->where('trigger_value', strtolower($request->trigger_value))
                ->where('id', '!=', $triggerId)
                ->first();

            if ($existing) {
                return response()->json([
                    'success' => false,
                    'error' => 'A trigger with this type and value already exists.'
                ], 400);
            }

            $trigger->update([
                'trigger_type' => $request->trigger_type,
                'trigger_value' => strtolower($request->trigger_value),
                'priority' => $request->priority,
                'description' => $request->description,
                'is_active' => $request->boolean('is_active', true)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Escalation trigger updated successfully.',
                'trigger' => [
                    'id' => $trigger->id,
                    'trigger_type' => $trigger->trigger_type,
                    'trigger_value' => $trigger->trigger_value,
                    'priority' => $trigger->priority,
                    'description' => $trigger->description,
                    'is_active' => $trigger->is_active,
                    'trigger_count' => $trigger->trigger_count,
                    'updated_at' => $trigger->updated_at->format('M j, Y')
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error updating escalation trigger: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to update escalation trigger. Please try again.'
            ], 500);
        }
    }

    /**
     * Delete an escalation trigger
     */
    public function destroy($triggerId)
    {
        try {
            $trigger = EscalationTrigger::findOrFail($triggerId);
            
            // Store info for response
            $triggerInfo = [
                'type' => $trigger->trigger_type,
                'value' => $trigger->trigger_value
            ];
            
            $trigger->delete();

            return response()->json([
                'success' => true,
                'message' => "Escalation trigger '{$triggerInfo['value']}' deleted successfully."
            ]);

        } catch (\Exception $e) {
            Log::error('Error deleting escalation trigger: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to delete escalation trigger. Please try again.'
            ], 500);
        }
    }

    /**
     * Toggle trigger active status
     */
    public function toggle($triggerId)
    {
        try {
            $trigger = EscalationTrigger::findOrFail($triggerId);
            
            $trigger->update([
                'is_active' => !$trigger->is_active
            ]);

            $status = $trigger->is_active ? 'activated' : 'deactivated';

            return response()->json([
                'success' => true,
                'message' => "Escalation trigger '{$trigger->trigger_value}' {$status} successfully.",
                'is_active' => $trigger->is_active
            ]);

        } catch (\Exception $e) {
            Log::error('Error toggling escalation trigger: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to toggle escalation trigger. Please try again.'
            ], 500);
        }
    }

    /**
     * Get escalation trigger analytics
     */
    public function analytics(Request $request)
    {
        $days = $request->get('days', 30);
        $startDate = now()->subDays($days);

        try {
            // Get trigger usage statistics
            $triggerStats = EscalationTrigger::selectRaw('
                    trigger_type,
                    COUNT(*) as total_triggers,
                    SUM(trigger_count) as total_activations,
                    AVG(trigger_count) as avg_activations
                ')
                ->groupBy('trigger_type')
                ->get();

            // Get most activated triggers
            $topTriggers = EscalationTrigger::orderBy('trigger_count', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($trigger) {
                    return [
                        'trigger_value' => $trigger->trigger_value,
                        'trigger_type' => $trigger->trigger_type,
                        'activations' => $trigger->trigger_count,
                        'priority' => $trigger->priority,
                        'is_active' => $trigger->is_active
                    ];
                });

            // Get priority distribution
            $priorityStats = EscalationTrigger::selectRaw('
                    priority,
                    COUNT(*) as count,
                    SUM(trigger_count) as total_activations
                ')
                ->groupBy('priority')
                ->get();

            return response()->json([
                'success' => true,
                'analytics' => [
                    'trigger_stats' => $triggerStats,
                    'top_triggers' => $topTriggers,
                    'priority_stats' => $priorityStats,
                    'period' => "{$days} days"
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error getting escalation analytics: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to load analytics data.'
            ], 500);
        }
    }

    /**
     * Bulk operations on triggers
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'trigger_ids' => 'required|array',
            'trigger_ids.*' => 'integer|exists:escalation_triggers,id'
        ]);

        try {
            $triggerIds = $request->trigger_ids;
            $action = $request->action;
            $affectedCount = 0;

            switch ($action) {
                case 'activate':
                    $affectedCount = EscalationTrigger::whereIn('id', $triggerIds)
                        ->update(['is_active' => true]);
                    $message = "Activated {$affectedCount} escalation triggers.";
                    break;

                case 'deactivate':
                    $affectedCount = EscalationTrigger::whereIn('id', $triggerIds)
                        ->update(['is_active' => false]);
                    $message = "Deactivated {$affectedCount} escalation triggers.";
                    break;

                case 'delete':
                    $affectedCount = EscalationTrigger::whereIn('id', $triggerIds)->count();
                    EscalationTrigger::whereIn('id', $triggerIds)->delete();
                    $message = "Deleted {$affectedCount} escalation triggers.";
                    break;
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'affected_count' => $affectedCount
            ]);

        } catch (\Exception $e) {
            Log::error('Error performing bulk action on triggers: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to perform bulk action. Please try again.'
            ], 500);
        }
    }

    /**
     * Test escalation triggers against sample text
     */
    public function testTriggers(Request $request)
    {
        $request->validate([
            'test_message' => 'required|string|max:1000'
        ]);

        try {
            $testMessage = $request->test_message;
            $matchedTriggers = EscalationTrigger::checkForTriggers($testMessage);

            $results = $matchedTriggers->map(function ($trigger) {
                return [
                    'id' => $trigger->id,
                    'trigger_type' => $trigger->trigger_type,
                    'trigger_value' => $trigger->trigger_value,
                    'priority' => $trigger->priority,
                    'description' => $trigger->description
                ];
            });

            return response()->json([
                'success' => true,
                'test_message' => $testMessage,
                'matched_triggers' => $results,
                'would_escalate' => $results->isNotEmpty(),
                'highest_priority' => $results->isNotEmpty() ? 
                    $results->sortByDesc(function($trigger) {
                        $priorities = ['low' => 1, 'medium' => 2, 'high' => 3, 'urgent' => 4];
                        return $priorities[$trigger['priority']] ?? 0;
                    })->first()['priority'] : null
            ]);

        } catch (\Exception $e) {
            Log::error('Error testing escalation triggers: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to test triggers. Please try again.'
            ], 500);
        }
    }

    /**
     * Export escalation triggers
     */
    public function export(Request $request)
    {
        $format = $request->get('format', 'csv');

        try {
            $triggers = EscalationTrigger::orderBy('trigger_type')
                ->orderBy('priority', 'desc')
                ->get();

            if ($format === 'csv') {
                $filename = 'escalation_triggers_' . now()->format('Y-m-d') . '.csv';
                
                $headers = [
                    'Content-Type' => 'text/csv',
                    'Content-Disposition' => "attachment; filename=\"{$filename}\"",
                ];

                $callback = function() use ($triggers) {
                    $file = fopen('php://output', 'w');
                    
                    // CSV headers
                    fputcsv($file, [
                        'ID', 'Type', 'Value', 'Priority', 'Active', 
                        'Description', 'Trigger Count', 'Created At'
                    ]);

                    // CSV data
                    foreach ($triggers as $trigger) {
                        fputcsv($file, [
                            $trigger->id,
                            $trigger->trigger_type,
                            $trigger->trigger_value,
                            $trigger->priority,
                            $trigger->is_active ? 'Yes' : 'No',
                            $trigger->description,
                            $trigger->trigger_count,
                            $trigger->created_at->format('Y-m-d H:i:s')
                        ]);
                    }

                    fclose($file);
                };

                return response()->stream($callback, 200, $headers);
            }

            // JSON export
            return response()->json([
                'success' => true,
                'triggers' => $triggers,
                'exported_at' => now()->toISOString(),
                'total_count' => $triggers->count()
            ]);

        } catch (\Exception $e) {
            Log::error('Error exporting escalation triggers: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Unable to export triggers. Please try again.'
            ], 500);
        }
    }
}