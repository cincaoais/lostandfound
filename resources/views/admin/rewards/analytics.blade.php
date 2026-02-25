@php
use Illuminate\Support\Str;
@endphp

@extends('layouts.app1')

@section('title', 'Reward Analytics - Admin Panel')

@section('content')
<div class="min-h-screen py-8" style="background-color: var(--bg-primary);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold" style="color: var(--text-primary);">Reward System Analytics</h1>
                    <p class="mt-2" style="color: var(--text-secondary);">Monitor reward system performance and user engagement</p>
                </div>
                
                <!-- Quick Navigation -->
                <div class="flex space-x-3">
                    <a href="{{ route('admin.rewards.index') }}" 
                       class="inline-flex items-center px-4 py-2 rounded-lg transition-colors text-white hover:opacity-90"
                       style="background-color: var(--admin-primary);">
                        <i class="fas fa-gift mr-2"></i>
                        Manage Items
                    </a>
                    <a href="{{ route('admin.rewards.claims') }}" 
                       class="inline-flex items-center px-4 py-2 rounded-lg transition-colors text-white hover:opacity-90"
                       style="background-color: #f59e0b;">
                        <i class="fas fa-clipboard-check mr-2"></i>
                        Process Claims
                        @php
                            $pendingCount = \App\Models\RewardClaims::where('status', 'pending')->count();
                        @endphp
                        @if($pendingCount > 0)
                            <span class="ml-2 bg-red-500 text-white text-xs rounded-full px-2 py-1">{{ $pendingCount }}</span>
                        @endif
                    </a>
                </div>
            </div>
        </div>

        <!-- Overview Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="rounded-lg shadow-sm p-6" style="background-color: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium" style="color: var(--text-secondary);">Total Points Awarded</p>
                        <p class="text-3xl font-bold" style="color: var(--admin-primary);">{{ number_format($analytics['total_points_awarded']) }}</p>
                        <p class="text-xs mt-1" style="color: var(--text-secondary);">Across all users</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: rgba(37, 99, 235, 0.1);">
                        <i class="fas fa-coins text-xl" style="color: var(--admin-primary);"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-lg shadow-sm p-6" style="background-color: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium" style="color: var(--text-secondary);">Points Redeemed</p>
                        <p class="text-3xl font-bold" style="color: #10b981;">{{ number_format($analytics['total_points_spent']) }}</p>
                        <p class="text-xs mt-1" style="color: var(--text-secondary);">Successfully claimed</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: rgba(16, 185, 129, 0.1);">
                        <i class="fas fa-hand-holding text-xl" style="color: #10b981;"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-lg shadow-sm p-6" style="background-color: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium" style="color: var(--text-secondary);">Total Claims</p>
                        <p class="text-3xl font-bold" style="color: #8b5cf6;">{{ number_format($analytics['total_claims']) }}</p>
                        <p class="text-xs mt-1" style="color: var(--text-secondary);">All time</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: rgba(139, 92, 246, 0.1);">
                        <i class="fas fa-clipboard-list text-xl" style="color: #8b5cf6;"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-lg shadow-sm p-6" style="background-color: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium" style="color: var(--text-secondary);">Pending Claims</p>
                        <p class="text-3xl font-bold" style="color: #f59e0b;">{{ number_format($analytics['pending_claims']) }}</p>
                        <p class="text-xs mt-1" style="color: var(--text-secondary);">Awaiting review</p>
                    </div>
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: rgba(245, 158, 11, 0.1);">
                        <i class="fas fa-clock text-xl" style="color: #f59e0b;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Claims Status Distribution and Popular Rewards -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <div class="rounded-lg shadow-sm" style="background-color: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="px-6 py-4" style="border-bottom: 1px solid var(--border-color);">
                    <h2 class="text-xl font-semibold flex items-center" style="color: var(--text-primary);">
                        <i class="fas fa-chart-pie mr-2" style="color: #8b5cf6;"></i>
                        Claims Status Distribution
                    </h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-3 rounded-lg" style="background-color: rgba(16, 185, 129, 0.1);">
                            <div class="flex items-center">
                                <div class="w-4 h-4 rounded mr-3" style="background-color: #10b981;"></div>
                                <span class="font-medium" style="color: var(--text-primary);">Approved</span>
                            </div>
                            <div class="text-right">
                                <span class="font-bold" style="color: #10b981;">{{ $analytics['approved_claims'] }}</span>
                                <span class="text-sm ml-2" style="color: var(--text-secondary);">
                                    ({{ $analytics['total_claims'] > 0 ? number_format(($analytics['approved_claims'] / $analytics['total_claims']) * 100, 1) : 0 }}%)
                                </span>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between p-3 rounded-lg" style="background-color: rgba(245, 158, 11, 0.1);">
                            <div class="flex items-center">
                                <div class="w-4 h-4 rounded mr-3" style="background-color: #f59e0b;"></div>
                                <span class="font-medium" style="color: var(--text-primary);">Pending</span>
                            </div>
                            <div class="text-right">
                                <span class="font-bold" style="color: #f59e0b;">{{ $analytics['pending_claims'] }}</span>
                                <span class="text-sm ml-2" style="color: var(--text-secondary);">
                                    ({{ $analytics['total_claims'] > 0 ? number_format(($analytics['pending_claims'] / $analytics['total_claims']) * 100, 1) : 0 }}%)
                                </span>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between p-3 rounded-lg" style="background-color: rgba(239, 68, 68, 0.1);">
                            <div class="flex items-center">
                                <div class="w-4 h-4 rounded mr-3" style="background-color: #ef4444;"></div>
                                <span class="font-medium" style="color: var(--text-primary);">Rejected</span>
                            </div>
                            <div class="text-right">
                                <span class="font-bold" style="color: #ef4444;">{{ $analytics['rejected_claims'] }}</span>
                                <span class="text-sm ml-2" style="color: var(--text-secondary);">
                                    ({{ $analytics['total_claims'] > 0 ? number_format(($analytics['rejected_claims'] / $analytics['total_claims']) * 100, 1) : 0 }}%)
                                </span>
                            </div>
                        </div>

                        <!-- Approval Rate -->
                        <div class="mt-6 p-4 rounded-lg" style="background-color: var(--bg-primary);">
                            <div class="flex items-center justify-between">
                                <span class="font-medium" style="color: var(--text-primary);">Approval Rate</span>
                                <span class="text-2xl font-bold" style="color: #10b981;">
                                    {{ ($analytics['approved_claims'] + $analytics['rejected_claims']) > 0 ? number_format(($analytics['approved_claims'] / ($analytics['approved_claims'] + $analytics['rejected_claims'])) * 100, 1) : 0 }}%
                                </span>
                            </div>
                            <div class="mt-2 w-full rounded-full h-2" style="background-color: var(--border-color);">
                                @php
                                    $processedClaims = $analytics['approved_claims'] + $analytics['rejected_claims'];
                                    $approvalRate = $processedClaims > 0 ? ($analytics['approved_claims'] / $processedClaims) * 100 : 0;
                                @endphp
                                <div class="h-2 rounded-full" style="width: {{ $approvalRate }}%; background-color: #10b981;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Most Popular Rewards -->
            <div class="rounded-lg shadow-sm" style="background-color: var(--bg-secondary); border: 1px solid var(--border-color);">
                <div class="px-6 py-4" style="border-bottom: 1px solid var(--border-color);">
                    <h2 class="text-xl font-semibold flex items-center" style="color: var(--text-primary);">
                        <i class="fas fa-trophy mr-2" style="color: #f59e0b;"></i>
                        Most Popular Rewards
                    </h2>
                </div>
                <div class="p-6">
                    @if($analytics['most_popular_rewards']->count() > 0)
                        <div class="space-y-4">
                            @foreach($analytics['most_popular_rewards'] as $index => $reward)
                            <div class="flex items-center justify-between p-3 rounded-lg {{ $index === 0 ? '' : '' }}" 
                                 style="background-color: {{ $index === 0 ? 'rgba(245, 158, 11, 0.1)' : 'var(--bg-primary)' }}; {{ $index === 0 ? 'border: 1px solid rgba(245, 158, 11, 0.3);' : '' }}">
                                <div class="flex items-center">
                                    @if($index === 0)
                                        <div class="w-8 h-8 rounded-full flex items-center justify-center mr-3" style="background-color: #f59e0b;">
                                            <i class="fas fa-crown text-white text-sm"></i>
                                        </div>
                                    @else
                                        <div class="w-8 h-8 rounded-full flex items-center justify-center mr-3" style="background-color: var(--border-color);">
                                            <span class="font-bold" style="color: var(--text-secondary);">{{ $index + 1 }}</span>
                                        </div>
                                    @endif
                                    <div class="flex-1">
                                        <h4 class="font-medium" style="color: var(--text-primary);">{{ $reward->name }}</h4>
                                        <p class="text-sm" style="color: var(--text-secondary);">
                                            <i class="fas fa-coins mr-1" style="color: #f59e0b;"></i>
                                            {{ number_format($reward->pointcost) }} points
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="font-bold text-lg" style="color: {{ $index === 0 ? '#f59e0b' : 'var(--text-secondary)' }};">
                                        {{ $reward->reward_claims_count }}
                                    </span>
                                    <p class="text-xs" style="color: var(--text-secondary);">claims</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-trophy text-4xl mb-3" style="color: var(--border-color);"></i>
                            <p style="color: var(--text-secondary);">No claims data available yet.</p>
                            <p class="text-sm mt-1" style="color: var(--text-secondary);">Popular rewards will appear here once users start claiming.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Point Economy Overview -->
        <div class="rounded-lg shadow-sm mb-8" style="background-color: var(--bg-secondary); border: 1px solid var(--border-color);">
            <div class="px-6 py-4" style="border-bottom: 1px solid var(--border-color);">
                <h2 class="text-xl font-semibold flex items-center" style="color: var(--text-primary);">
                    <i class="fas fa-chart-line mr-2" style="color: var(--admin-primary);"></i>
                    Point Economy Overview
                </h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center p-4 rounded-lg" style="background-color: rgba(37, 99, 235, 0.1);">
                        <div class="text-3xl font-bold mb-2" style="color: var(--admin-primary);">
                            {{ number_format($analytics['total_points_awarded'] - $analytics['total_points_spent']) }}
                        </div>
                        <div class="text-sm" style="color: var(--text-secondary);">Points in Circulation</div>
                        <div class="text-xs mt-1" style="color: var(--text-secondary);">Available for redemption</div>
                    </div>
                    
                    <div class="text-center p-4 rounded-lg" style="background-color: rgba(16, 185, 129, 0.1);">
                        <div class="text-3xl font-bold mb-2" style="color: #10b981;">
                            {{ $analytics['total_points_awarded'] > 0 ? number_format(($analytics['total_points_spent'] / $analytics['total_points_awarded']) * 100, 1) : 0 }}%
                        </div>
                        <div class="text-sm" style="color: var(--text-secondary);">Redemption Rate</div>
                        <div class="text-xs mt-1" style="color: var(--text-secondary);">Points spent vs awarded</div>
                    </div>
                    
                    <div class="text-center p-4 rounded-lg" style="background-color: rgba(139, 92, 246, 0.1);">
                        <div class="text-3xl font-bold mb-2" style="color: #8b5cf6;">
                            {{ $analytics['approved_claims'] > 0 ? number_format($analytics['total_points_spent'] / $analytics['approved_claims'], 0) : 0 }}
                        </div>
                        <div class="text-sm" style="color: var(--text-secondary);">Avg Points per Claim</div>
                        <div class="text-xs mt-1" style="color: var(--text-secondary);">Average redemption value</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="rounded-lg shadow-sm mb-8" style="background-color: var(--bg-secondary); border: 1px solid var(--border-color);">
            <div class="px-6 py-4" style="border-bottom: 1px solid var(--border-color);">
                <h2 class="text-xl font-semibold flex items-center" style="color: var(--text-primary);">
                    <i class="fas fa-history mr-2" style="color: var(--text-secondary);"></i>
                    Recent Activity
                </h2>
            </div>
            <div class="overflow-x-auto">
                @if($analytics['recent_activity']->count() > 0)
                    <table class="min-w-full">
                        <thead style="background-color: var(--bg-primary);">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">User</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Reward</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Points</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Actions</th>
                            </tr>
                        </thead>
                        <tbody style="background-color: var(--bg-secondary);">
                            @foreach($analytics['recent_activity'] as $activity)
                            <tr class="hover:opacity-80 transition-colors" style="border-bottom: 1px solid var(--border-color);">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 rounded-full flex items-center justify-center mr-3" style="background-color: rgba(37, 99, 235, 0.1);">
                                            <i class="fas fa-user text-sm" style="color: var(--admin-primary);"></i>
                                        </div>
                                        <span style="color: var(--text-primary);">{{ $activity->user->username }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="font-medium" style="color: var(--text-primary);">{{ $activity->rewardItem->name }}</div>
                                    <div class="text-xs" style="color: var(--text-secondary);">{{ Str::limit($activity->rewardItem->description, 40) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" style="background-color: rgba(245, 158, 11, 0.1); color: #d97706;">
                                        <i class="fas fa-coins mr-1"></i>
                                        {{ number_format($activity->rewardItem->pointcost) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {!! $activity->statusBadge !!}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: var(--text-secondary);">
                                    <div>{{ $activity->created_at->format('M d, Y') }}</div>
                                    <div class="text-xs" style="color: var(--text-secondary);">{{ $activity->created_at->format('H:i') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    @if($activity->status === 'pending')
                                        <a href="{{ route('admin.rewards.claims', ['status' => 'pending']) }}" 
                                           class="hover:opacity-80" style="color: #f59e0b;">Review</a>
                                    @else
                                        <a href="{{ route('admin.rewards.claims') }}" 
                                           class="hover:opacity-80" style="color: var(--admin-primary);">View</a>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="text-center py-12">
                        <i class="fas fa-chart-line text-6xl mb-4" style="color: var(--border-color);"></i>
                        <h3 class="text-lg font-medium mb-2" style="color: var(--text-primary);">No Activity Yet</h3>
                        <p style="color: var(--text-secondary);">Reward activity will appear here as users make claims.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="{{ route('admin.rewards.claims', ['status' => 'pending']) }}" 
               class="rounded-lg p-6 transition-colors group hover:opacity-90" 
               style="background-color: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.3);">
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center mr-4 group-hover:scale-105 transition-transform" 
                         style="background-color: rgba(245, 158, 11, 0.2);">
                        <i class="fas fa-clock text-xl" style="color: #f59e0b;"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold" style="color: #d97706;">Process Pending Claims</h3>
                        <p class="text-sm" style="color: #d97706;">{{ $analytics['pending_claims'] }} claims waiting for review</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('admin.rewards.index') }}" 
               class="rounded-lg p-6 transition-colors group hover:opacity-90" 
               style="background-color: rgba(37, 99, 235, 0.1); border: 1px solid rgba(37, 99, 235, 0.3);">
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center mr-4 group-hover:scale-105 transition-transform" 
                         style="background-color: rgba(37, 99, 235, 0.2);">
                        <i class="fas fa-gift text-xl" style="color: var(--admin-primary);"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold" style="color: var(--admin-primary);">Manage Rewards</h3>
                        <p class="text-sm" style="color: var(--admin-primary);">Add, edit, or remove reward items</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('admin.rewards.claims') }}" 
               class="rounded-lg p-6 transition-colors group hover:opacity-90" 
               style="background-color: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3);">
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center mr-4 group-hover:scale-105 transition-transform" 
                         style="background-color: rgba(16, 185, 129, 0.2);">
                        <i class="fas fa-clipboard-list text-xl" style="color: #10b981;"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold" style="color: #059669;">View All Claims</h3>
                        <p class="text-sm" style="color: #059669;">Complete claims history and details</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection