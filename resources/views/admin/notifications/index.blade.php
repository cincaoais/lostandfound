@extends('layouts.app1')

@section('title', 'Notification Management')

@section('content')
@php

use Illuminate\Support\Str; 
@endphp
<div class="min-h-screen py-8" style="background-color: var(--bg-primary);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h1 class="text-3xl font-bold" style="color: var(--text-primary);">Notification Management</h1>
                    <p class="mt-2" style="color: var(--text-secondary);">Monitor and manage all system notifications</p>
                </div>
                <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3 w-full sm:w-auto">
                    <button onclick="toggleRealTimeUpdates()" id="realTimeBtn" 
                            class="text-white px-4 py-2 rounded-lg flex items-center justify-center space-x-2 transition-colors hover:opacity-90 w-full sm:w-auto"
                            style="background: var(--admin-primary);">
                        <i class="fas fa-play text-sm"></i>
                        <span>Start Real-time</span>
                    </button>
                    <a href="{{ route('admin.notifications.emergency') }}" 
                       class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg flex items-center justify-center space-x-2 transition-colors w-full sm:w-auto">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>Emergency Alert</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 lg:gap-6 mb-8">
            <div class="rounded-lg shadow-sm border p-4 lg:p-6 stat-card" style="background: var(--bg-secondary); border-color: var(--border-color);">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-bell text-xl lg:text-2xl" style="color: var(--admin-primary);"></i>
                    </div>
                    <div class="ml-3 lg:ml-4 min-w-0 flex-1">
                        <p class="text-xs lg:text-sm font-medium truncate" style="color: var(--text-secondary);">Total Notifications</p>
                        <p class="text-xl lg:text-2xl font-semibold" style="color: var(--text-primary);">{{ number_format($stats['total'] ?? 0) }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-lg shadow-sm border p-4 lg:p-6 stat-card" style="background: var(--bg-secondary); border-color: var(--border-color);">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-calendar-day text-xl lg:text-2xl text-green-600"></i>
                    </div>
                    <div class="ml-3 lg:ml-4 min-w-0 flex-1">
                        <p class="text-xs lg:text-sm font-medium truncate" style="color: var(--text-secondary);">Today</p>
                        <p class="text-xl lg:text-2xl font-semibold" style="color: var(--text-primary);">{{ number_format($stats['today'] ?? 0) }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-lg shadow-sm border p-4 lg:p-6 stat-card" style="background: var(--bg-secondary); border-color: var(--border-color);">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-calendar-week text-xl lg:text-2xl text-yellow-600"></i>
                    </div>
                    <div class="ml-3 lg:ml-4 min-w-0 flex-1">
                        <p class="text-xs lg:text-sm font-medium truncate" style="color: var(--text-secondary);">This Week</p>
                        <p class="text-xl lg:text-2xl font-semibold" style="color: var(--text-primary);">{{ number_format($stats['this_week'] ?? 0) }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-lg shadow-sm border p-4 lg:p-6 stat-card" style="background: var(--bg-secondary); border-color: var(--border-color);">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-calendar-alt text-xl lg:text-2xl text-purple-600"></i>
                    </div>
                    <div class="ml-3 lg:ml-4 min-w-0 flex-1">
                        <p class="text-xs lg:text-sm font-medium truncate" style="color: var(--text-secondary);">This Month</p>
                        <p class="text-xl lg:text-2xl font-semibold" style="color: var(--text-primary);">{{ number_format($stats['this_month'] ?? 0) }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-lg shadow-sm border p-4 lg:p-6 stat-card" style="background: var(--bg-secondary); border-color: var(--border-color);">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-users text-xl lg:text-2xl text-indigo-600"></i>
                    </div>
                    <div class="ml-3 lg:ml-4 min-w-0 flex-1">
                        <p class="text-xs lg:text-sm font-medium truncate" style="color: var(--text-secondary);">Active Users Today</p>
                        <p class="text-xl lg:text-2xl font-semibold" style="color: var(--text-primary);">{{ number_format($stats['recent_users'] ?? 0) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Real-time Updates Alert -->
        <div id="realTimeAlert" class="hidden mb-6">
            <div class="border rounded-lg p-4" style="background: rgba(34, 197, 94, 0.1); border-color: rgba(34, 197, 94, 0.3);">
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-2">
                    <div class="flex items-center">
                        <i class="fas fa-wifi text-green-600 mr-2"></i>
                        <span class="text-green-800 font-medium">Real-time updates active</span>
                    </div>
                    <div class="sm:ml-auto">
                        <span class="text-sm text-green-600">Last update: <span id="lastUpdateTime">Never</span></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="rounded-lg shadow-sm border mb-6" style="background: var(--bg-secondary); border-color: var(--border-color);">
            <div class="px-4 lg:px-6 py-4 border-b" style="border-color: var(--border-color);">
                <h3 class="text-lg font-medium" style="color: var(--text-primary);">Filters & Search</h3>
            </div>
            <div class="p-4 lg:p-6">
                <form method="GET" action="{{ route('admin.notifications.index') }}" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <!-- User Filter -->
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">User</label>
                            <select name="user_id" class="w-full rounded-md border shadow-sm focus:ring-2 transition-colors" 
                                    style="border-color: var(--border-color); background: var(--bg-secondary); color: var(--text-primary); focus:border-color: var(--admin-primary); focus:ring-color: var(--admin-primary);">
                                <option value="">All Users</option>
                                @foreach($users ?? [] as $user)
                                    <option value="{{ $user->userID ?? $user->id }}" {{ ($filters['user_id'] ?? '') == ($user->userID ?? $user->id) ? 'selected' : '' }}>
                                        {{ $user->username ?? $user->name }} ({{ $user->userEmail ?? $user->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Date From -->
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Date From</label>
                            <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" 
                                   class="w-full rounded-md border shadow-sm focus:ring-2 transition-colors" 
                                   style="border-color: var(--border-color); background: var(--bg-secondary); color: var(--text-primary);">
                        </div>

                        <!-- Date To -->
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Date To</label>
                            <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" 
                                   class="w-full rounded-md border shadow-sm focus:ring-2 transition-colors" 
                                   style="border-color: var(--border-color); background: var(--bg-secondary); color: var(--text-primary);">
                        </div>

                        <!-- Per Page -->
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Per Page</label>
                            <select name="per_page" class="w-full rounded-md border shadow-sm focus:ring-2 transition-colors" 
                                    style="border-color: var(--border-color); background: var(--bg-secondary); color: var(--text-primary);">
                                <option value="15" {{ ($filters['per_page'] ?? 15) == 15 ? 'selected' : '' }}>15</option>
                                <option value="25" {{ ($filters['per_page'] ?? 15) == 25 ? 'selected' : '' }}>25</option>
                                <option value="50" {{ ($filters['per_page'] ?? 15) == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ ($filters['per_page'] ?? 15) == 100 ? 'selected' : '' }}>100</option>
                            </select>
                        </div>
                    </div>

                    <!-- Search Box -->
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Search Message</label>
                        <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-2">
                            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" 
                                   placeholder="Search notification messages..." 
                                   class="flex-1 rounded-md border shadow-sm focus:ring-2 transition-colors" 
                                   style="border-color: var(--border-color); background: var(--bg-secondary); color: var(--text-primary);">
                            <button type="submit" class="text-white px-4 py-2 rounded-md transition-colors hover:opacity-90 w-full sm:w-auto" 
                                    style="background: var(--admin-primary);">
                                <i class="fas fa-search mr-2"></i>Search
                            </button>
                            <a href="{{ route('admin.notifications.index') }}" 
                               class="px-4 py-2 rounded-md transition-colors hover:opacity-80 text-center w-full sm:w-auto" 
                               style="background: var(--text-secondary); color: white;">
                                <i class="fas fa-times mr-2"></i>Clear
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Notifications Table -->
        <div class="rounded-lg shadow-sm border overflow-hidden" style="background: var(--bg-secondary); border-color: var(--border-color);">
            <div class="px-4 lg:px-6 py-4 border-b" style="border-color: var(--border-color);">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <h3 class="text-lg font-medium" style="color: var(--text-primary);">Notifications List</h3>
                    <div class="flex flex-wrap items-center gap-2 text-sm">
                        <button onclick="selectAll()" class="hover:opacity-80 transition-colors" style="color: var(--admin-primary);">Select All</button>
                        <button onclick="clearSelection()" class="hover:opacity-80 transition-colors" style="color: var(--text-secondary);">Clear</button>
                        <button onclick="bulkDelete()" class="text-red-600 hover:text-red-800 transition-colors">
                            <i class="fas fa-trash mr-1"></i>Delete Selected
                        </button>
                        <a href="{{ route('admin.notifications.export', request()->query()) }}" 
                           class="text-green-600 hover:text-green-800 transition-colors">
                            <i class="fas fa-download mr-1"></i>Export CSV
                        </a>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y" style="divide-color: var(--border-color);">
                    <thead style="background: var(--bg-primary);">
                        <tr>
                            <th scope="col" class="px-3 lg:px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">
                                <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll()" 
                                       class="rounded border-gray-300 focus:ring-2" style="color: var(--admin-primary); border-color: var(--border-color);">
                            </th>
                            <th scope="col" class="px-3 lg:px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">
                                User
                            </th>
                            <th scope="col" class="px-3 lg:px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">
                                Message
                            </th>
                            <th scope="col" class="px-3 lg:px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">
                                Timestamp
                            </th>
                            <th scope="col" class="px-3 lg:px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody id="notificationsTableBody" class="divide-y notification-table-body" style="background: var(--bg-secondary); divide-color: var(--border-color);">
                        @forelse($notifications ?? [] as $notification)
                        <tr class="notification-row transition-colors hover:bg-gray-50" data-notification-id="{{ $notification->id ?? $notification->notificationID }}" style="color: var(--text-primary);">
                            <td class="px-3 lg:px-6 py-4 whitespace-nowrap">
                                <input type="checkbox" class="notification-checkbox rounded focus:ring-2" 
                                       style="color: var(--admin-primary); border-color: var(--border-color);" 
                                       value="{{ $notification->id ?? $notification->notificationID }}">
                            </td>
                            <td class="px-3 lg:px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-8 w-8 lg:h-10 lg:w-10">
                                        <div class="h-8 w-8 lg:h-10 lg:w-10 rounded-full flex items-center justify-center" style="background: var(--bg-primary);">
                                            <i class="fas fa-user text-xs lg:text-sm" style="color: var(--text-secondary);"></i>
                                        </div>
                                    </div>
                                    <div class="ml-3 lg:ml-4 min-w-0 flex-1">
                                        <div class="text-sm font-medium truncate" style="color: var(--text-primary);">
                                            {{ $notification->user->username ?? $notification->user->name ?? 'Unknown User' }}
                                        </div>
                                        <div class="text-xs lg:text-sm truncate" style="color: var(--text-secondary);">
                                            {{ $notification->user->userEmail ?? $notification->user->email ?? 'No Email' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 lg:px-6 py-4">
                                <div class="text-sm max-w-xs lg:max-w-md" style="color: var(--text-primary);" title="{{ $notification->message ?? 'No message' }}">
                                    <div class="line-clamp-2">
                                        {{ Str::limit($notification->message ?? 'No message', 100) }}
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 lg:px-6 py-4 whitespace-nowrap text-xs lg:text-sm" style="color: var(--text-secondary);">
                                @if(isset($notification->timestamp))
                                    {{ $notification->timestamp->format('M d, Y H:i') }}
                                @elseif(isset($notification->created_at))
                                    {{ $notification->created_at->format('M d, Y H:i') }}
                                @else
                                    N/A
                                @endif
                            </td>
                            <td class="px-3 lg:px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <button onclick="viewNotification({{ $notification->id ?? $notification->notificationID }})" 
                                            class="hover:opacity-70 transition-colors p-1" style="color: var(--admin-primary);" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button onclick="deleteNotification({{ $notification->id ?? $notification->notificationID }})" 
                                            class="text-red-600 hover:text-red-900 transition-colors p-1" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center" style="color: var(--text-secondary);">
                                <div class="flex flex-col items-center justify-center space-y-4">
                                    <i class="fas fa-inbox text-4xl" style="color: var(--text-secondary); opacity: 0.5;"></i>
                                    <p class="text-lg">No notifications found</p>
                                    @if(isset($filters) && array_filter($filters))
                                    <p class="text-sm">Try adjusting your filters or search terms</p>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if(isset($notifications) && method_exists($notifications, 'hasPages') && $notifications->hasPages())
            <div class="px-4 py-3 border-t sm:px-6" style="background: var(--bg-secondary); border-color: var(--border-color);">
                <div class="flex items-center justify-between">
                    <div class="flex-1 flex justify-between sm:hidden">
                        @if($notifications->onFirstPage())
                            <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium rounded-md border cursor-not-allowed" style="color: var(--text-secondary); border-color: var(--border-color); background: var(--bg-primary);">
                                Previous
                            </span>
                        @else
                            <a href="{{ $notifications->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium rounded-md border hover:bg-gray-50 transition-colors" style="color: var(--text-primary); border-color: var(--border-color); background: var(--bg-secondary);">
                                Previous
                            </a>
                        @endif

                        @if($notifications->hasMorePages())
                            <a href="{{ $notifications->nextPageUrl() }}" class="ml-3 relative inline-flex items-center px-4 py-2 text-sm font-medium rounded-md border hover:bg-gray-50 transition-colors" style="color: var(--text-primary); border-color: var(--border-color); background: var(--bg-secondary);">
                                Next
                            </a>
                        @else
                            <span class="ml-3 relative inline-flex items-center px-4 py-2 text-sm font-medium rounded-md border cursor-not-allowed" style="color: var(--text-secondary); border-color: var(--border-color); background: var(--bg-primary);">
                                Next
                            </span>
                        @endif
                    </div>
                    <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm" style="color: var(--text-secondary);">
                                Showing
                                <span class="font-medium">{{ $notifications->firstItem() ?? 0 }}</span>
                                to
                                <span class="font-medium">{{ $notifications->lastItem() ?? 0 }}</span>
                                of
                                <span class="font-medium">{{ $notifications->total() ?? 0 }}</span>
                                results
                            </p>
                        </div>
                        <div>
                            {{ $notifications->appends(request()->query())->links() }}
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Notification Detail Modal -->
<div id="notificationModal" class="fixed inset-0 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50" style="background-color: rgba(0, 0, 0, 0.5);">
    <div class="relative top-4 mx-auto p-5 border w-11/12 max-w-md shadow-lg rounded-md" style="background: var(--bg-secondary); border-color: var(--border-color);">
        <div class="mt-3">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-medium" style="color: var(--text-primary);">Notification Details</h3>
                <button onclick="closeModal()" class="hover:opacity-70 transition-colors" style="color: var(--text-secondary);">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="notificationContent" class="space-y-4">
                <!-- Content will be loaded here -->
            </div>
            <div class="mt-6 flex justify-end">
                <button onclick="closeModal()" class="px-4 py-2 rounded-md transition-colors" 
                        style="background: var(--bg-primary); color: var(--text-primary); border: 1px solid var(--border-color);">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Enhanced Styles for Theme Integration -->
<style>
    /* Table row hover effects that respect theme */
    .notification-row:hover {
        background-color: var(--bg-primary) !important;
    }

    [data-theme="dark"] .notification-row:hover {
        background-color: #374151 !important;
    }

    /* Focus states for form elements */
    input:focus, select:focus {
        outline: 2px solid transparent;
        outline-offset: 2px;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        border-color: var(--admin-primary) !important;
    }

    [data-theme="dark"] input:focus, 
    [data-theme="dark"] select:focus {
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
    }

    /* Real-time update button states */
    #realTimeBtn.active {
        background: #dc2626 !important;
    }

    #realTimeBtn.active:hover {
        background: #b91c1c !important;
    }

    /* Custom scrollbar for the table */
    .overflow-x-auto::-webkit-scrollbar {
        height: 8px;
    }

    .overflow-x-auto::-webkit-scrollbar-track {
        background: var(--bg-primary);
    }

    .overflow-x-auto::-webkit-scrollbar-thumb {
        background: var(--border-color);
        border-radius: 4px;
    }

    .overflow-x-auto::-webkit-scrollbar-thumb:hover {
        background: var(--text-secondary);
    }

    /* Modal backdrop animation */
    #notificationModal {
        animation: modalFadeIn 0.3s ease-out;
    }

    @keyframes modalFadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    /* Alert animation */
    .custom-alert {
        animation: slideInRight 0.3s ease-out;
    }

    @keyframes slideInRight {
        from {
            transform: translateX(100%);
        }
        to {
            transform: translateX(0);
        }
    }

    /* New notification highlight */
    .notification-highlight {
        background: linear-gradient(90deg, rgba(34, 197, 94, 0.1) 0%, var(--bg-secondary) 100%) !important;
        animation: highlightPulse 3s ease-out;
    }

    @keyframes highlightPulse {
        0% {
            background: linear-gradient(90deg, rgba(34, 197, 94, 0.3) 0%, var(--bg-secondary) 100%);
        }
        100% {
            background: var(--bg-secondary);
        }
    }

    /* Line clamp utility for message truncation */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .grid-cols-1.sm\\:grid-cols-2.lg\\:grid-cols-5 {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .grid-cols-1.sm\\:grid-cols-2.lg\\:grid-cols-4 {
            grid-template-columns: 1fr;
        }
        
        #notificationModal .max-w-md {
            max-width: 95vw;
        }

        .stat-card {
            padding: 1rem;
        }

        .stat-card .text-xl.lg\\:text-2xl {
            font-size: 1.5rem;
        }

        /* Mobile table adjustments */
        .min-w-full th,
        .min-w-full td {
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }

        /* Hide less important columns on mobile */
        .mobile-hide {
            display: none;
        }
    }

    @media (max-width: 480px) {
        .stat-card .flex {
            flex-direction: column;
            text-align: center;
            gap: 0.5rem;
        }

        .stat-card .ml-3.lg\\:ml-4 {
            margin-left: 0;
        }
    }

    /* Print styles */
    @media print {
        .notification-table-body tr:nth-child(even) {
            background-color: #f9fafb !important;
            -webkit-print-color-adjust: exact;
        }
    }

    /* Enhanced accessibility */
    @media (prefers-reduced-motion: reduce) {
        * {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
        }
    }

    /* High contrast mode support */
    @media (prefers-contrast: high) {
        .stat-card {
            border-width: 2px;
        }
        
        button, .nav-btn {
            border: 2px solid currentColor;
        }
    }

    /* Dark mode specific improvements */
    [data-theme="dark"] .bg-gray-50 {
        background-color: var(--bg-primary) !important;
    }

    [data-theme="dark"] .text-gray-500 {
        color: var(--text-secondary) !important;
    }

    [data-theme="dark"] .border-gray-200 {
        border-color: var(--border-color) !important;
    }

    /* Loading state styles */
    .loading {
        opacity: 0.6;
        pointer-events: none;
    }

    .spinner {
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    /* Toast notification styles */
    .toast {
        position: fixed;
        top: 1rem;
        right: 1rem;
        z-index: 1000;
        min-width: 300px;
        border-radius: 0.5rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        padding: 1rem;
        animation: slideInRight 0.3s ease-out;
    }

    .toast.success {
        background: #10b981;
        color: white;
    }

    .toast.error {
        background: #ef4444;
        color: white;
    }

    .toast.warning {
        background: #f59e0b;
        color: white;
    }

    .toast.info {
        background: #3b82f6;
        color: white;
    }

    /* Button hover effects */
    button:hover:not(:disabled) {
        transform: translateY(-1px);
    }

    button:active:not(:disabled) {
        transform: translateY(0);
    }

    /* Enhanced table responsiveness */
    @media (max-width: 640px) {
        .notification-table-responsive {
            font-size: 0.875rem;
        }
        
        .notification-table-responsive th,
        .notification-table-responsive td {
            padding: 0.5rem;
        }
        
        .notification-table-responsive .text-xs {
            font-size: 0.75rem;
        }
    }
</style>

<script>
let realTimeInterval = null;
let lastUpdateTimestamp = null;

// Real-time updates functionality
function toggleRealTimeUpdates() {
    const btn = document.getElementById('realTimeBtn');
    const alert = document.getElementById('realTimeAlert');
    
    if (realTimeInterval) {
        // Stop real-time updates
        clearInterval(realTimeInterval);
        realTimeInterval = null;
        btn.innerHTML = '<i class="fas fa-play text-sm"></i><span>Start Real-time</span>';
        btn.style.background = 'var(--admin-primary)';
        btn.classList.remove('active');
        alert.classList.add('hidden');
    } else {
        // Start real-time updates
        btn.innerHTML = '<i class="fas fa-pause text-sm"></i><span>Stop Real-time</span>';
        btn.style.background = '#dc2626';
        btn.classList.add('active');
        alert.classList.remove('hidden');
        
        // Initial load
        fetchRealTimeUpdates();
        
        // Set interval for updates every 5 seconds
        realTimeInterval = setInterval(fetchRealTimeUpdates, 5000);
    }
}

function fetchRealTimeUpdates() {
    const params = new URLSearchParams();
    if (lastUpdateTimestamp) {
        params.append('last_update', lastUpdateTimestamp);
    }
    
    fetch(`{{ route('admin.notifications.realtime') ?? '/admin/notifications/realtime' }}?${params}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.notifications && data.notifications.length > 0) {
                updateNotificationsTable(data.notifications);
            }
            lastUpdateTimestamp = data.last_update;
            document.getElementById('lastUpdateTime').textContent = new Date().toLocaleTimeString();
        })
        .catch(error => {
            console.error('Error fetching real-time updates:', error);
        });
}

function updateNotificationsTable(notifications) {
    const tbody = document.getElementById('notificationsTableBody');
    
    notifications.forEach(notification => {
        // Check if notification already exists
        const existingRow = document.querySelector(`tr[data-notification-id="${notification.id}"]`);
        if (!existingRow) {
            // Add new notification to the top of the table
            const newRow = createNotificationRow(notification);
            tbody.insertBefore(newRow, tbody.firstChild);
            
            // Highlight new row
            newRow.classList.add('notification-highlight');
            setTimeout(() => {
                newRow.classList.remove('notification-highlight');
            }, 3000);
        }
    });
}

// Complete the createNotificationRow function
function createNotificationRow(notification) {
    const row = document.createElement('tr');
    row.className = 'notification-row transition-colors hover:bg-gray-50';
    row.setAttribute('data-notification-id', notification.id);
    row.style.color = 'var(--text-primary)';
    
    const timestamp = notification.timestamp || notification.created_at;
    const formattedDate = timestamp ? new Date(timestamp).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    }) : 'N/A';
    
    row.innerHTML = `
        <td class="px-3 lg:px-6 py-4 whitespace-nowrap">
            <input type="checkbox" class="notification-checkbox rounded focus:ring-2" 
                   style="color: var(--admin-primary); border-color: var(--border-color);" 
                   value="${notification.id}">
        </td>
        <td class="px-3 lg:px-6 py-4">
            <div class="flex items-center">
                <div class="flex-shrink-0 h-8 w-8 lg:h-10 lg:w-10">
                    <div class="h-8 w-8 lg:h-10 lg:w-10 rounded-full flex items-center justify-center" style="background: var(--bg-primary);">
                        <i class="fas fa-user text-xs lg:text-sm" style="color: var(--text-secondary);"></i>
                    </div>
                </div>
                <div class="ml-3 lg:ml-4 min-w-0 flex-1">
                    <div class="text-sm font-medium truncate" style="color: var(--text-primary);">
                        ${notification.user_name || 'Unknown User'}
                    </div>
                    <div class="text-xs lg:text-sm truncate" style="color: var(--text-secondary);">
                        ${notification.user_email || 'No Email'}
                    </div>
                </div>
            </div>
        </td>
        <td class="px-3 lg:px-6 py-4">
            <div class="text-sm max-w-xs lg:max-w-md" style="color: var(--text-primary);" title="${notification.message || 'No message'}">
                <div class="line-clamp-2">${notification.message || 'No message'}</div>
            </div>
        </td>
        <td class="px-3 lg:px-6 py-4 whitespace-nowrap text-xs lg:text-sm" style="color: var(--text-secondary);">
            ${formattedDate}
        </td>
        <td class="px-3 lg:px-6 py-4 whitespace-nowrap text-sm font-medium">
            <div class="flex space-x-2">
                <button onclick="viewNotification(${notification.id})" 
                        class="hover:opacity-70 transition-colors p-1" style="color: var(--admin-primary);" title="View Details">
                    <i class="fas fa-eye"></i>
                </button>
                <button onclick="deleteNotification(${notification.id})" 
                        class="text-red-600 hover:text-red-900 transition-colors p-1" title="Delete">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </td>
    `;
    
    return row;
}

// View notification details
function viewNotification(notificationId) {
    // Show loading state
    const modal = document.getElementById('notificationModal');
    const content = document.getElementById('notificationContent');
    
    content.innerHTML = `
        <div class="flex items-center justify-center py-8">
            <i class="fas fa-spinner fa-spin text-2xl" style="color: var(--admin-primary);"></i>
            <span class="ml-2" style="color: var(--text-secondary);">Loading...</span>
        </div>
    `;
    modal.classList.remove('hidden');
    
    fetch(`/admin/notifications/${notificationId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const notification = data.notification;
                content.innerHTML = `
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium" style="color: var(--text-primary);">ID</label>
                            <p class="text-sm" style="color: var(--text-secondary);">${notification.id || 'N/A'}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium" style="color: var(--text-primary);">User</label>
                            <p class="text-sm" style="color: var(--text-secondary);">
                                ${notification.user ? `${notification.user.name || notification.user.username || 'Unknown'} (${notification.user.email || notification.user.userEmail || 'No email'})` : 'Unknown User'}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium" style="color: var(--text-primary);">Message</label>
                            <div class="text-sm p-3 rounded-md break-words" style="color: var(--text-primary); background: var(--bg-primary);">
                                ${notification.message || 'No message'}
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium" style="color: var(--text-primary);">Timestamp</label>
                            <p class="text-sm" style="color: var(--text-secondary);">
                                ${notification.timestamp ? new Date(notification.timestamp).toLocaleString() : 
                                  notification.created_at ? new Date(notification.created_at).toLocaleString() : 'N/A'}
                            </p>
                        </div>
                    </div>
                `;
            } else {
                content.innerHTML = `
                    <div class="text-center py-8">
                        <i class="fas fa-exclamation-triangle text-2xl text-red-500 mb-2"></i>
                        <p style="color: var(--text-primary);">Failed to load notification details</p>
                        <p class="text-sm" style="color: var(--text-secondary);">${data.message || 'Unknown error occurred'}</p>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            content.innerHTML = `
                <div class="text-center py-8">
                    <i class="fas fa-exclamation-circle text-2xl text-red-500 mb-2"></i>
                    <p style="color: var(--text-primary);">An error occurred while loading notification details</p>
                    <p class="text-sm" style="color: var(--text-secondary);">Please try again later</p>
                </div>
            `;
        });
}

// Close modal
function closeModal() {
    document.getElementById('notificationModal').classList.add('hidden');
}

// Delete single notification
function deleteNotification(notificationId) {
    if (!confirm('Are you sure you want to delete this notification?')) {
        return;
    }

    // Show loading state
    const button = event.target.closest('button');
    const originalContent = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    button.disabled = true;

    fetch(`/admin/notifications/${notificationId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove row from table
            const row = document.querySelector(`tr[data-notification-id="${notificationId}"]`);
            if (row) {
                row.style.transition = 'opacity 0.3s ease';
                row.style.opacity = '0';
                setTimeout(() => row.remove(), 300);
            }
            
            // Show success message
            showAlert(data.message || 'Notification deleted successfully', 'success');
        } else {
            showAlert(data.message || 'Failed to delete notification', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('An error occurred while deleting the notification', 'error');
    })
    .finally(() => {
        button.innerHTML = originalContent;
        button.disabled = false;
    });
}

// Select all checkboxes
function selectAll() {
    const checkboxes = document.querySelectorAll('.notification-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = true;
    });
    document.getElementById('selectAllCheckbox').checked = true;
}

// Clear all checkboxes
function clearSelection() {
    const checkboxes = document.querySelectorAll('.notification-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = false;
    });
    document.getElementById('selectAllCheckbox').checked = false;
}

// Toggle select all functionality
function toggleSelectAll() {
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    const checkboxes = document.querySelectorAll('.notification-checkbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAllCheckbox.checked;
    });
}

// Bulk delete notifications
function bulkDelete() {
    const selectedCheckboxes = document.querySelectorAll('.notification-checkbox:checked');
    
    if (selectedCheckboxes.length === 0) {
        showAlert('Please select at least one notification to delete', 'warning');
        return;
    }

    if (!confirm(`Are you sure you want to delete ${selectedCheckboxes.length} notification(s)?`)) {
        return;
    }

    const notificationIds = Array.from(selectedCheckboxes).map(checkbox => checkbox.value);

    fetch('/admin/notifications/bulk-delete', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            notification_ids: notificationIds
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove rows from table with animation
            selectedCheckboxes.forEach(checkbox => {
                const row = checkbox.closest('tr');
                if (row) {
                    row.style.transition = 'opacity 0.3s ease';
                    row.style.opacity = '0';
                    setTimeout(() => row.remove(), 300);
                }
            });
            
            // Clear select all checkbox
            document.getElementById('selectAllCheckbox').checked = false;
            
            // Show success message
            showAlert(data.message || 'Notifications deleted successfully', 'success');
        } else {
            showAlert(data.message || 'Failed to delete notifications', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('An error occurred while deleting notifications', 'error');
    });
}

// Show alert messages
function showAlert(message, type = 'info') {
    // Remove any existing alerts
    const existingAlert = document.querySelector('.custom-alert');
    if (existingAlert) {
        existingAlert.remove();
    }

    const alertColors = {
        success: 'bg-green-500',
        error: 'bg-red-500',
        info: 'bg-blue-500',
        warning: 'bg-yellow-500'
    };

    const alertIcons = {
        success: 'fas fa-check-circle',
        error: 'fas fa-exclamation-circle',
        info: 'fas fa-info-circle',
        warning: 'fas fa-exclamation-triangle'
    };

    const alertDiv = document.createElement('div');
    alertDiv.className = `custom-alert toast ${type}`;
    alertDiv.innerHTML = `
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <i class="${alertIcons[type]} mr-2"></i>
                <span>${message}</span>
            </div>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;

    document.body.appendChild(alertDiv);

    // Auto remove after 5 seconds
    setTimeout(() => {
        if (alertDiv.parentElement) {
            alertDiv.style.opacity = '0';
            setTimeout(() => alertDiv.remove(), 300);
        }
    }, 5000);
}

// Close modal when clicking outside
document.getElementById('notificationModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});

// Handle individual checkbox changes to update select all checkbox state
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('notification-checkbox')) {
        const allCheckboxes = document.querySelectorAll('.notification-checkbox');
        const checkedCheckboxes = document.querySelectorAll('.notification-checkbox:checked');
        const selectAllCheckbox = document.getElementById('selectAllCheckbox');
        
        if (checkedCheckboxes.length === 0) {
            selectAllCheckbox.checked = false;
            selectAllCheckbox.indeterminate = false;
        } else if (checkedCheckboxes.length === allCheckboxes.length) {
            selectAllCheckbox.checked = true;
            selectAllCheckbox.indeterminate = false;
        } else {
            selectAllCheckbox.checked = false;
            selectAllCheckbox.indeterminate = true;
        }
    }
});

// Initialize page
document.addEventListener('DOMContentLoaded', function() {
    // Add CSRF token to meta tags if not present
    if (!document.querySelector('meta[name="csrf-token"]')) {
        const token = document.querySelector('input[name="_token"]');
        if (token) {
            const meta = document.createElement('meta');
            meta.name = 'csrf-token';
            meta.content = token.value;
            document.head.appendChild(meta);
        }
    }
    
    // Auto-hide any existing alerts after page load
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            if (alert.style.display !== 'none') {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 300);
            }
        });
    }, 5000);

    // Apply theme-aware focus states
    const inputs = document.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.style.borderColor = 'var(--admin-primary)';
            this.style.boxShadow = '0 0 0 3px rgba(59, 130, 246, 0.1)';
        });
        
        input.addEventListener('blur', function() {
            this.style.borderColor = 'var(--border-color)';
            this.style.boxShadow = 'none';
        });
    });

    // Initialize responsive table
    const table = document.querySelector('.min-w-full');
    if (table && window.innerWidth <= 640) {
        table.classList.add('notification-table-responsive');
    }
});

// Handle window resize for responsive adjustments
window.addEventListener('resize', function() {
    const table = document.querySelector('.min-w-full');
    if (table) {
        if (window.innerWidth <= 640) {
            table.classList.add('notification-table-responsive');
        } else {
            table.classList.remove('notification-table-responsive');
        }
    }
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl/Cmd + A to select all (when focused on table)
    if ((e.ctrlKey || e.metaKey) && e.key === 'a' && e.target.closest('.overflow-x-auto')) {
        e.preventDefault();
        selectAll();
    }
    
    // Delete key to delete selected
    if (e.key === 'Delete' && document.querySelectorAll('.notification-checkbox:checked').length > 0) {
        e.preventDefault();
        bulkDelete();
    }
    
    // Escape to close modal
    if (e.key === 'Escape') {
        closeModal();
    }
});

// Page visibility API for real-time updates
document.addEventListener('visibilitychange', function() {
    if (document.hidden && realTimeInterval) {
        // Pause real-time updates when tab is not visible
        clearInterval(realTimeInterval);
    } else if (!document.hidden && document.getElementById('realTimeBtn').classList.contains('active')) {
        // Resume real-time updates when tab becomes visible
        realTimeInterval = setInterval(fetchRealTimeUpdates, 5000);
    }
});
</script>
@endsection