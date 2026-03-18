@extends('layouts.app1')

@section('content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
@endphp

@include('admin.components.breadcrumb', ['items' => [['label' => 'Dashboard']]])

<div class="admin-dashboard">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-content">
            <div class="header-info">
                <h1>
                    <i class="fas fa-shield-alt"></i>
                    Admin Dashboard
                </h1>
                <p class="header-subtitle">Manage your Lost & Found system efficiently</p>
            </div>
            <div class="header-actions">
                <button class="quick-action-btn primary" onclick="location.href ='{{ route('admin.verification') }}'">
                    <i class="fas fa-check-circle"></i>
                    <span>Verify Claims</span>
                </button>
                <button class="quick-action-btn secondary" onclick="location.href ='{{ route('admin.notifications.emergency') }}'">
                    <i class="fas fa-broadcast-tower"></i>
                    <span>Send Alert</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Main Statistics Overview -->
    <div class="stats-overview">
        <div class="stats-container">
            <div class="stat-card stat-primary">
                <div class="stat-icon">
                    <i class="fas fa-search"></i>
                </div>
                <div class="stat-details">
                    <div class="stat-number">{{ $stats['lostItems']['total'] }}</div>
                    <div class="stat-label">Lost Items</div>
                    <div class="stat-trend {{ $stats['lostItems']['changeType'] }}">
                        @if($stats['lostItems']['weeklyChange'] > 0)
                        <i class="fas fa-arrow-up"></i> +{{ $stats['lostItems']['weeklyChange'] }} this week
                        @elseif($stats['lostItems']['weeklyChange'] < 0)
                        <i class="fas fa-arrow-down"></i> {{ abs($stats['lostItems']['weeklyChange']) }} this week
                        @else
                        <i class="fas fa-minus"></i> No change this week
                        @endif
                    </div>
                </div>
            </div>

            <div class="stat-card stat-success">
                <div class="stat-icon">
                    <i class="fas fa-box-open"></i>
                </div>
                <div class="stat-details">
                    <div class="stat-number">{{ $stats['foundItems']['total'] }}</div>
                    <div class="stat-label">Found Items</div>
                    <div class="stat-trend {{ $stats['foundItems']['changeType'] }}">
                        @if($stats['foundItems']['weeklyChange'] > 0)
                        <i class="fas fa-arrow-up"></i> +{{ $stats['foundItems']['weeklyChange'] }} this week
                        @elseif($stats['foundItems']['weeklyChange'] < 0)
                        <i class="fas fa-arrow-down"></i> {{ abs($stats['foundItems']['weeklyChange']) }} this week
                        @else
                        <i class="fas fa-minus"></i> No change this week
                        @endif
                    </div>
                </div>
            </div>

            <div class="stat-card stat-info">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-details">
                    <div class="stat-number">{{ $stats['claimedItems']['total'] ?? 0 }}</div>
                    <div class="stat-label">Successfully Claimed</div>
                    <div class="stat-trend {{ $stats['claimedItems']['changeType'] ?? 'neutral' }}">
                        @if(isset($stats['claimedItems']['weeklyChange']) && $stats['claimedItems']['weeklyChange'] > 0)
                        <i class="fas fa-arrow-up"></i> +{{ $stats['claimedItems']['weeklyChange'] }} this week
                        @elseif(isset($stats['claimedItems']['weeklyChange']) && $stats['claimedItems']['weeklyChange'] < 0)
                        <i class="fas fa-arrow-down"></i> {{ abs($stats['claimedItems']['weeklyChange']) }} this week
                        @else
                        <i class="fas fa-minus"></i> No change this week
                        @endif
                    </div>
                </div>
            </div>

            <div class="stat-card stat-warning">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-details">
                    <div class="stat-number">{{ $stats['complaints']['pending'] }}</div>
                    <div class="stat-label">Pending Complaints</div>
                    <div class="stat-trend {{ $stats['complaints']['changeType'] }}">
                        @if($stats['complaints']['todayChange'] > 0)
                        <i class="fas fa-arrow-up"></i> +{{ $stats['complaints']['todayChange'] }} today
                        @else
                        <i class="fas fa-check"></i> No new complaints
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Analytics Charts Section -->
    <div class="charts-section" style="margin-bottom: 2rem;">
        <h2 class="section-title">
            <i class="fas fa-chart-line"></i>
            Analytics Overview
        </h2>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-top: 1rem;">
            <!-- Items Over Time Chart -->
            <div style="background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <h3 style="font-size: 1rem; font-weight: 600; color: #374151; margin-bottom: 1rem;">
                    <i class="fas fa-chart-bar" style="color: #3b82f6; margin-right: 0.5rem;"></i>Items Reported (Last 8 Weeks)
                </h3>
                <div style="position: relative; height: 260px;">
                    <canvas id="itemsOverTimeChart"></canvas>
                </div>
            </div>
            <!-- Items by Category Chart -->
            <div style="background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <h3 style="font-size: 1rem; font-weight: 600; color: #374151; margin-bottom: 1rem;">
                    <i class="fas fa-chart-pie" style="color: #8b5cf6; margin-right: 0.5rem;"></i>Items by Category
                </h3>
                <div style="position: relative; height: 260px;">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    @php
        // Chart data: items by week for last 8 weeks
        $chartWeeks = collect();
        for ($i = 7; $i >= 0; $i--) {
            $weekStart = now()->subWeeks($i)->startOfWeek();
            $weekEnd = now()->subWeeks($i)->endOfWeek();
            $label = $weekStart->format('d M');
            $lost = \App\Models\Item::where('itemType', 'lost')->whereBetween('created_at', [$weekStart, $weekEnd])->count();
            $found = \App\Models\Item::where('itemType', 'found')->whereBetween('created_at', [$weekStart, $weekEnd])->count();
            $chartWeeks->push(['label' => $label, 'lost' => $lost, 'found' => $found]);
        }

        // Chart data: items by category
        $categoryData = \App\Models\Item::selectRaw('category, COUNT(*) as count')
            ->whereIn('itemType', ['lost', 'found'])
            ->groupBy('category')
            ->orderByDesc('count')
            ->limit(8)
            ->get();
    @endphp

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Items Over Time - Line Chart
        const weeksCtx = document.getElementById('itemsOverTimeChart');
        if (weeksCtx) {
            new Chart(weeksCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($chartWeeks->pluck('label')) !!},
                    datasets: [
                        {
                            label: 'Lost Items',
                            data: {!! json_encode($chartWeeks->pluck('lost')) !!},
                            backgroundColor: 'rgba(239, 68, 68, 0.7)',
                            borderColor: 'rgb(239, 68, 68)',
                            borderWidth: 1,
                            borderRadius: 4
                        },
                        {
                            label: 'Found Items',
                            data: {!! json_encode($chartWeeks->pluck('found')) !!},
                            backgroundColor: 'rgba(34, 197, 94, 0.7)',
                            borderColor: 'rgb(34, 197, 94)',
                            borderWidth: 1,
                            borderRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 } }
                    }
                }
            });
        }

        // Category Doughnut Chart
        const catCtx = document.getElementById('categoryChart');
        if (catCtx) {
            const catColors = ['#3b82f6', '#ef4444', '#22c55e', '#f59e0b', '#8b5cf6', '#ec4899', '#06b6d4', '#f97316'];
            new Chart(catCtx, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($categoryData->pluck('category')) !!},
                    datasets: [{
                        data: {!! json_encode($categoryData->pluck('count')) !!},
                        backgroundColor: catColors.slice(0, {{ $categoryData->count() }}),
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'right', labels: { boxWidth: 12, padding: 12, font: { size: 11 } } }
                    }
                }
            });
        }
    });
    </script>

    <!-- Navigation Cards -->
    <div class="navigation-grid">
        <h2 class="section-title">
            <i class="fas fa-sitemap"></i>
            Quick Navigation
        </h2>

        <div class="nav-cards">
            <!-- Claims & Verification -->
            <div class="nav-card">
                <div class="nav-card-header">
                    <i class="fas fa-check-circle"></i>
                    <h3>Claims & Verification</h3>
                </div>
                <div class="nav-card-content">
                    <p>Process and verify item claims from users</p>
                    <div class="nav-card-stats">
                        <span class="badge pending">{{ $stats['claims']['pending'] }} Pending</span>
                        <span class="badge success">{{ $stats['claims']['approved'] }} Approved</span>
                    </div>
                </div>
                <div class="nav-card-footer">
                    <a href="{{ route('admin.verification') }}" class="nav-btn primary">
                        <i class="fas fa-arrow-right"></i> Manage Claims
                    </a>
                </div>
            </div>
