<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ $title ?? 'System Audit Report' }}</title>
        <style>
            /* Reset and Base Styles */
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Times New Roman', Times, serif;
                line-height: 1.6;
                color: #000;
                background: #fff;
                padding: 0;
                margin: 0;
            }

            .page {
                max-width: 210mm;
                margin: 0 auto;
                padding: 25mm 20mm 20mm 20mm;
                min-height: 297mm;
            }

            /* Company Header */
            .company-header {
                text-align: center;
                border-bottom: 3px solid #000;
                padding-bottom: 20px;
                margin-bottom: 30px;
            }

            .company-logo {
    height: 100px;
    margin: 0 auto 20px auto;
    background: #f5f5f5;
    border: 1px solid #ccc;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #666;
    font-style: italic;
    width: 350px;
    border-radius: 8px;
    padding: 10px; /* Add padding for better spacing */
}

/* Logo Image Styling - Make it larger to fill the box */
.company-logo .logo-image {
    max-height: 85px; /* Use most of the 100px height */
    max-width: 320px; /* Use most of the 350px width */
    width: auto;
    height: auto;
    object-fit: contain;
    display: block;
    /* Remove any minimum constraints that might be making it small */
    min-height: 60px; /* Ensure minimum size */
    min-width: 200px; /* Ensure minimum width */
}

/* Alternative: Force specific sizing if the logo is consistently too small */
.company-logo .logo-image-large {
    height: 80px !important; /* Force specific height */
    width: auto !important;
    max-width: 300px;
    object-fit: contain;
    display: block;
}

