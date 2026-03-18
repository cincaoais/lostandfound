<!DOCTYPE html>
<html lang="en" class="">
    <head>
        <meta charset="UTF-8">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>@yield('title', 'Secure Lost & Found System')</title>
        <!-- Dark mode: apply before render to prevent flash -->
        <script>
            if (localStorage.getItem('darkMode') === 'true') {
                document.documentElement.classList.add('dark');
            }
        </script>
        <!-- Tailwind CSS -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = { darkMode: 'class' }
        </script>
        <!-- Font Awesome -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
        <!-- Leaflet.js for interactive maps (free, no API key) -->
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    </head>

    <body class="bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200 transition-colors duration-200">



        @php
        use Illuminate\Support\Facades\Auth;
        use Illuminate\Support\Facades\Log;
        use Illuminate\Support\Str; 
        use App\Http\Controllers\ItemController;
        use App\Models\Notification;
        use Carbon\Carbon;

        // Initialize notification variables
        $adminNotificationCount = 0;
        $userNotificationCount = 0;
        $recentNotifications = collect();
        $notificationCount = 0;

        // Only load notifications for regular users (not admins)
        if (Auth::check() && !Auth::guard('admin')->check()) {
        // For regular users, get their personal notifications
        try {
        // FIXED: Only count unread notifications for badge
        $userNotificationCount = Notification::where('userID', Auth::user()->userID)
        ->where('is_read', false) // Only count unread for badge
        ->where('timestamp', '>=', Carbon::now()->subDays(30))
        ->count();

        // FIXED: Show BOTH read and unread notifications in dropdown (last 10)
        $recentNotifications = Notification::where('userID', Auth::user()->userID)
        ->where('timestamp', '>=', Carbon::now()->subDays(30)) // Show notifications from last 30 days
        ->orderBy('is_read', 'asc') // Show unread first
        ->orderBy('timestamp', 'desc') // Then by newest
        ->limit(10) // Show last 10 notifications
        ->get();

        $notificationCount = $userNotificationCount; // Badge count = unread only
        } catch (\Exception $e) {
        Log::error('Failed to get user notifications: ' . $e->getMessage());
        }
        }
        @endphp
        <!-- Header -->
        <header class="bg-white shadow-md py-4 px-6 flex justify-between items-center relative dark:bg-gray-800 dark:shadow-gray-700/30">
            <div class="text-2xl font-bold text-blue-700">
                <a href="{{ url('/') }}">Secure Lost & Found</a>
            </div>

            <!-- Mobile Hamburger Button -->
            <button id="mobileMenuBtn" onclick="document.getElementById('mobileMenu').classList.toggle('hidden')"
                    class="md:hidden p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors text-gray-700 dark:text-gray-200">
                <i class="fas fa-bars text-xl"></i>
            </button>

            <!-- Center Navigation (Desktop) -->
<div class="hidden md:flex items-center space-x-6">
    <!-- Report Lost Item -->
    @auth
    <a href="{{ route('items.create', ['type' => 'lost']) }}"
       class="flex items-center space-x-1 text-red-600 hover:text-red-800 font-medium transition-colors">
        <i class="fas fa-search"></i>
        <span>Report Lost</span>
    </a>
    @else
    <button onclick="showLoginPrompt('Report Lost Item')"
            class="flex items-center space-x-1 text-gray-400 dark:text-gray-500 cursor-pointer hover:text-red-600 font-medium transition-colors">
        <i class="fas fa-search"></i>
        <span>Report Lost</span>
    </button>
    @endauth

    <!-- Report Found Item -->
    @auth
    <a href="{{ route('items.create', ['type' => 'found']) }}"
       class="flex items-center space-x-1 text-green-600 hover:text-green-800 font-medium transition-colors">
        <i class="fas fa-box-open"></i>
        <span>Report Found</span>
    </a>
    @else
    <button onclick="showLoginPrompt('Report Found Item')"
            class="flex items-center space-x-1 text-gray-400 dark:text-gray-500 cursor-pointer hover:text-green-600 font-medium transition-colors">
        <i class="fas fa-box-open"></i>
        <span>Report Found</span>
    </button>
    @endauth

    <!-- Browse Lost Items - NOW PUBLIC -->
    <a href="{{ route('items.lost') }}"
       class="flex items-center space-x-1 text-gray-700 dark:text-gray-200 hover:text-blue-600 font-medium transition-colors">
        <i class="fas fa-list"></i>
        <span>Lost Items</span>
    </a>

    <!-- Browse Found Items - NOW PUBLIC -->
    <a href="{{ route('items.found') }}"
       class="flex items-center space-x-1 text-gray-700 dark:text-gray-200 hover:text-blue-600 font-medium transition-colors">
        <i class="fas fa-check-circle"></i>
        <span>Found Items</span>
    </a>

    <!-- Rewards - REQUIRES LOGIN -->
    @auth
    <a href="{{ route('rewards') }}"
       class="flex items-center space-x-1 text-gray-700 dark:text-gray-200 hover:text-blue-600 font-medium transition-colors">
        <i class="fas fa-gift"></i>
        <span>Rewards</span>
    </a>
    @else
    <button onclick="showLoginPrompt('access Rewards')"
            class="flex items-center space-x-1 text-gray-400 dark:text-gray-500 cursor-pointer hover:text-blue-600 font-medium transition-colors">
        <i class="fas fa-gift"></i>
        <span>Rewards</span>
    </button>
    @endauth

    <!-- Complaints - REQUIRES LOGIN -->
    @auth
    <a href="{{ route('complaints') }}"
       class="flex items-center space-x-1 text-gray-700 dark:text-gray-200 hover:text-blue-600 font-medium transition-colors">
        <i class="fas fa-exclamation-triangle"></i>
        <span>Complaints</span>
    </a>
    @else
    <button onclick="showLoginPrompt('submit Complaints')"
            class="flex items-center space-x-1 text-gray-400 dark:text-gray-500 cursor-pointer hover:text-blue-600 font-medium transition-colors">
        <i class="fas fa-exclamation-triangle"></i>
        <span>Complaints</span>
    </button>
    @endauth

    <!-- Chatbot - REQUIRES LOGIN -->
    @auth
    <a href="{{ route('chatbot') }}"
       class="flex items-center space-x-1 text-gray-700 dark:text-gray-200 hover:text-blue-600 font-medium transition-colors">
        <i class="fas fa-robot"></i>
        <span>AI Assistant</span>
    </a>
    @else
    <button onclick="showLoginPrompt('use AI Assistant')"
            class="flex items-center space-x-1 text-gray-400 dark:text-gray-500 cursor-pointer hover:text-blue-600 font-medium transition-colors">
        <i class="fas fa-robot"></i>
        <span>AI Assistant</span>
    </button>
    @endauth