<div class="nav-card">
    <div class="nav-card-header">
        <i class="fas fa-comments"></i>
        <h3>Live Chat Management</h3>
    </div>
    <div class="nav-card-content">
        <p>Monitor active sessions and agent availability</p>
        <div class="nav-card-stats">
            @php
            $activeChatSessions = $stats['liveChat']['activeSessions'] ?? 0;
            $waitingChatSessions = $stats['liveChat']['waitingSessions'] ?? 0;
            $onlineAgents = $stats['liveChat']['onlineAgents'] ?? 0;
            @endphp
            <span class="badge {{ $activeChatSessions > 0 ? 'success' : 'info' }}">{{ $activeChatSessions }} Active</span>
            @if($waitingChatSessions > 0)
            <span class="badge pending">{{ $waitingChatSessions }} Waiting</span>
            @endif
            <span class="badge info">{{ $onlineAgents }} Agents Online</span>
        </div>
    </div>
    <div class="nav-card-footer">
        <a href="{{ route('admin.livechat.index') }}" class="nav-btn primary">
            <i class="fas fa-arrow-right"></i> Manage Chat
        </a>
    </div>
</div>
            
            <!-- Reward Management -->
            <div class="nav-card">
                <div class="nav-card-header">
                    <i class="fas fa-gift"></i>
                    <h3>Reward Management</h3>
                </div>
                <div class="nav-card-content">
                    <p>Manage rewards, process claims and view analytics</p>
                    <div class="nav-card-actions">
                        <a href="{{ route('admin.rewards.index') }}" class="action-link">
                            <i class="fas fa-cog"></i> Manage Items
                        </a>
                        <a href="{{ route('admin.rewards.claims') }}" class="action-link">
                            <i class="fas fa-clipboard-check"></i> Process Claims
                        </a>
                        <a href="{{ route('admin.rewards.analytics') }}" class="action-link">
                            <i class="fas fa-chart-bar"></i> Analytics
                        </a>
                    </div>
                </div>
            </div>

            <!-- Complaints & Blacklist -->
            <div class="nav-card">
                <div class="nav-card-header">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Complaints & Security</h3>
                </div>
                <div class="nav-card-content">
                    <p>Handle complaints and manage user blacklisting</p>
                    <div class="nav-card-actions">
                        <a href="{{ route('admin.complaints.index') }}" class="action-link">
                            <i class="fas fa-list"></i> All Complaints
                        </a>
                        <a href="{{ route('admin.blacklist.index') }}" class="action-link">
                            <i class="fas fa-ban"></i> Blacklist Management
                        </a>
                        @php
                        $pendingComplaints = \App\Models\Complaint::where('status', 'pending')->count();
                        $flaggedComplaints = \App\Models\Complaint::where('blacklist_status', 'flagged')->count();
                        @endphp
                        @if($pendingComplaints > 0 || $flaggedComplaints > 0)
                        <div class="alert-badge">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $pendingComplaints + $flaggedComplaints }} Requires Attention
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- User Management -->
            <div class="nav-card">
                <div class="nav-card-header">
                    <i class="fas fa-users-cog"></i>
                    <h3>User & Admin Management</h3>
                </div>
                <div class="nav-card-content">
                    <p>Manage users and administrators</p>
                    <div class="nav-card-stats">
                        <span class="badge info">{{ $stats['users']['total'] }} Users</span>
                        <span class="badge success">{{ $stats['users']['active'] }} Active</span>
                    </div>
                </div>
                <div class="nav-card-footer">
                    <a href="{{ route('admin.management.index') }}" class="nav-btn primary">
                        <i class="fas fa-arrow-right"></i> Manage Users
                    </a>
                </div>
            </div>

            <!-- Notifications -->
            <div class="nav-card">
                <div class="nav-card-header">
                    <i class="fas fa-bell"></i>
                    <h3>Notifications</h3>
                </div>
                <div class="nav-card-content">
                    <p>Send alerts and manage system notifications</p>
                    <div class="nav-card-actions">
                        <a href="{{ route('admin.notifications.index') }}" class="action-link">
                            <i class="fas fa-list"></i> All Notifications
                        </a>
                        <a href="{{ route('admin.notifications.emergency') }}" class="action-link">
                            <i class="fas fa-broadcast-tower"></i> Send Emergency Alert
                        </a>
                    </div>
                </div>
            </div>

            <!-- Audit & Analytics -->
            <div class="nav-card">
                <div class="nav-card-header">
                    <i class="fas fa-chart-line"></i>
                    <h3>Audit & Analytics</h3>
                </div>
                <div class="nav-card-content">
                    <p>View system logs and analytics</p>
                    <div class="nav-card-actions">
                        <a href="{{ route('admin.auditlogs') }}" class="action-link">
                            <i class="fas fa-history"></i> Audit Logs
                        </a>
                        <a href="{{ route('admin.auditlogs') }}" class="action-link">
                            <i class="fas fa-chart-bar"></i> Reports
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity & Quick Info -->
    <div class="dashboard-bottom">
        <div class="activity-section">
            <div class="section-header">
                <h3><i class="fas fa-clock"></i> Recent Activity</h3>
                <a href="{{ route('admin.notifications.index') }}" class="view-all-btn">View All</a>
            </div>
            <div class="activity-feed">
