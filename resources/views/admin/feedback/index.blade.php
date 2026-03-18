@extends('layouts.app1')

@section('title', 'User Feedback Management')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="min-h-screen py-8" style="background: var(--bg-primary);">
    <div class="max-w-7xl mx-auto px-4">

        @include('admin.components.breadcrumb', ['items' => [['label' => 'User Feedback']]])

        <!-- Header -->
        <div class="rounded-lg shadow-md p-6 mb-6" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold" style="color: var(--text-primary);">
                        <i class="fas fa-comments mr-3" style="color: var(--admin-accent);"></i>
                        User Feedback Management
                    </h1>
                    <p class="mt-2" style="color: var(--text-secondary);">Monitor and analyze user feedback for system improvements</p>
                </div>
                <div class="flex space-x-3">
                    <button onclick="exportFeedback()" class="text-white px-4 py-2 rounded-lg transition-colors" style="background: #059669;">
                        <i class="fas fa-download mr-2"></i>Export CSV
                    </button>
                    <button onclick="refreshStats()" class="text-white px-4 py-2 rounded-lg transition-colors" style="background: var(--admin-accent);">
                        <i class="fas fa-sync-alt mr-2"></i>Refresh
                    </button>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <div class="rounded-lg shadow-md p-6" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="flex items-center">
                    <div class="p-3 rounded-full" style="background: color-mix(in srgb, var(--admin-accent) 15%, transparent);">
                        <i class="fas fa-comments text-xl" style="color: var(--admin-accent);"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium" style="color: var(--text-secondary);">Total Feedback</p>
                        <p class="text-2xl font-bold" style="color: var(--text-primary);">{{ $stats['total_feedback'] }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-lg shadow-md p-6" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100" style="background: rgba(16,185,129,0.15);">
                        <i class="fas fa-calendar-day text-xl" style="color: #10b981;"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium" style="color: var(--text-secondary);">Today</p>
                        <p class="text-2xl font-bold" style="color: var(--text-primary);">{{ $stats['today_feedback'] }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-lg shadow-md p-6" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="flex items-center">
                    <div class="p-3 rounded-full" style="background: rgba(139,92,246,0.15);">
                        <i class="fas fa-users text-xl" style="color: #8b5cf6;"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium" style="color: var(--text-secondary);">Unique Users</p>
                        <p class="text-2xl font-bold" style="color: var(--text-primary);">{{ $stats['unique_users'] }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-lg shadow-md p-6" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="flex items-center">
                    <div class="p-3 rounded-full" style="background: rgba(249,115,22,0.15);">
                        <i class="fas fa-calendar-week text-xl" style="color: #f97316;"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium" style="color: var(--text-secondary);">This Week</p>
                        <p class="text-2xl font-bold" style="color: var(--text-primary);">{{ $stats['this_week_feedback'] }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-lg shadow-md p-6" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="flex items-center">
                    <div class="p-3 rounded-full" style="background: rgba(239,68,68,0.15);">
                        <i class="fas fa-calendar-alt text-xl" style="color: #ef4444;"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium" style="color: var(--text-secondary);">This Month</p>
                        <p class="text-2xl font-bold" style="color: var(--text-primary);">{{ $stats['this_month_feedback'] }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-lg shadow-md p-6" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="flex items-center">
                    <div class="p-3 rounded-full" style="background: color-mix(in srgb, var(--admin-accent) 15%, transparent);">
                        <i class="fas fa-ruler text-xl" style="color: var(--admin-accent);"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium" style="color: var(--text-secondary);">Avg Length</p>
                        <p class="text-2xl font-bold" style="color: var(--text-primary);">{{ $stats['average_length'] }}</p>
                        <p class="text-xs" style="color: var(--text-secondary);">characters</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="rounded-lg shadow-md p-6 mb-6" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
            <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">Filter Feedback</h3>
            <form method="GET" action="{{ route('admin.feedback.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1" style="color: var(--text-secondary);">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Search feedback content..."
                           class="w-full px-3 py-2 rounded-lg focus:outline-none focus:ring-2"
                           style="background: var(--bg-primary); border: 1px solid var(--border-color); color: var(--text-primary); --tw-ring-color: var(--admin-accent);">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1" style="color: var(--text-secondary);">From Date</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}"
                           class="w-full px-3 py-2 rounded-lg focus:outline-none focus:ring-2"
                           style="background: var(--bg-primary); border: 1px solid var(--border-color); color: var(--text-primary); --tw-ring-color: var(--admin-accent);">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1" style="color: var(--text-secondary);">To Date</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}"
                           class="w-full px-3 py-2 rounded-lg focus:outline-none focus:ring-2"
                           style="background: var(--bg-primary); border: 1px solid var(--border-color); color: var(--text-primary); --tw-ring-color: var(--admin-accent);">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full text-white px-4 py-2 rounded-lg transition-colors" style="background: var(--admin-accent);">
                        <i class="fas fa-search mr-2"></i>Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Feedback List -->
        <div class="rounded-lg shadow-md" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
            <div class="p-6" style="border-bottom: 1px solid var(--border-color);">
                <h3 class="text-lg font-semibold" style="color: var(--text-primary);">
                    User Feedback ({{ $feedback->total() }} total)
                </h3>
            </div>

            <div>
                @forelse($feedback as $item)
                <div class="p-6 transition-colors" style="border-bottom: 1px solid var(--border-color);" onmouseover="this.style.background='var(--bg-primary)'" onmouseout="this.style.background='transparent'">
                    <div class="flex justify-between items-start mb-3">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center" style="background: color-mix(in srgb, var(--admin-accent) 15%, transparent);">
                                @if($item->user && $item->user->profile_picture)
                                    <img src="{{ $item->user->profile_picture }}"
                                         alt="Profile"
                                         class="w-12 h-12 rounded-full object-cover">
                                @else
                                    <i class="fas fa-user text-lg" style="color: var(--admin-accent);"></i>
                                @endif
                            </div>
                            <div>
                                <p class="font-semibold" style="color: var(--text-primary);">
                                    {{ $item->user->username ?? 'Deleted User' }}
                                </p>
                                <p class="text-sm" style="color: var(--text-secondary);">
                                    {{ $item->user->userEmail ?? 'N/A' }}
                                </p>
                                <p class="text-xs" style="color: var(--text-secondary); opacity: 0.7;">
                                    User ID: {{ $item->userID }}
                                </p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm" style="color: var(--text-secondary);">{{ $item->created_at->format('M j, Y') }}</p>
                            <p class="text-xs" style="color: var(--text-secondary); opacity: 0.7;">{{ $item->created_at->format('g:i A') }}</p>
                            <p class="text-xs mt-1" style="color: var(--text-secondary); opacity: 0.7;">{{ $item->created_at->diffForHumans() }}</p>
                        </div>
                    </div>

                    <div class="ml-15 mb-4">
                        <div class="rounded-lg p-4" style="background: var(--bg-primary); border-left: 4px solid var(--admin-accent);">
                            <p class="leading-relaxed" style="color: var(--text-primary);">{{ $item->comment }}</p>
                        </div>
                    </div>

                    <div class="ml-15 flex items-center justify-between">
                        <div class="flex items-center space-x-4 text-sm" style="color: var(--text-secondary);">
                            <span>
                                <i class="fas fa-font mr-1"></i>
                                {{ strlen($item->comment) }} characters
                            </span>
                            <span>
                                <i class="fas fa-hashtag mr-1"></i>
                                ID: {{ $item->feedbackID }}
                            </span>
                        </div>

                        <div class="flex space-x-2">
                            <a href="{{ route('admin.feedback.show', $item->feedbackID) }}"
                               target="_blank"
                               class="text-white px-3 py-1 rounded text-sm transition-colors inline-block" style="background: var(--admin-accent);">
                                <i class="fas fa-eye mr-1"></i>View Details
                            </a>
                            <button onclick="deleteFeedback({{ $item->feedbackID }})"
                                    class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700 transition-colors">
                                <i class="fas fa-trash mr-1"></i>Delete
                            </button>
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-12 text-center">
                    <i class="fas fa-comment-slash text-4xl mb-4" style="color: var(--text-secondary); opacity: 0.5;"></i>
                    <h3 class="text-lg font-medium mb-2" style="color: var(--text-primary);">No feedback found</h3>
                    <p style="color: var(--text-secondary);">No feedback matches your current filters.</p>
                </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($feedback->hasPages())
            <div class="px-6 py-4" style="border-top: 1px solid var(--border-color); background: var(--bg-primary);">
                {{ $feedback->appends(request()->query())->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Feedback Details Modal -->
<div id="feedback-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="rounded-lg p-6 max-w-2xl w-full mx-4 max-h-screen overflow-y-auto" style="background: var(--bg-secondary);">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold" style="color: var(--text-primary);">Feedback Details</h3>
            <button onclick="closeModal()" style="color: var(--text-secondary);" class="hover:opacity-70">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div id="feedback-details">
            <!-- Details will be loaded here -->
        </div>
    </div>
</div>

<!-- Loading Indicator -->
<div id="loading-indicator" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="rounded-lg p-6 flex items-center space-x-3" style="background: var(--bg-secondary);">
        <div class="animate-spin rounded-full h-6 w-6 border-b-2" style="border-color: var(--admin-accent);"></div>
        <span style="color: var(--text-primary);">Processing...</span>
    </div>
</div>

<script>
    function refreshStats() {
        location.reload();
    }

    function deleteFeedback(feedbackId) {
        if (!confirm('Are you sure you want to delete this feedback? This action cannot be undone.')) {
            return;
        }

        showLoading(true);

        fetch(`/admin/feedback/${feedbackId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Feedback deleted successfully!', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showNotification(data.error || 'Failed to delete feedback', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Failed to delete feedback. Please try again.', 'error');
        })
        .finally(() => {
            showLoading(false);
        });
    }

    function closeModal() {
        document.getElementById('feedback-modal').classList.add('hidden');
    }

    function showLoading(show) {
        const loadingIndicator = document.getElementById('loading-indicator');
        if (show) {
            loadingIndicator.classList.remove('hidden');
        } else {
            loadingIndicator.classList.add('hidden');
        }
    }

    function showNotification(message, type = 'info') {
        const existingNotifications = document.querySelectorAll('.notification-toast');
        existingNotifications.forEach(n => n.remove());

        const notification = document.createElement('div');
        notification.className = `notification-toast fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 ${
            type === 'success' ? 'bg-green-500 text-white' :
            type === 'error' ? 'bg-red-500 text-white' :
            'bg-blue-500 text-white'
        }`;
        notification.textContent = message;

        document.body.appendChild(notification);

        notification.style.transform = 'translateX(100%)';
        setTimeout(() => {
            notification.style.transition = 'transform 0.3s ease-out';
            notification.style.transform = 'translateX(0)';
        }, 100);

        setTimeout(() => {
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 4000);
    }

    document.getElementById('feedback-modal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });
</script>

@endsection