</div>

            <div class="flex items-center space-x-4">

                <!-- Dark Mode Toggle -->
                <button onclick="toggleDarkMode()" id="darkModeToggle"
                        class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors text-gray-600 dark:text-gray-300"
                        title="Toggle dark mode">
                    <i class="fas fa-moon text-lg dark:hidden"></i>
                    <i class="fas fa-sun text-lg hidden dark:inline text-yellow-400"></i>
                </button>

                <!-- Dynamic Notification Bell -->
                @if(Auth::check() && !Auth::guard('admin')->check())
                <div class="relative" id="notificationContainer">
                    <button id="notificationButton"
                            class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors relative"
                            title="My Notifications">
                        <i class="fas fa-bell text-lg {{ $notificationCount > 0 ? 'text-blue-600' : 'text-gray-600' }}"></i>
                        @if($notificationCount > 0)
                        <span id="notificationBadge" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full min-w-[20px] h-5 flex items-center justify-center px-1">
                            {{ $notificationCount > 99 ? '99+' : $notificationCount }}
                        </span>
                        @endif
                    </button>

                    <!-- Enhanced Notification Dropdown -->
                    <div id="notificationDropdown"
                         class="hidden absolute right-0 mt-2 w-96 bg-white dark:bg-gray-800 rounded-lg shadow-xl dark:shadow-gray-900/50 border border-gray-200 dark:border-gray-700 z-[9999] max-h-96 overflow-hidden">

                        <!-- Header -->
                        <div class="p-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                            <div class="flex justify-between items-center">
                                <h3 class="font-semibold text-gray-800 dark:text-gray-100">My Notifications</h3>
                                @if($notificationCount > 0)
                                <span class="text-sm text-gray-500 dark:text-gray-400">{{ $notificationCount }} new</span>
                                @endif
                            </div>
                        </div>

                        <!-- Notifications List -->
                        <div class="max-h-64 overflow-y-auto" id="notificationsList">
                            @if($recentNotifications->count() > 0)
                            @foreach($recentNotifications as $notification)
                            <div class="notification-item border-b border-gray-100 dark:border-gray-700 transition-colors
                                 {{ $notification->is_read ? 'read-notification opacity-50 cursor-not-allowed' : 'hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer' }}
                                 {{ str_contains($notification->message, 'EMERGENCY') ? 'emergency-notification' : '' }}"
                                 data-notification-id="{{ $notification->id }}"
                                 data-is-read="{{ $notification->is_read ? 'true' : 'false' }}">

                                <div class="p-4">
                                    <div class="flex items-start space-x-3">
                                        <!-- Notification Icon -->
                                        <div class="flex-shrink-0">
                                            @if(str_contains($notification->message, 'EMERGENCY'))
                                            <div class="w-8 h-8 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center {{ !$notification->is_read ? 'animate-pulse' : '' }}">
                                                <i class="fas fa-exclamation-triangle text-red-600 text-sm"></i>
                                            </div>
                                            @elseif(str_contains($notification->message, 'Lost'))
                                            <div class="w-8 h-8 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center">
                                                <i class="fas fa-search text-red-600 text-sm"></i>
                                            </div>
                                            @elseif(str_contains($notification->message, 'Found'))
                                            <div class="w-8 h-8 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center">
                                                <i class="fas fa-box-open text-green-600 text-sm"></i>
                                            </div>
                                            @else
                                            <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center">
                                                <i class="fas fa-info text-blue-600 text-sm"></i>
                                            </div>
                                            @endif
                                        </div>

                                        <!-- Notification Content -->
                                        <div class="flex-1 min-w-0">
                                            @if(str_contains($notification->message, 'EMERGENCY'))
                                            <!-- Emergency Notification Style -->
                                            <div class="bg-red-50 border border-red-200 rounded-md p-2 mb-2 {{ $notification->is_read ? 'opacity-60' : '' }}">
                                                <div class="flex items-center">
                                                    <i class="fas fa-exclamation-triangle text-red-600 mr-2"></i>
                                                    <span class="text-xs font-bold text-red-800 uppercase">Emergency Alert</span>
                                                    @if($notification->is_read)
                                                    <span class="ml-auto text-xs text-gray-500">
                                                        <i class="fas fa-check mr-1"></i>Read
                                                    </span>
                                                    @endif
                                                </div>
                                            </div>
                                            <p class="text-sm {{ $notification->is_read ? 'text-gray-500' : 'text-red-800' }} font-medium leading-tight">
                                                {{ $notification->message }}
                                            </p>
                                            @else
                                            <!-- Regular Notification Style -->
                                            <p class="text-sm {{ $notification->is_read ? 'text-gray-500' : 'text-gray-800 hover:text-blue-600' }} leading-tight transition-colors">
                                                {{ $notification->message }}
                                            </p>
                                            @endif

                                            <!-- Additional Info -->
                                            <div class="flex items-center justify-between mt-2">
                                                <p class="text-xs text-gray-500">
                                                    {{ $notification->timestamp ? $notification->timestamp->diffForHumans() : 'Just now' }}
                                                </p>

                                                @php
                                                $data = is_array($notification->data)
                                                ? $notification->data
                                                : json_decode($notification->data ?? '{}', true);
                                                @endphp
                                                @if(isset($data['user_name']))
                                                <p class="text-xs text-gray-400">
                                                    by {{ $data['user_name'] }}
                                                </p>
                                                @endif
                                            </div>

                                            <!-- Status indicators -->
                                            @if($notification->is_read)
                                            <div class="flex items-center mt-1">
                                                <span class="w-2 h-2 bg-gray-400 rounded-full mr-2"></span>
                                                <span class="text-xs text-gray-500 font-medium">
                                                    <i class="fas fa-check mr-1"></i>Read
                                                </span>
                                            </div>
                                            @elseif(str_contains($notification->message, 'EMERGENCY'))
                                            <div class="flex items-center mt-1">
                                                <span class="w-2 h-2 bg-red-500 rounded-full mr-2 animate-pulse"></span>
                                                <span class="text-xs text-red-600 font-medium">Emergency Alert - No action required</span>
                                            </div>
                                            @else
                                            <div class="flex items-center mt-1">
                                                <span class="w-2 h-2 bg-blue-500 rounded-full mr-2"></span>
                                                <span class="text-xs text-blue-600 font-medium">Click to view item</span>
                                            </div>
                                            @endif
                                        </div>

                                        <!-- Quick action button - only show for unread notifications -->
                                        @if(!$notification->is_read)
                                        <div class="flex-shrink-0">
                                            <button class="text-gray-400 dark:text-gray-500 hover:text-blue-600 p-1 mark-read-btn"
                                                    data-notification-id="{{ $notification->id }}"
                                                    title="Mark as read">
                                                <i class="fas fa-check text-xs"></i>
                                            </button>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                            @else
                            <div class="p-8 text-center text-gray-500 dark:text-gray-400">
                                <i class="fas fa-bell-slash text-3xl mb-3 text-gray-300 dark:text-gray-600"></i>
                                <p class="text-sm">No notifications</p>
                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">You're all caught up!</p>
                            </div>
                            @endif
                        </div>

                        <!-- Footer - Updated to show only when there are unread notifications -->
                        @if($notificationCount > 0)
                        <div class="p-3 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                            <div class="flex justify-center">
                                <button id="markAllReadBtn"
                                        class="w-full text-center text-sm text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-white font-medium py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                    <i class="fas fa-check-double mr-2"></i>Mark All Read ({{ $notificationCount }})
                                </button>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                @else
                <!-- Show notification icon for non-authenticated users (disabled state) -->
                <div class="relative">
                    <button class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors opacity-50 cursor-not-allowed"
                            title="{{ Auth::guard('admin')->check() ? 'Admin notifications in admin panel' : 'Login to view notifications' }}">
                        <i class="fas fa-bell text-lg text-gray-400 dark:text-gray-500"></i>
                    </button>
                </div>
                @endif

                <!-- Admin Login/Profile -->
                <div class="relative">
                    @if(\Illuminate\Support\Facades\Auth::guard('admin')->check())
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
                    @if(\Illuminate\Support\Facades\Auth::check())
                    <!-- User Profile Button -->
                    <button onclick="toggleUserDrawer()" 
                            class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center text-white hover:bg-green-600 relative"
                            title="User Profile">
                        <i class="fas fa-user"></i>
                        <span class="absolute -top-1 -right-1 w-3 h-3 bg-green-400 rounded-full border-2 border-white"></span>
                    </button>
                    @else
                    <!-- User Login Button -->
                    <a href="{{ route('user.login') }}"
                       class="w-10 h-10 bg-teal-500 rounded-full flex items-center justify-center text-white hover:bg-teal-600"
                       title="User Login">
                        <i class="fas fa-user"></i>
                    </a>
                    @endif
                </div>
            </div>
        </header>

        <!-- Mobile Navigation Menu -->
        <div id="mobileMenu" class="hidden md:hidden bg-white border-b border-gray-200 shadow-lg dark:bg-gray-800 dark:border-gray-700">
            <nav class="flex flex-col px-4 py-3 space-y-1">
                @auth
                <a href="{{ route('items.create', ['type' => 'lost']) }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-red-600 hover:bg-red-50 font-medium transition-colors">
                    <i class="fas fa-search w-5 text-center"></i><span>Report Lost</span>
                </a>
                <a href="{{ route('items.create', ['type' => 'found']) }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-green-600 hover:bg-green-50 font-medium transition-colors">
                    <i class="fas fa-box-open w-5 text-center"></i><span>Report Found</span>
                </a>
                @else
                <button onclick="showLoginPrompt('Report Lost Item')" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-gray-400 dark:text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-700 font-medium transition-colors text-left">
                    <i class="fas fa-search w-5 text-center"></i><span>Report Lost</span>
                </button>
                <button onclick="showLoginPrompt('Report Found Item')" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-gray-400 dark:text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-700 font-medium transition-colors text-left">
                    <i class="fas fa-box-open w-5 text-center"></i><span>Report Found</span>
                </button>
                @endauth

                <div class="border-t border-gray-100 dark:border-gray-700 my-1"></div>

                <a href="{{ route('items.lost') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 font-medium transition-colors">
                    <i class="fas fa-list w-5 text-center"></i><span>Lost Items</span>
                </a>
                <a href="{{ route('items.found') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 font-medium transition-colors">
                    <i class="fas fa-check-circle w-5 text-center"></i><span>Found Items</span>
                </a>

                <div class="border-t border-gray-100 dark:border-gray-700 my-1"></div>

                @auth
                <a href="{{ route('rewards') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 font-medium transition-colors">
                    <i class="fas fa-gift w-5 text-center"></i><span>Rewards</span>
                </a>
                <a href="{{ route('complaints') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 font-medium transition-colors">
                    <i class="fas fa-exclamation-triangle w-5 text-center"></i><span>Complaints</span>
                </a>
                <a href="{{ route('chatbot') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 font-medium transition-colors">
                    <i class="fas fa-robot w-5 text-center"></i><span>AI Assistant</span>
                </a>
                @else
                <button onclick="showLoginPrompt('access Rewards')" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-gray-400 dark:text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-700 font-medium transition-colors text-left">
                    <i class="fas fa-gift w-5 text-center"></i><span>Rewards</span>
                </button>
                <button onclick="showLoginPrompt('submit Complaints')" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-gray-400 dark:text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-700 font-medium transition-colors text-left">
                    <i class="fas fa-exclamation-triangle w-5 text-center"></i><span>Complaints</span>
                </button>
                <button onclick="showLoginPrompt('use AI Assistant')" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-gray-400 dark:text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-700 font-medium transition-colors text-left">
                    <i class="fas fa-robot w-5 text-center"></i><span>AI Assistant</span>
                </button>
                @endauth
            </nav>
        </div>

        <!-- Login Prompt Modal -->
        <div id="loginPromptModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-md">
                    <div class="text-center mb-6">
                        <div class="w-16 h-16 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-sign-in-alt text-blue-500 text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Login Required</h3>
                        <p id="loginPromptMessage" class="text-gray-600 dark:text-gray-300">Please log in to access this feature.</p>
                    </div>

                    <div class="flex space-x-3">
                        <a href="{{ route('user.login') }}" 
                           class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors text-center">
                            Login
                        </a>
                        <button onclick="closeLoginPrompt()"
                                class="flex-1 bg-gray-300 dark:bg-gray-600 hover:bg-gray-400 dark:hover:bg-gray-500 text-gray-700 dark:text-gray-200 font-medium py-2 px-4 rounded-lg transition-colors">
                            Cancel
                        </button>
                    </div>

                    <div class="text-center mt-4">
                        <p class="text-sm text-gray-600 dark:text-gray-300">
                            Don't have an account?
                            <a href="{{ route('register.form') }}" class="text-blue-600 hover:underline">Sign up</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Admin Drawer -->
        @if(Auth::guard('admin')->check())
        <div id="adminDrawer" class="fixed top-0 right-0 h-full w-80 bg-white shadow-2xl transform translate-x-full transition-transform duration-300 ease-in-out z-50">
            <div class="p-6 border-b border-gray-200">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Admin Panel</h3>
                    <button onclick="toggleAdminDrawer()" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <!-- Admin Profile Info -->
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-12 h-12 bg-red-500 rounded-full flex items-center justify-center text-white">
                        <i class="fas fa-user-shield text-lg"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800">{{ Auth::guard('admin')->user()->adminName ?? 'Admin' }}</p>
                        <p class="text-sm text-gray-500">{{ Auth::guard('admin')->user()->adminEmail }}</p>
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
                <h4 class="text-xs font-semibold uppercase tracking-wide mb-3" style="color: var(--text-secondary, #6b7280);">Main Navigation</h4>
                <a href="{{ route('admin.homepage') }}" 
                   class="flex items-center space-x-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 p-3 rounded-md transition-colors">
                    <i class="fas fa-home w-5"></i>
                    <span>Admin Homepage</span>
                </a>
                <a href="/" 
                   class="flex items-center space-x-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 p-3 rounded-md transition-colors">
                    <i class="fas fa-globe w-5"></i>
                    <span>Public Homepage</span>
                </a>
                <a href="{{ route('admin.verification') }}" 
                   class="flex items-center space-x-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 p-3 rounded-md transition-colors">
                    <i class="fas fa-check-circle w-5"></i>
                    <span>Claim Verification</span>
                </a>
                <a href="{{ route('admin.management.index') }}" 
                   class="flex items-center space-x-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 p-3 rounded-md transition-colors">
                    <i class="fas fa-users-cog"></i>
                    <span>Admin Management</span>
                </a>
            </div>

            <!-- Reward Management Section -->
            <div class="mb-4">
                <h4 class="text-xs font-semibold uppercase tracking-wide mb-3" style="color: var(--text-secondary, #6b7280);">Reward Management</h4>
                <a href="{{ route('admin.rewards.index') }}" 
                   class="flex items-center space-x-3 text-gray-700 hover:text-purple-600 hover:bg-purple-50 p-3 rounded-md transition-colors">
                    <i class="fas fa-gift w-5 text-purple-600"></i>
                    <div>
                        <div class="font-medium">Manage Rewards</div>
                        <div class="text-xs text-gray-500">Add, edit, delete reward items</div>
                    </div>
                </a>
                <a href="{{ route('admin.rewards.claims') }}" 
                   class="flex items-center space-x-3 text-gray-700 hover:text-green-600 hover:bg-green-50 p-3 rounded-md transition-colors">
                    <i class="fas fa-clipboard-check w-5 text-green-600"></i>
                    <div>
                        <div class="font-medium">Process Claims</div>
                        <div class="text-xs text-gray-500">Approve/reject user claims</div>
                    </div>
                </a>
                <a href="{{ route('admin.rewards.analytics') }}" 
                   class="flex items-center space-x-3 text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 p-3 rounded-md transition-colors">
                    <i class="fas fa-chart-bar w-5 text-indigo-600"></i>
                    <div>
                        <div class="font-medium">Reward Analytics</div>
                        <div class="text-xs text-gray-500">View statistics & reports</div>
                    </div>
                </a>
            </div>

            <!-- Complaints & Blacklist Section -->
            <div class="mb-4">
                <h4 class="text-xs font-semibold uppercase tracking-wide mb-3" style="color: var(--text-secondary, #6b7280);">Complaints & Security</h4>
                <a href="{{ route('admin.complaints.index') }}" 
                   class="flex items-center space-x-3 text-gray-700 hover:text-yellow-600 hover:bg-yellow-50 p-3 rounded-md transition-colors">
                    <i class="fas fa-exclamation-triangle w-5 text-yellow-600"></i>
                    <div class="flex-1">
                        <div class="font-medium">All Complaints</div>
                        <div class="text-xs text-gray-500">View and manage complaints</div>
                    </div>
                    @php $pendingComplaints = \App\Models\Complaint::where('status', 'pending')->count(); @endphp
                    @if($pendingComplaints > 0)
                    <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full">
                        {{ $pendingComplaints }}
                    </span>
                    @endif
                </a>
                <a href="{{ route('admin.complaints.index', ['status' => 'pending']) }}" 
                   class="flex items-center space-x-3 text-gray-700 hover:text-red-600 hover:bg-red-50 p-3 rounded-md transition-colors">
                    <i class="fas fa-clock w-5 text-red-600"></i>
                    <div class="flex-1">
                        <div class="font-medium">Pending Complaints</div>
                        <div class="text-xs text-gray-500">Urgent attention required</div>
                    </div>
                    @if($pendingComplaints > 0)
                    <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full animate-pulse">
                        {{ $pendingComplaints }}
                    </span>
                    @endif
                </a>
                <a href="{{ route('admin.blacklist.index') }}" 
                   class="flex items-center space-x-3 text-gray-700 hover:text-red-700 hover:bg-red-50 p-3 rounded-md transition-colors">
                    <i class="fas fa-shield-alt w-5 text-red-700"></i>
                    <div class="flex-1">
                        <div class="font-medium">Blacklist Management</div>
                        <div class="text-xs text-gray-500">Manage blocked users</div>
                    </div>
                    @php $activeBlacklist = \App\Models\Blacklist::where('status', 'active')->count(); @endphp
                    @if($activeBlacklist > 0)
                    <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full">
                        {{ $activeBlacklist }}
                    </span>
                    @endif
                </a>
                <a href="{{ route('admin.blacklist.create') }}" 
                   class="flex items-center space-x-3 text-gray-700 hover:text-orange-600 hover:bg-orange-50 p-3 rounded-md transition-colors">
                    <i class="fas fa-ban w-5 text-orange-600"></i>
                    <div>
                        <div class="font-medium">Add to Blacklist</div>
                        <div class="text-xs text-gray-500">Block problematic users</div>
                    </div>
                </a>
            </div>

            <!-- System Management -->
            <div class="mb-4">
                <h4 class="text-xs font-semibold uppercase tracking-wide mb-3" style="color: var(--text-secondary, #6b7280);">System Management</h4>
                <a href="{{ route('admin.notifications.index') }}" 
                   class="flex items-center space-x-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 p-3 rounded-md transition-colors">
                    <i class="fas fa-bell w-5"></i>
                    <span>Notification Management</span>
                </a>
                <a href="{{ route('admin.auditlogs') }}" 
                   class="flex items-center space-x-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 p-3 rounded-md transition-colors">
                    <i class="fas fa-history w-5"></i>
                    <span>Audit Logs</span>
                </a>
                <a href="#" 
                   class="flex items-center space-x-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 p-3 rounded-md transition-colors">
                    <i class="fas fa-cog w-5"></i>
                    <span>Settings</span>
                </a>
                <a href="#" 
                   class="flex items-center space-x-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 p-3 rounded-md transition-colors">
                    <i class="fas fa-bell w-5"></i>
                    <span>Notifications</span>
                </a>
            </div>

            <!-- Quick Actions -->
            <div class="mb-4">
                <h4 class="text-xs font-semibold uppercase tracking-wide mb-3" style="color: var(--text-secondary, #6b7280);">Quick Actions</h4>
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
    <div class="p-6 border-t" style="border-color: var(--border-color, #e5e7eb);">
        <form method="POST" action="{{ route('admin.logout') }}" class="w-full">
            @csrf
            <button type="submit" 
                    class="w-full flex items-center justify-center space-x-2 bg-red-500 hover:bg-red-600 text-white px-4 py-3 rounded-md transition-colors">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </button>
        </form>
        <p class="text-xs text-gray-500 mt-2 text-center">
            Last login: {{ Auth::guard('admin')->user()->updated_at ? Auth::guard('admin')->user()->updated_at->format('M d, Y H:i') : 'Just now' }}
        </p>
    </div>