@forelse($recentActivity as $activity)
    <div class="activity-item priority-{{ $activity['priority'] }}">
        <div class="activity-indicator"></div>
        <div class="activity-content">
            <div class="activity-title">{{ $activity['title'] }}</div>
            <div class="activity-description">{{ Str::limit($activity['description'], 60) }}</div>
            <div class="activity-meta">
                <span class="activity-time">{{ $activity['time']->diffForHumans() }}</span>
                <span class="activity-user">{{ $activity['user'] }}</span>
            </div>
        </div>
        <div class="activity-action">
            @if(isset($activity['status']))
            <span class="status-badge">
                {{ $activity['status'] }}
            </span>
            @else
            <span class="no-status">-</span>
            @endif
            <!-- FIXED: Using same pattern as audit logs -->
            <button class="action-btn-small view" onclick="viewActivityDetails({{ json_encode($activity) }})" title="View Details">
                <i class="fas fa-eye"></i>
            </button>
        </div>
    </div>
    @empty
    <div class="empty-activity">
        <i class="fas fa-calendar-alt"></i>
        <p>No recent activity</p>
    </div>
    @endforelse
</div>
        </div>

        <div class="quick-stats">
            <div class="section-header">
                <h3><i class="fas fa-tachometer-alt"></i> System Status</h3>
            </div>
            <div class="status-grid">
                <div class="status-item">
                    <div class="status-label">Available Items</div>
                    <div class="status-value">{{ $stats['pendingItems']['total'] }}</div>
                    <div class="status-indicator good"></div>
                </div>
                <div class="status-item">
                    <div class="status-label">New Users (Month)</div>
                    <div class="status-value">{{ $stats['users']['newThisMonth'] }}</div>
                    <div class="status-indicator {{ $stats['users']['newThisMonth'] > 10 ? 'good' : 'warning' }}"></div>
                </div>
                <div class="status-item">
                    <div class="status-label">System Health</div>
                    <div class="status-value">Excellent</div>
                    <div class="status-indicator good"></div>
                </div>
                <div class="status-item">
    <div class="status-label">Chat Sessions Today</div>
    <div class="status-value">{{ $stats['liveChat']['todaySessions'] ?? 0 }}</div>
    <div class="status-indicator {{ ($stats['liveChat']['activeSessions'] ?? 0) > 0 ? 'good' : 'warning' }}"></div>
