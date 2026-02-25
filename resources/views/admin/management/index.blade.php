@extends('layouts.app1')

@section('title', 'Admin Management - User & Admin Management')

@section('content')
<div class="min-h-screen py-8" style="background-color: var(--bg-primary);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold" style="color: var(--text-primary);">User & Admin Management</h1>
                    <p class="mt-2" style="color: var(--text-secondary);">Manage and monitor all system users and administrators</p>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="px-4 py-2 rounded-lg shadow-sm border" style="background: var(--bg-secondary); border-color: var(--border-color);">
                        <span class="text-sm" style="color: var(--text-secondary);">Total Users</span>
                        <div class="text-2xl font-bold" style="color: var(--admin-primary);">{{ $users->total() }}</div>
                    </div>
                    <div class="px-4 py-2 rounded-lg shadow-sm border" style="background: var(--bg-secondary); border-color: var(--border-color);">
                        <span class="text-sm" style="color: var(--text-secondary);">Total Admins</span>
                        <div class="text-2xl font-bold" style="color: var(--admin-accent);">{{ $admins->count() }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-md">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ session('error') }}
            </div>
        </div>
        @endif

        <!-- Filters and Search Section -->
        <div class="rounded-lg shadow-sm border p-6 mb-6" style="background: var(--bg-secondary); border-color: var(--border-color);">
            <form method="GET" action="{{ route('admin.management.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Search Input -->
                    <div class="md:col-span-2">
                        <label for="search" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Search Users</label>
                        <div class="relative">
                            <input type="text" 
                                   id="search" 
                                   name="search" 
                                   value="{{ request('search') }}"
                                   placeholder="Search by name, email, or phone..." 
                                   class="w-full pl-10 pr-4 py-2 border rounded-md transition-colors"
                                   style="border-color: var(--border-color); background: var(--bg-primary); color: var(--text-primary);"
                                   onfocus="this.style.borderColor='var(--admin-primary)'; this.style.boxShadow='0 0 0 3px rgba(59, 130, 246, 0.1)'"
                                   onblur="this.style.borderColor='var(--border-color)'; this.style.boxShadow='none'">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-search" style="color: var(--text-secondary);"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Status Filter -->
                    <div>
                        <label for="status" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Status</label>
                        <select id="status" 
                                name="status" 
                                class="w-full px-3 py-2 border rounded-md transition-colors"
                                style="border-color: var(--border-color); background: var(--bg-primary); color: var(--text-primary);">
                            <option value="">All Statuses</option>
                            <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="Suspended" {{ request('status') == 'Suspended' ? 'selected' : '' }}>Suspended</option>
                        </select>
                    </div>

                    <!-- Per Page -->
                    <div>
                        <label for="per_page" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Per Page</label>
                        <select id="per_page" 
                                name="per_page" 
                                class="w-full px-3 py-2 border rounded-md transition-colors"
                                style="border-color: var(--border-color); background: var(--bg-primary); color: var(--text-primary);">
                            <option value="10" {{ request('per_page') == '10' ? 'selected' : '' }}>10</option>
                            <option value="25" {{ request('per_page') == '25' ? 'selected' : '' }}>25</option>
                            <option value="50" {{ request('per_page') == '50' ? 'selected' : '' }}>50</option>
                            <option value="100" {{ request('per_page') == '100' ? 'selected' : '' }}>100</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-between items-center">
                    <div class="flex space-x-3">
                        <button type="submit" 
                                class="text-white px-4 py-2 rounded-md transition-colors flex items-center hover:opacity-90"
                                style="background: var(--admin-primary);">
                            <i class="fas fa-search mr-2"></i>
                            Search
                        </button>
                        <a href="{{ route('admin.management.index') }}" 
                           class="text-white px-4 py-2 rounded-md transition-colors flex items-center hover:opacity-90"
                           style="background: #6b7280;">
                            <i class="fas fa-undo mr-2"></i>
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Users Table -->
        <div class="rounded-lg shadow-sm border overflow-hidden mb-8" style="background: var(--bg-secondary); border-color: var(--border-color);">
            <div class="px-6 py-4 border-b" style="border-color: var(--border-color);">
                <h2 class="text-lg font-semibold" style="color: var(--text-primary);">Users List</h2>
            </div>

            @if($users->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y" style="--divide-color: var(--border-color);">
                    <thead style="background: var(--bg-primary);">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Contact</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Details</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Points</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Joined</th>
                            <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y" style="background: var(--bg-secondary); --divide-color: var(--border-color);">
                        @foreach($users as $user)
                        <tr class="hover:opacity-90 transition-opacity" style="background: var(--bg-secondary);" 
                            onmouseover="this.style.backgroundColor='var(--bg-primary)'" 
                            onmouseout="this.style.backgroundColor='var(--bg-secondary)'">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full flex items-center justify-center text-white font-semibold"
                                             style="background: var(--admin-gradient);">
                                            {{ strtoupper(substr($user->userName ?? 'U', 0, 1)) }}
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium" style="color: var(--text-primary);">{{ $user->userName }}</div>
                                        <div class="text-sm" style="color: var(--text-secondary);">{{ $user->username ?? 'N/A' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm" style="color: var(--text-primary);">{{ $user->userEmail }}</div>
                                <div class="text-sm" style="color: var(--text-secondary);">{{ $user->userPhoneNumber }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: var(--text-secondary);">
                                <div>{{ $user->userGender ?? 'N/A' }}</div>
                                <div>{{ $user->userDateOfBirth ? \Carbon\Carbon::parse($user->userDateOfBirth)->format('M d, Y') : 'N/A' }}</div>
                                @if($user->character)
                                <div class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full mt-1 inline-block">{{ $user->character }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($user->userStatus == 'active'|| 'Active' )
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Active
                                </span>
                                @elseif($user->userStatus == 'Inactive')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-pause-circle mr-1"></i>
                                    Inactive
                                </span>
                                @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-ban mr-1"></i>
                                    Suspended
                                </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: var(--text-primary);">
                                <div class="flex items-center">
                                    <i class="fas fa-star text-yellow-400 mr-1"></i>
                                    {{ $user->points ?? 0 }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: var(--text-secondary);">
                                {{ $user->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end space-x-2">
                                    <!-- View Button -->
                                    <button onclick="viewUser({{ $user->userID }})" 
                                            class="p-2 rounded-md transition-colors"
                                            style="color: var(--admin-primary);"
                                            onmouseover="this.style.backgroundColor='rgba(59, 130, 246, 0.1)'"
                                            onmouseout="this.style.backgroundColor='transparent'"
                                            title="View User">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <!-- Status Toggle -->
                                    @if($user->userStatus != 'Suspended')
                                    <form method="POST" action="{{ route('admin.management.toggle-status', $user->userID) }}" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                class="p-2 rounded-md transition-colors"
                                                style="color: #d97706;"
                                                onmouseover="this.style.backgroundColor='rgba(217, 119, 6, 0.1)'"
                                                onmouseout="this.style.backgroundColor='transparent'"
                                                title="Toggle Status"
                                                onclick="return confirm('Are you sure you want to change this user\'s status?')">
                                            <i class="fas fa-toggle-{{ $user->userStatus == 'Active' ? 'off' : 'on' }}"></i>
                                        </button>
                                    </form>
                                    @endif

                                    <!-- Ban/Unban Button -->
                                    @if($user->userStatus == 'Suspended')
                                    <form method="POST" action="{{ route('admin.management.unban', $user->userID) }}" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                class="p-2 rounded-md transition-colors"
                                                style="color: #059669;"
                                                onmouseover="this.style.backgroundColor='rgba(5, 150, 105, 0.1)'"
                                                onmouseout="this.style.backgroundColor='transparent'"
                                                title="Unban User"
                                                onclick="return confirm('Are you sure you want to unban this user?')">
                                            <i class="fas fa-user-check"></i>
                                        </button>
                                    </form>
                                    @else
                                    <form method="POST" action="{{ route('admin.management.ban', $user->userID) }}" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                class="p-2 rounded-md transition-colors"
                                                style="color: #dc2626;"
                                                onmouseover="this.style.backgroundColor='rgba(220, 38, 38, 0.1)'"
                                                onmouseout="this.style.backgroundColor='transparent'"
                                                title="Ban User"
                                                onclick="return confirm('Are you sure you want to ban this user?')">
                                            <i class="fas fa-user-slash"></i>
                                        </button>
                                    </form>
                                    @endif

                                    <!-- Delete Button -->
                                    <form method="POST" action="{{ route('admin.management.delete', $user->userID) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="p-2 rounded-md transition-colors"
                                                style="color: #dc2626;"
                                                onmouseover="this.style.backgroundColor='rgba(220, 38, 38, 0.1)'"
                                                onmouseout="this.style.backgroundColor='transparent'"
                                                title="Delete User"
                                                onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t" style="border-color: var(--border-color);">
                <div class="flex items-center justify-between">
                    <div class="text-sm" style="color: var(--text-secondary);">
                        Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} results
                    </div>
                    <div>
                        {{ $users->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
            @else
            <div class="text-center py-12">
                <i class="fas fa-users text-4xl mb-4" style="color: var(--text-secondary);"></i>
                <h3 class="text-lg font-medium mb-2" style="color: var(--text-primary);">No users found</h3>
                <p style="color: var(--text-secondary);">Try adjusting your search criteria or filters.</p>
            </div>
            @endif
        </div>

        <!-- ===== ADMIN MANAGEMENT SECTION ===== -->
        <div class="rounded-lg shadow-sm border overflow-hidden" style="background: var(--bg-secondary); border-color: var(--border-color);">
            <div class="px-6 py-4 border-b flex justify-between items-center" style="border-color: var(--border-color);">
                <h2 class="text-lg font-semibold" style="color: var(--text-primary);">Admin Accounts</h2>
                <a href="{{ route('admin.management.admin.create') }}" 
                   class="text-white px-4 py-2 rounded-md transition-colors flex items-center hover:opacity-90"
                   style="background: var(--admin-accent);">
                    <i class="fas fa-plus mr-2"></i>
                    Add New Admin
                </a>
            </div>

            @if($admins->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y" style="--divide-color: var(--border-color);">
                    <thead style="background: var(--bg-primary);">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Admin</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Contact</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Role</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Created</th>
                            <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider" style="color: var(--text-secondary);">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y" style="background: var(--bg-secondary); --divide-color: var(--border-color);">
                        @foreach($admins as $admin)
                        <tr class="hover:opacity-90 transition-opacity {{ $admin->adminID === $currentAdmin->adminID ? 'ring-2 ring-blue-200' : '' }}"
                            style="background: var(--bg-secondary);" 
                            onmouseover="this.style.backgroundColor='var(--bg-primary)'" 
                            onmouseout="this.style.backgroundColor='var(--bg-secondary)'">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full flex items-center justify-center text-white font-semibold"
                                             style="background: var(--admin-gradient);">
                                            {{ strtoupper(substr($admin->adminName ?? 'A', 0, 1)) }}
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium flex items-center" style="color: var(--text-primary);">
                                            {{ $admin->adminName }}
                                            @if($admin->adminID === $currentAdmin->adminID)
                                                <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                                    You
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-sm" style="color: var(--text-secondary);">ID: {{ $admin->adminID }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm" style="color: var(--text-primary);">{{ $admin->adminEmail }}</div>
                                <div class="text-sm" style="color: var(--text-secondary);">{{ $admin->adminPhoneNumber ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    {{ ($admin->role === 'Admin' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800') }}">
                                    {{ $admin->role ?? 'Admin' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $status = $admin->status ?? 'active';
                                @endphp
                                @if($status === 'active')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Active
                                </span>
                                @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-times-circle mr-1"></i>
                                    Inactive
                                </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: var(--text-secondary);">
                                {{ $admin->created_at ? $admin->created_at->format('M d, Y') : 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end space-x-2">
                                    <!-- View Button -->
                                    <button onclick="viewAdmin({{ $admin->adminID }})" 
                                            class="p-2 rounded-md transition-colors"
                                            style="color: var(--admin-accent);"
                                            onmouseover="this.style.backgroundColor='rgba(139, 92, 246, 0.1)'"
                                            onmouseout="this.style.backgroundColor='transparent'"
                                            title="View Admin">
                                        <i class="fas fa-eye"></i>
                                    </button>

                                    @if($admin->adminID === $currentAdmin->adminID)
                                        <!-- Edit Own Profile -->
                                        <a href="{{ route('admin.management.admin.edit-current') }}" 
                                           class="p-2 rounded-md transition-colors"
                                           style="color: var(--admin-primary);"
                                           onmouseover="this.style.backgroundColor='rgba(59, 130, 246, 0.1)'"
                                           onmouseout="this.style.backgroundColor='transparent'"
                                           title="Edit Your Profile">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-12">
                <i class="fas fa-user-shield text-4xl mb-4" style="color: var(--text-secondary);"></i>
                <h3 class="text-lg font-medium mb-2" style="color: var(--text-primary);">No admin accounts found</h3>
                <p style="color: var(--text-secondary);">Create the first admin account to get started.</p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- User Details Modal -->
<div id="userModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md" style="background: var(--bg-secondary); border-color: var(--border-color);">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold" style="color: var(--text-primary);">User Details</h3>
                <button onclick="closeUserModal()" class="hover:opacity-70" style="color: var(--text-secondary);">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div id="userDetails" class="space-y-4">
                <!-- User details will be loaded here -->
            </div>
        </div>
    </div>
</div>

<!-- Admin Details Modal -->
<div id="adminModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md" style="background: var(--bg-secondary); border-color: var(--border-color);">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold" style="color: var(--text-primary);">Admin Details</h3>
                <button onclick="closeAdminModal()" class="hover:opacity-70" style="color: var(--text-secondary);">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div id="adminDetails" class="space-y-4">
                <!-- Admin details will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script>
    // User management functions
    function viewUser(userId) {
        fetch(`/admin/management/user/${userId}`)
            .then(response => response.json())
            .then(user => {
                const userDetails = document.getElementById('userDetails');
                userDetails.innerHTML = `
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium" style="color: var(--text-primary);">Full Name</label>
                                <p class="mt-1 text-sm" style="color: var(--text-secondary);">${user.userName || 'N/A'}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium" style="color: var(--text-primary);">Username</label>
                                <p class="mt-1 text-sm" style="color: var(--text-secondary);">${user.username || 'N/A'}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium" style="color: var(--text-primary);">Email</label>
                                <p class="mt-1 text-sm" style="color: var(--text-secondary);">${user.userEmail || 'N/A'}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium" style="color: var(--text-primary);">Phone Number</label>
                                <p class="mt-1 text-sm" style="color: var(--text-secondary);">${user.userPhoneNumber || 'N/A'}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium" style="color: var(--text-primary);">Gender</label>
                                <p class="mt-1 text-sm" style="color: var(--text-secondary);">${user.userGender || 'N/A'}</p>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium" style="color: var(--text-primary);">Date of Birth</label>
                                <p class="mt-1 text-sm" style="color: var(--text-secondary);">${user.userDateOfBirth ? new Date(user.userDateOfBirth).toLocaleDateString() : 'N/A'}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium" style="color: var(--text-primary);">Status</label>
                                <p class="mt-1 text-sm">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                        user.userStatus === 'Active' ? 'bg-green-100 text-green-800' :
                        user.userStatus === 'Inactive' ? 'bg-yellow-100 text-yellow-800' :
                        'bg-red-100 text-red-800'
                        }">
                                        ${user.userStatus || 'N/A'}
                                    </span>
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium" style="color: var(--text-primary);">Role</label>
                                <p class="mt-1 text-sm" style="color: var(--text-secondary);">${user.role || 'N/A'}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium" style="color: var(--text-primary);">Character</label>
                                <p class="mt-1 text-sm" style="color: var(--text-secondary);">${user.character || 'N/A'}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium" style="color: var(--text-primary);">Points</label>
                                <p class="mt-1 text-sm" style="color: var(--text-secondary);">${user.points || 0}</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 pt-4 border-t" style="border-color: var(--border-color);">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium" style="color: var(--text-primary);">Created At</label>
                                <p class="mt-1 text-sm" style="color: var(--text-secondary);">${new Date(user.created_at).toLocaleDateString()}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium" style="color: var(--text-primary);">Last Updated</label>
                                <p class="mt-1 text-sm" style="color: var(--text-secondary);">${new Date(user.updated_at).toLocaleDateString()}</p>
                            </div>
                        </div>
                    </div>
                `;
                document.getElementById('userModal').classList.remove('hidden');
            })
            .catch(error => {
                console.error('Error fetching user details:', error);
                alert('Error loading user details');
            });
    }

    function closeUserModal() {
        document.getElementById('userModal').classList.add('hidden');
    }

    // Admin management functions
    function viewAdmin(adminId) {
        fetch(`/admin/management/admin/${adminId}`)
            .then(response => response.json())
            .then(admin => {
                const adminDetails = document.getElementById('adminDetails');
                adminDetails.innerHTML = `
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium" style="color: var(--text-primary);">Admin Name</label>
                                <p class="mt-1 text-sm" style="color: var(--text-secondary);">${admin.adminName || 'N/A'}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium" style="color: var(--text-primary);">Email</label>
                                <p class="mt-1 text-sm" style="color: var(--text-secondary);">${admin.adminEmail || 'N/A'}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium" style="color: var(--text-primary);">Phone Number</label>
                                <p class="mt-1 text-sm" style="color: var(--text-secondary);">${admin.adminPhoneNumber || 'N/A'}</p>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium" style="color: var(--text-primary);">Role</label>
                                <p class="mt-1 text-sm">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                    admin.role === 'Super Admin' ? 'bg-red-100 text-red-800' :
                    admin.role === 'Admin' ? 'bg-purple-100 text-purple-800' :
                    'bg-gray-100 text-gray-800'
                    }">
                                        ${admin.role || 'Admin'}
                                    </span>
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium" style="color: var(--text-primary);">Status</label>
                                <p class="mt-1 text-sm">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                    (admin.status || 'Active') === 'Active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'
                    }">
                                        ${admin.status || 'Active'}
                                    </span>
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium" style="color: var(--text-primary);">Admin ID</label>
                                <p class="mt-1 text-sm" style="color: var(--text-secondary);">${admin.adminID}</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 pt-4 border-t" style="border-color: var(--border-color);">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium" style="color: var(--text-primary);">Created At</label>
                                <p class="mt-1 text-sm" style="color: var(--text-secondary);">${admin.created_at ? new Date(admin.created_at).toLocaleDateString() : 'N/A'}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium" style="color: var(--text-primary);">Last Updated</label>
                                <p class="mt-1 text-sm" style="color: var(--text-secondary);">${admin.updated_at ? new Date(admin.updated_at).toLocaleDateString() : 'N/A'}</p>
                            </div>
                        </div>
                    </div>
                `;
                document.getElementById('adminModal').classList.remove('hidden');
            })
            .catch(error => {
                console.error('Error fetching admin details:', error);
                alert('Error loading admin details');
            });
    }

    function closeAdminModal() {
        document.getElementById('adminModal').classList.add('hidden');
    }

    // Close modals when clicking outside
    document.getElementById('userModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeUserModal();
        }
    });

    document.getElementById('adminModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeAdminModal();
        }
    });
</script>

<style>
/* Ensure table dividers respect CSS variables */
.divide-y > * + * {
    border-top: 1px solid var(--border-color);
}

/* Hover effects for interactive elements */
.hover\:opacity-90:hover {
    opacity: 0.9;
}

/* Focus states for form elements */
select:focus,
input:focus {
    outline: 2px solid transparent;
    outline-offset: 2px;
    border-color: var(--admin-primary);
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

/* Dark mode adjustments for form elements */
[data-theme="dark"] select,
[data-theme="dark"] input {
    background: var(--bg-primary);
    color: var(--text-primary);
    border-color: var(--border-color);
}

[data-theme="dark"] select option {
    background: var(--bg-secondary);
    color: var(--text-primary);
}

/* Modal backdrop for dark mode */
[data-theme="dark"] #userModal,
[data-theme="dark"] #adminModal {
    background-color: rgba(0, 0, 0, 0.7);
}

/* Ensure pagination links use theme colors */
.pagination {
    --pagination-color: var(--text-primary);
    --pagination-bg: var(--bg-secondary);
    --pagination-border-color: var(--border-color);
    --pagination-hover-color: var(--admin-primary);
    --pagination-hover-bg: var(--bg-primary);
    --pagination-active-color: white;
    --pagination-active-bg: var(--admin-primary);
}
</style>
@endsection