/* Fallback Logo Text Styling */
.company-logo .logo-fallback {
    height: 80px;
    width: 300px;
    background: transparent; /* Remove extra background */
    border: none; /* Remove extra border */
    display: flex;
    align-items: center;
    justify-content: center;
    color: #666;
    font-style: italic;
    font-weight: bold;
    font-size: 16px;
    text-align: center;
}

            /* Updated Company Name - Adjust to balance with larger logo */
            .company-name {
                font-size: 22px; /* Slightly reduced from 24px */
                font-weight: bold;
                color: #000;
                text-transform: uppercase;
                letter-spacing: 1.5px; /* Reduced from 2px */
                margin-bottom: 8px; /* Increased from 5px */
                line-height: 1.2;
            }

            .company-subtitle {
                font-size: 14px;
                color: #333;
                font-style: italic;
                margin-bottom: 0;
            }

            /* Alternative Layout - Side by Side Logo and Text */
            .company-header-horizontal {
                display: flex;
                align-items: center;
                justify-content: center;
                border-bottom: 3px solid #000;
                padding-bottom: 25px;
                margin-bottom: 30px;
                gap: 30px;
            }

            .company-header-horizontal .company-logo {
                margin: 0;
                flex-shrink: 0;
            }

            .company-header-horizontal .company-info {
                text-align: left;
            }

            .company-header-horizontal .company-name {
                margin-bottom: 5px;
            }
            /* Report Header */
            .report-header {
                text-align: center;
                margin-bottom: 40px;
            }

            .report-title {
                font-size: 22px;
                font-weight: bold;
                color: #000;
                text-transform: uppercase;
                letter-spacing: 1px;
                margin-bottom: 10px;
                border-bottom: 1px solid #000;
                padding-bottom: 10px;
            }

            .report-subtitle {
                font-size: 16px;
                color: #333;
                margin-bottom: 20px;
            }

            .report-date {
                font-size: 12px;
                color: #666;
                font-style: italic;
            }

            /* Document Information Table */
            .document-info {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 30px;
                border: 2px solid #000;
            }

            .document-info th {
                background: #f8f8f8;
                padding: 8px 12px;
                text-align: left;
                font-weight: bold;
                border: 1px solid #000;
                font-size: 12px;
            }

            .document-info td {
                padding: 8px 12px;
                border: 1px solid #000;
                font-size: 12px;
            }

            /* Executive Summary Box */
            .executive-summary {
                border: 2px solid #000;
                padding: 20px;
                margin-bottom: 30px;
                background: #f9f9f9;
            }

            .executive-summary h2 {
                font-size: 16px;
                font-weight: bold;
                text-transform: uppercase;
                margin-bottom: 15px;
                text-align: center;
                border-bottom: 1px solid #333;
                padding-bottom: 5px;
            }

            .executive-summary p {
                text-align: justify;
                margin-bottom: 10px;
                font-size: 12px;
            }

            /* Section Headers */
            .section {
                margin-bottom: 30px;
                page-break-inside: avoid;
            }

            .section-title {
                font-size: 16px;
                font-weight: bold;
                color: #000;
                text-transform: uppercase;
                border-bottom: 2px solid #000;
                padding-bottom: 5px;
                margin-bottom: 15px;
                letter-spacing: 1px;
            }

            .subsection-title {
                font-size: 14px;
                font-weight: bold;
                color: #000;
                margin-bottom: 10px;
                margin-top: 20px;
            }

            /* Statistics Grid */
            .stats-container {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 15px;
                margin-bottom: 20px;
            }

            .stat-box {
                border: 1px solid #000;
                padding: 15px;
                text-align: center;
                background: #f8f8f8;
            }

            .stat-number {
                font-size: 24px;
                font-weight: bold;
                color: #000;
                display: block;
            }

            .stat-label {
                font-size: 10px;
                color: #333;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                margin-top: 5px;
            }

            /* Formal Tables */
            .data-table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 20px;
                border: 2px solid #000;
            }

            .data-table th {
                background: #e8e8e8;
                padding: 10px 8px;
                text-align: left;
                font-weight: bold;
                border: 1px solid #000;
                font-size: 11px;
                text-transform: uppercase;
            }

            .data-table td {
                padding: 8px;
                border: 1px solid #000;
                font-size: 10px;
                vertical-align: top;
            }

            .data-table tr:nth-child(even) {
                background: #f9f9f9;
            }

            /* Filters Applied Section */
            .filters-section {
                background: #f0f0f0;
                border: 1px solid #000;
                padding: 15px;
                margin-bottom: 20px;
            }

            .filter-item {
                display: inline-block;
                background: #000;
                color: #fff;
                padding: 3px 8px;
                margin: 2px;
                font-size: 10px;
                border-radius: 3px;
            }

            /* Key Findings Box */
            .key-findings {
                border: 2px solid #000;
                padding: 15px;
                margin-bottom: 20px;
            }

            .key-findings h3 {
                font-size: 14px;
                font-weight: bold;
                text-transform: uppercase;
                margin-bottom: 10px;
                text-align: center;
            }

            .key-findings ul {
                list-style: none;
                padding-left: 0;
            }

            .key-findings li {
                margin-bottom: 8px;
                padding-left: 20px;
                position: relative;
                font-size: 11px;
            }

            .key-findings li:before {
                content: "▶";
                position: absolute;
                left: 0;
                font-weight: bold;
            }

            /* Recommendations Section */
            .recommendations {
                border: 2px solid #000;
                padding: 15px;
                margin-bottom: 20px;
                background: #f9f9f9;
            }

            .recommendation-item {
                margin-bottom: 12px;
                padding-left: 15px;
                position: relative;
                font-size: 11px;
                text-align: justify;
            }

            .recommendation-item:before {
                content: counter(recommendation-counter, decimal) ".";
                counter-increment: recommendation-counter;
                position: absolute;
                left: 0;
                font-weight: bold;
            }

            .recommendations {
                counter-reset: recommendation-counter;
            }

            /* Log Type Indicators */
            .log-type-indicator {
                display: inline-block;
                padding: 2px 6px;
                font-size: 9px;
                font-weight: bold;
                border-radius: 2px;
                text-transform: uppercase;
            }

            .log-type-user {
                background: #d4edda;
                color: #155724;
                border: 1px solid #155724;
            }

            .log-type-admin {
                background: #cce7ff;
                color: #004085;
                border: 1px solid #004085;
            }

            .log-type-system {
                background: #e2e3e5;
                color: #383d41;
                border: 1px solid #383d41;
            }

            /* Signature Section */
            .signature-section {
                margin-top: 50px;
                border-top: 1px solid #000;
                padding-top: 20px;
            }

            .signature-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 50px;
            }

            .signature-box {
                text-align: center;
            }

            .signature-line {
                border-bottom: 1px solid #000;
                height: 40px;
                margin-bottom: 5px;
            }

            .signature-label {
                font-size: 11px;
                font-weight: bold;
                text-transform: uppercase;
            }

            .signature-date {
                font-size: 10px;
                color: #666;
                margin-top: 5px;
            }

            /* Footer */
            .report-footer {
                margin-top: 40px;
                border-top: 1px solid #000;
                padding-top: 15px;
                text-align: center;
                font-size: 10px;
                color: #666;
            }

            .classification {
                text-align: center;
                font-weight: bold;
                font-size: 12px;
                color: #000;
                margin-bottom: 20px;
                padding: 5px;
                border: 2px solid #000;
                background: #f0f0f0;
            }

            /* Page Break Controls */
            .page-break {
                page-break-before: always;
            }

            .no-break {
                page-break-inside: avoid;
            }

            /* Print Styles */
            @media print {
                body {
                    margin: 0;
                    padding: 0;
                    font-size: 12px;
                }

                .page {
                    margin: 0;
                    padding: 20mm;
                    max-width: none;
                }

                .section {
                    page-break-inside: avoid;
                }

                .stats-container {
                    grid-template-columns: repeat(2, 1fr);
                }
                .company-logo {
        height: 90px;
        width: 320px;
        padding: 8px;
    }
    
    .company-logo .logo-image {
        max-height: 75px;
        max-width: 290px;
        min-height: 50px;
        min-width: 150px;
    }
    
    .company-logo .logo-image-large {
        height: 70px !important;
        max-width: 280px;
    }

                .company-name {
                    font-size: 20px;
                }
            }

            /* Responsive adjustments */
            @media (max-width: 768px) {
                .stats-container {
                    grid-template-columns: repeat(2, 1fr);
                }

                .signature-grid {
                    grid-template-columns: 1fr;
                    gap: 30px;
                }
            }
        </style>
    </head>
    <body>
        <div class="page">
            <!-- Classification -->
            <div class="classification">
                CONFIDENTIAL - INTERNAL USE ONLY
            </div>

            <!-- Company Header Section -->
            <div class="company-header">
    <div style="height: 80px; width: 280px; margin: 0 auto 20px auto; background: #f5f5f5; border: 1px solid #ccc; display: flex; align-items: center; justify-content: center; border-radius: 8px; padding: 5px;">
    @php
        $logoPath = public_path('images/V1-tar_umt_logo_(full_colour).png');
        $logoBase64 = '';
        if (file_exists($logoPath)) {
            $logoData = file_get_contents($logoPath);
            $logoBase64 = 'data:image/png;base64,' . base64_encode($logoData);
        }
    @endphp

    @if($logoBase64)
        <img src="{{ $logoBase64 }}" alt="TAR UMT Logo" 
             style="height: 75px; width: auto; max-width: 270px; object-fit: contain;"/>
    @else
        <div style="font-size: 16px; font-weight: bold; color: #666; font-style: italic;">TAR UMT LOGO</div>
    @endif
