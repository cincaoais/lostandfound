@extends('layouts.app1')

@section('content')
@php use Illuminate\Support\Str; @endphp

@include('admin.components.breadcrumb', ['items' => [['label' => 'Audit Logs']]])

<div class="container-fluid">

    <!-- Success/Error Messages -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Main Dashboard Content -->
    <div class="dashboard-grid">
        <!-- Filters Section -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2><i class="fas fa-filter"></i>Filter Audit Logs</h2>
                <div class="filter-actions">
                    <button type="button" class="btn-secondary" onclick="clearFilters()">
                        <i class="fas fa-eraser"></i> Clear Filters
                    </button>
                    <button type="button" class="btn-primary" onclick="exportLogs()" id="exportBtn" style="display: none;">
                        <i class="fas fa-download"></i> Export CSV
                    </button>
                    <button type="button" class="btn-primary" onclick="generateReport()" id="reportBtn" style="display: none;">
                        <i class="fas fa-file-alt"></i> Generate Report
                    </button>
                </div>
            </div>

            <form method="GET" action="{{ route('admin.auditlogs') }}" class="filter-form" id="filterForm">
                <div class="filter-grid">
                    <div class="filter-group">
                        <label for="log_type">Log Type</label>
                        <select name="log_type" id="log_type" class="form-control" onchange="toggleConditionalFilters()">
                            <option value="">All Types</option>
                            <option value="user_activity" {{ request('log_type') === 'user_activity' ? 'selected' : '' }}>User Activities</option>
                            <option value="admin_activity" {{ request('log_type') === 'admin_activity' ? 'selected' : '' }}>Admin Activities</option>
                            <option value="item_status" {{ request('log_type') === 'item_status' ? 'selected' : '' }}>Item Status & Activities</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="action">Action</label>
                        <select name="action" id="action" class="form-control">
                            <option value="">All Actions</option>
                            @foreach($actions as $action)
                            <option value="{{ $action }}" {{ request('action') === $action ? 'selected' : '' }}>
                                {{ $action }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- User Filter - Only show when user_activity is selected -->
                    <div class="filter-group user-filters" id="userFilter" style="{{ request('log_type') === 'user_activity' ? '' : 'display: none;' }}">
                        <label for="user_id">User</label>
                        <select name="user_id" id="user_id" class="form-control">
                            <option value="">All Users</option>
                            @foreach($users as $user)
                            <option value="{{ $user->userID }}" {{ request('user_id') == $user->userID ? 'selected' : '' }}>
                                {{ $user->username }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Admin Filter - Only show when admin_activity is selected -->
                    <div class="filter-group admin-filters" id="adminFilter" style="{{ request('log_type') === 'admin_activity' ? '' : 'display: none;' }}">
                        <label for="admin_id">Admin</label>
                        <select name="admin_id" id="admin_id" class="form-control">
                            <option value="">All Admins</option>
                            @foreach($admins as $admin)
                            <option value="{{ $admin->adminID }}" {{ request('admin_id') == $admin->adminID ? 'selected' : '' }}>
                                {{ $admin->adminName }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="date_from">Date From</label>
                        <input type="date" name="date_from" id="date_from" class="form-control" value="{{ request('date_from') }}">
                    </div>

                    <div class="filter-group">
                        <label for="date_to">Date To</label>
                        <input type="date" name="date_to" id="date_to" class="form-control" value="{{ request('date_to') }}">
                    </div>
                </div>

                <div class="filter-actions-bottom">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-search"></i> Apply Filters
                    </button>
                </div>
            </form>
        </div>

        <!-- Audit Logs Table - Hidden by default, shown after filters applied -->
        @php
        $hasFilters = request()->hasAny(['log_type', 'action', 'user_id', 'admin_id', 'date_from', 'date_to', 'item_type', 'item_status']) || request()->has('page');
        @endphp

        <div class="dashboard-section" id="auditLogsSection" style="{{ !$hasFilters ? 'display: none;' : '' }}">
            <div class="section-header">
                <h2><i class="fas fa-table"></i>Audit Log Entries</h2>
                @if(isset($auditLogs) && $auditLogs->count() > 0)
                <div class="table-info">
                    <span>Showing {{ $auditLogs->firstItem() }} to {{ $auditLogs->lastItem() }} of {{ $auditLogs->total() }} results</span>
                </div>
                @endif
            </div>

            <div class="audit-logs-table">
                @if(isset($auditLogs) && $auditLogs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Timestamp</th>
                                <th>Type</th>
                                <th>Action</th>
                                <th>User/Admin</th>
                                <th>Details</th>
                                @if(request('log_type') === 'item_status')
                                <th>Item Info</th>
                                <th>Posted By</th>
                                @endif
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($auditLogs as $log)
                            <tr class="audit-row {{ $log->userID ? 'user-activity' : ($log->adminID ? 'admin-activity' : 'system-activity') }}">
                                <td class="timestamp-cell">
                                    <div class="timestamp">
                                        {{ $log->timestamp ? $log->timestamp->format('M d, Y') : 'N/A' }}
                                    </div>
                                    <div class="time">
                                        {{ $log->timestamp ? $log->timestamp->format('H:i:s') : '' }}
                                    </div>
                                </td>

                                <td>
                                    @if($log->userID)
                                    <span class="log-type user">
                                        <i class="fas fa-user"></i>
                                        User
                                    </span>
                                    @elseif($log->adminID)
                                    <span class="log-type admin">
                                        <i class="fas fa-user-shield"></i>
                                        Admin
                                    </span>
                                    @else
                                    <span class="log-type system">
                                        <i class="fas fa-cog"></i>
                                        System
                                    </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="action-badge {{ strtolower(str_replace(' ', '-', $log->action)) }}">
                                        {{ $log->action }}
                                    </span>
                                </td>

                                <td>
                                    @if($log->user)
                                    <div class="user-info">
                                        <strong>{{ $log->user->username }}</strong>
                                        <small>ID: {{ $log->user->userID }}</small>
                                    </div>
                                    @elseif($log->admin)
                                    <div class="user-info">
                                        <strong>{{ $log->admin->adminName }}</strong>
                                        <small>Admin ID: {{ $log->admin->adminID }}</small>
                                    </div>
                                    @else
                                    <span class="system-user">System</span>
                                    @endif
                                </td>

                                <td class="details-cell">
                                    <div class="comment">
                                        {{ Str::limit($log->comment, 60) }}
                                    </div>
                                    @if($log->clientID)
                                    <small class="client-id">Item ID: {{ $log->clientID }}</small>
                                    @endif
                                </td>

                                @if(request('log_type') === 'item_status')
                                <!-- Item Information Column -->
                                <td class="item-info-cell">
                                    @if($log->item)
                                    <div class="item-details">
                                        <div class="item-type">
                                            <span class="item-type-badge {{ $log->item->itemType }}">
                                                <i class="fas fa-{{ $log->item->itemType === 'lost' ? 'search' : 'box-open' }}"></i>
                                                {{ ucfirst($log->item->itemType) }}
                                            </span>
                                        </div>
                                        <div class="item-category">{{ $log->item->category }}</div>
                                        <small class="item-location">
                                            <i class="fas fa-map-marker-alt"></i>
                                            {{ $log->item->location }}
                                        </small>
                                    </div>
                                    @else
                                    <span class="no-item-info">-</span>
                                    @endif
                                </td>

                                <!-- Posted By Column -->
                                <td class="posted-by-cell">
                                    @if($log->item && $log->item->user)
                                    <div class="posted-by-info">
                                        <strong>{{ $log->item->user->username }}</strong>
                                        <small>{{ $log->item->created_at ? $log->item->created_at->format('M d, Y') : '' }}</small>
                                    </div>
                                    @else
                                    <span class="no-poster-info">-</span>
                                    @endif
                                </td>
                                @endif

                                <td>
                                    @if($log->status)
                                    <span class="status-badge">
                                        {{ $log->status->name }}
                                    </span>
                                    @else
                                    <span class="no-status">-</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="action-buttons">
                                        <button class="action-btn view" onclick="viewLogDetails({{ json_encode($log->load('item.user')) }})" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Enhanced Pagination with preserved filters -->
                <div class="pagination-wrapper">
                    {{ $auditLogs->links() }}
                </div>
                @else
                <div class="no-data">
                    <i class="fas fa-history"></i>
                    <h3>No Audit Logs Found</h3>
                    <p>No audit logs match your current filters. Try adjusting your search criteria.</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Initial Message (shown when no filters applied) -->
        <div class="dashboard-section" id="initialMessage" style="{{ $hasFilters ? 'display: none;' : '' }}">
            <div class="initial-message">
                <i class="fas fa-filter"></i>
                <h3>Apply Filters to View Audit Logs</h3>
                <p>Please select one or more filters above to display audit log entries. This helps improve page performance by loading only relevant data.</p>
            </div>
        </div>

        <!-- Recent Actions Summary -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2><i class="fas fa-chart-pie"></i>Recent Actions Summary</h2>
                <span class="period-info">Last 7 days</span>
            </div>

            <div class="actions-summary">
                @if(isset($stats['recent_actions']) && $stats['recent_actions']->count() > 0)
                @foreach($stats['recent_actions'] as $action)
                <div class="action-summary-item">
                    <div class="action-name">{{ $action->action }}</div>
                    <div class="action-count">{{ $action->count }}</div>
                    <div class="action-bar">
                        <div class="progress-bar" style="width: {{ ($action->count / $stats['recent_actions']->max('count')) * 100 }}%"></div>
                    </div>
                </div>
                @endforeach
                @else
                <div class="no-recent-actions">
                    <p>No recent actions to display</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Report Generation Modal -->
<div id="reportModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">
                <i class="fas fa-file-alt"></i>
                Generate Audit Report
            </h3>
            <button onclick="closeReportModal()" class="modal-close">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="reportForm" method="POST" action="{{ route('admin.auditlogs.report') }}" target="_blank">
            @csrf
            <!-- Hidden inputs for filters -->
            <input type="hidden" name="log_type" value="{{ request('log_type') }}">
            <input type="hidden" name="action" value="{{ request('action') }}">
            <input type="hidden" name="user_id" value="{{ request('user_id') }}">
            <input type="hidden" name="admin_id" value="{{ request('admin_id') }}">
            <input type="hidden" name="item_type" value="{{ request('item_type') }}">
            <input type="hidden" name="item_status" value="{{ request('item_status') }}">
            <input type="hidden" name="date_from" value="{{ request('date_from') }}">
            <input type="hidden" name="date_to" value="{{ request('date_to') }}">

            <div class="modal-body">
                <!-- Error Alert -->
                <div id="reportErrorAlert" class="alert alert-danger hidden">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span id="reportErrorMessage"></span>
                </div>

                <!-- Info Card -->
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <span><strong>Report Preview:</strong> Generate a comprehensive audit report with your current filters applied</span>
                </div>

                <!-- Basic Information -->
                <div class="form-section">
                    <h4><i class="fas fa-edit"></i>Basic Information</h4>
                    
                    <div class="form-grid">
                        <div class="form-group col-span-2">
                            <label>Report Title *</label>
                            <input type="text" name="report_title" class="form-control" value="Audit Log Report - {{ now()->format('F Y') }}" required>
                        </div>
                        <div class="form-group">
                            <label>Format *</label>
                            <select name="report_format" class="form-control" required>
                                <option value="html">HTML Report (View in Browser)</option>
                                <option value="pdf">PDF Report (Download)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Report Options -->
                <div class="form-section">
                    <h4><i class="fas fa-cog"></i>Include in Report</h4>
                    
                    <div class="checkbox-grid">
                        <label class="checkbox-label">
                            <input type="checkbox" name="include_summary" value="1" checked>
                            Executive Summary
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox" name="include_statistics" value="1" checked>
                            Statistical Analysis
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox" name="include_charts" value="1">
                            Charts & Graphs
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox" name="include_detailed_logs" value="1" checked>
                            Detailed Log Entries
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox" name="include_recommendations" value="1">
                            Recommendations
                        </label>
                    </div>
                </div>

                <!-- Additional Notes -->
                <div class="form-section">
                    <h4><i class="fas fa-sticky-note"></i>Additional Notes (Optional)</h4>
                    <textarea name="additional_notes" class="form-control" rows="3" placeholder="Add any additional context or notes for this report..."></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" onclick="closeReportModal()" class="btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button type="submit" id="generateReportBtn" class="btn-primary">
                    <i class="fas fa-download"></i> Generate Report
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Log Details Modal -->
<div id="logDetailsModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">
                <i class="fas fa-info-circle"></i>
                Audit Log Details
            </h3>
            <button onclick="closeLogDetailsModal()" class="modal-close">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="modal-body">
            <div id="logDetailsContent">
                <!-- Content will be populated by JavaScript -->
            </div>
        </div>

        <div class="modal-footer">
            <button type="button" onclick="closeLogDetailsModal()" class="btn-secondary">
                <i class="fas fa-times"></i> Close
            </button>
            <button type="button" onclick="exportSingleLog()" id="exportSingleLogBtn" class="btn-primary">
                <i class="fas fa-download"></i> Export This Log
            </button>
        </div>
    </div>
</div>

<style>
/* Audit Logs Specific Styles - Using Theme Variables */
.filter-form {
    background: var(--bg-secondary);
    border: 1px solid var(--border-color);
    padding: 1.5rem;
    border-radius: 12px;
    margin-bottom: 1rem;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.filter-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 1rem;
}

.filter-group {
    display: flex;
    flex-direction: column;
}

.filter-group label {
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.form-control {
    background: var(--bg-secondary);
    color: var(--text-primary);
    border: 1px solid var(--border-color);
    padding: 0.6rem;
    border-radius: 8px;
    font-size: 0.9rem;
    transition: border-color 0.3s, box-shadow 0.3s;
}

.form-control:focus {
    border-color: var(--admin-primary);
    box-shadow: 0 0 0 0.2rem rgba(var(--admin-primary), 0.25);
    outline: none;
}

.user-filters, .admin-filters, .item-filters {
    transition: opacity 0.3s ease, max-height 0.3s ease;
}

.user-filters.hidden, .admin-filters.hidden, .item-filters.hidden {
    opacity: 0;
    max-height: 0;
    overflow: hidden;
    margin: 0;
    padding: 0;
}

.filter-actions {
    display: flex;
    gap: 1rem;
    align-items: center;
    flex-wrap: wrap;
}

.filter-actions-bottom {
    text-align: center;
    padding-top: 1rem;
    border-top: 1px solid var(--border-color);
}

.btn-primary {
    background: var(--admin-gradient);
    border: none;
    border-radius: 8px;
    padding: 0.6rem 1.2rem;
    font-weight: 600;
    color: white;
    transition: transform 0.2s, box-shadow 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    text-decoration: none;
    cursor: pointer;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    opacity: 0.9;
    color: white;
}

.btn-secondary {
    background: var(--text-secondary);
    border: none;
    border-radius: 8px;
    padding: 0.6rem 1.2rem;
    font-weight: 600;
    color: white;
    transition: transform 0.2s, box-shadow 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    text-decoration: none;
    cursor: pointer;
}

.btn-secondary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    opacity: 0.8;
    color: white;
}

.initial-message {
    text-align: center;
    padding: 3rem;
    color: var(--text-secondary);
    background: var(--bg-secondary);
    border-radius: 12px;
    border: 2px dashed var(--border-color);
}

.initial-message i {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.5;
    color: var(--admin-primary);
}

.initial-message h3 {
    margin-bottom: 0.5rem;
    color: var(--text-primary);
}

.table-responsive {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    background: var(--bg-secondary);
}

.table {
    margin-bottom: 0;
    background: var(--bg-secondary);
    color: var(--text-primary);
}

.table th {
    background: var(--bg-primary);
    font-weight: 600;
    color: var(--text-primary);
    border-bottom: 2px solid var(--border-color);
    padding: 1rem 0.75rem;
    font-size: 0.9rem;
}

.table td {
    padding: 1rem 0.75rem;
    vertical-align: middle;
    border-bottom: 1px solid var(--border-color);
    background: var(--bg-secondary);
    color: var(--text-primary);
}

.audit-row:hover {
    background-color: var(--bg-primary) !important;
}

.audit-row.user-activity {
    border-left: 3px solid #28a745;
}

.audit-row.admin-activity {
    border-left: 3px solid var(--admin-primary);
}

.audit-row.system-activity {
    border-left: 3px solid var(--text-secondary);
}

.timestamp-cell {
    min-width: 120px;
}

.timestamp {
    font-weight: 600;
    color: var(--text-primary);
    font-size: 0.9rem;
}

.time {
    color: var(--text-secondary);
    font-size: 0.8rem;
}

.log-type {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.25rem 0.5rem;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 600;
}

.log-type.user {
    background: #d4edda;
    color: #155724;
}

.log-type.admin {
    background: #cce7ff;
    color: #004085;
}

.log-type.system {
    background: var(--border-color);
    color: var(--text-secondary);
}

.action-badge {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 600;
    background: var(--border-color);
    color: var(--text-primary);
}

.action-badge.login { background: #d4edda; color: #155724; }
.action-badge.logout { background: #f8d7da; color: #721c24; }
.action-badge.status-change { background: #fff3cd; color: #856404; }
.action-badge.item-created { background: #d4edda; color: #155724; }
.action-badge.item-notifications-created { background: #cce7ff; color: #004085; }

.user-info strong {
    display: block;
    color: var(--text-primary);
    font-size: 0.9rem;
}

.user-info small {
    color: var(--text-secondary);
    font-size: 0.8rem;
}

.system-user {
    color: var(--text-secondary);
    font-style: italic;
}

.details-cell {
    max-width: 250px;
}

.comment {
    color: var(--text-primary);
    font-size: 0.9rem;
    line-height: 1.4;
}

.client-id {
    display: block;
    color: var(--admin-primary);
    font-size: 0.8rem;
    margin-top: 0.25rem;
}

.item-info-cell {
    min-width: 150px;
}

.item-details {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.item-type-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.25rem 0.5rem;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
}

.item-type-badge.lost {
    background: #fee;
    color: #c53030;
}

.item-type-badge.found {
    background: #e6fffa;
    color: #00a693;
}

.item-category {
    font-weight: 600;
    color: var(--text-primary);
    font-size: 0.85rem;
}

.item-location {
    color: var(--text-secondary);
    font-size: 0.75rem;
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.posted-by-cell {
    min-width: 120px;
}

.posted-by-info strong {
    display: block;
    color: var(--text-primary);
    font-size: 0.85rem;
}

.posted-by-info small {
    color: var(--text-secondary);
    font-size: 0.75rem;
}

.no-item-info, .no-poster-info {
    color: var(--text-secondary);
    font-style: italic;
    text-align: center;
}

.status-badge {
    padding: 0.25rem 0.5rem;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 600;
    background: var(--border-color);
    color: var(--text-primary);
}

.no-status {
    color: var(--text-secondary);
    font-style: italic;
}

.action-buttons {
    display: flex;
    gap: 0.25rem;
}

.action-btn {
    width: 32px;
    height: 32px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.2s, box-shadow 0.2s;
}

.action-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

.action-btn.view {
    background: var(--admin-primary);
    color: white;
}

.no-data {
    text-align: center;
    padding: 3rem;
    color: var(--text-secondary);
    background: var(--bg-secondary);
    border-radius: 12px;
}

.no-data i {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.5;
    color: var(--admin-primary);
}

.no-data h3 {
    margin-bottom: 0.5rem;
    color: var(--text-primary);
}

.actions-summary {
    padding: 1.5rem;
    display: grid;
    gap: 1rem;
    background: var(--bg-secondary);
    border-radius: 12px;
}

.action-summary-item {
    display: grid;
    grid-template-columns: 2fr 1fr 3fr;
    align-items: center;
    gap: 1rem;
    padding: 0.75rem;
    background: var(--bg-primary);
    border-radius: 8px;
    border: 1px solid var(--border-color);
}

.action-name {
    font-weight: 600;
    color: var(--text-primary);
}

.action-count {
    text-align: center;
    font-weight: 700;
    color: var(--admin-primary);
    font-size: 1.1rem;
}

.action-bar {
    background: var(--border-color);
    height: 8px;
    border-radius: 4px;
    overflow: hidden;
}

.progress-bar {
    height: 100%;
    background: var(--admin-gradient);
    transition: width 0.3s ease;
}

.pagination-wrapper {
    padding: 1rem;
    text-align: center;
    background: var(--bg-primary);
    border-top: 1px solid var(--border-color);
}

.table-info {
    color: var(--text-secondary);
    font-size: 0.9rem;
}

.period-info {
    color: var(--text-secondary);
    font-size: 0.9rem;
    font-style: italic;
}

/* Modal Styles using Theme Variables */
.modal {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    z-index: 60;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 1rem;
}

.modal.show {
    display: flex;
}

.modal-content {
    background: var(--bg-secondary);
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
    width: 100%;
    max-width: 800px;
    max-height: 90vh;
    overflow-y: auto;
    border: 1px solid var(--border-color);
}

.modal-header {
    padding: 1.5rem;
    border-bottom: 1px solid var(--border-color);
    display: flex;
    justify-content: between;
    align-items: center;
    background: var(--admin-gradient);
    border-radius: 12px 12px 0 0;
}

.modal-title {
    color: white;
    font-size: 1.25rem;
    font-weight: 600;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.modal-close {
    background: none;
    border: none;
    color: white;
    font-size: 1.25rem;
    cursor: pointer;
    padding: 0.5rem;
    border-radius: 4px;
    transition: background-color 0.2s;
}

.modal-close:hover {
    background: rgba(255,255,255,0.1);
}

.modal-body {
    padding: 1.5rem;
    color: var(--text-primary);
}

.modal-footer {
    padding: 1rem 1.5rem;
    border-top: 1px solid var(--border-color);
    display: flex;
    justify-content: flex-end;
    gap: 1rem;
    background: var(--bg-primary);
    border-radius: 0 0 12px 12px;
}

.form-section {
    margin-bottom: 2rem;
}

.form-section h4 {
    color: var(--text-primary);
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

.form-grid .col-span-2 {
    grid-column: span 2;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group label {
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.checkbox-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--text-primary);
    cursor: pointer;
    font-size: 0.9rem;
}

.checkbox-label input[type="checkbox"] {
    accent-color: var(--admin-primary);
}

.alert {
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.alert.alert-info {
    background: #e3f2fd;
    color: #1565c0;
    border: 1px solid #bbdefb;
}

.alert.alert-danger {
    background: #ffebee;
    color: #c62828;
    border: 1px solid #ffcdd2;
}

.alert.alert-success {
    background: #e8f5e8;
    color: #2e7d32;
    border: 1px solid #c8e6c9;
}

.alert.hidden {
    display: none;
}

/* Log Detail Styles */
.log-detail-grid {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 1rem;
    margin-bottom: 1rem;
    padding: 1rem;
    background: var(--bg-primary);
    border-radius: 8px;
    border-left: 4px solid var(--admin-primary);
}

.log-detail-row {
    display: contents;
}

.log-detail-label {
    font-weight: 600;
    color: var(--text-primary);
    padding: 0.5rem 0;
    border-bottom: 1px solid var(--border-color);
}

.log-detail-value {
    color: var(--text-secondary);
    padding: 0.5rem 0;
    border-bottom: 1px solid var(--border-color);
    word-wrap: break-word;
}

.log-detail-value.highlight {
    background: var(--bg-secondary);
    padding: 0.5rem;
    border-radius: 4px;
    font-family: 'Courier New', monospace;
    color: var(--text-primary);
}

.log-detail-badge {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 600;
}

.log-detail-badge.user {
    background: #d4edda;
    color: #155724;
}

.log-detail-badge.admin {
    background: #cce7ff;
    color: #004085;
}

.log-detail-badge.system {
    background: var(--border-color);
    color: var(--text-secondary);
}

.log-detail-timestamp {
    font-family: 'Courier New', monospace;
    background: var(--bg-secondary);
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.9rem;
    color: var(--text-primary);
}

/* Dark mode specific overrides */
[data-theme="dark"] .table th {
    background: var(--bg-primary);
}

[data-theme="dark"] .audit-row:hover {
    background-color: var(--bg-primary) !important;
}

[data-theme="dark"] .filter-form {
    box-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

[data-theme="dark"] .modal-content {
    box-shadow: 0 10px 25px rgba(0,0,0,0.5);
}

/* Responsive Design */
@media (max-width: 768px) {
    .filter-grid {
        grid-template-columns: 1fr;
    }
    
    .form-grid {
        grid-template-columns: 1fr;
    }
    
    .form-grid .col-span-2 {
        grid-column: span 1;
    }
    
    .checkbox-grid {
        grid-template-columns: 1fr;
    }
    
    .log-detail-grid {
        grid-template-columns: 1fr;
    }
    
    .action-summary-item {
        grid-template-columns: 1fr;
        text-align: center;
    }
    
    .modal-content {
        margin: 0.5rem;
        max-width: calc(100vw - 1rem);
    }
}

@media (max-width: 480px) {
    .filter-actions {
        flex-direction: column;
        align-items: stretch;
    }
    
    .btn-primary, .btn-secondary {
        justify-content: center;
    }
}
</style>

<script>
// Store current filter values
const currentFilters = {
    log_type: '{{ request("log_type") }}',
    action: '{{ request("action") }}',
    user_id: '{{ request("user_id") }}',
    admin_id: '{{ request("admin_id") }}',
    item_type: '{{ request("item_type") }}',
    item_status: '{{ request("item_status") }}',
    date_from: '{{ request("date_from") }}',
    date_to: '{{ request("date_to") }}'
};

function clearFilters() {
    window.location.href = '{{ route("admin.auditlogs") }}';
}

function exportLogs() {
    const form = document.querySelector('.filter-form');
    const formData = new FormData(form);
    const params = new URLSearchParams(formData);
    window.location.href = '{{ route("admin.auditlogs.export") }}?' + params.toString();
}

function toggleConditionalFilters() {
    const logType = document.getElementById('log_type').value;
    
    const userFilter = document.getElementById('userFilter');
    const adminFilter = document.getElementById('adminFilter');
    const itemTypeFilter = document.getElementById('itemTypeFilter');
    const itemStatusFilter = document.getElementById('itemStatusFilter');
    
    if (userFilter) userFilter.style.display = 'none';
    if (adminFilter) adminFilter.style.display = 'none';
    if (itemTypeFilter) itemTypeFilter.style.display = 'none';
    if (itemStatusFilter) itemStatusFilter.style.display = 'none';
    
    const userSelect = document.getElementById('user_id');
    const adminSelect = document.getElementById('admin_id');
    const itemTypeSelect = document.getElementById('item_type');
    const itemStatusSelect = document.getElementById('item_status');
    
    if (userSelect) userSelect.value = '';
    if (adminSelect) adminSelect.value = '';
    if (itemTypeSelect) itemTypeSelect.value = '';
    if (itemStatusSelect) itemStatusSelect.value = '';
    
    switch(logType) {
        case 'user_activity':
            if (userFilter) userFilter.style.display = 'flex';
            break;
        case 'admin_activity':
            if (adminFilter) adminFilter.style.display = 'flex';
            break;
        case 'item_status':
            if (itemTypeFilter) itemTypeFilter.style.display = 'flex';
            if (itemStatusFilter) itemStatusFilter.style.display = 'flex';
            break;
    }
}

function generateReport() {
    document.getElementById('reportModal').classList.add('show');
}

let currentLogData = null;

function viewLogDetails(logData) {
    currentLogData = logData;
    
    const timestamp = logData.timestamp ? new Date(logData.timestamp) : null;
    const formattedDate = timestamp ? timestamp.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    }) : 'N/A';
    const formattedTime = timestamp ? timestamp.toLocaleTimeString('en-US', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    }) : 'N/A';

    let logType = 'System';
    let logTypeBadge = '<span class="log-detail-badge system"><i class="fas fa-cog mr-1"></i>System</span>';
    
    if (logData.userID && logData.user) {
        logType = 'User Activity';
        logTypeBadge = '<span class="log-detail-badge user"><i class="fas fa-user mr-1"></i>User Activity</span>';
    } else if (logData.adminID && logData.admin) {
        logType = 'Admin Activity';
        logTypeBadge = '<span class="log-detail-badge admin"><i class="fas fa-user-shield mr-1"></i>Admin Activity</span>';
    }

    let performedByName = 'System Generated';
    let performedByDetails = '<em>System Generated</em>';
    
    if (logData.user) {
        performedByName = logData.user.username || logData.user.userName || 'Unknown User';
        performedByDetails = `<strong>${performedByName}</strong><br><small>User ID: ${logData.user.userID || logData.userID}</small>`;
    } else if (logData.admin) {
        performedByName = logData.admin.adminName || logData.admin.name || 'Unknown Admin';
        performedByDetails = `<strong>${performedByName}</strong><br><small>Admin ID: ${logData.admin.adminID || logData.adminID}</small>`;
    }

    let itemInfoSection = '';
    if (logData.item) {
        const itemPostedBy = logData.item.user ? logData.item.user.username : 'Unknown';
        const itemCreatedAt = logData.item.created_at ? new Date(logData.item.created_at).toLocaleDateString() : 'Unknown';
        
        itemInfoSection = `
            <div class="log-detail-row">
                <div class="log-detail-label"><i class="fas fa-box"></i>Item Type:</div>
                <div class="log-detail-value">
                    <span class="item-type-badge ${logData.item.itemType}">
                        <i class="fas fa-${logData.item.itemType === 'lost' ? 'search' : 'box-open'}"></i>
                        ${logData.item.itemType.charAt(0).toUpperCase() + logData.item.itemType.slice(1)} Item
                    </span>
                </div>
            </div>
            
            <div class="log-detail-row">
                <div class="log-detail-label"><i class="fas fa-tag"></i>Category:</div>
                <div class="log-detail-value highlight">${logData.item.category}</div>
            </div>
            
            <div class="log-detail-row">
                <div class="log-detail-label"><i class="fas fa-align-left"></i>Description:</div>
                <div class="log-detail-value">${logData.item.description}</div>
            </div>
            
            <div class="log-detail-row">
                <div class="log-detail-label"><i class="fas fa-map-marker-alt"></i>Location:</div>
                <div class="log-detail-value highlight">${logData.item.location}</div>
            </div>
            
            <div class="log-detail-row">
                <div class="log-detail-label"><i class="fas fa-user-plus"></i>Posted By:</div>
                <div class="log-detail-value">
                    <strong>${itemPostedBy}</strong><br>
                    <small>Posted on: ${itemCreatedAt}</small>
                </div>
            </div>
        `;
    }

    const logDetails = `
        <div class="log-detail-grid">
            <div class="log-detail-row">
                <div class="log-detail-label"><i class="fas fa-hashtag"></i>Log ID:</div>
                <div class="log-detail-value highlight">#${logData.id}</div>
            </div>
            
            <div class="log-detail-row">
                <div class="log-detail-label"><i class="fas fa-calendar"></i>Date:</div>
                <div class="log-detail-value">${formattedDate}</div>
            </div>
            
            <div class="log-detail-row">
                <div class="log-detail-label"><i class="fas fa-clock"></i>Time:</div>
                <div class="log-detail-value log-detail-timestamp">${formattedTime}</div>
            </div>
            
            <div class="log-detail-row">
                <div class="log-detail-label"><i class="fas fa-tag"></i>Log Type:</div>
                <div class="log-detail-value">${logTypeBadge}</div>
            </div>
            
            <div class="log-detail-row">
                <div class="log-detail-label"><i class="fas fa-bolt"></i>Action:</div>
                <div class="log-detail-value highlight">${logData.action || 'Unknown Action'}</div>
            </div>
            
            <div class="log-detail-row">
                <div class="log-detail-label"><i class="fas fa-user-circle"></i>Performed By:</div>
                <div class="log-detail-value">
                    ${performedByDetails}
                </div>
            </div>
            
            ${logData.clientID ? `
                <div class="log-detail-row">
                    <div class="log-detail-label"><i class="fas fa-link"></i>Related Item ID:</div>
                    <div class="log-detail-value highlight">Item ID: ${logData.clientID}</div>
                </div>
            ` : ''}
            
            ${itemInfoSection}
            
            ${logData.status ? `
                <div class="log-detail-row">
                    <div class="log-detail-label"><i class="fas fa-flag"></i>Status:</div>
                    <div class="log-detail-value">
                        <span class="status-badge">${logData.status.name}</span>
                    </div>
                </div>
            ` : ''}
            
            <div class="log-detail-row">
                <div class="log-detail-label"><i class="fas fa-comment"></i>Details/Comment:</div>
                <div class="log-detail-value">
                    ${logData.comment ? 
                        `<div style="background: var(--bg-primary); padding: 0.5rem; border-radius: 4px; border-left: 3px solid var(--admin-primary);">${logData.comment}</div>` : 
                        '<em>No additional details provided</em>'
                    }
                </div>
            </div>
        </div>
        
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            <span><strong>Log Entry Information:</strong> This log entry was automatically generated by the system to maintain an audit trail of all activities.</span>
        </div>
    `;
    
    document.getElementById('logDetailsContent').innerHTML = logDetails;
    document.getElementById('logDetailsModal').classList.add('show');
}

function closeLogDetailsModal() {
    document.getElementById('logDetailsModal').classList.remove('show');
    currentLogData = null;
}

function closeReportModal() {
    document.getElementById('reportModal').classList.remove('show');
}

function exportSingleLog() {
    if (!currentLogData) {
        alert('No log data available for export.');
        return;
    }
    
    let performedByName = 'System';
    let performedById = 'N/A';
    
    if (currentLogData.user) {
        performedByName = currentLogData.user.username || currentLogData.user.userName || 'Unknown User';
        performedById = currentLogData.user.userID || currentLogData.userID || 'N/A';
    } else if (currentLogData.admin) {
        performedByName = currentLogData.admin.adminName || currentLogData.admin.name || 'Unknown Admin';
        performedById = currentLogData.admin.adminID || currentLogData.adminID || 'N/A';
    }
    
    const csvContent = [
        ['Field', 'Value'],
        ['Log ID', currentLogData.id],
        ['Timestamp', currentLogData.timestamp || 'N/A'],
        ['Action', currentLogData.action],
        ['Performed By', performedByName],
        ['User/Admin ID', performedById],
        ['Client ID', currentLogData.clientID || 'N/A'],
        ['Item Type', currentLogData.item ? currentLogData.item.itemType : 'N/A'],
        ['Item Category', currentLogData.item ? currentLogData.item.category : 'N/A'],
        ['Item Location', currentLogData.item ? currentLogData.item.location : 'N/A'],
        ['Item Posted By', currentLogData.item && currentLogData.item.user ? currentLogData.item.user.username : 'N/A'],
        ['Status', currentLogData.status ? currentLogData.status.name : 'N/A'],
        ['Comment', currentLogData.comment || 'No comment']
    ].map(row => row.map(field => `"${field}"`).join(',')).join('\n');
    
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    link.setAttribute('href', url);
    link.setAttribute('download', `audit_log_${currentLogData.id}_${new Date().toISOString().split('T')[0]}.csv`);
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    
    showSuccessNotification('Single log entry exported successfully!');
}

function showSuccessNotification(message) {
    const successAlert = document.createElement('div');
    successAlert.className = 'alert alert-success';
    successAlert.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    successAlert.innerHTML = `
        <i class="fas fa-check-circle"></i>
        ${message}
    `;
    document.body.appendChild(successAlert);
    setTimeout(() => {
        if (successAlert.parentNode) {
            successAlert.parentNode.removeChild(successAlert);
        }
    }, 5000);
}

document.addEventListener('DOMContentLoaded', function() {
    const hasFilters = {{ ($hasFilters || request()->has('page')) ? 'true' : 'false' }};
    if (hasFilters) {
        document.getElementById('auditLogsSection').style.display = 'block';
        document.getElementById('initialMessage').style.display = 'none';
        const exportBtn = document.getElementById('exportBtn');
        const reportBtn = document.getElementById('reportBtn');
        if (exportBtn) exportBtn.style.display = 'inline-flex';
        if (reportBtn) reportBtn.style.display = 'inline-flex';
    } else {
        const exportBtn = document.getElementById('exportBtn');
        const reportBtn = document.getElementById('reportBtn');
        if (exportBtn) exportBtn.style.display = 'none';
        if (reportBtn) reportBtn.style.display = 'none';
    }

    toggleConditionalFilters();

    const filterForm = document.getElementById('filterForm');
    if (filterForm) {
        filterForm.addEventListener('submit', function() {
            document.getElementById('auditLogsSection').style.display = 'block';
            document.getElementById('initialMessage').style.display = 'none';
            setTimeout(() => {
                const exportBtn = document.getElementById('exportBtn');
                const reportBtn = document.getElementById('reportBtn');
                if (exportBtn) exportBtn.style.display = 'inline-flex';
                if (reportBtn) reportBtn.style.display = 'inline-flex';
            }, 100);
        });
    }

    const reportForm = document.getElementById('reportForm');
    if (reportForm) {
        reportForm.addEventListener('submit', function(e) {
            const btn = document.getElementById('generateReportBtn');
            const errorAlert = document.getElementById('reportErrorAlert');
            const errorMessage = document.getElementById('reportErrorMessage');
            
            if (errorAlert) errorAlert.classList.add('hidden');
            
            const reportTitle = document.querySelector('input[name="report_title"]')?.value?.trim();
            const reportFormat = document.querySelector('select[name="report_format"]')?.value;
            
            if (!reportTitle) {
                e.preventDefault();
                if (errorMessage) errorMessage.textContent = 'Please enter a report title.';
                if (errorAlert) errorAlert.classList.remove('hidden');
                return;
            }

            if (!reportFormat) {
                e.preventDefault();
                if (errorMessage) errorMessage.textContent = 'Please select a report format.';
                if (errorAlert) errorAlert.classList.remove('hidden');
                return;
            }

            const checkboxes = document.querySelectorAll('#reportModal input[name^="include_"]:checked');
            if (checkboxes.length === 0) {
                e.preventDefault();
                if (errorMessage) errorMessage.textContent = 'Please select at least one section to include in the report.';
                if (errorAlert) errorAlert.classList.remove('hidden');
                return;
            }

            if (btn) {
                const originalText = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating...';
                
                if (reportFormat === 'pdf') {
                    setTimeout(() => {
                        btn.disabled = false;
                        btn.innerHTML = originalText;
                        closeReportModal();
                        showSuccessNotification('PDF report is being generated and will download shortly.');
                    }, 2000);
                } else {
                    setTimeout(() => {
                        btn.disabled = false;
                        btn.innerHTML = originalText;
                    }, 1500);
                }
            }
        });
    }

    // Click outside to close modals
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal')) {
            if (e.target.id === 'reportModal') {
                closeReportModal();
            } else if (e.target.id === 'logDetailsModal') {
                closeLogDetailsModal();
            }
        }
    });

    // ESC key to close modals
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const reportModal = document.getElementById('reportModal');
            const logDetailsModal = document.getElementById('logDetailsModal');
            if (reportModal && reportModal.classList.contains('show')) {
                closeReportModal();
            }
            if (logDetailsModal && logDetailsModal.classList.contains('show')) {
                closeLogDetailsModal();
            }
        }
    });
});
</script>
@endsection