</div>
            </div>
        </div>
    </div>
</div>

<!-- Activity Details Modal -->
<div id="activityDetailsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-900">
                    <i class="fas fa-info-circle mr-2"></i>
                    Activity Details
                </h3>
                <button onclick="closeActivityDetailsModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <!-- Activity Details Content -->
            <div id="activityDetailsContent" class="space-y-4">
                <!-- Content will be populated by JavaScript -->
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end space-x-3 mt-6 pt-4 border-t border-gray-200">
                <button type="button" 
                        onclick="closeActivityDetailsModal()" 
                        class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md transition-colors flex items-center">
                    <i class="fas fa-times mr-2"></i>
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Store current activity data
let currentActivityData = null;

// Dashboard JavaScript Functions
function viewActivity(activityId) {
    if (activityId) {
        window.location.href = `/admin/activity/${activityId}`;
    }
}

// FIXED: Function to view activity details (following audit log pattern)
function viewActivityDetails(activityData) {
    try {
        currentActivityData = activityData; // Store for potential export
        
        // Format timestamp - handle different formats like in audit logs
        let timestamp, formattedDate, formattedTime;
        
        if (activityData.time) {
            // Handle Laravel Carbon objects and various timestamp formats
            if (typeof activityData.time === 'string') {
                timestamp = new Date(activityData.time);
            } else if (activityData.time && typeof activityData.time === 'object') {
                // Handle Carbon object with date property
                if (activityData.time.date) {
                    timestamp = new Date(activityData.time.date);
                } else if (activityData.time.timestamp) {
                    timestamp = new Date(activityData.time.timestamp * 1000);
                } else {
                    timestamp = new Date(activityData.time);
                }
            } else {
                timestamp = new Date(activityData.time);
            }
        }
        
        if (timestamp && !isNaN(timestamp.getTime())) {
            formattedDate = timestamp.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            formattedTime = timestamp.toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
        } else {
            formattedDate = 'N/A';
            formattedTime = 'N/A';
        }

        // Determine activity type and create badge (similar to log type badges)
        let activityTypeBadge = '<span class="log-detail-badge system"><i class="fas fa-cog mr-1"></i>System Activity</span>';
        if (activityData.user && activityData.user !== 'System') {
            activityTypeBadge = '<span class="log-detail-badge user"><i class="fas fa-user mr-1"></i>User Activity</span>';
        }

        // Determine priority badge
        let priorityBadge = '<span class="activity-detail-badge low"><i class="fas fa-info-circle mr-1"></i>Low Priority</span>';
        if (activityData.priority === 'high') {
            priorityBadge = '<span class="activity-detail-badge high"><i class="fas fa-exclamation-triangle mr-1"></i>High Priority</span>';
        } else if (activityData.priority === 'medium') {
            priorityBadge = '<span class="activity-detail-badge medium"><i class="fas fa-exclamation-circle mr-1"></i>Medium Priority</span>';
        }

        // Create detailed view content (using same structure as audit logs)
        const activityDetails = `
            <div class="log-detail-grid">
                <div class="log-detail-row">
                    <div class="log-detail-label"><i class="fas fa-hashtag mr-1"></i>Activity ID:</div>
                    <div class="log-detail-value highlight">#${activityData.id || 'N/A'}</div>
                </div>
                
                <div class="log-detail-row">
                    <div class="log-detail-label"><i class="fas fa-calendar mr-1"></i>Date:</div>
                    <div class="log-detail-value">${formattedDate}</div>
                </div>
                
                <div class="log-detail-row">
                    <div class="log-detail-label"><i class="fas fa-clock mr-1"></i>Time:</div>
                    <div class="log-detail-value log-detail-timestamp">${formattedTime}</div>
                </div>
                
                <div class="log-detail-row">
                    <div class="log-detail-label"><i class="fas fa-tag mr-1"></i>Activity Type:</div>
                    <div class="log-detail-value">${activityTypeBadge}</div>
                </div>
                
                <div class="log-detail-row">
                    <div class="log-detail-label"><i class="fas fa-flag mr-1"></i>Priority:</div>
                    <div class="log-detail-value">${priorityBadge}</div>
                </div>
                
                <div class="log-detail-row">
                    <div class="log-detail-label"><i class="fas fa-user-circle mr-1"></i>Performed By:</div>
                    <div class="log-detail-value highlight">${activityData.user || 'System'}</div>
                </div>
                
                <div class="log-detail-row">
                    <div class="log-detail-label"><i class="fas fa-text-width mr-1"></i>Title:</div>
                    <div class="log-detail-value">${activityData.title || 'No title'}</div>
                </div>
                
                ${activityData.status ? `
                    <div class="log-detail-row">
                        <div class="log-detail-label"><i class="fas fa-check-circle mr-1"></i>Status:</div>
                        <div class="log-detail-value">
                            <span class="badge bg-secondary">${activityData.status}</span>
                        </div>
                    </div>
                ` : ''}
                
                <div class="log-detail-row">
                    <div class="log-detail-label"><i class="fas fa-comment mr-1"></i>Description/Details:</div>
                    <div class="log-detail-value">
                        ${activityData.description ? 
                            `<div class="bg-light p-2 rounded border-left border-primary">${activityData.description}</div>` : 
                            '<em class="text-muted">No description provided</em>'
                        }
                    </div>
                </div>
            </div>
            
            <!-- Additional Information Card -->
            <div class="bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded-md mt-4">
                <div class="flex items-center">
                    <i class="fas fa-info-circle mr-2"></i>
                    <span><strong>Activity Information:</strong> This activity was recorded by the system for tracking and monitoring purposes.</span>
                </div>
            </div>
        `;
        
        // Update modal content
        document.getElementById('activityDetailsContent').innerHTML = activityDetails;
        
        // Show modal
        document.getElementById('activityDetailsModal').classList.remove('hidden');
        
    } catch (error) {
        console.error('Error displaying activity details:', error, activityData);
        alert('Error displaying activity details. Please try again.');
    }
}