</div>

    <div class="company-name">TAR University of Management and Technology</div>
    <div class="company-subtitle">Information Technology Department</div>
</div>
            <!-- Report Header -->
            <div class="report-header">
                <div class="report-title">{{ $title ?? 'System Audit Report' }}</div>
                <div class="report-subtitle">Comprehensive Analysis of System Activities</div>
                <div class="report-date">Report Generated: {{ $generated_at->format('F d, Y') }}</div>
            </div>

            <!-- Document Information -->
            <table class="document-info">
                <tbody>
                    <tr>
                        <th width="25%">Document Type:</th>
                        <td width="25%">Audit Report</td>
                        <th width="25%">Report Period:</th>
                        <td width="25%">
                            @if(isset($date_range['from']) && isset($date_range['to']) && $date_range['from'] && $date_range['to'])
                            {{ $date_range['from'] }} to {{ $date_range['to'] }}
                            @elseif(isset($date_range['from']) && $date_range['from'])
                            From {{ $date_range['from'] }}
                            @elseif(isset($date_range['to']) && $date_range['to'])
                            Until {{ $date_range['to'] }}
                            @else
                            Complete Historical Data
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Prepared By:</th>
                        <td>{{ $prepared_by ?? 'System Administrator' }}</td>
                        <th>Department:</th>
                        <td>{{ $department ?? 'IT Department' }}</td>
                    </tr>
                    <tr>
                        <th>Report Purpose:</th>
                        <td>{{ $purpose ?? 'System Audit Review' }}</td>
                        <th>Total Records:</th>
                        <td>{{ number_format($statistics['total_entries'] ?? 0) }}</td>
                    </tr>
                    <tr>
                        <th>Generated On:</th>
                        <td>{{ $generated_at->format('M d, Y H:i') }}</td>
                        <th>Report ID:</th>
                        <td>{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::random(8)) }}</td>
                    </tr>
                </tbody>
            </table>

            <!-- Filters Applied Section -->
            @if(isset($filters_applied) && count($filters_applied) > 0)
            <div class="section">
                <div class="section-title">Applied Filters</div>
                <div class="filters-section">
                    <strong>This report includes data filtered by the following criteria:</strong><br><br>
                    @foreach($filters_applied as $label => $value)
                    <span class="filter-item">{{ $label }}: {{ $value }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Executive Summary -->
            @if(isset($options['include_summary']) && $options['include_summary'])
            <div class="executive-summary no-break">
                <h2>Executive Summary</h2>
                <p>
                    <strong>Report Overview:</strong> This comprehensive audit report presents an analysis of {{ number_format($statistics['total_entries'] ?? 0) }} system log entries collected 
                    @if(isset($date_range['from']) || isset($date_range['to']))
                    between {{ $date_range['from'] ?? 'system inception' }} and {{ $date_range['to'] ?? 'current date' }}
                    @else
                    from system inception to current date
                    @endif
                    . The analysis provides insights into user behavior patterns, administrative activities, and system performance indicators.
                </p>

                @if(isset($statistics['activity_breakdown']))
                <p>
                    <strong>Key Performance Indicators:</strong> The audit reveals {{ number_format($statistics['activity_breakdown']['user_activities'] ?? 0) }} user-initiated activities 
                    ({{ ($statistics['total_entries'] ?? 0) > 0 ? round((($statistics['activity_breakdown']['user_activities'] ?? 0) / $statistics['total_entries']) * 100, 1) : 0 }}%), 
                    {{ number_format($statistics['activity_breakdown']['admin_activities'] ?? 0) }} administrative actions 
                    ({{ ($statistics['total_entries'] ?? 0) > 0 ? round((($statistics['activity_breakdown']['admin_activities'] ?? 0) / $statistics['total_entries']) * 100, 1) : 0 }}%), 
                    and {{ number_format($statistics['activity_breakdown']['system_activities'] ?? 0) }} system-generated events 
                    ({{ ($statistics['total_entries'] ?? 0) > 0 ? round((($statistics['activity_breakdown']['system_activities'] ?? 0) / $statistics['total_entries']) * 100, 1) : 0 }}%).
                </p>
                @endif

                <p>
                    <strong>Compliance Status:</strong> All activities have been properly logged in accordance with organizational security policies and regulatory requirements. This report serves as documentation for audit compliance and system monitoring purposes.
                </p>
            </div>
            @endif

            <!-- Statistical Analysis -->
            @if(isset($options['include_statistics']) && $options['include_statistics'])
            <div class="section">
                <div class="section-title">Statistical Analysis</div>

                <div class="stats-container">
                    <div class="stat-box">
                        <div class="stat-number">{{ number_format($statistics['total_entries'] ?? 0) }}</div>
                        <div class="stat-label">Total Log Entries</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-number">{{ number_format($statistics['activity_breakdown']['user_activities'] ?? 0) }}</div>
                        <div class="stat-label">User Activities</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-number">{{ number_format($statistics['activity_breakdown']['admin_activities'] ?? 0) }}</div>
                        <div class="stat-label">Admin Activities</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-number">{{ isset($statistics['action_frequency']) ? $statistics['action_frequency']->count() : 0 }}</div>
                        <div class="stat-label">Unique Actions</div>
                    </div>
                </div>

                <!-- Activity Breakdown -->
                @if(isset($statistics['activity_breakdown']))
                <div class="key-findings no-break">
                    <h3>Activity Distribution Analysis</h3>
                    <ul>
                        <li><strong>User Activities:</strong> {{ number_format($statistics['activity_breakdown']['user_activities'] ?? 0) }} entries representing {{ ($statistics['total_entries'] ?? 0) > 0 ? round((($statistics['activity_breakdown']['user_activities'] ?? 0) / $statistics['total_entries']) * 100, 1) : 0 }}% of total system activity</li>
                        <li><strong>Administrative Actions:</strong> {{ number_format($statistics['activity_breakdown']['admin_activities'] ?? 0) }} entries representing {{ ($statistics['total_entries'] ?? 0) > 0 ? round((($statistics['activity_breakdown']['admin_activities'] ?? 0) / $statistics['total_entries']) * 100, 1) : 0 }}% of total system activity</li>
                        <li><strong>System Events:</strong> {{ number_format($statistics['activity_breakdown']['system_activities'] ?? 0) }} entries representing {{ ($statistics['total_entries'] ?? 0) > 0 ? round((($statistics['activity_breakdown']['system_activities'] ?? 0) / $statistics['total_entries']) * 100, 1) : 0 }}% of total system activity</li>
                        @if(isset($statistics['activity_breakdown']['item_activities']))
                        <li><strong>Item-Related Activities:</strong> {{ number_format($statistics['activity_breakdown']['item_activities'] ?? 0) }} entries involving item status changes and management</li>
                        @endif
                    </ul>
                </div>
                @endif

                <!-- Top Actions Table -->
                @if(isset($statistics['action_frequency']) && $statistics['action_frequency']->count() > 0)
                <div class="subsection-title">Most Frequent Actions</div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th width="10%">Rank</th>
                            <th width="50%">Action Type</th>
                            <th width="20%">Frequency</th>
                            <th width="20%">Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($statistics['action_frequency']->take(10) as $action => $count)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $action }}</td>
                            <td>{{ number_format($count) }}</td>
                            <td>{{ ($statistics['total_entries'] ?? 0) > 0 ? round(($count / $statistics['total_entries']) * 100, 1) : 0 }}%</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif

                <!-- Top Users Analysis -->
                @if(isset($statistics['top_users']) && $statistics['top_users']->count() > 0)
                <div class="subsection-title">Most Active Users</div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th width="10%">Rank</th>
                            <th width="40%">Username</th>
                            <th width="25%">Activity Count</th>
                            <th width="25%">Percentage of Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($statistics['top_users']->take(10) as $userStats)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <span class="log-type-indicator log-type-user">USER</span>
                                {{ $userStats['user']->username ?? 'Unknown' }}
                            </td>
                            <td>{{ number_format($userStats['count']) }}</td>
                            <td>{{ ($statistics['total_entries'] ?? 0) > 0 ? round(($userStats['count'] / $statistics['total_entries']) * 100, 1) : 0 }}%</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif

                <!-- Top Admins Analysis -->
                @if(isset($statistics['top_admins']) && $statistics['top_admins']->count() > 0)
                <div class="subsection-title">Most Active Administrators</div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th width="10%">Rank</th>
                            <th width="40%">Administrator Name</th>
                            <th width="25%">Activity Count</th>
                            <th width="25%">Percentage of Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($statistics['top_admins']->take(10) as $adminStats)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <span class="log-type-indicator log-type-admin">ADMIN</span>
                                {{ $adminStats['admin']->adminName ?? 'Unknown' }}
                            </td>
                            <td>{{ number_format($adminStats['count']) }}</td>
                            <td>{{ ($statistics['total_entries'] ?? 0) > 0 ? round(($adminStats['count'] / $statistics['total_entries']) * 100, 1) : 0 }}%</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
            @endif

            <!-- Detailed Log Entries (Sample) -->
            @if(isset($options['include_detailed_logs']) && $options['include_detailed_logs'] && isset($audit_logs))
            <div class="section page-break">
                <div class="section-title">Sample Log Entries</div>
                <p style="font-size: 11px; margin-bottom: 15px; font-style: italic;">
                    Representative sample of {{ min($audit_logs->count(), 50) }} most recent log entries (Total: {{ number_format($audit_logs->count()) }} entries available)
                </p>

                @if($audit_logs->count() > 0)
                <table class="data-table">
                    <thead>
                        <tr>
                            <th width="15%">Date/Time</th>
                            <th width="12%">Type</th>
                            <th width="25%">Action</th>
                            <th width="20%">User/Admin</th>
                            <th width="28%">Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($audit_logs->take(50) as $log)
                        <tr>
                            <td>{{ $log->timestamp ? $log->timestamp->format('m/d/Y H:i') : 'N/A' }}</td>
                            <td>
                                @if($log->userID)
                                <span class="log-type-indicator log-type-user">USER</span>
                                @elseif($log->adminID)
                                <span class="log-type-indicator log-type-admin">ADMIN</span>
                                @else
                                <span class="log-type-indicator log-type-system">SYSTEM</span>
                                @endif
                            </td>
                            <td>{{ $log->action ?? 'Unknown' }}</td>
                            <td>
                                @if($log->user)
                                {{ $log->user->username ?? 'Unknown User' }}
                                @elseif($log->admin)
                                {{ $log->admin->adminName ?? 'Unknown Admin' }}
                                @else
                                System Generated
                                @endif
                            </td>
                            <td>{{ \Illuminate\Support\Str::limit($log->comment ?? 'No details available', 80) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <p style="text-align: center; font-style: italic; color: #666;">No log entries found matching the applied filters.</p>
                @endif
            </div>
            @endif

            <!-- Recommendations -->
            @if(isset($options['include_recommendations']) && $options['include_recommendations'])
            <div class="section no-break">
                <div class="section-title">Management Recommendations</div>
                <div class="recommendations">
                    <div class="recommendation-item">
                        <strong>Security Monitoring Enhancement:</strong> 
                        @if(isset($statistics['activity_breakdown']) && ($statistics['activity_breakdown']['admin_activities'] ?? 0) > ($statistics['activity_breakdown']['user_activities'] ?? 0))
                        Current analysis indicates elevated administrative activity levels. Recommend implementing enhanced monitoring protocols and mandatory approval workflows for critical administrative operations to ensure operational security.
                        @else
                        Current administrative activity levels are within normal parameters. Continue existing monitoring protocols and consider quarterly reviews of administrative access patterns.
                        @endif
                    </div>

                    <div class="recommendation-item">
                        <strong>User Activity Analysis:</strong> 
                        @if(isset($statistics['top_users']) && $statistics['top_users']->count() > 0 && $statistics['top_users']->first()['count'] > (($statistics['total_entries'] ?? 0) * 0.3))
                        Analysis reveals concentrated activity patterns from specific user accounts. Recommend reviewing user access patterns and implementing activity distribution monitoring to ensure balanced system utilization.
                        @else
                        User activity distribution appears balanced and within expected parameters. Maintain current monitoring practices and continue regular quarterly assessments.
                        @endif
                    </div>

                    <div class="recommendation-item">
                        <strong>Data Retention Management:</strong> 
                        Implement structured audit log archival procedures for records older than 12 months to optimize system performance while maintaining compliance with regulatory requirements. Consider automated cleanup procedures for logs older than the required retention period.
                    </div>

                    <div class="recommendation-item">
                        <strong>Compliance and Documentation:</strong> 
                        Ensure all audit logs are retained in accordance with organizational policies and industry regulatory standards. Recommend quarterly reviews of audit log completeness and implementation of automated compliance reporting.
                    </div>

                    <div class="recommendation-item">
                        <strong>System Performance Optimization:</strong> 
                        Monitor audit log database growth and implement performance optimization measures as needed. Consider implementing log rotation and compression strategies to maintain optimal system performance.
                    </div>
                </div>
            </div>
            @endif

            <!-- Additional Notes -->
            @if(isset($additional_notes) && $additional_notes)
            <div class="section no-break">
                <div class="section-title">Additional Notes</div>
                <div style="border: 1px solid #000; padding: 15px; background: #f9f9f9; text-align: justify; font-size: 11px;">
                    {{ $additional_notes }}
                </div>
            </div>
            @endif

            <!-- Signature Section -->
            <div class="signature-section">
                <div class="section-title">Report Approval</div>
                <div class="signature-grid">
                    <div class="signature-box">
                        <div class="signature-line"></div>
                        <div class="signature-label">Prepared By</div>
                        <div class="signature-date">{{ $prepared_by ?? 'System Administrator' }}</div>
                        <div class="signature-date">Date: {{ $generated_at->format('M d, Y H:i') }}</div>
                        <div class="signature-date">Signature: ________________</div>
                    </div>
                    <div class="signature-box">
                        <div class="signature-line"></div>
                        <div class="signature-label">Reviewed By</div>
                        <div class="signature-date">IT Manager</div>
                        <div class="signature-date">Date: {{ $generated_at->format('M d, Y H:i') }}</div>
                        <div class="signature-date">Signature: ________________</div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="report-footer">
                <p><strong>{{ config('app.name', 'Your Organization') }} - Information Technology Department</strong></p>
                <p>System Audit Report | Generated: {{ $generated_at->format('Y-m-d H:i:s') }} | Report ID: {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::random(8)) }}</p>
                <p>This document contains confidential information. Distribution is restricted to authorized personnel only.</p>
                <p>© {{ date('Y') }} {{ config('app.name', 'Your Organization') }} - All Rights Reserved</p>
            </div>
        </div>
    </body>
</html>