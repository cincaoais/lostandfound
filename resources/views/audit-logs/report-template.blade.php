<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Audit Report' }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background: #fff;
        }
        
        .report-header {
            text-align: center;
            border-bottom: 3px solid #007bff;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .report-title {
            font-size: 28px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 10px;
        }
        
        .report-meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
        }
        
        .meta-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #dee2e6;
        }
        
        .meta-label {
            font-weight: bold;
            color: #495057;
        }
        
        .section {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        
        .section-title {
            font-size: 20px;
            font-weight: bold;
            color: #007bff;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        
        .filters-applied {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .filter-tag {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 6px 12px;
            margin: 4px;
            border-radius: 4px;
            font-size: 13px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            border-left: 4px solid #007bff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .stat-number {
            font-size: 28px;
            font-weight: bold;
            color: #007bff;
            display: block;
        }
        
        .stat-label {
            color: #6c757d;
            font-size: 14px;
            margin-top: 5px;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .table th,
        .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }
        
        .table th {
            background-color: #007bff;
            color: white;
            font-weight: bold;
        }
        
        .table tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .table tr:hover {
            background-color: #e3f2fd;
        }
        
        .chart-container {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 20px;
            text-align: center;
            margin: 20px 0;
            border-radius: 8px;
        }
        
        .recommendations {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 20px;
            border-radius: 8px;
        }
        
        .recommendation-item {
            margin-bottom: 15px;
            padding-left: 25px;
            position: relative;
        }
        
        .recommendation-item:before {
            content: "→";
            position: absolute;
            left: 0;
            color: #007bff;
            font-weight: bold;
            font-size: 16px;
        }
        
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            text-align: center;
            color: #6c757d;
            font-size: 12px;
        }
        
        .summary-text {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #28a745;
            margin-bottom: 20px;
        }
        
        .log-type-user { color: #28a745; font-weight: bold; }
        .log-type-admin { color: #007bff; font-weight: bold; }
        .log-type-system { color: #6c757d; font-weight: bold; }
        
        .timestamp {
            font-size: 12px;
            color: #6c757d;
        }
        
        .action-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
        }
        
        .action-create { background: #d4edda; color: #155724; }
        .action-update { background: #d1ecf1; color: #0c5460; }
        .action-delete { background: #f8d7da; color: #721c24; }
        .action-view { background: #d1ecf1; color: #0c5460; }
        .action-login { background: #d4edda; color: #155724; }
        .action-logout { background: #f8d7da; color: #721c24; }
        
        @media print {
            body { margin: 0; padding: 15px; font-size: 12px; }
            .section { page-break-inside: avoid; }
            .no-print { display: none !important; }
            .report-meta { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>
    <!-- Report Header -->
    <div class="report-header">
        <div class="report-title">{{ $title ?? 'Audit Report' }}</div>
        <div style="color: #6c757d; font-size: 16px;">Generated on {{ $generated_at->format('F d, Y \a\t g:i A') }}</div>
    </div>

    <!-- Report Metadata -->
    <div class="report-meta">
        <div>
            <div class="meta-item">
                <span class="meta-label">Prepared By:</span>
                <span>{{ $prepared_by ?? 'System Administrator' }}</span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Department:</span>
                <span>{{ $department ?? 'IT Department' }}</span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Report Purpose:</span>
                <span>{{ $purpose ?? 'System Audit Review' }}</span>
            </div>
        </div>
        <div>
            <div class="meta-item">
                <span class="meta-label">Total Entries:</span>
                <span>{{ number_format($statistics['total_entries'] ?? 0) }}</span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Date Range:</span>
                <span>
                    @if(isset($date_range['from']) && isset($date_range['to']) && $date_range['from'] && $date_range['to'])
                        {{ $date_range['from'] }} to {{ $date_range['to'] }}
                    @elseif(isset($date_range['from']) && $date_range['from'])
                        From {{ $date_range['from'] }}
                    @elseif(isset($date_range['to']) && $date_range['to'])
                        Until {{ $date_range['to'] }}
                    @else
                        All available data
                    @endif
                </span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Report Generated:</span>
                <span>{{ $generated_at->format('M d, Y H:i') }}</span>
            </div>
        </div>
    </div>

    <!-- Filters Applied Section -->
    @if(isset($filters_applied) && count($filters_applied) > 0)
    <div class="section">
        <div class="section-title">Filters Applied</div>
        <div class="filters-applied">
            @foreach($filters_applied as $label => $value)
                <span class="filter-tag">{{ $label }}: {{ $value }}</span>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Executive Summary -->
    @if(isset($options['include_summary']) && $options['include_summary'])
    <div class="section">
        <div class="section-title">Executive Summary</div>
        <div class="summary-text">
            <p><strong>Overview:</strong> This audit report covers {{ number_format($statistics['total_entries'] ?? 0) }} log entries 
            @if(isset($date_range['from']) || isset($date_range['to']))
                from {{ $date_range['from'] ?? 'beginning' }} to {{ $date_range['to'] ?? 'present' }}
            @endif
            . The analysis reveals insights into system usage patterns, user activities, and administrative actions.</p>
            
            @if(isset($statistics['activity_breakdown']))
            <p><strong>Key Findings:</strong></p>
            <ul>
                <li>User Activities: {{ number_format($statistics['activity_breakdown']['user_activities'] ?? 0) }} entries 
                    @if(($statistics['total_entries'] ?? 0) > 0)
                        ({{ round((($statistics['activity_breakdown']['user_activities'] ?? 0) / $statistics['total_entries']) * 100, 1) }}%)
                    @endif
                </li>
                <li>Admin Activities: {{ number_format($statistics['activity_breakdown']['admin_activities'] ?? 0) }} entries 
                    @if(($statistics['total_entries'] ?? 0) > 0)
                        ({{ round((($statistics['activity_breakdown']['admin_activities'] ?? 0) / $statistics['total_entries']) * 100, 1) }}%)
                    @endif
                </li>
                <li>System Activities: {{ number_format($statistics['activity_breakdown']['system_activities'] ?? 0) }} entries 
                    @if(($statistics['total_entries'] ?? 0) > 0)
                        ({{ round((($statistics['activity_breakdown']['system_activities'] ?? 0) / $statistics['total_entries']) * 100, 1) }}%)
                    @endif
                </li>
                @if(isset($statistics['action_frequency']) && $statistics['action_frequency']->count() > 0)
                <li>Most Common Action: {{ $statistics['action_frequency']->keys()->first() }} ({{ $statistics['action_frequency']->first() }} occurrences)</li>
                @endif
            </ul>
            @endif
        </div>
    </div>
    @endif

    <!-- Statistical Analysis -->
    @if(isset($options['include_statistics']) && $options['include_statistics'])
    <div class="section">
        <div class="section-title">Statistical Analysis</div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">{{ number_format($statistics['total_entries'] ?? 0) }}</div>
                <div class="stat-label">Total Log Entries</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ number_format($statistics['activity_breakdown']['user_activities'] ?? 0) }}</div>
                <div class="stat-label">User Activities</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ number_format($statistics['activity_breakdown']['admin_activities'] ?? 0) }}</div>
                <div class="stat-label">Admin Activities</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ isset($statistics['action_frequency']) ? $statistics['action_frequency']->count() : 0 }}</div>
                <div class="stat-label">Unique Actions</div>
            </div>
        </div>

        <!-- Action Frequency Table -->
        @if(isset($statistics['action_frequency']) && $statistics['action_frequency']->count() > 0)
        <h4>Top Actions by Frequency</h4>
        <table class="table">
            <thead>
                <tr>
                    <th>Action</th>
                    <th>Frequency</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
                @foreach($statistics['action_frequency']->take(10) as $action => $count)
                <tr>
                    <td>
                        <span class="action-badge action-{{ strtolower(str_replace(' ', '-', $action)) }}">{{ $action }}</span>
                    </td>
                    <td>{{ number_format($count) }}</td>
                    <td>{{ ($statistics['total_entries'] ?? 0) > 0 ? round(($count / $statistics['total_entries']) * 100, 1) : 0 }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        <!-- Top Users Table -->
        @if(isset($statistics['top_users']) && $statistics['top_users']->count() > 0)
        <h4>Most Active Users</h4>
        <table class="table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Activities</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
                @foreach($statistics['top_users']->take(10) as $userStats)
                <tr>
                    <td class="log-type-user">{{ $userStats['user']->name ?? 'Unknown' }}</td>
                    <td>{{ number_format($userStats['count']) }}</td>
                    <td>{{ ($statistics['total_entries'] ?? 0) > 0 ? round(($userStats['count'] / $statistics['total_entries']) * 100, 1) : 0 }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        <!-- Top Admins Table -->
        @if(isset($statistics['top_admins']) && $statistics['top_admins']->count() > 0)
        <h4>Most Active Administrators</h4>
        <table class="table">
            <thead>
                <tr>
                    <th>Administrator</th>
                    <th>Activities</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
                @foreach($statistics['top_admins']->take(10) as $adminStats)
                <tr>
                    <td class="log-type-admin">{{ $adminStats['admin']->name ?? 'Unknown' }}</td>
                    <td>{{ number_format($adminStats['count']) }}</td>
                    <td>{{ ($statistics['total_entries'] ?? 0) > 0 ? round(($adminStats['count'] / $statistics['total_entries']) * 100, 1) : 0 }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
    @endif

    <!-- Charts and Graphs -->
    @if(isset($options['include_charts']) && $options['include_charts'])
    <div class="section">
        <div class="section-title">Visual Analytics</div>
        
        <div class="chart-container">
            <h4>Daily Activity Trend</h4>
            <p style="color: #6c757d;">Chart showing activity distribution over time</p>
            <div style="height: 200px; display: flex; align-items: center; justify-content: center; background: #f8f9fa; border: 2px dashed #dee2e6; margin: 10px 0;">
                <span style="color: #6c757d;">Daily Activity Chart Placeholder<br><small>Peak activity: {{ isset($statistics['daily_activity']) ? $statistics['daily_activity']->max() : 0 }} entries</small></span>
            </div>
        </div>

        <div class="chart-container">
            <h4>Hourly Activity Distribution</h4>
            <p style="color: #6c757d;">Activity patterns throughout the day</p>
            <div style="height: 200px; display: flex; align-items: center; justify-content: center; background: #f8f9fa; border: 2px dashed #dee2e6; margin: 10px 0;">
                <span style="color: #6c757d;">Hourly Distribution Chart Placeholder<br>
                <small>Peak hour: 
                @if(isset($statistics['hourly_activity']) && $statistics['hourly_activity']->count() > 0)
                    {{ $statistics['hourly_activity']->sortByDesc(function($value, $key) { return $value; })->keys()->first() }}:00
                @else
                    N/A
                @endif
                </small></span>
            </div>
        </div>
    </div>
    @endif

    <!-- Detailed Log Entries -->
    @if(isset($options['include_detailed_logs']) && $options['include_detailed_logs'] && isset($audit_logs))
    <div class="section">
        <div class="section-title">Detailed Log Entries</div>
        <p style="color: #6c757d; margin-bottom: 20px;">Recent {{ $audit_logs->count() }} log entries matching the applied filters.</p>
        
        @if($audit_logs->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>Type</th>
                    <th>Action</th>
                    <th>User/Admin</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                @foreach($audit_logs->take(100) as $log)
                <tr>
                    <td class="timestamp">{{ $log->timestamp ? $log->timestamp->format('M d, Y H:i:s') : 'N/A' }}</td>
                    <td>
                        @if($log->userID)
                            <span class="log-type-user">User</span>
                        @elseif($log->adminID)
                            <span class="log-type-admin">Admin</span>
                        @else
                            <span class="log-type-system">System</span>
                        @endif
                    </td>
                    <td>
                        <span class="action-badge action-{{ strtolower(str_replace(' ', '-', $log->action ?? 'unknown')) }}">
                            {{ $log->action ?? 'Unknown' }}
                        </span>
                    </td>
                    <td>
                        @if($log->user)
                            <span class="log-type-user">{{ $log->user->name }}</span>
                        @elseif($log->admin)
                            <span class="log-type-admin">{{ $log->admin->name }}</span>
                        @else
                            <span class="log-type-system">System</span>
                        @endif
                    </td>
                    <td>{{ \Illuminate\Support\Str::limit($log->comment ?? 'No details available', 100) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        @if($audit_logs->count() > 100)
        <p style="color: #6c757d; font-style: italic; text-align: center; margin-top: 20px;">
            Showing first 100 entries. Total entries: {{ number_format($audit_logs->count()) }}
        </p>
        @endif
        @else
        <p style="text-align: center; color: #6c757d; font-style: italic;">No log entries found matching the applied filters.</p>
        @endif
    </div>
    @endif

    <!-- Recommendations -->
    @if(isset($options['include_recommendations']) && $options['include_recommendations'])
    <div class="section">
        <div class="section-title">Recommendations</div>
        <div class="recommendations">
            <div class="recommendation-item">
                <strong>Security Monitoring:</strong> 
                @if(isset($statistics['activity_breakdown']) && ($statistics['activity_breakdown']['admin_activities'] ?? 0) > ($statistics['activity_breakdown']['user_activities'] ?? 0))
                    High administrative activity detected. Consider implementing additional admin action logging and approval workflows for critical operations.
                @else
                    Regular monitoring of administrative activities is recommended to ensure security compliance.
                @endif
            </div>
            
            <div class="recommendation-item">
                <strong>User Activity Patterns:</strong> 
                @if(isset($statistics['top_users']) && $statistics['top_users']->count() > 0 && $statistics['top_users']->first()['count'] > (($statistics['total_entries'] ?? 0) * 0.3))
                    High concentration of activity from specific users detected. Consider reviewing user access patterns and implementing activity limits if necessary.
                @else
                    User activity distribution appears normal. Continue regular monitoring.
                @endif
            </div>
            
            <div class="recommendation-item">
                <strong>System Performance:</strong> 
                Regular audit log cleanup should be performed to maintain system performance. Consider archiving logs older than 1 year.
            </div>
            
            <div class="recommendation-item">
                <strong>Compliance:</strong> 
                Ensure all audit logs are being retained according to your organization's compliance requirements and industry standards.
            </div>
        </div>
    </div>
    @endif

    <!-- Additional Notes -->
    @if(isset($additional_notes) && $additional_notes)
    <div class="section">
        <div class="section-title">Additional Notes</div>
        <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; border-left: 4px solid #17a2b8;">
            {{ $additional_notes }}
        </div>
    </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <p>This report was automatically generated by the Audit Log Management System.</p>
        <p>Report ID: {{ \Illuminate\Support\Str::uuid() }} | Generated: {{ $generated_at->format('Y-m-d H:i:s') }}</p>
        <p>© {{ date('Y') }} {{ config('app.name', 'Your Organization') }} - Confidential</p>
    </div>
</body>
</html>