// Function to close activity details modal
function closeActivityDetailsModal() {
    document.getElementById('activityDetailsModal').classList.add('hidden');
    currentActivityData = null;
}

// Auto-refresh dashboard every 5 minutes
setInterval(function() {
    fetch(window.location.href + '?refresh=1', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateDashboardNumbers(data.stats);
        }
    })
    .catch(error => console.error('Dashboard refresh error:', error));
}, 300000);

function updateDashboardNumbers(stats) {
    // Update stat numbers without full page reload
    const statElements = {
        'lostItems': stats.lostItems.total,
        'foundItems': stats.foundItems.total,
        'claimedItems': stats.claimedItems.total || 0,
        'complaints': stats.complaints.pending
    };
    
    Object.entries(statElements).forEach(([key, value]) => {
        const element = document.querySelector(`[data-stat="${key}"] .stat-number`);
        if (element && element.textContent !== value.toString()) {
            element.style.transform = 'scale(1.1)';
            setTimeout(() => {
                element.textContent = value;
                element.style.transform = 'scale(1)';
            }, 150);
        }
    });
}

// FIXED: Better event handling for activity details buttons
document.addEventListener('DOMContentLoaded', function() {
    // Close modal when clicking outside
    const activityModal = document.getElementById('activityDetailsModal');
    if (activityModal) {
        activityModal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeActivityDetailsModal();
            }
        });
    }

    // Add keyboard support (ESC key to close)
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('activityDetailsModal');
            if (modal && !modal.classList.contains('hidden')) {
                closeActivityDetailsModal();
            }
        }
    });
});
</script>