</div>
@endif





        <!-- User Drawer - FIXED VERSION -->
        @if(Auth::check())
        <div id="userDrawer" class="fixed top-0 right-0 h-full w-80 bg-white dark:bg-gray-800 shadow-2xl dark:shadow-gray-900/50 transform translate-x-full transition-transform duration-300 ease-in-out z-50 flex flex-col">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700 flex-shrink-0">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">User Profile</h3>
                    <button onclick="toggleUserDrawer()" class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <!-- User Profile Info -->
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-12 h-12 bg-teal-500 rounded-full flex items-center justify-center text-white">
                        <i class="fas fa-user text-lg"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800 dark:text-gray-100">{{ Auth::user()->username }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ Auth::user()->userEmail }}</p>
                    </div>
                </div>

                <div class="flex items-center space-x-2 mb-4">
                    <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                    <span class="text-sm text-green-600 font-medium">Online</span>
                </div>
            </div>

            <!-- Navigation Links - Scrollable -->
            <div class="flex-1 overflow-y-auto">
                <div class="p-6">
                    <nav class="space-y-3">
                        <a href="/"
                           class="flex items-center space-x-3 text-gray-700 dark:text-gray-200 hover:text-teal-600 hover:bg-teal-50 dark:hover:bg-gray-700 p-3 rounded-md transition-colors">
                            <i class="fas fa-home w-5"></i>
                            <span>Homepage</span>
                        </a>

                        <a href="{{ route('items.lost') }}"
                           class="flex items-center space-x-3 text-gray-700 dark:text-gray-200 hover:text-teal-600 hover:bg-teal-50 dark:hover:bg-gray-700 p-3 rounded-md transition-colors">
                            <i class="fas fa-search w-5"></i>
                            <span>Lost Items</span>
                        </a>

                        <a href="{{ route('items.found') }}"
                           class="flex items-center space-x-3 text-gray-700 dark:text-gray-200 hover:text-teal-600 hover:bg-teal-50 dark:hover:bg-gray-700 p-3 rounded-md transition-colors">
                            <i class="fas fa-box-open w-5"></i>
                            <span>Found Items</span>
                        </a>
                        <a href="{{ route('items.my-items') }}"
   class="flex items-center space-x-3 text-gray-700 dark:text-gray-200 hover:text-green-600 hover:bg-green-50 dark:hover:bg-gray-700 p-3 rounded-md transition-colors">
    <i class="fas fa-list w-5"></i>
    <span>My Posted Items</span>
