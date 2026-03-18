<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>@yield('title', 'Secure Lost & Found System')</title>
        <!-- Tailwind CSS -->
        <script src="https://cdn.tailwindcss.com"></script>
        <!-- Font Awesome -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
        <!-- Chart.js for admin dashboard analytics -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <!-- CRITICAL: Load settings BEFORE any rendering -->
        <script>
            // Load settings immediately to prevent flash of unstyled content
            (function() {
                const savedSettings = localStorage.getItem('adminSettings');
                const savedTheme = localStorage.getItem('adminTheme') || 'light';
                const savedAccentColor = localStorage.getItem('adminAccentColor') || 'blue';
                
                // Apply theme immediately to html element
                if (savedTheme === 'dark') {
                    document.documentElement.setAttribute('data-theme', 'dark');
                } else if (savedTheme === 'auto') {
                    if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                        document.documentElement.setAttribute('data-theme', 'dark');
                    }
                }
                
                // Apply accent color immediately
                const colors = {
                    'blue': '#2563eb',
                    'purple': '#7c3aed', 
                    'green': '#059669',
                    'red': '#dc2626',
                    'indigo': '#4f46e5',
                    'teal': '#0891b2',
                    'orange': '#ea580c',
                    'pink': '#db2777'
                };
                
                if (colors[savedAccentColor]) {
                    document.documentElement.style.setProperty('--admin-accent', colors[savedAccentColor]);
                    document.documentElement.style.setProperty('--admin-primary', colors[savedAccentColor]);
                }

                // Apply other settings if they exist
                if (savedSettings) {
                    try {
                        const settings = JSON.parse(savedSettings);
                        
                        // Apply navigation style
                        if (settings.navStyle) {
                            document.documentElement.setAttribute('data-nav-style', settings.navStyle);
                        }
                        
                        // Apply layout settings
                        if (settings.dashboardLayout) {
                            document.documentElement.setAttribute('data-layout', settings.dashboardLayout);
                        }
                        
                        // Apply custom CSS if exists
                        const customCSS = localStorage.getItem('adminCustomCSS');
                        if (customCSS) {
                            const style = document.createElement('style');
                            style.id = 'customAdminStyles';
                            style.textContent = `:root { ${customCSS} }`;
                            document.head.appendChild(style);
                        }
                    } catch (e) {
                        console.warn('Failed to parse admin settings:', e);
                    }
                }
            })();
        </script>

        <!-- Theme CSS Variables -->
        <style>
            :root {
                --admin-accent: #3b82f6;
                --admin-primary: #3b82f6;
                --admin-secondary: #1e40af;
                --bg-primary: #f8fafc;
                --bg-secondary: #ffffff;
                --text-primary: #1f2937;
                --text-secondary: #6b7280;
                --border-color: #e5e7eb;
                --nav-bg: linear-gradient(to right, #2563eb, #7c3aed);
                --admin-gradient: linear-gradient(to right, var(--admin-primary), var(--admin-accent));
            }

            [data-theme="dark"] {
                --bg-primary: #111827;
                --bg-secondary: #1f2937;
                --text-primary: #f9fafb;
                --text-secondary: #d1d5db;
                --border-color: #374151;
                --nav-bg: linear-gradient(to right, #1e293b, #374151);
                --admin-gradient: linear-gradient(to right, var(--admin-primary), var(--admin-accent));
            }

            /* Navigation styles based on data-nav-style */
            [data-nav-style="solid"] .admin-nav {
                background: var(--admin-primary) !important;
            }
            
            [data-nav-style="minimal"] .admin-nav {
                background: transparent !important;
                backdrop-filter: blur(10px);
                border-bottom: 1px solid var(--border-color);
            }
            
            [data-nav-style="gradient"] .admin-nav,
            .admin-nav {
                background: var(--nav-bg) !important;
            }

            /* ========== Layout Modes ========== */

            /* LIST layout: full-width stacked rows */
            [data-layout="list"] .dashboard-grid {
                display: flex !important;
                flex-direction: column !important;
                gap: 0.5rem !important;
            }
            [data-layout="list"] .dashboard-grid .stat-card {
                display: flex !important;
                flex-direction: row !important;
                align-items: center !important;
                padding: 0.75rem 1.25rem !important;
                border-radius: 0.5rem !important;
            }
            [data-layout="list"] .dashboard-grid .stat-card .flex.items-center {
                flex-direction: row !important;
                gap: 1rem !important;
            }
            [data-layout="list"] .stat-card .text-2xl,
            [data-layout="list"] .stat-card .text-3xl {
                font-size: 1.25rem !important;
            }
            [data-layout="list"] .chart-container {
                max-height: 280px !important;
            }

            /* COMPACT layout: tighter spacing, smaller elements */
            [data-layout="compact"] .dashboard-grid {
                gap: 0.5rem !important;
            }
            [data-layout="compact"] .stat-card {
                padding: 0.75rem !important;
                border-radius: 0.5rem !important;
            }
            [data-layout="compact"] .stat-card .text-2xl,
            [data-layout="compact"] .stat-card .text-3xl {
                font-size: 1.25rem !important;
            }
            [data-layout="compact"] .stat-card .text-sm {
                font-size: 0.75rem !important;
            }
            [data-layout="compact"] .stat-card .p-3 {
                padding: 0.5rem !important;
            }
            [data-layout="compact"] .chart-container {
                max-height: 250px !important;
            }
            [data-layout="compact"] h1 {
                font-size: 1.25rem !important;
            }

            /* CARD (default) layout: spacious with shadows */
            [data-layout="card"] .dashboard-grid .stat-card,
            [data-layout="grid"] .dashboard-grid .stat-card {
                border-radius: 1rem !important;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important;
            }

            /* Dark mode styles */
            [data-theme="dark"] body {
                background-color: var(--bg-primary);
                color: var(--text-primary);
            }

            [data-theme="dark"] .bg-white {
                background-color: var(--bg-secondary) !important;
                color: var(--text-primary) !important;
            }

            [data-theme="dark"] .bg-gray-100 {
                background-color: var(--bg-primary) !important;
            }

            [data-theme="dark"] .text-gray-800,
            [data-theme="dark"] .text-gray-700 {
                color: var(--text-primary) !important;
            }

            [data-theme="dark"] .text-gray-500,
            [data-theme="dark"] .text-gray-600 {
                color: var(--text-secondary) !important;
            }

            [data-theme="dark"] .border-gray-200,
            [data-theme="dark"] .border-gray-300 {
                border-color: var(--border-color) !important;
            }

            /* Admin Dashboard specific dark mode styles */
            [data-theme="dark"] .admin-dashboard {
                background: var(--bg-primary) !important;
            }

            [data-theme="dark"] .page-header {
                background: linear-gradient(135deg, #1e293b 0%, #374151 100%) !important;
            }

            [data-theme="dark"] .stat-card {
                background: var(--bg-secondary) !important;
                color: var(--text-primary) !important;
                border: 1px solid var(--border-color) !important;
            }

            [data-theme="dark"] .nav-card {
                background: var(--bg-secondary) !important;
                color: var(--text-primary) !important;
                border: 1px solid var(--border-color) !important;
            }

            [data-theme="dark"] .nav-card-header {
                background: linear-gradient(135deg, var(--bg-primary), #374151) !important;
                border-bottom: 1px solid var(--border-color) !important;
            }

            [data-theme="dark"] .nav-card-footer {
                background: var(--bg-primary) !important;
                border-top: 1px solid var(--border-color) !important;
            }

            [data-theme="dark"] .activity-section,
            [data-theme="dark"] .quick-stats {
                background: var(--bg-secondary) !important;
                color: var(--text-primary) !important;
                border: 1px solid var(--border-color) !important;
            }

            [data-theme="dark"] .activity-item:hover {
                background: var(--bg-primary) !important;
            }

            [data-theme="dark"] .status-item {
                background: var(--bg-primary) !important;
            }

            [data-theme="dark"] .section-header {
                border-bottom: 1px solid var(--border-color) !important;
            }

            /* Modal dark mode */
            [data-theme="dark"] #activityDetailsModal .bg-white {
                background: var(--bg-secondary) !important;
            }

            [data-theme="dark"] #activityDetailsModal .border-gray-200 {
                border-color: var(--border-color) !important;
            }

            /* Settings modal dark mode */
            [data-theme="dark"] #settingsModal .bg-white {
                background: var(--bg-secondary) !important;
            }

            [data-theme="dark"] #settingsModal .bg-gray-50 {
                background: var(--bg-primary) !important;
            }

            /* Drawer dark mode */
            [data-theme="dark"] #adminDrawer,
            [data-theme="dark"] #userDrawer {
                background: var(--bg-secondary) !important;
                color: var(--text-primary) !important;
            }

            [data-theme="dark"] #adminDrawer .border-gray-200,
            [data-theme="dark"] #userDrawer .border-gray-200 {
                border-color: var(--border-color) !important;
            }

            /* Enhanced transition for theme switching */
            body, .admin-dashboard, .stat-card, .nav-card, .activity-section, .quick-stats {
                transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
            }

            /* Prevent flash of unstyled content */
            .settings-applied {
                opacity: 1;
                transition: opacity 0.3s ease;
            }

            .settings-loading {
                opacity: 0;
            }

            /* Enhanced styles for better user experience */
            .toggle-switch {
                appearance: none;
                width: 44px;
                height: 24px;
                background-color: #ddd;
                border-radius: 24px;
                position: relative;
                cursor: pointer;
                transition: background-color 0.3s;
            }

            .toggle-switch:checked {
                background-color: var(--admin-primary);
            }

            .toggle-switch::before {
                content: '';
                position: absolute;
                width: 20px;
                height: 20px;
                border-radius: 50%;
                background-color: white;
                top: 2px;
                left: 2px;
                transition: transform 0.3s;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            }

            .toggle-switch:checked::before {
                transform: translateX(20px);
            }

            [data-theme="dark"] .toggle-switch {
                background-color: #4b5563;
            }

            [data-theme="dark"] .toggle-switch:checked {
                background-color: var(--admin-primary);
            }

            /* Theme option active state */
            .theme-option.border-blue-500 {
                border-color: var(--admin-primary) !important;
                box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            }

            .color-option.active {
                border-color: var(--admin-primary) !important;
                border-width: 3px !important;
                box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
            }

            /* Responsive adjustments */
            @media (max-width: 768px) {
                #adminDrawer, #userDrawer {
                    width: 320px;
                }

                #settingsModal .max-w-6xl {
                    max-width: 95vw;
                }
            }
        </style>
    </head>
    <body class="text-gray-800 settings-loading" style="background-color: var(--bg-primary);">
        @php
        use Illuminate\Support\Facades\Auth;
        use Illuminate\Support\Facades\Log;
        use App\Models\Notification;
        use App\Models\Item;
        use Carbon\Carbon;

        // Initialize notification variables for admin
        $adminNotificationCount = 0;
        $adminRecentNotifications = collect();

        // Only load notifications for admins
        if (Auth::guard('admin')->check()) {
        try {
        // For admin notifications, we'll create a different approach
        // You might want to create a separate admin_notifications table
        // For now, let's use general system notifications or item-related notifications

        // Count urgent items that need admin attention (claims, reports, etc.)
        $urgentItems = Item::where('created_at', '>=', Carbon::now()->subHours(24))
        ->where(function($query) {
        $query->whereNotNull('claimed_by')
        ->orWhere('itemType', 'found'); // New found items
        })
        ->count();

        // Count recent user notifications as a proxy for admin notifications
        $adminNotificationCount = Notification::where('timestamp', '>=', Carbon::now()->subDays(1))
        ->whereIn('message', function($query) {
        // Get notifications related to items that might need admin attention
        $query->select('message')
        ->from('notifications')
        ->where('message', 'like', '%claimed%')
        ->orWhere('message', 'like', '%found%')
        ->orWhere('message', 'like', '%EMERGENCY%');
        })
        ->count();

        // Get recent notifications for admin review
        $adminRecentNotifications = Notification::with('user')
        ->where('timestamp', '>=', Carbon::now()->subDays(7))
        ->where(function($query) {
        $query->where('message', 'like', '%claimed%')
        ->orWhere('message', 'like', '%EMERGENCY%')
        ->orWhere('message', 'like', '%found%');
        })
        ->orderBy('timestamp', 'desc')
        ->limit(10)
        ->get();

        } catch (\Exception $e) {
        Log::error('Failed to get admin notifications: ' . $e->getMessage());
        }
        }
        @endphp

        <!-- Admin Control Center Navigation Bar -->
        @if(Auth::guard('admin')->check())
        <nav class="admin-nav text-white shadow-lg" style="background: var(--nav-bg);">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex items-center justify-between py-4">
                    <!-- Left Side - Brand/Title -->
                    <div class="flex items-center space-x-3">
                        <div class="flex items-center space-x-2">
                            <a href="{{route('admin.homepage')}}" >
                                <i class="fas fa-shield-alt text-xl"></i>
                                <span class="text-lg font-semibold">Admin Control Center</span>
                            </a>
                        </div>
                    </div>

                    <!-- Center - Main Navigation -->
                    <div class="hidden md:flex items-center space-x-1">
                        <a href="{{ route('admin.verification') }}" class="flex items-center space-x-2 px-4 py-2 rounded-md text-white/80 hover:bg-white/20 hover:text-white transition-colors">
                            <i class="fas fa-check-circle w-5"></i>
                            <span>Claim Verification</span>
                        </a>
                        <a href="{{ route('admin.management.index') }}" class="flex items-center space-x-2 px-4 py-2 rounded-md text-white/80 hover:bg-white/20 hover:text-white transition-colors">
                            <i class="fas fa-users-cog"></i>
                            <span>Admin Management</span>
                        </a>

                        <a href="{{ route('admin.notifications.index') }}" class="flex items-center space-x-2 px-4 py-2 rounded-md text-white/80 hover:bg-white/20 hover:text-white transition-colors">
                            <i class="fas fa-bell"></i>
                            <span>Notifications</span>
                        </a>
                        <a href="{{ route('admin.auditlogs') }}" class="flex items-center space-x-2 px-4 py-2 rounded-md text-white/80 hover:bg-white/20 hover:text-white transition-colors">
                            <i class="fas fa-history"></i>
                            <span>Audit Logs</span>
                        </a>

                        <!-- Reward Management Dropdown -->
                        <div class="relative group">
                            <button class="flex items-center space-x-2 px-4 py-2 rounded-md text-white/80 hover:bg-white/20 hover:text-white transition-colors">
                                <i class="fas fa-gift"></i>
                                <span>Reward Management</span>
                                <i class="fas fa-chevron-down text-xs ml-1"></i>
                            </button>
                            <!-- Dropdown Menu -->
                            <div class="absolute left-0 mt-2 w-56 rounded-md shadow-lg border opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50" style="background: var(--bg-secondary); border-color: var(--border-color);">
                                <div class="py-2">
                                    <a href="{{ route('admin.rewards.index') }}" class="flex items-center space-x-3 px-4 py-3 hover:bg-gray-100 transition-colors" style="color: var(--text-primary);">
                                        <i class="fas fa-gift text-blue-600 w-5"></i>
                                        <div>
                                            <div class="font-medium">Manage Items</div>
                                            <div class="text-xs" style="color: var(--text-secondary);">Add, edit, delete rewards</div>
                                        </div>
                                    </a>
                                    <a href="{{ route('admin.rewards.claims') }}" class="flex items-center space-x-3 px-4 py-3 hover:bg-gray-100 transition-colors" style="color: var(--text-primary);">
                                        <i class="fas fa-clipboard-check text-green-600 w-5"></i>
                                        <div>
                                            <div class="font-medium">Process Claims</div>
                                            <div class="text-xs" style="color: var(--text-secondary);">Approve/reject user claims</div>
                                        </div>
                                    </a>
                                    <a href="{{ route('admin.rewards.analytics') }}" class="flex items-center space-x-3 px-4 py-3 hover:bg-gray-100 transition-colors" style="color: var(--text-primary);">
                                        <i class="fas fa-chart-bar text-purple-600 w-5"></i>
                                        <div>
                                            <div class="font-medium">Analytics</div>
                                            <div class="text-xs" style="color: var(--text-secondary);">View reward statistics</div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Complaints with Blacklist Management Dropdown -->
                        <div class="relative group">
                            <button class="flex items-center space-x-2 px-4 py-2 rounded-md text-white/80 hover:bg-white/20 hover:text-white transition-colors">
                                <i class="fas fa-exclamation-triangle"></i>
                                <span>Complaints</span>
                                @php
                                $pendingComplaints = \App\Models\Complaint::where('status', 'pending')->count();
                                $flaggedComplaints = \App\Models\Complaint::where('blacklist_status', 'flagged')->count();
                                $activeBlacklist = \App\Models\Blacklist::where('status', 'active')->count();
                                $pendingAppeals = \App\Models\Blacklist::where('status', 'appealed')->count();
                                @endphp
                                @if($pendingComplaints > 0 || $flaggedComplaints > 0)
                                <span class="bg-red-500 text-white text-xs rounded-full px-2 py-1 min-w-[20px] text-center">
                                    {{ ($pendingComplaints + $flaggedComplaints) > 99 ? '99+' : ($pendingComplaints + $flaggedComplaints) }}
                                </span>
                                @endif
                                <i class="fas fa-chevron-down text-xs ml-1"></i>
                            </button>

                            <!-- Complaints & Blacklist Dropdown Menu -->
                            <div class="absolute left-0 mt-2 w-72 rounded-md shadow-lg border opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50" style="background: var(--bg-secondary); border-color: var(--border-color);">
                                <div class="py-2">
                                    <!-- Complaints Section -->
                                    <div class="px-4 py-2 border-b" style="border-color: var(--border-color);">
                                        <h4 class="text-xs font-semibold uppercase tracking-wide" style="color: var(--text-secondary);">Complaints Management</h4>
                                    </div>

                                    <a href="{{ route('admin.complaints.index') }}" class="flex items-center space-x-3 px-4 py-3 hover:bg-gray-100 transition-colors" style="color: var(--text-primary);">
                                        <i class="fas fa-list text-blue-600 w-5"></i>
                                        <div class="flex-1">
                                            <div class="font-medium">All Complaints</div>
                                            <div class="text-xs" style="color: var(--text-secondary);">View and manage all complaints</div>
                                        </div>
                                        @if($pendingComplaints > 0)
                                        <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full">
                                            {{ $pendingComplaints }}
                                        </span>
                                        @endif
                                    </a>

                                    <a href="{{ route('admin.complaints.index', ['status' => 'pending']) }}" class="flex items-center space-x-3 px-4 py-3 hover:bg-gray-100 transition-colors" style="color: var(--text-primary);">
                                        <i class="fas fa-clock text-yellow-600 w-5"></i>
                                        <div class="flex-1">
                                            <div class="font-medium">Pending Complaints</div>
                                            <div class="text-xs" style="color: var(--text-secondary);">Requires immediate attention</div>
                                        </div>
                                        @if($pendingComplaints > 0)
                                        <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full">
                                            {{ $pendingComplaints }}
                                        </span>
                                        @endif
                                    </a>

                                    <!-- Blacklist Section -->
                                    <div class="px-4 py-2 border-b border-t mt-2" style="border-color: var(--border-color);">
                                        <h4 class="text-xs font-semibold uppercase tracking-wide" style="color: var(--text-secondary);">Blacklist Management</h4>
                                    </div>

                                    <a href="{{ route('admin.blacklist.index') }}" class="flex items-center space-x-3 px-4 py-3 hover:bg-gray-100 transition-colors" style="color: var(--text-primary);">
                                        <i class="fas fa-shield-alt text-red-600 w-5"></i>
                                        <div class="flex-1">
                                            <div class="font-medium">Blacklist Dashboard</div>
                                            <div class="text-xs" style="color: var(--text-secondary);">Manage blacklisted users</div>
                                        </div>
                                        @if($activeBlacklist > 0)
                                        <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full">
                                            {{ $activeBlacklist }}
                                        </span>
                                        @endif
                                    </a>

                                    <a href="{{ route('admin.blacklist.create') }}" class="flex items-center space-x-3 px-4 py-3 hover:bg-gray-100 transition-colors" style="color: var(--text-primary);">
                                        <i class="fas fa-ban text-orange-600 w-5"></i>
                                        <div>
                                            <div class="font-medium">Add to Blacklist</div>
                                            <div class="text-xs" style="color: var(--text-secondary);">Block problematic users</div>
                                        </div>
                                    </a>

                                    @if($flaggedComplaints > 0)
                                    <a href="{{ route('admin.complaints.index', ['blacklist_status' => 'flagged']) }}" 
                                       class="flex items-center space-x-3 px-4 py-3 hover:bg-yellow-50 transition-colors border-l-2 border-yellow-400" style="color: var(--text-primary);">
                                        <i class="fas fa-flag text-yellow-600 w-5"></i>
                                        <div class="flex-1">
                                            <div class="font-medium text-yellow-800">Flagged Complaints</div>
                                            <div class="text-xs text-yellow-600">Suspicious activity detected</div>
                                        </div>
                                        <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full animate-pulse">
                                            {{ $flaggedComplaints }}
                                        </span>
                                    </a>
                                    @endif

                                    @if($pendingAppeals > 0)
                                    <a href="{{ route('admin.blacklist.index', ['status' => 'appealed']) }}" class="flex items-center space-x-3 px-4 py-3 hover:bg-purple-50 transition-colors border-l-2 border-purple-400" style="color: var(--text-primary);">
                                        <i class="fas fa-gavel text-purple-600 w-5"></i>
                                        <div class="flex-1">
                                            <div class="font-medium text-purple-800">Pending Appeals</div>
                                            <div class="text-xs text-purple-600">User appeals to review</div>
                                        </div>
                                        <span class="bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded-full">
                                            {{ $pendingAppeals }}
                                        </span>
                                    </a>
                                    @endif

                                    <!-- Quick Actions -->
                                    <div class="px-4 py-2 border-t mt-2" style="border-color: var(--border-color);">
                                        <h4 class="text-xs font-semibold uppercase tracking-wide mb-2" style="color: var(--text-secondary);">Quick Actions</h4>
                                        <div class="flex space-x-2">
                                            <button onclick="runBlacklistDetection()" 
                                                    class="flex-1 bg-blue-600 text-white text-xs px-3 py-2 rounded hover:bg-blue-700 transition-colors">
                                                <i class="fas fa-search mr-1"></i>
                                                Run Detection
                                            </button>
                                            <a href="{{ route('admin.blacklist.export') }}" 
                                               class="flex-1 bg-green-600 text-white text-xs px-3 py-2 rounded hover:bg-green-700 transition-colors text-center">
                                                <i class="fas fa-download mr-1"></i>
                                                Export
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                            
                            <!-- Live Chat Management Dropdown -->
                        {{-- <div class="relative group">
                            <button class="flex items-center space-x-2 px-4 py-2 rounded-md text-white/80 hover:bg-white/20 hover:text-white transition-colors">
                                <i class="fas fa-comments"></i>
                                <span>Live Chat</span>
                                @php
                                $waitingSessions = \App\Models\LiveChatSession::where('status', 'waiting')->count();
                                $activeSessions = \App\Models\LiveChatSession::where('status', 'active')->count();
                                $onlineAgents = \App\Models\AgentAvailability::where('status', 'online')->count();
                                $totalAgents = \App\Models\AgentAvailability::count();
                                @endphp
                                @if($waitingSessions > 0)
                                <span class="bg-orange-500 text-white text-xs rounded-full px-2 py-1 min-w-[20px] text-center animate-pulse">
                                    {{ $waitingSessions > 99 ? '99+' : $waitingSessions }}
                                </span>
                                @endif
                                <i class="fas fa-chevron-down text-xs ml-1"></i>
                            </button>

                            <!-- Live Chat Dropdown Menu -->
                            <div class="absolute left-0 mt-2 w-80 rounded-md shadow-lg border opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50" style="background: var(--bg-secondary); border-color: var(--border-color);">
                                <div class="py-2">
                                    <!-- Live Chat Status -->
                                    <div class="px-4 py-2 border-b" style="border-color: var(--border-color);">
                                        <div class="flex items-center justify-between">
                                            <h4 class="text-xs font-semibold uppercase tracking-wide" style="color: var(--text-secondary);">Live Chat Management</h4>
                                            <div class="flex items-center space-x-2">
                                                @if($onlineAgents > 0)
                                                <span class="flex items-center text-xs text-green-600">
                                                    <div class="w-2 h-2 bg-green-500 rounded-full mr-1 animate-pulse"></div>
                                                    {{ $onlineAgents }}/{{ $totalAgents }} Online
                                                </span>
                                                @else
                                                <span class="flex items-center text-xs text-red-600">
                                                    <div class="w-2 h-2 bg-red-500 rounded-full mr-1"></div>
                                                    All Offline
                                                </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Dashboard -->
                                    <a href="{{ route('admin.livechat.index') }}" class="flex items-center space-x-3 px-4 py-3 hover:bg-gray-100 transition-colors" style="color: var(--text-primary);">
                                        <i class="fas fa-tachometer-alt text-blue-600 w-5"></i>
                                        <div class="flex-1">
                                            <div class="font-medium">Live Chat Dashboard</div>
                                            <div class="text-xs" style="color: var(--text-secondary);">Manage active sessions & availability</div>
                                        </div>
                                        @if($activeSessions > 0)
                                        <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                                            {{ $activeSessions }} Active
                                        </span>
                                        @endif
                                    </a>

                                    <!-- Waiting Queue -->
                                    @if($waitingSessions > 0)
                                    <a href="{{ route('admin.livechat.index') }}?filter=waiting" class="flex items-center space-x-3 px-4 py-3 hover:bg-orange-50 transition-colors border-l-2 border-orange-400" style="color: var(--text-primary);">
                                        <i class="fas fa-clock text-orange-600 w-5"></i>
                                        <div class="flex-1">
                                            <div class="font-medium text-orange-800">Waiting Queue</div>
                                            <div class="text-xs text-orange-600">Users waiting for agents</div>
                                        </div>
                                        <span class="bg-orange-100 text-orange-800 text-xs px-2 py-1 rounded-full animate-pulse">
                                            {{ $waitingSessions }}
                                        </span>
                                    </a>
                                    @endif

                                    
                                    <!-- Quick Actions -->
                                    <div class="px-4 py-2 border-t mt-2" style="border-color: var(--border-color);">
                                        <div class="flex items-center justify-between">
                                            <h4 class="text-xs font-semibold uppercase tracking-wide" style="color: var(--text-secondary);">Quick Actions</h4>
                                            <div class="flex items-center space-x-1">
                                                <!-- Agent Status Toggle -->
                                                <button onclick="toggleAgentStatus()" class="text-xs px-2 py-1 rounded transition-colors" 
                                                        id="agent-status-btn"
                                                        style="background: var(--bg-primary); color: var(--text-primary);">
                                                    Go Online
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}

                        

                        <button onclick="toggleSettingsModal()" class="flex items-center space-x-2 px-4 py-2 rounded-md text-white/80 hover:bg-white/20 hover:text-white transition-colors">
                            <i class="fas fa-cog"></i>
                            <span>Settings</span>
                        </button>
                    </div>

                    <!-- Right Side - Notifications & Profile -->
                    <div class="flex items-center space-x-4">

                        <!-- Dark/Light Mode Toggle -->
                        <button onclick="toggleAdminDarkMode()" id="adminDarkModeToggle"
                                class="w-10 h-10 rounded-full flex items-center justify-center text-white/80 hover:bg-white/20 hover:text-white transition-colors"
                                title="Toggle dark/light mode">
                            <i class="fas fa-moon text-lg" id="adminDarkIcon"></i>
                            <i class="fas fa-sun text-lg hidden text-yellow-300" id="adminLightIcon"></i>
                        </button>

                        <!-- Mobile Menu Button -->
                        <button class="md:hidden p-2 rounded-md hover:bg-white/20">
                            <i class="fas fa-bars"></i>
                        </button>

                        <!-- Admin Login/Profile -->
                        <div class="relative">
                            @if(Auth::guard('admin')->check())
                            <!-- Admin Profile Button -->
                            <button onclick="toggleAdminDrawer()" 
                                    class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center text-white hover:bg-green-600 relative"
                                    title="Admin Profile">
                                <i class="fas fa-user-shield"></i>
                                <span class="absolute -top-1 -right-1 w-3 h-3 bg-green-400 rounded-full border-2 border-white"></span>
                            </button>
                            @else
                            <!-- Admin Login Button -->
                            <a href="{{ route('admin.login') }}"
                               class="w-10 h-10 bg-red-500 rounded-full flex items-center justify-center text-white hover:bg-red-600"
                               title="Admin Login">
                                <i class="fas fa-user-shield"></i>
                            </a>
                            @endif
                        </div>

                        <!-- User Login/Profile -->
                        <div class="relative">
                            @if(Auth::check() && !Auth::guard('admin')->check())
                            <!-- User Profile Button (only show if user is logged in AND admin is NOT logged in) -->
                            <button onclick="toggleUserDrawer()" 
                                    class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center text-white hover:bg-green-600 relative"
                                    title="User Profile">
                                <i class="fas fa-user"></i>
                                <span class="absolute -top-1 -right-1 w-3 h-3 bg-green-400 rounded-full border-2 border-white"></span>
                            </button>
                            @elseif(!Auth::guard('admin')->check())
                            <!-- User Login Button (only show if admin is NOT logged in) -->
                            <a href="{{ route('user.login') }}"
                               class="w-10 h-10 bg-teal-500 rounded-full flex items-center justify-center text-white hover:bg-teal-600"
                               title="User Login">
                                <i class="fas fa-user"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Mobile Navigation (hidden by default) -->
                <div class="md:hidden border-t border-white/20 py-4">
                    <div class="flex flex-col space-y-2">
                        <a href="{{ route('admin.verification') }}" class="flex items-center space-x-2 px-4 py-2 rounded-md bg-white/20 text-white">
                            <i class="fas fa-chart-line"></i>
                            <span>Claim Verification</span>
                        </a>
                        
                        <a href="{{ route('admin.management.index') }}" class="flex items-center space-x-2 px-4 py-2 rounded-md text-white/80 hover:bg-white/20 hover:text-white">
                            <i class="fas fa-users-cog"></i>
                            <span>Admin Management</span>
                        </a>
                        <a href="{{ route('admin.notifications.index') }}" class="flex items-center space-x-2 px-4 py-2 rounded-md text-white/80 hover:bg-white/20 hover:text-white">
                            <i class="fas fa-bell"></i>
                            <span>Notifications</span>
                        </a>
                        <a href="{{ route('admin.auditlogs') }}" class="flex items-center space-x-2 px-4 py-2 rounded-md text-white/80 hover:bg-white/20 hover:text-white">
                            <i class="fas fa-history"></i>
                            <span>Audit Logs</span>
                        </a>
                        <a href="{{ route('admin.rewards.index') }}" class="flex items-center space-x-2 px-4 py-2 rounded-md text-white/80 hover:bg-white/20 hover:text-white">
                            <i class="fas fa-chart-bar"></i>
                            <span>Reward Management</span>
                        </a>
                        <a href="{{ route('admin.complaints.index') }}" class="flex items-center space-x-2 px-4 py-2 rounded-md bg-white/20 text-white">
                            <i class="fas fa-chart-line"></i>
                            <span>Complaints</span>
                        </a>
                        <a href="{{ route('admin.blacklist.index') }}" class="flex items-center space-x-2 px-4 py-2 rounded-md bg-white/20 text-white">
                            <i class="fas fa-chart-line"></i>
                            <span>Blacklist Dashboard</span>
                        </a>
                          <a href="{{ route('admin.livechat.index') }}" class="flex items-center space-x-2 px-4 py-2 rounded-md text-white/80 hover:bg-white/20 hover:text-white">
            <i class="fas fa-comments"></i>
            <span>Live Chat</span>
            @php
            $waitingMobile = \App\Models\LiveChatSession::where('status', 'waiting')->count();
            @endphp
            @if($waitingMobile > 0)
            <span class="bg-orange-500 text-white text-xs rounded-full px-2 py-1 min-w-[20px] text-center animate-pulse">
                {{ $waitingMobile > 99 ? '99+' : $waitingMobile }}
            </span>
            @endif
        </a>
                        <button onclick="toggleSettingsModal()" class="flex items-center space-x-2 px-4 py-2 rounded-md text-white/80 hover:bg-white/20 hover:text-white">
                            <i class="fas fa-cog"></i>
                            <span>Settings</span>
                        </button>
                       
                    </div>
                </div>
            </div>
        </nav>
        @endif

        <!-- Admin Drawer -->
        @if(Auth::guard('admin')->check())
        <div id="adminDrawer" class="fixed top-0 right-0 h-full w-96 shadow-2xl transform translate-x-full transition-transform duration-300 ease-in-out z-50 overflow-y-auto" style="background: var(--bg-secondary); color: var(--text-primary);">
            <div class="p-6 border-b" style="border-color: var(--border-color);">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold" style="color: var(--text-primary);">Admin Panel</h3>
                    <button onclick="toggleAdminDrawer()" class="hover:text-gray-700" style="color: var(--text-secondary);">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <!-- Admin Profile Info -->
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-12 h-12 bg-red-500 rounded-full flex items-center justify-center text-white">
                        <i class="fas fa-user-shield text-lg"></i>
                    </div>
                    <div>
                        <p class="font-medium" style="color: var(--text-primary);">{{ Auth::guard('admin')->user()->adminName ?? 'Admin' }}</p>
                        <p class="text-sm" style="color: var(--text-secondary);">{{ Auth::guard('admin')->user()->adminEmail }}</p>
                    </div>
                </div>

                <div class="flex items-center space-x-2 mb-4">
                    <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                    <span class="text-sm text-green-600 font-medium">Online</span>
                </div>
            </div>

            <!-- Navigation Links -->
            <div class="p-6">
                <nav class="space-y-3">
                    <!-- Main Navigation -->
                    <div class="mb-4">
                        <h4 class="text-xs font-semibold uppercase tracking-wide mb-3" style="color: var(--text-secondary);">Main Navigation</h4>
                        <a href="{{ route('admin.homepage') }}" 
                           class="flex items-center space-x-3 hover:text-blue-600 hover:bg-blue-50 p-3 rounded-md transition-colors" style="color: var(--text-primary);">
                            <i class="fas fa-home w-5"></i>
                            <span>Admin Homepage</span>
                        </a>
                        <a href="/" 
                           class="flex items-center space-x-3 hover:text-blue-600 hover:bg-blue-50 p-3 rounded-md transition-colors" style="color: var(--text-primary);">
                            <i class="fas fa-globe w-5"></i>
                            <span>Public Homepage</span>
                        </a>
                        <a href="{{ route('admin.verification') }}" 
                           class="flex items-center space-x-3 hover:text-blue-600 hover:bg-blue-50 p-3 rounded-md transition-colors" style="color: var(--text-primary);">
                            <i class="fas fa-check-circle w-5"></i>
                            <span>Claim Verification</span>
                        </a>
                        <a href="{{ route('admin.management.index') }}" 
                           class="flex items-center space-x-3 hover:text-blue-600 hover:bg-blue-50 p-3 rounded-md transition-colors" style="color: var(--text-primary);">
                            <i class="fas fa-users-cog"></i>
                            <span>Admin Management</span>
                        </a>
                    </div>

                    <!-- Reward Management Section -->
                    <div class="mb-4">
                        <h4 class="text-xs font-semibold uppercase tracking-wide mb-3" style="color: var(--text-secondary);">Reward Management</h4>
                        <a href="{{ route('admin.rewards.index') }}" 
                           class="flex items-center space-x-3 hover:text-purple-600 hover:bg-purple-50 p-3 rounded-md transition-colors" style="color: var(--text-primary);">
                            <i class="fas fa-gift w-5 text-purple-600"></i>
                            <div>
                                <div class="font-medium">Manage Rewards</div>
                                <div class="text-xs" style="color: var(--text-secondary);">Add, edit, delete reward items</div>
                            </div>
                        </a>
                        <a href="{{ route('admin.rewards.claims') }}" 
                           class="flex items-center space-x-3 hover:text-green-600 hover:bg-green-50 p-3 rounded-md transition-colors" style="color: var(--text-primary);">
                            <i class="fas fa-clipboard-check w-5 text-green-600"></i>
                            <div>
                                <div class="font-medium">Process Claims</div>
                                <div class="text-xs" style="color: var(--text-secondary);">Approve/reject user claims</div>
                            </div>
                        </a>
                        <a href="{{ route('admin.rewards.analytics') }}" 
                           class="flex items-center space-x-3 hover:text-indigo-600 hover:bg-indigo-50 p-3 rounded-md transition-colors" style="color: var(--text-primary);">
                            <i class="fas fa-chart-bar w-5 text-indigo-600"></i>
                            <div>
                                <div class="font-medium">Reward Analytics</div>
                                <div class="text-xs" style="color: var(--text-secondary);">View statistics & reports</div>
                            </div>
                        </a>
                    </div>

                    <!-- Complaints & Blacklist Section -->
                    <div class="mb-4">
                        <h4 class="text-xs font-semibold uppercase tracking-wide mb-3" style="color: var(--text-secondary);">Complaints & Security</h4>
                        <a href="{{ route('admin.complaints.index') }}" 
                           class="flex items-center space-x-3 hover:text-yellow-600 hover:bg-yellow-50 p-3 rounded-md transition-colors" style="color: var(--text-primary);">
                            <i class="fas fa-exclamation-triangle w-5 text-yellow-600"></i>
                            <div class="flex-1">
                                <div class="font-medium">All Complaints</div>
                                <div class="text-xs" style="color: var(--text-secondary);">View and manage complaints</div>
                            </div>
                            @php $pendingComplaints = \App\Models\Complaint::where('status', 'pending')->count(); @endphp
                            @if($pendingComplaints > 0)
                            <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full">
                                {{ $pendingComplaints }}
                            </span>
                            @endif
                        </a>
                        <a href="{{ route('admin.complaints.index', ['status' => 'pending']) }}" 
                           class="flex items-center space-x-3 hover:text-red-600 hover:bg-red-50 p-3 rounded-md transition-colors" style="color: var(--text-primary);">
                            <i class="fas fa-clock w-5 text-red-600"></i>
                            <div class="flex-1">
                                <div class="font-medium">Pending Complaints</div>
                                <div class="text-xs" style="color: var(--text-secondary);">Urgent attention required</div>
                            </div>
                            @if($pendingComplaints > 0)
                            <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full animate-pulse">
                                {{ $pendingComplaints }}
                            </span>
                            @endif
                        </a>
                        <a href="{{ route('admin.blacklist.index') }}" 
                           class="flex items-center space-x-3 hover:text-red-700 hover:bg-red-50 p-3 rounded-md transition-colors" style="color: var(--text-primary);">
                            <i class="fas fa-shield-alt w-5 text-red-700"></i>
                            <div class="flex-1">
                                <div class="font-medium">Blacklist Management</div>
                                <div class="text-xs" style="color: var(--text-secondary);">Manage blocked users</div>
                            </div>
                            @php $activeBlacklist = \App\Models\Blacklist::where('status', 'active')->count(); @endphp
                            @if($activeBlacklist > 0)
                            <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full">
                                {{ $activeBlacklist }}
                            </span>
                            @endif
                        </a>
                        <a href="{{ route('admin.blacklist.create') }}" 
                           class="flex items-center space-x-3 hover:text-orange-600 hover:bg-orange-50 p-3 rounded-md transition-colors" style="color: var(--text-primary);">
                            <i class="fas fa-ban w-5 text-orange-600"></i>
                            <div>
                                <div class="font-medium">Add to Blacklist</div>
                                <div class="text-xs" style="color: var(--text-secondary);">Block problematic users</div>
                            </div>
                        </a>
                        <a href="{{ route('admin.feedback.index') }}" 
   class="flex items-center space-x-3 hover:text-blue-600 hover:bg-blue-50 p-3 rounded-md transition-colors" style="color: var(--text-primary);">
    <i class="fas fa-comments w-5 text-blue-600"></i>
    <div>
        <div class="font-medium">User Feedback</div>
        <div class="text-xs" style="color: var(--text-secondary);">Monitor system suggestions</div>
    </div>
</a>
                    </div>

                    <!-- System Management -->
                    <div class="mb-4">
                        <h4 class="text-xs font-semibold uppercase tracking-wide mb-3" style="color: var(--text-secondary);">System Management</h4>
                        <a href="{{ route('admin.notifications.index') }}" 
                           class="flex items-center space-x-3 hover:text-blue-600 hover:bg-blue-50 p-3 rounded-md transition-colors" style="color: var(--text-primary);">
                            <i class="fas fa-bell w-5"></i>
                            <span>Notification Management</span>
                        </a>
                        <a href="{{ route('admin.auditlogs') }}" 
                           class="flex items-center space-x-3 hover:text-blue-600 hover:bg-blue-50 p-3 rounded-md transition-colors" style="color: var(--text-primary);">
                            <i class="fas fa-history w-5"></i>
                            <span>Audit Logs</span>
                        </a>
                        <button onclick="toggleSettingsModal()" 
                                class="w-full flex items-center space-x-3 hover:text-blue-600 hover:bg-blue-50 p-3 rounded-md transition-colors" style="color: var(--text-primary);">
                            <i class="fas fa-cog w-5"></i>
                            <span>Layout Settings</span>
                        </button>
                    </div>

                    <!-- Quick Actions -->
                    <div class="mb-4">
                        <h4 class="text-xs font-semibold uppercase tracking-wide mb-3" style="color: var(--text-secondary);">Quick Actions</h4>
                        <div class="grid grid-cols-2 gap-2">
                            <button onclick="runBlacklistDetection()" 
                                    class="bg-blue-600 text-white text-xs px-3 py-2 rounded hover:bg-blue-700 transition-colors flex items-center justify-center">
                                <i class="fas fa-search mr-1"></i>
                                Detection
                            </button>
                            <a href="{{ route('admin.blacklist.export') }}" 
                               class="bg-green-600 text-white text-xs px-3 py-2 rounded hover:bg-green-700 transition-colors text-center flex items-center justify-center">
                                <i class="fas fa-download mr-1"></i>
                                Export
                            </a>
                        </div>
                    </div>
                </nav>
            </div>

            <!-- Logout Section -->
            <div class="" style="background: var(--bg-secondary); border-color: var(--border-color);">
                <form method="POST" action="{{ route('admin.logout') }}" class="w-full">
                    @csrf
                    <button type="submit" 
                            class="w-full flex items-center justify-center space-x-2 bg-red-500 hover:bg-red-600 text-white px-4 py-3 rounded-md transition-colors">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
                <p class="text-xs mt-2 text-center" style="color: var(--text-secondary);">
                    Last login: {{ Auth::guard('admin')->user()->updated_at ? Auth::guard('admin')->user()->updated_at->format('M d, Y H:i') : 'Just now' }}
                </p>
            </div>
        </div>
        @endif

        <!-- User Drawer -->
        @if(Auth::check() && !Auth::guard('admin')->check())
        <div id="userDrawer" class="fixed top-0 right-0 h-full w-80 shadow-2xl transform translate-x-full transition-transform duration-300 ease-in-out z-50" style="background: var(--bg-secondary); color: var(--text-primary);">
            <div class="p-6 border-b" style="border-color: var(--border-color);">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold" style="color: var(--text-primary);">User Profile</h3>
                    <button onclick="toggleUserDrawer()" class="hover:text-gray-700" style="color: var(--text-secondary);">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <!-- User Profile Info -->
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-12 h-12 bg-teal-500 rounded-full flex items-center justify-center text-white">
                        <i class="fas fa-user text-lg"></i>
                    </div>
                    <div>
                        <p class="font-medium" style="color: var(--text-primary);">{{ Auth::user()->name }}</p>
                        <p class="text-sm" style="color: var(--text-secondary);">{{ Auth::user()->email }}</p>
                    </div>
                </div>

                <div class="flex items-center space-x-2 mb-4">
                    <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                    <span class="text-sm text-green-600 font-medium">Online</span>
                </div>
            </div>

            <!-- Navigation Links -->
            <div class="p-6">
                <nav class="space-y-3">
                    <a href="/" 
                       class="flex items-center space-x-3 hover:text-teal-600 hover:bg-teal-50 p-3 rounded-md transition-colors" style="color: var(--text-primary);">
                        <i class="fas fa-home w-5"></i>
                        <span>Homepage</span>
                    </a>
                    <a href="{{ route('items.lost') }}" 
                       class="flex items-center space-x-3 hover:text-teal-600 hover:bg-teal-50 p-3 rounded-md transition-colors" style="color: var(--text-primary);">
                        <i class="fas fa-search w-5"></i>
                        <span>Lost Items</span>
                    </a>
                    <a href="{{ route('items.found') }}" 
                       class="flex items-center space-x-3 hover:text-teal-600 hover:bg-teal-50 p-3 rounded-md transition-colors" style="color: var(--text-primary);">
                        <i class="fas fa-box-open w-5"></i>
                        <span>Found Items</span>
                    </a>
                    <a href="{{ route('rewards') }}" 
                       class="flex items-center space-x-3 hover:text-teal-600 hover:bg-teal-50 p-3 rounded-md transition-colors" style="color: var(--text-primary);">
                        <i class="fas fa-gift w-5"></i>
                        <span>Rewards</span>
                    </a>
                    <div class="border-t my-3" style="border-color: var(--border-color);"></div>
                    <a href="#" 
                       class="flex items-center space-x-3 hover:text-teal-600 hover:bg-teal-50 p-3 rounded-md transition-colors" style="color: var(--text-primary);">
                        <i class="fas fa-user-cog w-5"></i>
                        <span>Profile Settings</span>
                    </a>
                    <a href="#" 
                       class="flex items-center space-x-3 hover:text-teal-600 hover:bg-teal-50 p-3 rounded-md transition-colors" style="color: var(--text-primary);">
                        <i class="fas fa-bell w-5"></i>
                        <span>My Notifications</span>
                    </a>
                </nav>
            </div>

            <!-- Logout Section -->
            <div class="absolute bottom-0 left-0 right-0 p-6 border-t" style="border-color: var(--border-color);">
                <form method="POST" action="{{ route('user.logout') }}" class="w-full">
                    @csrf
                    <button type="submit" 
                            class="w-full flex items-center justify-center space-x-2 bg-teal-500 hover:bg-teal-600 text-white px-4 py-3 rounded-md transition-colors">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
                <p class="text-xs mt-2 text-center" style="color: var(--text-secondary);">
                    Last login: {{ Auth::user()->updated_at ? Auth::user()->updated_at->format('M d, Y H:i') : 'Just now' }}
                </p>
            </div>
        </div>
        @endif

        <!-- Admin Settings Modal -->
        <div id="settingsModal" class="fixed inset-0 bg-black bg-opacity-50 z-[60] hidden flex items-center justify-center">
            <div class="rounded-lg shadow-xl w-full max-w-6xl mx-4 max-h-[90vh] overflow-y-auto" style="background: var(--bg-secondary);">
                <!-- Modal Header -->
                <div class="p-6 border-b text-white rounded-t-lg" style="background: var(--nav-bg); border-color: var(--border-color);">
                    <div class="flex justify-between items-center">
                        <h2 class="text-xl font-semibold flex items-center">
                            <i class="fas fa-palette mr-3"></i>
                            Layout & Color Settings
                        </h2>
                        <button onclick="toggleSettingsModal()" class="text-white/80 hover:text-white">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>

                <!-- Modal Content -->
                <div class="p-6">
                    <!-- Quick Presets -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">Quick Color Presets</h3>
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                            <button onclick="applyPreset('corporate')" class="preset-option p-4 border rounded-lg hover:border-blue-500 transition-all" style="border-color: var(--border-color);">
                                <div class="w-full h-12 bg-gradient-to-r from-blue-600 to-blue-500 rounded mb-2"></div>
                                <p class="text-xs text-center font-medium" style="color: var(--text-primary);">Corporate</p>
                            </button>
                            <button onclick="applyPreset('modern')" class="preset-option p-4 border rounded-lg hover:border-purple-500 transition-all" style="border-color: var(--border-color);">
                                <div class="w-full h-12 bg-gradient-to-r from-purple-600 to-purple-500 rounded mb-2"></div>
                                <p class="text-xs text-center font-medium" style="color: var(--text-primary);">Modern</p>
                            </button>
                            <button onclick="applyPreset('nature')" class="preset-option p-4 border rounded-lg hover:border-green-500 transition-all" style="border-color: var(--border-color);">
                                <div class="w-full h-12 bg-gradient-to-r from-green-600 to-green-500 rounded mb-2"></div>
                                <p class="text-xs text-center font-medium" style="color: var(--text-primary);">Nature</p>
                            </button>
                            <button onclick="applyPreset('sunset')" class="preset-option p-4 border rounded-lg hover:border-orange-500 transition-all" style="border-color: var(--border-color);">
                                <div class="w-full h-12 bg-gradient-to-r from-orange-600 to-orange-500 rounded mb-2"></div>
                                <p class="text-xs text-center font-medium" style="color: var(--text-primary);">Sunset</p>
                            </button>
                            <button onclick="applyPreset('ocean')" class="preset-option p-4 border rounded-lg hover:border-teal-500 transition-all" style="border-color: var(--border-color);">
                                <div class="w-full h-12 bg-gradient-to-r from-teal-600 to-teal-500 rounded mb-2"></div>
                                <p class="text-xs text-center font-medium" style="color: var(--text-primary);">Ocean</p>
                            </button>
                            <button onclick="applyPreset('romance')" class="preset-option p-4 border rounded-lg hover:border-pink-500 transition-all" style="border-color: var(--border-color);">
                                <div class="w-full h-12 bg-gradient-to-r from-pink-600 to-pink-500 rounded mb-2"></div>
                                <p class="text-xs text-center font-medium" style="color: var(--text-primary);">Romance</p>
                            </button>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">Theme & Colors</h3>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Theme Selection -->
                            <div>
                                <label class="block text-sm font-medium mb-3" style="color: var(--text-primary);">Theme Mode</label>
                                <div class="grid grid-cols-3 gap-3">
                                    <button class="theme-option p-3 border rounded-lg hover:border-blue-500 transition-colors" data-theme="light" style="border-color: var(--border-color);">
                                        <div class="w-full h-6 bg-white border rounded mb-2"></div>
                                        <p class="text-xs text-center" style="color: var(--text-primary);">Light</p>
                                    </button>
                                    <button class="theme-option p-3 border rounded-lg hover:border-blue-500 transition-colors" data-theme="dark" style="border-color: var(--border-color);">
                                        <div class="w-full h-6 bg-gray-800 rounded mb-2"></div>
                                        <p class="text-xs text-center" style="color: var(--text-primary);">Dark</p>
                                    </button>
                                    <button class="theme-option p-3 border rounded-lg hover:border-blue-500 transition-colors" data-theme="auto" style="border-color: var(--border-color);">
                                        <div class="w-full h-6 bg-gradient-to-r from-white to-gray-800 rounded mb-2"></div>
                                        <p class="text-xs text-center" style="color: var(--text-primary);">Auto</p>
                                    </button>
                                </div>
                            </div>

                            <!-- Enhanced Color Selection -->
                            <div>
                                <label class="block text-sm font-medium mb-3" style="color: var(--text-primary);">Accent Color</label>
                                <div class="grid grid-cols-4 gap-3">
                                    <button class="color-option w-12 h-12 bg-blue-600 rounded-lg border-2 border-transparent hover:border-gray-400 transition-all transform hover:scale-110" data-color="blue" title="Blue"></button>
                                    <button class="color-option w-12 h-12 bg-purple-600 rounded-lg border-2 border-transparent hover:border-gray-400 transition-all transform hover:scale-110" data-color="purple" title="Purple"></button>
                                    <button class="color-option w-12 h-12 bg-green-600 rounded-lg border-2 border-transparent hover:border-gray-400 transition-all transform hover:scale-110" data-color="green" title="Green"></button>
                                    <button class="color-option w-12 h-12 bg-red-600 rounded-lg border-2 border-transparent hover:border-gray-400 transition-all transform hover:scale-110" data-color="red" title="Red"></button>
                                    <button class="color-option w-12 h-12 bg-indigo-600 rounded-lg border-2 border-transparent hover:border-gray-400 transition-all transform hover:scale-110" data-color="indigo" title="Indigo"></button>
                                    <button class="color-option w-12 h-12 bg-teal-600 rounded-lg border-2 border-transparent hover:border-gray-400 transition-all transform hover:scale-110" data-color="teal" title="Teal"></button>
                                    <button class="color-option w-12 h-12 bg-orange-600 rounded-lg border-2 border-transparent hover:border-gray-400 transition-all transform hover:scale-110" data-color="orange" title="Orange"></button>
                                    <button class="color-option w-12 h-12 bg-pink-600 rounded-lg border-2 border-transparent hover:border-gray-400 transition-all transform hover:scale-110" data-color="pink" title="Pink"></button>
                                </div>
                            </div>

                            <!-- Navigation Style -->
                            <div>
                                <label class="block text-sm font-medium mb-3" style="color: var(--text-primary);">Navigation Style</label>
                                <div class="space-y-3">
                                    <label class="flex items-center cursor-pointer">
                                        <input type="radio" name="navStyle" value="gradient" class="mr-3 text-blue-600" checked>
                                        <div class="flex-1">
                                            <span style="color: var(--text-primary);">Gradient</span>
                                            <div class="text-xs text-gray-500">Colorful gradient background</div>
                                        </div>
                                        <div class="w-8 h-4 bg-gradient-to-r from-blue-600 to-purple-600 rounded"></div>
                                    </label>
                                    <label class="flex items-center cursor-pointer">
                                        <input type="radio" name="navStyle" value="solid" class="mr-3 text-blue-600">
                                        <div class="flex-1">
                                            <span style="color: var(--text-primary);">Solid</span>
                                            <div class="text-xs text-gray-500">Single color background</div>
                                        </div>
                                        <div class="w-8 h-4 bg-blue-600 rounded"></div>
                                    </label>
                                    <label class="flex items-center cursor-pointer">
                                        <input type="radio" name="navStyle" value="minimal" class="mr-3 text-blue-600">
                                        <div class="flex-1">
                                            <span style="color: var(--text-primary);">Minimal</span>
                                            <div class="text-xs text-gray-500">Clean, transparent design</div>
                                        </div>
                                        <div class="w-8 h-4 bg-white border rounded"></div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Email Testing Mode Section -->
                    @if(Auth::guard('admin')->check())
                    <div class="mt-8 p-6 border rounded-lg" style="border-color: var(--border-color); background: var(--bg-primary);">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold flex items-center" style="color: var(--text-primary);">
                                <i class="fas fa-envelope-open-text mr-2 text-orange-500"></i>
                                Email Testing Mode
                            </h3>
                            <span id="emailTestingBadge" class="hidden px-3 py-1 text-xs font-semibold rounded-full bg-orange-100 text-orange-700">
                                <i class="fas fa-flask mr-1"></i> TESTING MODE ACTIVE
                            </span>
                        </div>
                        <p class="text-sm mb-4" style="color: var(--text-secondary);">
                            When enabled, <strong>all outgoing emails</strong> will be redirected to a single test email address instead of the real recipients.
                            The original recipient will be shown in the subject line for reference.
                        </p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Toggle & Email Input -->
                            <div>
                                <div class="flex items-center justify-between mb-4 p-3 rounded-lg" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
                                    <div>
                                        <label class="font-medium" style="color: var(--text-primary);">Enable Testing Mode</label>
                                        <p class="text-xs mt-1" style="color: var(--text-secondary);">Redirect all emails to test address</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" id="mailTestingMode" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-orange-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-orange-500"></div>
                                    </label>
                                </div>

                                <div class="mb-4">
                                    <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">
                                        Test Email Address
                                    </label>
                                    <input type="email" id="mailTestingEmail"
                                           placeholder="e.g. test@example.com"
                                           class="w-full p-3 border rounded-md focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition-colors"
                                           style="border-color: var(--border-color); background: var(--bg-secondary); color: var(--text-primary);">
                                    <p class="text-xs mt-1" style="color: var(--text-secondary);">All system emails will be sent to this address when testing mode is on.</p>
                                </div>

                                <div class="flex space-x-3">
                                    <button onclick="saveEmailTestingSettings()"
                                            class="flex-1 px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white rounded-md transition-colors text-sm font-medium">
                                        <i class="fas fa-save mr-2"></i> Save Settings
                                    </button>
                                    <button onclick="sendTestEmailNow()"
                                            class="flex-1 px-4 py-2 border border-orange-500 text-orange-500 hover:bg-orange-50 rounded-md transition-colors text-sm font-medium">
                                        <i class="fas fa-paper-plane mr-2"></i> Send Test Email
                                    </button>
                                </div>
                            </div>

                            <!-- Status & Info -->
                            <div>
                                <div id="emailTestingStatus" class="p-4 rounded-lg mb-3" style="background: var(--bg-secondary); border: 1px solid var(--border-color);">
                                    <h4 class="font-medium text-sm mb-2" style="color: var(--text-primary);">
                                        <i class="fas fa-info-circle mr-1"></i> Current Status
                                    </h4>
                                    <div id="emailTestingStatusContent" class="text-sm" style="color: var(--text-secondary);">
                                        Loading...
                                    </div>
                                </div>

                                <div class="p-4 rounded-lg" style="background: rgba(251, 146, 60, 0.1); border: 1px solid rgba(251, 146, 60, 0.3);">
                                    <h4 class="font-medium text-sm mb-2 text-orange-700">
                                        <i class="fas fa-exclamation-triangle mr-1"></i> How it works
                                    </h4>
                                    <ul class="text-xs space-y-1 text-orange-700">
                                        <li><i class="fas fa-check mr-1"></i> All emails are redirected to your test address</li>
                                        <li><i class="fas fa-check mr-1"></i> Subject line shows the original recipient</li>
                                        <li><i class="fas fa-check mr-1"></i> CC/BCC recipients are removed</li>
                                        <li><i class="fas fa-check mr-1"></i> Email content remains unchanged</li>
                                        <li><i class="fas fa-times mr-1 text-red-500"></i> No emails reach real users</li>
                                    </ul>
                                </div>

                                <div id="emailTestingAlert" class="hidden mt-3 p-3 rounded-lg text-sm"></div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Color Preview Section -->
                    <div class="mt-8 p-6 border rounded-lg" style="border-color: var(--border-color); background: var(--bg-primary);">
                        <h3 class="text-lg font-semibold mb-4" style="color: var(--text-primary);">Live Preview</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- Preview Navigation -->
                            <div class="preview-nav p-4 rounded-lg text-white" style="background: var(--admin-gradient);">
                                <div class="flex items-center justify-between">
                                    <h4 class="font-semibold">Admin Panel</h4>
                                    <i class="fas fa-cog"></i>
                                </div>
                                <div class="mt-2 space-x-2">
                                    <span class="text-xs bg-white/20 px-2 py-1 rounded">Dashboard</span>
                                    <span class="text-xs bg-white/20 px-2 py-1 rounded">Users</span>
                                </div>
                            </div>

                            <!-- Preview Button -->
                            <div class="space-y-2">
                                <button class="w-full py-2 px-4 rounded-md text-white font-medium" style="background: var(--admin-primary);">
                                    Primary Button
                                </button>
                                <button class="w-full py-2 px-4 rounded-md border" style="border-color: var(--admin-primary); color: var(--admin-primary);">
                                    Secondary Button
                                </button>
                            </div>

                            <!-- Preview Card -->
                            <div class="p-4 rounded-lg border" style="border-color: var(--border-color); background: var(--bg-secondary);">
                                <h5 class="font-medium mb-2" style="color: var(--text-primary);">Sample Card</h5>
                                <p class="text-sm" style="color: var(--text-secondary);">This is how cards will look with your selected color scheme.</p>
                                <div class="mt-2">
                                    <span class="inline-block w-3 h-3 rounded-full" style="background: var(--admin-primary);"></span>
                                    <span class="ml-2 text-xs" style="color: var(--admin-primary);">Accent Color</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="p-6 border-t rounded-b-lg" style="background: var(--bg-primary); border-color: var(--border-color);">
    <div class="flex justify-between items-center">
        <!-- Left side - Secondary actions -->
        <div class="flex space-x-3">
            <button onclick="resetSettings()" 
                    class="px-4 py-2 text-sm transition-colors border rounded-md hover:bg-gray-100" 
                    style="color: var(--text-secondary); border-color: var(--border-color);">
                <i class="fas fa-undo mr-2"></i>
                Reset to Defaults
            </button>
            <button onclick="exportSettings()" 
                    class="px-4 py-2 text-sm bg-green-600 hover:bg-green-700 text-white rounded-md transition-colors">
                <i class="fas fa-download mr-2"></i>
                Export
            </button>
        </div>
        
        <!-- Right side - Primary actions (Cancel and Save side by side) -->
        <div class="flex items-center space-x-3">
            <button onclick="toggleSettingsModal()" 
                    class="px-6 py-2 border rounded-md hover:bg-gray-100 transition-colors" 
                    style="border-color: var(--border-color); color: var(--text-primary);">
                Cancel
            </button>
            <button onclick="saveSettings()" 
                    class="px-6 py-2 text-white rounded-md transition-colors flex items-center"
                    style="background: var(--admin-primary);"
                    onmouseover="this.style.background = 'var(--admin-secondary, #1e40af)'"
                    onmouseout="this.style.background = 'var(--admin-primary)'">
                <i class="fas fa-save mr-2"></i>
                Save Settings
            </button>
        </div>
    </div>
    
    <!-- Bottom text centered -->
    <div class="mt-3 text-xs text-center" style="color: var(--text-secondary);">
        Settings will be applied immediately and saved to your browser
    </div>
</div>
            </div>
        </div>
   

    <!-- Overlay -->
    <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden" onclick="closeAllDrawers()"></div>

    <!-- Page Content -->
    <main class="dashboard-grid">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="text-center py-6 text-sm mt-8 border-t" style="color: var(--text-secondary); background: var(--bg-secondary); border-color: var(--border-color);">
        &copy; {{ date('Y') }} Secure Lost & Found System
    </footer>

    <!-- Settings Manager JavaScript -->
    <script>
        // Create a global settings manager
        window.adminSettingsManager = (function() {
            const DEFAULT_SETTINGS = {
                theme: 'light',
                accentColor: 'blue',
                navStyle: 'gradient',
                dashboardLayout: 'grid',
                autoClose: false,
                showBadges: true,
                compactView: false,
                showQuickActions: true,
                desktopNotifications: false,
                soundAlerts: false,
                emailSummaries: false,
                refreshRate: '1minute',
                itemsPerPage: '25'
            };

            const COLOR_PALETTE = {
                blue: { primary: '#2563eb', secondary: '#1e40af', gradient: 'linear-gradient(to right, #2563eb, #7c3aed)' },
                purple: { primary: '#7c3aed', secondary: '#6d28d9', gradient: 'linear-gradient(to right, #7c3aed, #a855f7)' },
                green: { primary: '#059669', secondary: '#047857', gradient: 'linear-gradient(to right, #059669, #10b981)' },
                red: { primary: '#dc2626', secondary: '#b91c1c', gradient: 'linear-gradient(to right, #dc2626, #ef4444)' },
                indigo: { primary: '#4f46e5', secondary: '#4338ca', gradient: 'linear-gradient(to right, #4f46e5, #6366f1)' },
                teal: { primary: '#0891b2', secondary: '#0e7490', gradient: 'linear-gradient(to right, #0891b2, #14b8a6)' },
                orange: { primary: '#ea580c', secondary: '#dc2626', gradient: 'linear-gradient(to right, #ea580c, #f97316)' },
                pink: { primary: '#db2777', secondary: '#be185d', gradient: 'linear-gradient(to right, #db2777, #ec4899)' }
            };

            let currentSettings = { ...DEFAULT_SETTINGS };

            // Load settings from localStorage
            function loadSettings() {
                try {
                    const saved = localStorage.getItem('adminSettings');
                    if (saved) {
                        currentSettings = { ...DEFAULT_SETTINGS, ...JSON.parse(saved) };
                    }
                    
                    // Load individual settings for backwards compatibility
                    const savedTheme = localStorage.getItem('adminTheme');
                    const savedAccentColor = localStorage.getItem('adminAccentColor');
                    
                    if (savedTheme) currentSettings.theme = savedTheme;
                    if (savedAccentColor) currentSettings.accentColor = savedAccentColor;
                    
                } catch (e) {
                    console.warn('Failed to load admin settings:', e);
                    currentSettings = { ...DEFAULT_SETTINGS };
                }
                
                return currentSettings;
            }

            // Save settings to localStorage
            function saveSettings(newSettings = null) {
                if (newSettings) {
                    currentSettings = { ...currentSettings, ...newSettings };
                }
                
                try {
                    localStorage.setItem('adminSettings', JSON.stringify(currentSettings));
                    // Keep individual keys for backwards compatibility
                    localStorage.setItem('adminTheme', currentSettings.theme);
                    localStorage.setItem('adminAccentColor', currentSettings.accentColor);
                } catch (e) {
                    console.error('Failed to save admin settings:', e);
                }
            }

            // Apply all settings to the document
            function applySettings(settings = currentSettings) {
                // Apply theme
                applyTheme(settings.theme);
                
                // Apply accent color
                applyAccentColor(settings.accentColor);
                
                // Apply navigation style
                document.documentElement.setAttribute('data-nav-style', settings.navStyle);
                
                // Apply layout
                document.documentElement.setAttribute('data-layout', settings.dashboardLayout);
                
                // Update UI elements to reflect current settings
                updateSettingsUI(settings);
                
                // Apply custom CSS if exists
                const customCSS = localStorage.getItem('adminCustomCSS');
                if (customCSS) {
                    applyCustomCSS(customCSS);
                }
                
                // Mark settings as applied
                document.body.classList.remove('settings-loading');
                document.body.classList.add('settings-applied');
            }

            // Apply theme
            function applyTheme(theme) {
                const html = document.documentElement;
                html.removeAttribute('data-theme');
                
                if (theme === 'dark') {
                    html.setAttribute('data-theme', 'dark');
                } else if (theme === 'auto') {
                    if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                        html.setAttribute('data-theme', 'dark');
                    }
                }
            }

            // Apply accent color
            function applyAccentColor(color) {
                const palette = COLOR_PALETTE[color];
                if (palette) {
                    const root = document.documentElement;
                    root.style.setProperty('--admin-accent', palette.primary);
                    root.style.setProperty('--admin-primary', palette.primary);
                    root.style.setProperty('--admin-secondary', palette.secondary);
                    root.style.setProperty('--admin-gradient', palette.gradient);
                    root.style.setProperty('--nav-bg', palette.gradient);
                }
            }

            // Apply custom CSS
            function applyCustomCSS(css) {
                const existingStyle = document.getElementById('customAdminStyles');
                if (existingStyle) {
                    existingStyle.remove();
                }
                
                const style = document.createElement('style');
                style.id = 'customAdminStyles';
                style.textContent = `:root { ${css} }`;
                document.head.appendChild(style);
            }

            // Update settings UI to reflect current values
            function updateSettingsUI(settings) {
                // Update theme selection
                document.querySelectorAll('.theme-option').forEach(el => {
                    el.classList.remove('border-blue-500');
                    if (el.dataset.theme === settings.theme) {
                        el.classList.add('border-blue-500');
                    }
                });
                
                // Update color selection
                document.querySelectorAll('.color-option').forEach(el => {
                    el.classList.remove('active');
                    if (el.dataset.color === settings.accentColor) {
                        el.classList.add('active');
                    }
                });
                
                // Update form elements
                const elements = {
                    'dashboardLayout': settings.dashboardLayout,
                    'autoClose': settings.autoClose,
                    'showBadges': settings.showBadges,
                    'compactView': settings.compactView,
                    'showQuickActions': settings.showQuickActions,
                    'desktopNotifications': settings.desktopNotifications,
                    'soundAlerts': settings.soundAlerts,
                    'emailSummaries': settings.emailSummaries,
                    'refreshRate': settings.refreshRate,
                    'itemsPerPage': settings.itemsPerPage
                };
                
                Object.entries(elements).forEach(([id, value]) => {
                    const element = document.getElementById(id);
                    if (element) {
                        if (element.type === 'checkbox') {
                            element.checked = value;
                        } else {
                            element.value = value;
                        }
                    }
                });
                
                // Update navigation style radio buttons
                document.querySelectorAll('input[name="navStyle"]').forEach(radio => {
                    radio.checked = radio.value === settings.navStyle;
                });
            }

            // Reset to defaults
            function resetSettings() {
                currentSettings = { ...DEFAULT_SETTINGS };
                saveSettings();
                applySettings();
                showToast('Settings reset to defaults', 'info');
            }

            // Export settings
            function exportSettings() {
                const exportData = {
                    version: '1.0',
                    timestamp: new Date().toISOString(),
                    settings: currentSettings
                };
                return exportData;
            }

            // Apply preset configurations
            function applyPreset(presetName) {
                const presets = {
                    corporate: { theme: 'light', accentColor: 'blue', navStyle: 'gradient' },
                    modern: { theme: 'dark', accentColor: 'purple', navStyle: 'solid' },
                    nature: { theme: 'light', accentColor: 'green', navStyle: 'gradient' },
                    sunset: { theme: 'light', accentColor: 'orange', navStyle: 'gradient' },
                    ocean: { theme: 'light', accentColor: 'teal', navStyle: 'gradient' },
                    romance: { theme: 'light', accentColor: 'pink', navStyle: 'gradient' }
                };
                
                const preset = presets[presetName];
                if (preset) {
                    const newSettings = { ...currentSettings, ...preset };
                    currentSettings = newSettings;
                    applySettings(newSettings);
                    showToast(`${presetName.charAt(0).toUpperCase() + presetName.slice(1)} preset applied!`, 'success');
                }
            }

            // Get current settings
            function getSettings() {
                return { ...currentSettings };
            }

            // Public API
            return {
                loadSettings,
                saveSettings,
                applySettings,
                resetSettings,
                exportSettings,
                applyPreset,
                getSettings,
                applyTheme,
                applyAccentColor,
                DEFAULT_SETTINGS,
                COLOR_PALETTE
            };
        })();

        // Enhanced JavaScript functions
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize settings manager
            window.adminSettingsManager.loadSettings();
            window.adminSettingsManager.applySettings();

            // Setup event listeners for settings
            setupSettingsEventListeners();

            console.log('Admin settings system initialized successfully');
        });

        function setupSettingsEventListeners() {
            // Theme selection
            document.querySelectorAll('.theme-option').forEach(button => {
                button.addEventListener('click', function() {
                    const theme = this.dataset.theme;
                    window.adminSettingsManager.applyTheme(theme);
                    window.adminSettingsManager.saveSettings({ theme });
                    
                    document.querySelectorAll('.theme-option').forEach(el => el.classList.remove('border-blue-500'));
                    this.classList.add('border-blue-500');
                    
                    showToast('Theme updated successfully', 'success');
                });
            });

            // Color selection
            document.querySelectorAll('.color-option').forEach(button => {
                button.addEventListener('click', function() {
                    const color = this.dataset.color;
                    window.adminSettingsManager.applyAccentColor(color);
                    window.adminSettingsManager.saveSettings({ accentColor: color });
                    
                    document.querySelectorAll('.color-option').forEach(el => el.classList.remove('active'));
                    this.classList.add('active');
                    
                    showToast('Accent color updated successfully', 'success');
                });
            });

            // Navigation style
            document.querySelectorAll('input[name="navStyle"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    if (this.checked) {
                        document.documentElement.setAttribute('data-nav-style', this.value);
                        window.adminSettingsManager.saveSettings({ navStyle: this.value });
                        showToast('Navigation style updated', 'success');
                    }
                });
            });

            // Other settings
            const settingElements = ['dashboardLayout', 'autoClose', 'showBadges', 'compactView', 'showQuickActions', 'desktopNotifications', 'soundAlerts', 'emailSummaries', 'refreshRate', 'itemsPerPage'];
            
            settingElements.forEach(id => {
                const element = document.getElementById(id);
                if (element) {
                    element.addEventListener('change', function() {
                        const value = element.type === 'checkbox' ? element.checked : element.value;
                        const update = {};
                        update[id] = value;
                        window.adminSettingsManager.saveSettings(update);
                        
                        // Apply layout changes immediately
                        if (id === 'dashboardLayout') {
                            document.documentElement.setAttribute('data-layout', value);
                        }
                        
                        showToast('Setting updated', 'success');
                    });
                }
            });
        }

        // Enhanced theme application function
        function applyThemeToDocument(theme) {
            window.adminSettingsManager.applyTheme(theme);
        }

        // Drawer and modal functions
        function toggleAdminDrawer() {
            const drawer = document.getElementById('adminDrawer');
            const overlay = document.getElementById('overlay');
            const userDrawer = document.getElementById('userDrawer');

            // Close user drawer if open
            if (userDrawer && !userDrawer.classList.contains('translate-x-full')) {
                userDrawer.classList.add('translate-x-full');
            }

            if (drawer.classList.contains('translate-x-full')) {
                drawer.classList.remove('translate-x-full');
                overlay.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            } else {
                drawer.classList.add('translate-x-full');
                overlay.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        }

        function toggleUserDrawer() {
            const drawer = document.getElementById('userDrawer');
            const overlay = document.getElementById('overlay');
            const adminDrawer = document.getElementById('adminDrawer');

            // Close admin drawer if open
            if (adminDrawer && !adminDrawer.classList.contains('translate-x-full')) {
                adminDrawer.classList.add('translate-x-full');
            }

            if (drawer.classList.contains('translate-x-full')) {
                drawer.classList.remove('translate-x-full');
                overlay.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            } else {
                drawer.classList.add('translate-x-full');
                overlay.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        }

        function toggleSettingsModal() {
            const modal = document.getElementById('settingsModal');
            const overlay = document.getElementById('overlay');

            if (modal.classList.contains('hidden')) {
                closeAllDrawers();
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            } else {
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        }

        function closeAllDrawers() {
            const adminDrawer = document.getElementById('adminDrawer');
            const userDrawer = document.getElementById('userDrawer');
            const overlay = document.getElementById('overlay');
            const settingsModal = document.getElementById('settingsModal');

            if (adminDrawer)
                adminDrawer.classList.add('translate-x-full');
            if (userDrawer)
                userDrawer.classList.add('translate-x-full');
            if (settingsModal)
                settingsModal.classList.add('hidden');
            if (overlay)
                overlay.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Close drawers when pressing Escape key
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeAllDrawers();
            }
        });

        // ========== Quick Dark/Light Mode Toggle ==========
        function toggleAdminDarkMode() {
            const html = document.documentElement;
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('adminTheme', newTheme);
            updateDarkModeIcon(newTheme);

            // Sync with the settings manager if available
            if (window.adminSettingsManager) {
                window.adminSettingsManager.applyTheme(newTheme);
                window.adminSettingsManager.saveSettings({ theme: newTheme });
            }
        }

        function updateDarkModeIcon(theme) {
            const darkIcon = document.getElementById('adminDarkIcon');
            const lightIcon = document.getElementById('adminLightIcon');
            if (!darkIcon || !lightIcon) return;

            if (theme === 'dark') {
                darkIcon.classList.add('hidden');
                lightIcon.classList.remove('hidden');
            } else {
                darkIcon.classList.remove('hidden');
                lightIcon.classList.add('hidden');
            }
        }

        // Set correct icon on page load
        (function() {
            const theme = localStorage.getItem('adminTheme') || 'light';
            updateDarkModeIcon(theme === 'auto'
                ? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
                : theme
            );
        })();

        // Enhanced Settings Functions
        function setTheme(theme) {
            window.adminSettingsManager.applyTheme(theme);
            window.adminSettingsManager.saveSettings({ theme });
            showToast('Theme updated successfully', 'success');
        }

        function setAccentColor(color) {
            window.adminSettingsManager.applyAccentColor(color);
            window.adminSettingsManager.saveSettings({ accentColor: color });
            showToast('Accent color updated successfully', 'success');
        }

        function saveSettings() {
            // Collect all form data
            const settings = {
                theme: window.adminSettingsManager.getSettings().theme,
                accentColor: window.adminSettingsManager.getSettings().accentColor,
                navStyle: document.querySelector('input[name="navStyle"]:checked')?.value || 'gradient',
            };

            // Save all settings
            window.adminSettingsManager.saveSettings(settings);
            window.adminSettingsManager.applySettings(settings);

            showToast('Settings saved successfully!', 'success');
            toggleSettingsModal();
        }

        function resetSettings() {
            if (confirm('Are you sure you want to reset all settings to defaults?')) {
                window.adminSettingsManager.resetSettings();
                showToast('Settings reset to defaults', 'info');
            }
        }

        function exportSettings() {
            const settings = window.adminSettingsManager.exportSettings();
            const dataStr = JSON.stringify(settings, null, 2);
            const dataBlob = new Blob([dataStr], {type: 'application/json'});

            const link = document.createElement('a');
            link.href = URL.createObjectURL(dataBlob);
            link.download = `admin-layout-settings-${new Date().toISOString().split('T')[0]}.json`;
            link.click();

            showToast('Settings exported successfully!', 'success');
        }

        function applyPreset(presetName) {
            window.adminSettingsManager.applyPreset(presetName);
        }

        // ========== Email Testing Mode Functions ==========
        function loadEmailTestingSettings() {
            const badge = document.getElementById('emailTestingBadge');
            const statusContent = document.getElementById('emailTestingStatusContent');
            if (!statusContent) return; // Not on admin page

            fetch('{{ route("admin.settings.email") }}', {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            })
            .then(r => r.json())
            .then(data => {
                document.getElementById('mailTestingMode').checked = data.mail_testing_mode;
                document.getElementById('mailTestingEmail').value = data.mail_testing_email || '';

                if (data.mail_testing_mode) {
                    badge.classList.remove('hidden');
                    statusContent.innerHTML = `<span class="text-orange-600 font-semibold"><i class="fas fa-flask mr-1"></i> ACTIVE</span><br>` +
                        `All emails redirected to: <strong>${data.mail_testing_email}</strong>`;
                } else {
                    badge.classList.add('hidden');
                    statusContent.innerHTML = `<span class="text-green-600 font-semibold"><i class="fas fa-check-circle mr-1"></i> NORMAL</span><br>` +
                        `Emails are being sent to real recipients.`;
                }
            })
            .catch(() => {
                statusContent.innerHTML = '<span class="text-red-500">Failed to load settings.</span>';
            });
        }

        function saveEmailTestingSettings() {
            const enabled = document.getElementById('mailTestingMode').checked;
            const email = document.getElementById('mailTestingEmail').value.trim();
            const alertBox = document.getElementById('emailTestingAlert');

            if (enabled && !email) {
                showEmailAlert('Please enter a test email address before enabling testing mode.', 'error');
                return;
            }

            fetch('{{ route("admin.settings.email.update") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ mail_testing_mode: enabled, mail_testing_email: email })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    showEmailAlert(data.message, 'success');
                    loadEmailTestingSettings();
                    showToast(data.message, 'success');
                } else {
                    showEmailAlert(data.message, 'error');
                }
            })
            .catch(err => {
                showEmailAlert('Failed to save settings. Please try again.', 'error');
            });
        }

        function sendTestEmailNow() {
            const email = document.getElementById('mailTestingEmail').value.trim();
            if (!email) {
                showEmailAlert('Please enter an email address first.', 'error');
                return;
            }

            const btn = event.target.closest('button');
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Sending...';
            btn.disabled = true;

            fetch('{{ route("admin.settings.email.test") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ email: email })
            })
            .then(r => r.json())
            .then(data => {
                showEmailAlert(data.message, data.success ? 'success' : 'error');
                if (data.success) showToast('Test email sent!', 'success');
            })
            .catch(() => {
                showEmailAlert('Failed to send test email.', 'error');
            })
            .finally(() => {
                btn.innerHTML = originalHTML;
                btn.disabled = false;
            });
        }

        function showEmailAlert(message, type) {
            const alertBox = document.getElementById('emailTestingAlert');
            if (!alertBox) return;
            const colors = {
                success: 'background: rgba(34,197,94,0.1); border: 1px solid rgba(34,197,94,0.3); color: #15803d;',
                error: 'background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3); color: #b91c1c;'
            };
            const icons = { success: 'fa-check-circle', error: 'fa-exclamation-circle' };
            alertBox.style.cssText = colors[type] || colors.error;
            alertBox.innerHTML = `<i class="fas ${icons[type] || icons.error} mr-2"></i>${message}`;
            alertBox.classList.remove('hidden');
            setTimeout(() => alertBox.classList.add('hidden'), 6000);
        }

        // Load email testing settings when modal is opened
        const origToggleSettings = toggleSettingsModal;
        toggleSettingsModal = function() {
            origToggleSettings();
            const modal = document.getElementById('settingsModal');
            if (!modal.classList.contains('hidden')) {
                loadEmailTestingSettings();
            }
        };

        // Quick action for running blacklist detection
        function runBlacklistDetection() {
            if (confirm('Run automated blacklist detection? This will scan for suspicious user activity patterns.')) {
                const button = event.target;
                const originalText = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i>Running...';
                button.disabled = true;

                fetch('/admin/blacklist/run-detection', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                showToast(data.message, 'success');
                                setTimeout(() => {
                                    window.location.href = '{{ route("admin.blacklist.index") }}';
                                }, 2000);
                            } else {
                                showToast(data.message || 'Detection failed', 'error');
                            }
                        })
                        .catch(error => {
                            console.error('Detection error:', error);
                            showToast('Error running detection. Please try again.', 'error');
                        })
                        .finally(() => {
                            button.innerHTML = originalText;
                            button.disabled = false;
                        });
            }
        }

        // Toast notification function
        function showToast(message, type) {
            const toast = document.createElement('div');
            const bgColor = type === 'success' ? 'bg-green-500' :
                    type === 'error' ? 'bg-red-500' :
                    type === 'info' ? 'bg-blue-500' : 'bg-gray-500';
            const icon = type === 'success' ? 'fa-check-circle' :
                    type === 'error' ? 'fa-exclamation-circle' :
                    type === 'info' ? 'fa-info-circle' : 'fa-bell';

            toast.className = `fixed top-4 right-4 ${bgColor} text-white px-6 py-3 rounded-lg shadow-lg z-50 flex items-center space-x-2 transform translate-x-full transition-transform duration-300`;
            toast.innerHTML = `<i class="fas ${icon}"></i><span>${message}</span>`;

            document.body.appendChild(toast);

            // Slide in
            setTimeout(() => {
                toast.classList.remove('translate-x-full');
            }, 100);

            // Slide out and remove
            setTimeout(() => {
                toast.classList.add('translate-x-full');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        // Listen for system theme changes
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            const currentSettings = window.adminSettingsManager.getSettings();
            if (currentSettings.theme === 'auto') {
                window.adminSettingsManager.applyTheme('auto');
            }
        });

        function importSettings(event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                try {
                    const data = JSON.parse(e.target.result);
                    if (data.settings) {
                        window.adminSettingsManager.saveSettings(data.settings);
                        window.adminSettingsManager.applySettings(data.settings);
                        showToast('Settings imported successfully!', 'success');
                    } else {
                        throw new Error('Invalid settings file');
                    }
                } catch (error) {
                    showToast('Error importing settings: Invalid file format', 'error');
                }
            };
            reader.readAsText(file);
        }

        function shareSettings() {
            const settings = window.adminSettingsManager.exportSettings();
            const encodedSettings = btoa(JSON.stringify(settings.settings));
            const shareUrl = `${window.location.origin}${window.location.pathname}?settings=${encodedSettings}`;

            if (navigator.share) {
                navigator.share({
                    title: 'Admin Panel Layout Settings',
                    url: shareUrl
                });
            } else {
                navigator.clipboard.writeText(shareUrl).then(() => {
                    showToast('Settings URL copied to clipboard!', 'success');
                });
            }
        }

        function applyCustomCSS() {
            const customCSS = document.getElementById('customCSS')?.value;
            if (!customCSS || !customCSS.trim()) return;

            // Apply custom CSS through settings manager
            window.adminSettingsManager.applyCustomCSS(customCSS);

            // Save custom CSS to localStorage
            localStorage.setItem('adminCustomCSS', customCSS);

            showToast('Custom CSS applied successfully!', 'success');
        }

        // Real-time preview updates
        document.addEventListener('change', function (e) {
            if (e.target.closest('#settingsModal')) {
                updatePreview();
            }
        });

        function updatePreview() {
            const settings = window.adminSettingsManager.getSettings();
            const palette = window.adminSettingsManager.COLOR_PALETTE[settings.accentColor];

            // Update preview navigation
            const previewNav = document.querySelector('.preview-nav');
            if (previewNav && palette) {
                previewNav.style.background = palette.gradient;
            }

            // Update preview buttons
            const primaryButtons = document.querySelectorAll('[style*="var(--admin-primary"]');
            primaryButtons.forEach(button => {
                if (palette) {
                    button.style.background = palette.primary;
                }
            });
        }

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey || e.metaKey) {
                switch (e.key) {
                    case 's':
                        e.preventDefault();
                        saveSettings();
                        break;
                    case 'r':
                        e.preventDefault();
                        resetSettings();
                        break;
                    case 'e':
                        e.preventDefault();
                        exportSettings();
                        break;
                }
            }
        });

        // Check for shared settings in URL on page load
        document.addEventListener('DOMContentLoaded', function () {
            const urlParams = new URLSearchParams(window.location.search);
            const sharedSettings = urlParams.get('settings');
            if (sharedSettings) {
                try {
                    const settings = JSON.parse(atob(sharedSettings));
                    window.adminSettingsManager.saveSettings(settings);
                    window.adminSettingsManager.applySettings(settings);
                    showToast('Shared settings applied!', 'success');
                    // Clean URL
                    window.history.replaceState({}, document.title, window.location.pathname);
                } catch (error) {
                    console.error('Error applying shared settings:', error);
                }
            }
        });
        
        
        // Quick agent status toggle
                        async function toggleAgentStatus() {
                            const btn = document.getElementById('agent-status-btn');
                            const isOnline = btn.textContent.trim() === 'Go Offline';
                            
                            try {
                                const response = await fetch('/admin/livechat/availability', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                    },
                                    body: JSON.stringify({
                                        status: isOnline ? 'offline' : 'online'
                                    })
                                });

                                const data = await response.json();
                                
                                if (data.success) {
                                    btn.textContent = isOnline ? 'Go Online' : 'Go Offline';
                                    btn.className = isOnline ? 
                                        'text-xs px-2 py-1 rounded transition-colors bg-green-600 text-white' :
                                        'text-xs px-2 py-1 rounded transition-colors bg-red-600 text-white';
                                    
                                    // Refresh page to update counters
                                    setTimeout(() => location.reload(), 1000);
                                }
                            } catch (error) {
                                console.error('Error toggling status:', error);
                            }
                        }

                        // Load current agent status on page load
                        document.addEventListener('DOMContentLoaded', async () => {
                            try {
                                const response = await fetch('/admin/livechat/get-availability');
                                const data = await response.json();
                                
                                if (data.success && data.availability) {
                                    const btn = document.getElementById('agent-status-btn');
                                    const isOnline = data.availability.status === 'online';
                                    
                                    btn.textContent = isOnline ? 'Go Offline' : 'Go Online';
                                    btn.className = isOnline ? 
                                        'text-xs px-2 py-1 rounded transition-colors bg-red-600 text-white' :
                                        'text-xs px-2 py-1 rounded transition-colors bg-green-600 text-white';
                                }
                            } catch (error) {
                                console.error('Error loading agent status:', error);
                            }
                        });
    </script>

    <style>
        /* Enhanced styles for the admin layout */
        .admin-notification-item {
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .admin-notification-item:hover {
            background-color: #f8fafc;
            transform: translateX(2px);
        }

        /* Dark mode hover states */
        [data-theme="dark"] .admin-notification-item:hover {
            background-color: #374151;
        }

        [data-theme="dark"] .hover\:bg-gray-100:hover {
            background-color: var(--bg-primary) !important;
        }

        [data-theme="dark"] .hover\:bg-blue-50:hover {
            background-color: #1e3a8a !important;
        }

        [data-theme="dark"] .hover\:bg-teal-50:hover {
            background-color: #134e4a !important;
        }

        [data-theme="dark"] .hover\:bg-purple-50:hover {
            background-color: #581c87 !important;
        }

        [data-theme="dark"] .hover\:bg-green-50:hover {
            background-color: #14532d !important;
        }

        [data-theme="dark"] .hover\:bg-yellow-50:hover {
            background-color: #92400e !important;
        }

        [data-theme="dark"] .hover\:bg-red-50:hover {
            background-color: #991b1b !important;
        }

        [data-theme="dark"] .hover\:bg-orange-50:hover {
            background-color: #9a3412 !important;
        }

        [data-theme="dark"] .hover\:bg-indigo-50:hover {
            background-color: #3730a3 !important;
        }

        /* Enhanced dropdown styles */
        .group:hover .group-hover\:opacity-100 {
            animation: dropdownSlide 0.2s ease-out;
        }

        @keyframes dropdownSlide {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Notification badges animation */
        .animate-pulse {
            animation: badgePulse 2s ease-in-out infinite;
        }

        @keyframes badgePulse {
            0%, 100% {
                opacity: 1;
                transform: scale(1);
            }
            50% {
                opacity: 0.8;
                transform: scale(1.05);
            }
        }

        /* Border highlight for important items */
        .border-l-2 {
            border-left-width: 3px;
        }

        /* Custom scrollbar for drawer */
        #adminDrawer::-webkit-scrollbar {
            width: 6px;
        }

        #adminDrawer::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        [data-theme="dark"] #adminDrawer::-webkit-scrollbar-track {
            background: #374151;
        }

        #adminDrawer::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        [data-theme="dark"] #adminDrawer::-webkit-scrollbar-thumb {
            background: #6b7280;
        }

        #adminDrawer::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        [data-theme="dark"] #adminDrawer::-webkit-scrollbar-thumb:hover {
            background: #9ca3af;
        }

        /* Modal animation */
        #settingsModal {
            animation: modalSlideIn 0.3s ease-out;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Color picker hover effects */
        .color-option:hover {
            transform: scale(1.1);
            transition: transform 0.2s ease;
        }

        /* Enhanced card styles */
        .theme-option:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        [data-theme="dark"] .theme-option:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            #adminDrawer {
                width: 320px;
            }

            #settingsModal .max-w-6xl {
                max-width: 95vw;
            }

            #settingsModal .grid-cols-2 {
                grid-template-columns: 1fr;
            }
        }

        /* Quick action button improvements */
        .grid.grid-cols-2.gap-2 button,
        .grid.grid-cols-2.gap-2 a {
            transition: all 0.2s ease;
        }

        .grid.grid-cols-2.gap-2 button:hover,
        .grid.grid-cols-2.gap-2 a:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        /* Badge styling improvements */
        .bg-yellow-100.text-yellow-800,
        .bg-red-100.text-red-800,
        .bg-purple-100.text-purple-800 {
            font-weight: 600;
            font-size: 0.75rem;
            padding: 2px 8px;
            border-radius: 9999px;
            min-width: 20px;
            text-align: center;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Section headers in drawer */
        .text-xs.font-semibold.uppercase.tracking-wide {
            letter-spacing: 0.05em;
            font-weight: 700;
            margin-bottom: 0.75rem;
            padding-bottom: 0.25rem;
            border-bottom: 1px solid var(--border-color);
        }

        /* Loading state for buttons */
        .fa-spinner.fa-spin {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }

        /* Toast notification positioning */
        .fixed.top-4.right-4 {
            z-index: 9999;
        }

        /* Enhanced focus states */
        button:focus,
        select:focus,
        input:focus {
            outline: 2px solid transparent;
            outline-offset: 2px;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        [data-theme="dark"] button:focus,
        [data-theme="dark"] select:focus,
        [data-theme="dark"] input:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }

        /* Smooth transitions for all interactive elements */
        a, button, select, input, .nav-card, .stat-card {
            transition: all 0.2s ease;
        }

        /* Enhanced styles for the settings modal */
        .preset-option:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        /* Animation for modal */
        #settingsModal {
            animation: modalFadeIn 0.3s ease-out;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Preview section styles */
        .preview-nav {
            transition: background 0.3s ease;
        }

        /* Custom scrollbar for modal content */
        #settingsModal .overflow-y-auto::-webkit-scrollbar {
            width: 8px;
        }

        #settingsModal .overflow-y-auto::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        [data-theme="dark"] #settingsModal .overflow-y-auto::-webkit-scrollbar-track {
            background: #374151;
        }

        #settingsModal .overflow-y-auto::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        [data-theme="dark"] #settingsModal .overflow-y-auto::-webkit-scrollbar-thumb {
            background: #6b7280;
        }

        #settingsModal .overflow-y-auto::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Focus states for accessibility */
        .theme-option:focus,
        .color-option:focus,
        .preset-option:focus {
            outline: 2px solid var(--admin-primary, #3b82f6);
            outline-offset: 2px;
        }

        /* High contrast mode */
        [data-setting="highContrast"]:checked ~ body {
            filter: contrast(150%);
        }

        /* Large text mode */
        [data-setting="largeText"]:checked ~ body {
            font-size: 1.125em;
        }

        /* Reduced animations */
        [data-setting="reduceAnimations"]:checked ~ body * {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
        }
    </style>

    <!-- Toast Notification System -->
    <div id="toast-container" style="position: fixed; top: 1rem; right: 1rem; z-index: 99999; display: flex; flex-direction: column; gap: 0.5rem; max-width: 380px; pointer-events: none;"></div>
    <script>
    function showToast(message, type, duration) {
        type = type || 'info';
        duration = duration || 4000;
        var container = document.getElementById('toast-container');
        var toast = document.createElement('div');
        var colors = { success: '#22c55e', error: '#ef4444', warning: '#eab308', info: 'var(--admin-accent, #3b82f6)' };
        var icons = { success: 'fa-check-circle', error: 'fa-exclamation-circle', warning: 'fa-exclamation-triangle', info: 'fa-info-circle' };
        var bg = colors[type] || colors.info;
        toast.style.cssText = 'pointer-events:auto;background:' + bg + ';color:#fff;padding:0.75rem 1.25rem;border-radius:0.5rem;box-shadow:0 10px 15px rgba(0,0,0,0.15);display:flex;align-items:center;gap:0.75rem;font-size:0.875rem;font-weight:500;transform:translateX(120%);transition:transform 0.3s ease-out;position:relative;overflow:hidden;';
        if (type === 'warning') toast.style.color = '#1e293b';
        toast.innerHTML = '<i class="fas ' + (icons[type] || icons.info) + '"></i><span style="flex:1;">' + message + '</span><button onclick="this.parentElement.remove()" style="opacity:0.7;cursor:pointer;background:none;border:none;color:inherit;margin-left:0.5rem;"><i class="fas fa-times" style="font-size:0.7rem;"></i></button>';
        var progress = document.createElement('div');
        progress.style.cssText = 'position:absolute;bottom:0;left:0;height:2px;background:rgba(255,255,255,0.4);width:100%;transition:width ' + duration + 'ms linear;border-radius:0 0 0.5rem 0.5rem;';
        toast.appendChild(progress);
        container.appendChild(toast);
        requestAnimationFrame(function() {
            toast.style.transform = 'translateX(0)';
            progress.style.width = '0%';
        });
        setTimeout(function() {
            toast.style.transform = 'translateX(120%)';
            setTimeout(function() { toast.remove(); }, 300);
        }, duration);
    }

    document.addEventListener('DOMContentLoaded', function() {
        @if(session('success'))
            showToast(@json(session('success')), 'success');
        @endif
        @if(session('error'))
            showToast(@json(session('error')), 'error');
        @endif
        @if(session('warning'))
            showToast(@json(session('warning')), 'warning');
        @endif
        @if(session('info'))
            showToast(@json(session('info')), 'info');
        @endif
    });
    </script>

</body>
</html>