<style>
    /* Modern Admin Dashboard Styles with Theme Support */
    .admin-dashboard {
        max-width: 1400px;
        margin: 0 auto;
        padding: 2rem;
        background: var(--bg-primary);
        min-height: 100vh;
        color: var(--text-primary);
        transition: all 0.3s ease;
    }

    /* Page Header */
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        color: white;
        transition: all 0.3s ease;
    }

    [data-theme="dark"] .page-header {
        background: linear-gradient(135deg, #1e293b 0%, #374151 100%);
    }

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .header-info h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .header-subtitle {
        font-size: 1.1rem;
        opacity: 0.9;
        margin: 0.5rem 0 0 0;
    }

    .header-actions {
        display: flex;
        gap: 1rem;
    }

    .quick-action-btn {
        padding: 1rem 1.5rem;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .quick-action-btn.primary {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .quick-action-btn.secondary {
        background: rgba(255, 255, 255, 0.1);
        color: white;
        border: 2px solid rgba(255, 255, 255, 0.2);
    }

    .quick-action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }

    /* Statistics Overview */
    .stats-overview {
        margin-bottom: 3rem;
    }

    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
    }

    .stat-card {
        background: var(--bg-secondary);
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        border: 1px solid var(--border-color);
        color: var(--text-primary);
    }

    [data-theme="dark"] .stat-card {
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--card-color), var(--card-color-light));
    }

    .stat-card.stat-primary {
        --card-color: #667eea;
        --card-color-light: #764ba2;
    }

    .stat-card.stat-success {
        --card-color: #56ab2f;
        --card-color-light: #a8e6cf;
    }

    .stat-card.stat-info {
        --card-color: #4facfe;
        --card-color-light: #00f2fe;
    }

    .stat-card.stat-warning {
        --card-color: #f093fb;
        --card-color-light: #f5576c;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }

    [data-theme="dark"] .stat-card:hover {
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.4);
    }

    .stat-card {
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }

    .stat-icon {
        width: 70px;
        height: 70px;
        border-radius: 16px;
        background: linear-gradient(135deg, var(--card-color), var(--card-color-light));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.8rem;
    }

    .stat-details {
        flex: 1;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
        transition: all 0.3s ease;
    }

    .stat-label {
        font-size: 1rem;
        color: var(--text-secondary);
        margin: 0.25rem 0;
        font-weight: 500;
    }

    .stat-trend {
        font-size: 0.85rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        width: fit-content;
    }

    .stat-trend.positive {
        background: #f0fff4;
        color: #38a169;
    }

    .stat-trend.negative {
        background: #fed7d7;
        color: #e53e3e;
    }

    .stat-trend.neutral {
        background: #edf2f7;
        color: #4a5568;
    }

    [data-theme="dark"] .stat-trend.positive {
        background: #1a3b1a;
        color: #68d391;
    }

    [data-theme="dark"] .stat-trend.negative {
        background: #3d1a1a;
        color: #fc8181;
    }

    [data-theme="dark"] .stat-trend.neutral {
        background: #2d3748;
        color: #a0aec0;
    }

    /* Navigation Grid */
    .navigation-grid {
        margin-bottom: 3rem;
    }

    .section-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .nav-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 2rem;
    }

    .nav-card {
        background: var(--bg-secondary);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border: 1px solid var(--border-color);
        color: var(--text-primary);
    }

    [data-theme="dark"] .nav-card {
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }

    .nav-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }

    [data-theme="dark"] .nav-card:hover {
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.4);
    }

    .nav-card-header {
        padding: 1.5rem;
        background: linear-gradient(135deg, #f7fafc, #edf2f7);
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    [data-theme="dark"] .nav-card-header {
        background: linear-gradient(135deg, var(--bg-primary), #374151);
    }

    .nav-card-header i {
        font-size: 1.5rem;
        color: #667eea;
    }

    .nav-card-header h3 {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0;
    }

    .nav-card-content {
        padding: 1.5rem;
    }

    .nav-card-content p {
        color: var(--text-secondary);
        margin-bottom: 1rem;
        line-height: 1.6;
    }

    .nav-card-stats {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-bottom: 1rem;
    }

    .badge {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .badge.pending {
        background: #fed7c3;
        color: #c05621;
    }

    .badge.success {
        background: #c6f6d5;
        color: #276749;
    }

    .badge.info {
        background: #bee3f8;
        color: #2c5282;
    }

    [data-theme="dark"] .badge.pending {
        background: #744210;
        color: #fed7c3;
    }

    [data-theme="dark"] .badge.success {
        background: #22543d;
        color: #c6f6d5;
    }

    [data-theme="dark"] .badge.info {
        background: #2a4365;
        color: #bee3f8;
    }

    .nav-card-actions {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .action-link {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem;
        border-radius: 8px;
        color: var(--text-secondary);
        text-decoration: none;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .action-link:hover {
        background: var(--bg-primary);
        color: #667eea;
        text-decoration: none;
        transform: translateX(5px);
    }

    .alert-badge {
        background: #fed7c3;
        color: #c05621;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        animation: pulse 2s infinite;
    }

    [data-theme="dark"] .alert-badge {
        background: #744210;
        color: #fed7c3;
    }

    .nav-card-footer {
        padding: 1.5rem;
        background: var(--bg-primary);
        border-top: 1px solid var(--border-color);
    }

    .nav-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .nav-btn.primary {
        background: #667eea;
        color: white;
    }

    .nav-btn.primary:hover {
        background: #5a67d8;
        text-decoration: none;
        color: white;
    }

    /* Dashboard Bottom Section */
    .dashboard-bottom {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
    }

    .activity-section,
    .quick-stats {
        background: var(--bg-secondary);
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid var(--border-color);
        color: var(--text-primary);
    }

    [data-theme="dark"] .activity-section,
    [data-theme="dark"] .quick-stats {
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--border-color);
    }

    .section-header h3 {
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .view-all-btn {
        color: #667eea;
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .view-all-btn:hover {
        color: #5a67d8;
        text-decoration: none;
    }

    /* Activity Feed */
    .activity-feed {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .activity-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1rem;
        border-radius: 8px;
        transition: all 0.3s ease;
        position: relative;
    }

    .activity-item:hover {
        background: var(--bg-primary);
    }

    .activity-indicator {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin-top: 0.5rem;
        flex-shrink: 0;
    }

    .activity-item.priority-high .activity-indicator {
        background: #e53e3e;
    }

    .activity-item.priority-medium .activity-indicator {
        background: #d69e2e;
    }

    .activity-item.priority-low .activity-indicator {
        background: #38a169;
    }

    .activity-content {
        flex: 1;
    }

    .activity-title {
        font-weight: 600;
        color: var(--text-primary);
        font-size: 0.9rem;
        margin-bottom: 0.25rem;
    }

    .activity-description {
        color: var(--text-secondary);
        font-size: 0.85rem;
        line-height: 1.4;
        margin-bottom: 0.5rem;
    }

    .activity-meta {
        display: flex;
        gap: 1rem;
        font-size: 0.75rem;
        color: var(--text-secondary);
    }

    .activity-action {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 0.5rem;
    }

    /* FIXED: Better styling for the eye button (matching audit logs) */
    .action-btn-small {
        width: 32px;
        height: 32px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .action-btn-small.view {
        background: #007bff;
        color: white;
    }

    .action-btn-small:hover {
        transform: scale(1.1);
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }

    .action-btn-small:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
    }

    .empty-activity {
        text-align: center;
        padding: 2rem;
        color: var(--text-secondary);
    }

    .empty-activity i {
        font-size: 2rem;
        margin-bottom: 1rem;
    }

    /* Quick Stats */
    .status-grid {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .status-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
        border-radius: 8px;
        background: var(--bg-primary);
    }

    .status-label {
        font-size: 0.9rem;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .status-value {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text-primary);
    }

    .status-indicator {
        width: 12px;
        height: 12px;
        border-radius: 50%;
    }

    .status-indicator.good {
        background: #38a169;
    }

    .status-indicator.warning {
        background: #d69e2e;
    }

    .status-indicator.danger {
        background: #e53e3e;
    }

    /* Activity Details Modal Styles - Theme Support */
    #activityDetailsModal {
        backdrop-filter: blur(4px);
    }

    #activityDetailsModal .bg-white {
        background: var(--bg-secondary);
        color: var(--text-primary);
        border: 1px solid var(--border-color);
    }

    #activityDetailsModal .text-gray-900 {
        color: var(--text-primary);
    }

    #activityDetailsModal .text-gray-400 {
        color: var(--text-secondary);
    }

    #activityDetailsModal .border-gray-200 {
        border-color: var(--border-color);
    }

    .log-detail-grid {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 1rem;
        margin-bottom: 1rem;
        padding: 1rem;
        background: var(--bg-primary);
        border-radius: 8px;
        border-left: 4px solid #007bff;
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
        background: var(--bg-primary);
        padding: 0.5rem;
        border-radius: 4px;
        font-family: 'Courier New', monospace;
        color: var(--text-primary);
    }

    [data-theme="dark"] .log-detail-value.highlight {
        background: #374151;
    }

    .log-detail-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .log-detail-badge.system {
        background: #e3f2fd;
        color: #1565c0;
    }

    .log-detail-badge.user {
        background: #f3e5f5;
        color: #7b1fa2;
    }

    [data-theme="dark"] .log-detail-badge.system {
        background: #1a237e;
        color: #bbdefb;
    }

    [data-theme="dark"] .log-detail-badge.user {
        background: #4a148c;
        color: #e1bee7;
    }

    .activity-detail-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .activity-detail-badge.high {
        background: #fed7d7;
        color: #e53e3e;
    }

    .activity-detail-badge.medium {
        background: #fff3cd;
        color: #856404;
    }

    .activity-detail-badge.low {
        background: #d4edda;
        color: #155724;
    }

    [data-theme="dark"] .activity-detail-badge.high {
        background: #742a2a;
        color: #fed7d7;
    }

    [data-theme="dark"] .activity-detail-badge.medium {
        background: #744210;
        color: #fff3cd;
    }

    [data-theme="dark"] .activity-detail-badge.low {
        background: #22543d;
        color: #d4edda;
    }

    .log-detail-timestamp {
        font-family: 'Courier New', monospace;
        background: var(--bg-primary);
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.9rem;
        color: var(--text-primary);
    }

    /* Status Badge Styles */
    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 600;
        background: var(--bg-primary);
        color: var(--text-primary);
        border: 1px solid var(--border-color);
    }

    .no-status {
        color: var(--text-secondary);
        font-style: italic;
    }

    /* Theme-aware modal background */
    #activityDetailsModal .bg-blue-50 {
        background: #e3f2fd;
        border-color: #bbdefb;
        color: #1565c0;
    }

    [data-theme="dark"] #activityDetailsModal .bg-blue-50 {
        background: #1a237e;
        border-color: #3949ab;
        color: #bbdefb;
    }

    #activityDetailsModal .bg-light {
        background: var(--bg-primary);
        color: var(--text-primary);
        border-left: 3px solid #007bff;
    }

    #activityDetailsModal .text-muted {
        color: var(--text-secondary);
    }

    #activityDetailsModal .border-primary {
        border-color: #007bff;
    }

    /* Animations */
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.7;
        }
    }

    /* Responsive Design for Modal */
    @media (max-width: 768px) {
        .log-detail-grid {
            grid-template-columns: 1fr;
        }

        .log-detail-label {
            font-weight: 700;
            border-bottom: none;
            padding-bottom: 0.25rem;
        }

        .log-detail-value {
            padding-top: 0;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
            margin-bottom: 0.5rem;
        }
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .dashboard-bottom {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .admin-dashboard {
            padding: 1rem;
        }

        .header-content {
            flex-direction: column;
            text-align: center;
        }

        .header-info h1 {
            font-size: 2rem;
        }

        .stats-container {
            grid-template-columns: 1fr;
        }

        .nav-cards {
            grid-template-columns: 1fr;
        }

        .stat-card {
            flex-direction: column;
            text-align: center;
        }

        .header-actions {
            flex-direction: column;
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .nav-card-stats {
            flex-direction: column;
        }

        .activity-item {
            flex-direction: column;
            gap: 0.5rem;
        }

        .activity-meta {
            flex-direction: column;
            gap: 0.25rem;
        }
    }

    /* Smooth theme transitions */
    * {
        transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
    }

    /* Ensure proper contrast in dark mode */
    [data-theme="dark"] .hover\:bg-blue-50:hover {
        background: #1e3a8a !important;
        color: #bfdbfe !important;
    }

    [data-theme="dark"] .hover\:bg-gray-100:hover {
        background: var(--bg-primary) !important;
    }

    /* Additional dark mode text colors */
    [data-theme="dark"] .text-blue-700 {
        color: #93c5fd !important;
    }

    [data-theme="dark"] .border-blue-200 {
        border-color: #3b82f6 !important;
    }

    /* Enhanced button focus states for dark mode */
    [data-theme="dark"] button:focus {
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
    }

    /* Improved readability for dark mode */
    [data-theme="dark"] .activity-title,
    [data-theme="dark"] .section-title,
    [data-theme="dark"] .stat-number {
        color: #f9fafb !important;
    }

    [data-theme="dark"] .activity-description,
    [data-theme="dark"] .stat-label {
        color: #d1d5db !important;
    }
    .stat-card.stat-chat {
    --card-color: #8b5cf6;
    --card-color-light: #a78bfa;
}
</style>
@endsection