</a>

                        <!-- FIXED: Single "My Claims" link with count -->
                        @php
                        $userClaims = collect();
                        $claimCount = 0;
                        if (Auth::check()) {
                        try {
                        // Assuming you have a Claim model - adjust according to your model structure
                        $userClaims = \App\Models\Claim::where('userID', Auth::user()->userID)
                        ->whereIn('status', ['pending', 'approved', 'in_progress'])
                        ->orderBy('created_at', 'desc')
                        ->get();
                        $claimCount = $userClaims->count();
                        } catch (\Exception $e) {
                        // Handle silently if claims table doesn't exist or has different structure
                        Log::error('Failed to get user claims: ' . $e->getMessage());
                        }
                        }
                        @endphp

                        @if($claimCount > 0)
                        <a href="{{ route('claims.index') }}"
                           class="flex items-center space-x-3 text-gray-700 dark:text-gray-200 hover:text-teal-600 hover:bg-teal-50 dark:hover:bg-gray-700 p-3 rounded-md transition-colors">
                            <i class="fas fa-clipboard-list w-5"></i>
                            <div class="flex-1">
                                <span>My Claims</span>
                                <div class="text-xs text-teal-500">{{ $claimCount }} {{ $claimCount === 1 ? 'claim' : 'claims' }}</div>
                            </div>
                            <span class="bg-teal-500 text-white text-xs rounded-full px-2 py-1 min-w-[20px] text-center">
                                {{ $claimCount > 99 ? '99+' : $claimCount }}
                            </span>
                        </a>
                        @else
                        <a href="{{ route('claims.index') }}"
                           class="flex items-center space-x-3 text-gray-700 dark:text-gray-200 hover:text-teal-600 hover:bg-teal-50 dark:hover:bg-gray-700 p-3 rounded-md transition-colors">
                            <i class="fas fa-clipboard-list w-5"></i>
                            <span>My Claims</span>
                        </a>
                        @endif

                        <a href="{{ route('rewards') }}"
                           class="flex items-center space-x-3 text-gray-700 dark:text-gray-200 hover:text-teal-600 hover:bg-teal-50 dark:hover:bg-gray-700 p-3 rounded-md transition-colors">
                            <i class="fas fa-gift w-5"></i>
                            <span>Rewards</span>
                        </a>

                        <!-- My Complaints Link -->
                        <a href="{{ route('complaints.user.history') }}"
                           class="flex items-center space-x-3 text-gray-700 dark:text-gray-200 hover:text-teal-600 hover:bg-teal-50 dark:hover:bg-gray-700 p-3 rounded-md transition-colors">
                            <i class="fas fa-file-alt w-5"></i>
                            <div class="flex-1">
                                <span>My Complaints</span>
                                @php
                                $userComplaintCount = 0;
                                if (auth()->check()) {
                                try {
                                $userComplaintCount = \App\Models\Complaint::where('userID', auth()->user()->userID)
                                ->whereIn('status', ['pending', 'in_progress'])
                                ->count();
                                } catch (\Exception $e) {
                                // Handle error silently
                                }
                                }
                                @endphp
                                @if($userComplaintCount > 0)
                                <div class="text-xs text-teal-500">{{ $userComplaintCount }} active</div>
                                @endif
                            </div>
                            @if($userComplaintCount > 0)
                            <span class="bg-teal-500 text-white text-xs rounded-full px-2 py-1 min-w-[20px] text-center">
                                {{ $userComplaintCount > 99 ? '99+' : $userComplaintCount }}
                            </span>
                            @endif
                        </a>

                        <div class="border-t border-gray-200 dark:border-gray-700 my-3"></div>

                        <a href="{{ route('profile.index') }}"
                           class="flex items-center space-x-3 text-gray-700 dark:text-gray-200 hover:text-teal-600 hover:bg-teal-50 dark:hover:bg-gray-700 p-3 rounded-md transition-colors">
                            <i class="fas fa-user-cog w-5"></i>
                            <span>Profile Settings</span>
                        </a>

                        
                    </nav>
                </div>
            </div>

            <!-- FIXED: Logout Section - Now properly positioned at bottom -->
            <div class="flex-shrink-0 p-6 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                <form method="POST" action="{{ route('user.logout') }}" class="w-full">
                    @csrf
                    <button type="submit" 
                            class="w-full flex items-center justify-center space-x-2 bg-teal-500 hover:bg-teal-600 text-white px-4 py-3 rounded-md transition-colors">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2 text-center">
                    Last login: {{ Auth::user()->updated_at ? Auth::user()->updated_at->format('M d, Y H:i') : 'Just now' }}
                </p>
            </div>
        </div>
        @endif
        <!-- Overlay -->
        <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden" onclick="closeAllDrawers()"></div>

        <!-- Page Content -->
        <main>
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white dark:bg-gray-800 mt-8 border-t dark:border-gray-700">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Brand -->
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-search-location text-white text-sm"></i>
                            </div>
                            <span class="font-bold text-gray-800 dark:text-white text-lg">Lost & Found</span>
                        </div>
                        <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed">
                            Reuniting people with what matters most. Report lost items, browse found items, and claim your belongings securely.
                        </p>
                    </div>

                    <!-- Quick Links -->
                    <div>
                        <h4 class="font-semibold text-gray-800 dark:text-white mb-3 text-sm uppercase tracking-wider">Quick Links</h4>
                        <ul class="space-y-2 text-sm">
                            <li><a href="{{ route('items.lost') }}" class="text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors"><i class="fas fa-search-minus w-4 mr-2"></i>Browse Lost Items</a></li>
                            <li><a href="{{ route('items.found') }}" class="text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors"><i class="fas fa-search-plus w-4 mr-2"></i>Browse Found Items</a></li>
                            @auth
                            <li><a href="{{ route('rewards.index') }}" class="text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors"><i class="fas fa-gift w-4 mr-2"></i>Rewards</a></li>
                            <li><a href="{{ route('chatbot.index') }}" class="text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors"><i class="fas fa-robot w-4 mr-2"></i>AI Assistant</a></li>
                            @endauth
                        </ul>
                    </div>

                    <!-- Support -->
                    <div>
                        <h4 class="font-semibold text-gray-800 dark:text-white mb-3 text-sm uppercase tracking-wider">Support</h4>
                        <ul class="space-y-2 text-sm">
                            <li class="text-gray-500 dark:text-gray-400"><i class="fas fa-envelope w-4 mr-2"></i>support@lostandfound.com</li>
                            <li class="text-gray-500 dark:text-gray-400"><i class="fas fa-clock w-4 mr-2"></i>Mon - Fri, 8:30 AM - 5:30 PM</li>
                            @auth
                            <li><a href="{{ route('complaints.create') }}" class="text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors"><i class="fas fa-flag w-4 mr-2"></i>Submit Complaint</a></li>
                            @endauth
                        </ul>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t dark:border-gray-700 text-center text-xs text-gray-400 dark:text-gray-500">
                    &copy; {{ date('Y') }} Secure Lost & Found System. All rights reserved.
                </div>
            </div>
        </footer>


        <script>
document.addEventListener('DOMContentLoaded', function () {
    console.log('Notification system initializing...');

    // Check if user is authenticated
    @if (Auth::check() && !Auth::guard('admin')->check())

    // Get elements
    const notificationButton = document.getElementById('notificationButton');
    const notificationDropdown = document.getElementById('notificationDropdown');
    const markAllReadBtn = document.getElementById('markAllReadBtn');
    const notificationBadge = document.getElementById('notificationBadge');

    if (!notificationButton || !notificationDropdown) {
        console.error('Notification elements not found');
        return;
    }

    // Check CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (!csrfToken) {
        console.error('CSRF token not found');
        return;
    }

    console.log('Notification elements found, setting up event listeners...');

    // Toggle notification dropdown
    notificationButton.addEventListener('click', function (e) {
        e.stopPropagation();
        console.log('Notification button clicked');
        if (notificationDropdown.classList.contains('hidden')) {
            // Close other dropdowns first
            closeAllDrawers();
            notificationDropdown.classList.remove('hidden');
            console.log('Dropdown opened');
        } else {
            notificationDropdown.classList.add('hidden');
            console.log('Dropdown closed');
        }
    });

    // Handle notification item clicks
    document.addEventListener('click', function (e) {
        const notificationItem = e.target.closest('.notification-item');
        if (notificationItem && !e.target.closest('.mark-read-btn')) {
            const notificationId = notificationItem.dataset.notificationId;
            const isRead = notificationItem.dataset.isRead === 'true';
            const isEmergency = notificationItem.classList.contains('emergency-notification');

            console.log('Notification clicked:', { notificationId, isRead, isEmergency });

            // Don't do anything if notification is already read
            if (isRead) {
                console.log('Notification already read - no action');
                return;
            }

            if (notificationId && !isEmergency && !isRead) {
                handleNotificationClick(notificationId);
            } else if (isEmergency) {
                // For emergency notifications, just mark as read without navigation
                console.log('Emergency notification clicked - marking as read without navigation');
                if (notificationId) {
                    markAsRead(notificationId, true); // true = no navigation
                }
            }
        }
    });

    // Handle mark as read button clicks
    document.addEventListener('click', function (e) {
        if (e.target.closest('.mark-read-btn')) {
            e.preventDefault();
            e.stopPropagation();
            const button = e.target.closest('.mark-read-btn');
            const notificationId = button.dataset.notificationId;
            console.log('Mark as read button clicked for:', notificationId);
            if (notificationId) {
                markAsRead(notificationId, true); // true = no navigation
            }
        }
    });

    // Handle mark all read button
    if (markAllReadBtn) {
        markAllReadBtn.addEventListener('click', function (e) {
            e.preventDefault();
            console.log('Mark all read button clicked');
            markAllAsRead();
        });
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function (e) {
        if (!notificationButton.contains(e.target) && !notificationDropdown.contains(e.target)) {
            notificationDropdown.classList.add('hidden');
        }
    });

    // FUNCTIONS
    function handleNotificationClick(notificationId) {
        console.log('Handling notification click:', notificationId);
        // Show loading state
        const notificationElement = document.querySelector(`[data-notification-id="${notificationId}"]`);
        if (notificationElement) {
            notificationElement.style.opacity = '0.7';
            notificationElement.style.pointerEvents = 'none';
        }

        // Close the dropdown
        notificationDropdown.classList.add('hidden');
        // Redirect to the item
        window.location.href = `/notifications/${notificationId}/redirect`;
    }

    function markAsRead(notificationId, preventNavigation = false) {
        console.log('Marking notification as read:', notificationId);
        
        fetch(`/notifications/mark-as-read/${notificationId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            console.log('Mark as read response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Mark as read response data:', data);
            if (data.success) {
                // Convert notification to read state
                const notificationElement = document.querySelector(`[data-notification-id="${notificationId}"]`);
                if (notificationElement) {
                    convertToReadNotification(notificationElement);
                }
                // Update notification count
                updateNotificationCount();
                // Check if all notifications are read
                checkIfAllNotificationsRead();
                showNotificationToast('Notification marked as read', 'success');
            } else {
                console.error('Failed to mark notification as read:', data.message);
                showNotificationToast(data.message || 'Failed to mark as read', 'error');
            }
        })
        .catch(error => {
            console.error('Error marking notification as read:', error);
            showNotificationToast('Network error occurred', 'error');
        });
    }

    function markAllAsRead() {
        console.log('Marking all notifications as read');

        // Show loading state on the button
        if (markAllReadBtn) {
            const originalText = markAllReadBtn.innerHTML;
            markAllReadBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Marking...';
            markAllReadBtn.disabled = true;
        }

        fetch('/notifications/mark-all-read', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            console.log('Mark all read response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Mark all read response data:', data);
            if (data.success) {
                // Convert all unread notifications to read state
                convertAllToReadNotifications();
                // Hide the notification badge
                hideNotificationBadge();
                // Update bell icon color to inactive state
                updateBellIconState(false);
                // Update the header
                updateNotificationHeader(0);
                // Hide the footer
                hideNotificationFooter();
                // Show success toast
                showNotificationToast('All notifications marked as read!', 'success');
            } else {
                console.error('Failed to mark all notifications as read:', data.message);
                showNotificationToast(data.message || 'Failed to mark notifications as read', 'error');
            }
        })
        .catch(error => {
            console.error('Error marking all notifications as read:', error);
            showNotificationToast('Network error occurred', 'error');
        })
        .finally(() => {
            // Reset button state
            resetMarkAllReadButton();
        });
    }

    // NEW: Convert single notification to read state
    function convertToReadNotification(notificationElement) {
        notificationElement.classList.add('read-notification');
        notificationElement.classList.remove('hover:bg-gray-50', 'cursor-pointer');
        notificationElement.classList.add('opacity-50', 'cursor-not-allowed');
        notificationElement.dataset.isRead = 'true';

        // Remove hover effects
        notificationElement.style.pointerEvents = 'none';

        // Hide the mark as read button
        const markReadBtn = notificationElement.querySelector('.mark-read-btn');
        if (markReadBtn) {
            markReadBtn.parentElement.remove();
        }

        // Update status indicator
        const statusIndicator = notificationElement.querySelector('.flex.items-center.mt-1');
        if (statusIndicator) {
            statusIndicator.innerHTML = `
                <span class="w-2 h-2 bg-gray-400 rounded-full mr-2"></span>
                <span class="text-xs text-gray-500 font-medium">
                    <i class="fas fa-check mr-1"></i>Read
                </span>
            `;
        }

        // Update text colors
        const messageText = notificationElement.querySelector('.text-sm');
        if (messageText) {
            messageText.classList.remove('text-gray-800', 'hover:text-blue-600', 'text-red-800');
            messageText.classList.add('text-gray-500');
        }

        // Remove animation from emergency notifications
        const animatedIcon = notificationElement.querySelector('.animate-pulse');
        if (animatedIcon) {
            animatedIcon.classList.remove('animate-pulse');
        }

        // Add "Read" indicator to emergency notifications
        const emergencyHeader = notificationElement.querySelector('.bg-red-50');
        if (emergencyHeader && !emergencyHeader.querySelector('.text-gray-500')) {
            const readIndicator = emergencyHeader.querySelector('.ml-auto');
            if (!readIndicator) {
                const indicator = document.createElement('span');
                indicator.className = 'ml-auto text-xs text-gray-500';
                indicator.innerHTML = '<i class="fas fa-check mr-1"></i>Read';
                emergencyHeader.querySelector('.flex').appendChild(indicator);
            }
        }
    }

    // NEW: Convert all unread notifications to read state
    function convertAllToReadNotifications() {
        const unreadNotifications = document.querySelectorAll('.notification-item:not(.read-notification)');
        console.log('Converting', unreadNotifications.length, 'notifications to read state');
        unreadNotifications.forEach(notification => {
            convertToReadNotification(notification);
        });
    }

    function updateNotificationCount() {
        if (notificationBadge) {
            let currentCount = parseInt(notificationBadge.textContent) || 0;
            currentCount = Math.max(0, currentCount - 1);
            if (currentCount === 0) {
                hideNotificationBadge();
                updateBellIconState(false);
            } else {
                notificationBadge.textContent = currentCount > 99 ? '99+' : currentCount;
            }
        }
    }

    function hideNotificationBadge() {
        if (notificationBadge) {
            notificationBadge.style.display = 'none';
        }
    }

    function updateBellIconState(hasNotifications) {
        const bellIcon = notificationButton.querySelector('.fa-bell');
        if (bellIcon) {
            if (hasNotifications) {
                bellIcon.classList.remove('text-gray-600');
                bellIcon.classList.add('text-blue-600');
            } else {
                bellIcon.classList.remove('text-blue-600');
                bellIcon.classList.add('text-gray-600');
            }
        }
    }

    function hideNotificationFooter() {
        const footer = notificationDropdown?.querySelector('.border-t.border-gray-200.bg-gray-50');
        if (footer) {
            footer.style.display = 'none';
        }
    }

    function updateNotificationHeader(count) {
        const headerCount = notificationDropdown?.querySelector('.text-sm.text-gray-500');
        if (headerCount) {
            if (count === 0) {
                headerCount.style.display = 'none';
            } else {
                headerCount.style.display = 'block';
                headerCount.textContent = `${count} new`;
            }
        }
    }

    function resetMarkAllReadButton() {
        if (markAllReadBtn) {
            markAllReadBtn.innerHTML = '<i class="fas fa-check-double mr-2"></i>Mark All Read';
            markAllReadBtn.disabled = false;
        }
    }

    function checkIfAllNotificationsRead() {
        const unreadNotifications = document.querySelectorAll('.notification-item:not(.read-notification)');
        if (unreadNotifications.length === 0) {
            updateNotificationHeader(0);
            hideNotificationFooter();
        }
    }

    function showNotificationToast(message, type = 'info') {
        // Remove existing toasts
        const existingToasts = document.querySelectorAll('.notification-toast');
        existingToasts.forEach(toast => toast.remove());

        const toast = document.createElement('div');
        toast.className = `notification-toast fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg text-white transition-all duration-300 transform translate-x-full ${
            type === 'success' ? 'bg-green-500' :
            type === 'error' ? 'bg-red-500' : 'bg-blue-500'
        }`;
        toast.textContent = message;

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

    // Auto-refresh notifications every 30 seconds
    setInterval(function () {
        if (notificationDropdown.classList.contains('hidden')) {
            refreshNotificationCount();
        }
    }, 30000);

    function refreshNotificationCount() {
        fetch('/notifications/count', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken.getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.count > 0) {
                    if (!notificationBadge || notificationBadge.style.display === 'none') {
                        // Create or show count element
                        let badgeElement = notificationBadge;
                        if (!badgeElement) {
                            badgeElement = document.createElement('span');
                            badgeElement.id = 'notificationBadge';
                            badgeElement.className = 'absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full min-w-[20px] h-5 flex items-center justify-center px-1';
                            notificationButton.appendChild(badgeElement);
                        }
                        badgeElement.style.display = 'flex';
                        badgeElement.textContent = data.count > 99 ? '99+' : data.count;
                    }
                    updateBellIconState(true);
                } else {
                    hideNotificationBadge();
                    updateBellIconState(false);
                }
            }
        })
        .catch(error => {
            console.error('Error refreshing notification count:', error);
        });
    }

    console.log('Notification system initialized successfully');

    @endif
});

// Rest of your drawer and modal functions remain the same...
function toggleAdminDrawer() {
    const drawer = document.getElementById('adminDrawer');
    const overlay = document.getElementById('overlay');
    const userDrawer = document.getElementById('userDrawer');

    if (userDrawer && !userDrawer.classList.contains('translate-x-full')) {
        userDrawer.classList.add('translate-x-full');
    }

    if (drawer && drawer.classList.contains('translate-x-full')) {
        drawer.classList.remove('translate-x-full');
        overlay.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    } else if (drawer) {
        drawer.classList.add('translate-x-full');
        overlay.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
}

function toggleUserDrawer() {
    const drawer = document.getElementById('userDrawer');
    const overlay = document.getElementById('overlay');
    const adminDrawer = document.getElementById('adminDrawer');

    if (adminDrawer && !adminDrawer.classList.contains('translate-x-full')) {
        adminDrawer.classList.add('translate-x-full');
    }

    if (drawer && drawer.classList.contains('translate-x-full')) {
        drawer.classList.remove('translate-x-full');
        overlay.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    } else if (drawer) {
        drawer.classList.add('translate-x-full');
        overlay.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
}

function closeAllDrawers() {
    const adminDrawer = document.getElementById('adminDrawer');
    const userDrawer = document.getElementById('userDrawer');
    const overlay = document.getElementById('overlay');
    const notificationDropdown = document.getElementById('notificationDropdown');

    if (adminDrawer) adminDrawer.classList.add('translate-x-full');
    if (userDrawer) userDrawer.classList.add('translate-x-full');
    if (notificationDropdown) notificationDropdown.classList.add('hidden');
    if (overlay) overlay.classList.add('hidden');
    document.body.style.overflow = 'auto';
}

function showLoginPrompt(feature) {
    const modal = document.getElementById('loginPromptModal');
    const message = document.getElementById('loginPromptMessage');
    if (modal && message) {
        message.textContent = `Please log in to ${feature}.`;
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
}

function closeLoginPrompt() {
    const modal = document.getElementById('loginPromptModal');
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
}

// Close modal/dropdowns when clicking outside
document.getElementById('loginPromptModal')?.addEventListener('click', function (e) {
    if (e.target === this) {
        closeLoginPrompt();
    }
});

// Close drawers when pressing Escape key
document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        closeAllDrawers();
        closeLoginPrompt();
    }
});
</script>
        <style>
.read-notification {
    background-color: #f8f9fa !important;
    opacity: 0.6 !important;
    pointer-events: none !important;
    cursor: not-allowed !important;
    border-left: 3px solid #e5e7eb !important;
}

.read-notification:hover {
    background-color: #f8f9fa !important;
    transform: none !important;
}

/* Unread notification styling */
.notification-item:not(.read-notification):not(.emergency-notification) {
    border-left: 3px solid transparent;
    transition: all 0.2s ease;
}

.notification-item:not(.read-notification):not(.emergency-notification):hover {
    background-color: #f9fafb !important;
    border-left: 3px solid #3b82f6;
    transform: translateX(2px);
}

/* Emergency notification styling */
.emergency-notification {
    background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%) !important;
    border-left: 4px solid #dc2626 !important;
}

.emergency-notification.read-notification {
    background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%) !important;
    border-left: 4px solid #9ca3af !important;
}

/* Emergency notification pulse animation - only for unread */
.emergency-notification:not(.read-notification) .w-8.h-8.bg-red-100 {
    animation: emergencyPulse 2s infinite;
}

@keyframes emergencyPulse {
    0% {
        box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.4);
    }
    70% {
        box-shadow: 0 0 0 10px rgba(220, 38, 38, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(220, 38, 38, 0);
    }
}

/* Notification status indicators */
.notification-item .w-2.h-2.rounded-full {
    transition: all 0.2s ease;
}

/* Notification badge states */
.notification-badge-unread {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    animation: badgePulse 1.5s ease-in-out infinite alternate;
}

@keyframes badgePulse {
    from {
        transform: scale(1);
        opacity: 1;
    }
    to {
        transform: scale(1.05);
        opacity: 0.9;
    }
}

/* Mark all read button enhanced styling */
#markAllReadBtn {
    background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
    border: 1px solid #d1d5db;
    transition: all 0.2s ease;
    position: relative;
    overflow: hidden;
}

#markAllReadBtn:hover {
    background: linear-gradient(135deg, #e5e7eb 0%, #d1d5db 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

#markAllReadBtn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

/* Loading animation for mark all read button */
#markAllReadBtn.loading::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    animation: shimmer 1.5s infinite;
}

@keyframes shimmer {
    0% { left: -100%; }
    100% { left: 100%; }
}

/* Notification header styling */
.notification-header {
    background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
    border-bottom: 1px solid #e5e7eb;
}

/* Smooth transitions for all notification elements */
.notification-item * {
    transition: color 0.2s ease, opacity 0.2s ease;
}

/* Special styling for notification icons based on read state */
.read-notification .w-8.h-8 {
    opacity: 0.6;
    filter: grayscale(50%);
}

/* Toast notification styling */
.notification-toast {
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
}
        </style>

        <script>
        function toggleDarkMode() {
            const html = document.documentElement;
            const isDark = html.classList.toggle('dark');
            localStorage.setItem('darkMode', isDark);
        }
        </script>

        <!-- Toast Notification System -->
        <div id="toast-container" class="fixed top-4 right-4 z-[9999] flex flex-col gap-2 pointer-events-none" style="max-width: 380px;"></div>
        <script>
        function showToast(message, type = 'info', duration = 4000) {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            const colors = {
                success: 'bg-green-500',
                error: 'bg-red-500',
                warning: 'bg-yellow-500 !text-gray-900',
                info: 'bg-blue-500'
            };
            const icons = {
                success: 'fa-check-circle',
                error: 'fa-exclamation-circle',
                warning: 'fa-exclamation-triangle',
                info: 'fa-info-circle'
            };
            toast.className = `pointer-events-auto ${colors[type] || colors.info} text-white px-5 py-3 rounded-lg shadow-lg flex items-center gap-3 text-sm font-medium transform translate-x-full transition-transform duration-300 ease-out`;
            toast.innerHTML = `<i class="fas ${icons[type] || icons.info}"></i><span class="flex-1">${message}</span><button onclick="this.parentElement.remove()" class="opacity-70 hover:opacity-100 ml-2"><i class="fas fa-times text-xs"></i></button>`;
            // Progress bar
            const progress = document.createElement('div');
            progress.className = 'absolute bottom-0 left-0 h-0.5 bg-white/40 rounded-b-lg transition-all ease-linear';
            progress.style.width = '100%';
            toast.style.position = 'relative';
            toast.style.overflow = 'hidden';
            toast.appendChild(progress);

            container.appendChild(toast);
            requestAnimationFrame(() => {
                toast.classList.remove('translate-x-full');
                toast.classList.add('translate-x-0');
                progress.style.transitionDuration = duration + 'ms';
                progress.style.width = '0%';
            });
            setTimeout(() => {
                toast.classList.remove('translate-x-0');
                toast.classList.add('translate-x-full');
                setTimeout(() => toast.remove(), 300);
            }, duration);
        }

        // Auto-show Laravel flash messages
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