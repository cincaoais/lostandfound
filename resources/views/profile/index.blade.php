@extends('layouts.app')

@section('title', 'Profile Management')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="min-h-screen bg-gray-100 dark:bg-gray-900">
    <!-- Profile Banner -->
    <div class="relative h-44 bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 overflow-hidden">
        <div class="absolute inset-0">
            <div class="absolute -top-10 -right-10 w-48 h-48 bg-white/10 rounded-full"></div>
            <div class="absolute -bottom-16 -left-8 w-64 h-64 bg-white/5 rounded-full"></div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-gray-100 dark:from-gray-900"></div>
    </div>

    <div class="max-w-6xl mx-auto px-4 -mt-16 relative z-10 pb-8">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Left Sidebar - Profile Info & Navigation -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-900/30 p-6 lg:sticky lg:top-4">

                    <!-- Profile Picture & Basic Info -->
                    <div class="text-center mb-6">
                        <div class="relative inline-block">
                            <div class="w-28 h-28 bg-gray-300 dark:bg-gray-600 rounded-full flex items-center justify-center text-gray-600 dark:text-gray-300 mx-auto mb-4 overflow-hidden ring-4 ring-white dark:ring-gray-800 shadow-lg">
                                @if($user->profile_picture)
                                    @if(str_starts_with($user->profile_picture, 'data:image'))
                                        <!-- Base64 image from database -->
                                        <img src="{{ $user->profile_picture }}" 
                                             alt="Profile Picture" 
                                             class="w-full h-full object-cover rounded-full"
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    @else
                                        <!-- Fallback for old file-based images -->
                                        <img src="{{ asset('storage/profile_pictures/' . $user->profile_picture) }}" 
                                             alt="Profile Picture" 
                                             class="w-full h-full object-cover rounded-full"
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    @endif
                                    <!-- Fallback icon if image fails to load -->
                                    <div class="w-full h-full flex items-center justify-center" style="display: none;">
                                        <i class="fas fa-user text-3xl"></i>
                                    </div>
                                @else
                                    <i class="fas fa-user text-3xl"></i>
                                @endif
                            </div>
                            <button id="change-picture-btn" class="absolute bottom-0 right-0 bg-blue-500 text-white rounded-full w-8 h-8 flex items-center justify-center hover:bg-blue-600 transition-colors">
                                <i class="fas fa-camera text-sm"></i>
                            </button>
                        </div>
                        
                        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100">{{ $user->username }}</h2>
                        <p class="text-gray-600 dark:text-gray-300">{{ $user->userEmail ?? $user->email }}</p>
                        <p class="text-gray-600 dark:text-gray-300">{{ $user->userPhoneNumber ?? $user->phone_number }}</p>
                        
                        
                    </div>

                    <!-- Navigation Menu -->
                    <div class="space-y-2">
                        <button class="profile-nav-btn w-full text-left px-4 py-3 rounded-lg bg-blue-50 text-blue-700 border-l-4 border-blue-500 flex items-center" data-tab="profile">
                            <i class="fas fa-user mr-3"></i>
                            My Profile
                            <i class="fas fa-chevron-right ml-auto"></i>
                        </button>
                        
                        <button class="profile-nav-btn w-full text-left px-4 py-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200 flex items-center" data-tab="password">
                            <i class="fas fa-lock mr-3"></i>
                            Change Password
                            <i class="fas fa-chevron-right ml-auto"></i>
                        </button>

                        <button class="profile-nav-btn w-full text-left px-4 py-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200 flex items-center" data-tab="security">
                            <i class="fas fa-shield-alt mr-3"></i>
                            Security Questions
                            <i class="fas fa-chevron-right ml-auto"></i>
                        </button>

                        <button class="profile-nav-btn w-full text-left px-4 py-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200 flex items-center" data-tab="feedback">
                            <i class="fas fa-comment mr-3"></i>
                            Feedback
                            <i class="fas fa-chevron-right ml-auto"></i>
                        </button>
                    </div>

                    <!-- Logout Button -->
                    <div class="mt-6 pt-6 border-t dark:border-gray-700">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-900 transition-colors">
                                <i class="fas fa-sign-out-alt mr-2"></i>
                                Log out
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Profile Completion -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-900/30 p-6 mt-6">
                    @php
                        $completionFields = ['username', 'userEmail', 'userPhoneNumber', 'userGender', 'userDateOfBirth', 'profile_picture'];
                        $filled = collect($completionFields)->filter(fn($f) => !empty($user->$f))->count();
                        $completion = round(($filled / count($completionFields)) * 100);
                    @endphp
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Profile Completion</span>
                        <span class="text-sm font-bold {{ $completion === 100 ? 'text-green-600' : 'text-blue-600' }}">{{ $completion }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                        <div class="h-2 rounded-full transition-all duration-500 {{ $completion === 100 ? 'bg-green-500' : 'bg-blue-500' }}" style="width: {{ $completion }}%"></div>
                    </div>
                    @if($completion < 100)
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-2">Complete your profile for better experience</p>
                    @endif
                </div>

                <!-- Quick Stats -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-900/30 p-6 mt-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Your Statistics</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-300">Items Posted:</span>
                            <span class="font-semibold text-blue-600">{{ $stats['total_items_posted'] }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-300">Points Earned:</span>
                            <span class="font-semibold text-green-600">{{ $stats['points'] }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-300">Feedback Given:</span>
                            <span class="font-semibold text-purple-600">{{ $stats['total_feedback'] }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-300">Member Since:</span>
                            <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $stats['member_since'] }}</span>
                        </div>
                        @if($stats['age'])
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-300">Age:</span>
                            <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $stats['age'] }} years</span>
                        </div>
                        @endif
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-300">Status:</span>
                            <span class="font-semibold text-green-600 capitalize">{{ $stats['account_status'] }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Content Area -->
            <div class="lg:col-span-2">
                
                <!-- My Profile Tab -->
                <div id="profile-tab" class="content-tab bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-900/30 p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100">My Profile</h3>
                        <button id="edit-profile-btn" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-edit mr-2"></i>Edit Profile
                        </button>
                    </div>

                    <!-- Profile Information Display -->
                    <div id="profile-display" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Name</label>
                                <div class="bg-gray-50 dark:bg-gray-900 px-3 py-2 rounded-lg border dark:border-gray-700 dark:text-gray-200">{{ $user->username }}</div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Email account</label>
                                <div class="bg-gray-50 dark:bg-gray-900 px-3 py-2 rounded-lg border dark:border-gray-700 dark:text-gray-200">{{ $user->userEmail ?? $user->email }}</div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Phone number</label>
                                <div class="bg-gray-50 dark:bg-gray-900 px-3 py-2 rounded-lg border dark:border-gray-700 dark:text-gray-200">{{ $user->userPhoneNumber ?? $user->phone_number ?? 'Not provided' }}</div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Gender</label>
                                <div class="bg-gray-50 dark:bg-gray-900 px-3 py-2 rounded-lg border dark:border-gray-700 dark:text-gray-200">{{ $user->userGender ?? 'Not specified' }}</div>
                            </div>
                            @if(isset($user->userDateOfBirth))
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Date of Birth</label>
                                <div class="bg-gray-50 dark:bg-gray-900 px-3 py-2 rounded-lg border dark:border-gray-700 dark:text-gray-200">{{ $user->userDateOfBirth->format('F j, Y') }}</div>
                            </div>
                            @endif
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Role</label>
                                <div class="bg-gray-50 dark:bg-gray-900 px-3 py-2 rounded-lg border dark:border-gray-700 dark:text-gray-200 capitalize">{{ $user->role ?? 'User' }}</div>
                            </div>
                        </div>

                        @if($user->bio)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Bio</label>
                            <div class="bg-gray-50 dark:bg-gray-900 px-3 py-2 rounded-lg border dark:border-gray-700 dark:text-gray-200">{{ $user->bio }}</div>
                        </div>
                        @endif
                    </div>

                    <!-- Profile Edit Form (Hidden by default) -->
                    <form id="profile-edit-form" class="hidden space-y-4" enctype="multipart/form-data">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Name</label>
                                <input type="text" name="username" value="{{ $user->username }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Email</label>
                                <input type="email" name="userEmail" value="{{ $user->userEmail ?? $user->email }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200">
                            </div>
                            <div class="phone-input-container">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Phone Number</label>
                                <input type="text" 
                                       id="phone-input"
                                       name="userPhoneNumber" 
                                       value="{{ $user->userPhoneNumber ?? $user->phone_number }}" 
                                       placeholder="e.g., 0123456789"
                                       pattern="^01[0-9]{8,9}$"
                                       title="Phone number must start with 01 and contain 10-11 digits"
                                       maxlength="11"
                                       autocomplete="tel"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors duration-200 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200">
                                <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">Must start with 01 (e.g., 0123456789 or 01234567890)</p>
                                <!-- Phone validation message will be inserted here dynamically -->
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Gender</label>
                                <select name="userGender" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200">
                                    <option value="Male" {{ ($user->userGender ?? '') == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ ($user->userGender ?? '') == 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Other" {{ ($user->userGender ?? '') == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                            @if(isset($user->userDateOfBirth))
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Date of Birth</label>
                                <input type="date" name="userDateOfBirth" value="{{ $user->userDateOfBirth->format('Y-m-d') }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200">
                            </div>
                            @endif
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Profile Picture</label>
                                <input type="file" name="profile_picture" accept="image/*"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Bio</label>
                            <textarea name="bio" rows="3" placeholder="Tell us about yourself..."
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200">{{ $user->bio }}</textarea>
                        </div>

                        <div class="flex space-x-3">
                            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition-colors">
                                <i class="fas fa-save mr-2"></i>Save Changes
                            </button>
                            <button type="button" id="cancel-edit-btn" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Change Password Tab -->
                <div id="password-tab" class="content-tab bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-900/30 p-6 hidden">
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-6">Change Password</h3>

                    <form id="password-change-form" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Current Password</label>
                            <input type="password" name="current_password" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">New Password</label>
                            <input type="password" name="new_password" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200">
                            <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">Password must be at least 8 characters.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Confirm New Password</label>
                            <input type="password" name="new_password_confirmation" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200">
                        </div>

                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-key mr-2"></i>Change Password
                        </button>
                    </form>
                </div>

                <!-- Security Questions Tab -->
                <div id="security-tab" class="content-tab bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-900/30 p-6 hidden">
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-6">Security Questions</h3>

                    <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4 mb-6">
                        <div class="flex items-start">
                            <i class="fas fa-info-circle text-yellow-600 mt-1 mr-3"></i>
                            <div>
                                <h4 class="font-semibold text-yellow-800 dark:text-yellow-300">Security Questions Help</h4>
                                <p class="text-yellow-700 dark:text-yellow-400 text-sm mt-1">These questions will be used to verify your identity if you forget your password.</p>
                            </div>
                        </div>
                    </div>

                    <form id="security-questions-form" class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Security Question 1</label>
                            <input type="text" name="securityQuestion1" value="{{ $user->securityQuestion1 ?? '' }}"
                                   placeholder="e.g., What was the name of your first pet?"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 mb-2 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200">
                            <input type="text" name="securityAnswer1" placeholder="Your answer"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Security Question 2</label>
                            <input type="text" name="securityQuestion2" value="{{ $user->securityQuestion2 ?? '' }}"
                                   placeholder="e.g., What city were you born in?"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 mb-2 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200">
                            <input type="text" name="securityAnswer2" placeholder="Your answer"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Current Password (required for security)</label>
                            <input type="password" name="current_password" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200">
                        </div>

                        <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition-colors">
                            <i class="fas fa-shield-alt mr-2"></i>Update Security Questions
                        </button>
                    </form>
                </div>

                <!-- Feedback Tab -->
                <div id="feedback-tab" class="content-tab bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-900/30 p-6 hidden">
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-6">Feedback</h3>

                    <!-- Submit New Feedback -->
                    <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4 mb-6">
                        <h4 class="text-lg font-semibold text-blue-800 dark:text-blue-300 mb-3">Submit New Feedback</h4>
                        <form id="feedback-form" class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Your Feedback</label>
                                <textarea name="comment" rows="3" maxlength="100" required
                                          placeholder="Share your thoughts about the Residential Rental system..."
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200"></textarea>
                                <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">Maximum 100 characters</p>
                            </div>
                            
                            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="fas fa-paper-plane mr-2"></i>Submit Feedback
                            </button>
                        </form>
                    </div>

                    <!-- Feedback History -->
                    <div>
                        <h4 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-3">Your Feedback History</h4>
                        <div id="feedback-history" class="space-y-3">
                            @if($recentFeedback->isEmpty())
                                <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                                    <i class="fas fa-comment-slash text-3xl mb-2"></i>
                                    <p>No feedback submitted yet.</p>
                                </div>
                            @else
                                @foreach($recentFeedback as $feedback)
                                <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 feedback-item" data-feedback-id="{{ $feedback['id'] }}">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <p class="text-gray-800 dark:text-gray-100">{{ $feedback['comment'] }}</p>
                                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $feedback['date'] }} • {{ $feedback['days_ago'] }}</p>
                                        </div>
                                        <button class="delete-feedback-btn text-red-600 hover:text-red-800 ml-4" data-feedback-id="{{ $feedback['id'] }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Enhanced Profile Picture Upload Modal - DATABASE METHODS -->
<div id="picture-upload-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
        <h3 class="text-lg font-semibold dark:text-gray-100 mb-4">Change Profile Picture</h3>

        <!-- Method 1: Traditional File Upload -->
        <div class="mb-6">
            <h4 class="font-medium text-gray-700 dark:text-gray-200 mb-2">Method 1: File Upload</h4>
            <form id="picture-upload-form" enctype="multipart/form-data">
                <div class="mb-4">
                    <input type="file" name="profile_picture" accept="image/*" id="file-input"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200">
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">Max: 2MB. Formats: JPG, PNG, GIF</p>
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 mb-2">
                    Upload via Database
                </button>
            </form>
        </div>

        <!-- Method 2: Drag & Drop with Preview -->
        <div class="mb-6">
            <h4 class="font-medium text-gray-700 dark:text-gray-200 mb-2">Method 2: Drag & Drop</h4>
            <div id="drop-zone" class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-6 text-center hover:border-blue-400 transition-colors cursor-pointer">
                <div id="drop-content">
                    <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 dark:text-gray-500 mb-2"></i>
                    <p class="text-gray-600 dark:text-gray-300">Drag & drop image here or click to browse</p>
                </div>
                <div id="image-preview" class="hidden">
                    <img id="preview-img" src="" alt="Preview" class="max-w-full h-32 mx-auto rounded">
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-2">Click "Upload" to save</p>
                </div>
            </div>
            <button id="upload-preview-btn" class="hidden w-full bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 mt-2">
                Upload This Image
            </button>
        </div>

        <!-- Action Buttons -->
        <div class="flex space-x-2">
            @if($user->profile_picture)
            <button type="button" id="delete-picture-btn" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 flex-1">
                Delete
            </button>
            @endif
            <button type="button" id="cancel-picture-btn" class="bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-200 px-4 py-2 rounded hover:bg-gray-400 dark:hover:bg-gray-500 flex-1">
                Cancel
            </button>
        </div>
    </div>
</div>

<!-- Loading Indicator -->
<div id="loading-indicator" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 flex items-center space-x-3">
        <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
        <span class="text-gray-700 dark:text-gray-200">Processing...</span>
    </div>
</div>

<style>
.profile-nav-btn.active {
    background-color: rgb(239 246 255);
    color: rgb(29 78 216);
    border-left: 4px solid rgb(59 130 246);
}

@media (prefers-color-scheme: dark) {
    .dark .profile-nav-btn.active {
        background-color: rgba(29, 78, 216, 0.2);
        color: rgb(147 197 253);
    }

    .dark .feedback-item:hover {
        background-color: rgb(31 41 55);
    }

    .dark #drop-zone.dragover {
        border-color: #3B82F6;
        background-color: rgba(59, 130, 246, 0.1);
    }
}

.dark .profile-nav-btn.active {
    background-color: rgba(29, 78, 216, 0.2);
    color: rgb(147 197 253);
}

.dark .feedback-item:hover {
    background-color: rgb(31 41 55);
}

.dark #drop-zone.dragover {
    border-color: #3B82F6;
    background-color: rgba(59, 130, 246, 0.1);
}

.content-tab {
    animation: fadeIn 0.3s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.feedback-item {
    transition: all 0.3s ease;
}

.feedback-item:hover {
    background-color: rgb(243 244 246);
}

#drop-zone.dragover {
    border-color: #3B82F6;
    background-color: #EFF6FF;
}

/* Phone validation styles */
.phone-validation-msg {
    font-size: 0.875rem;
    margin-top: 0.25rem;
    animation: fadeInUp 0.3s ease-out;
}

input.border-red-500 {
    border-color: #ef4444 !important;
    box-shadow: 0 0 0 1px #ef4444;
}

input.border-green-500 {
    border-color: #10b981 !important;
    box-shadow: 0 0 0 1px #10b981;
}

input.border-yellow-500 {
    border-color: #f59e0b !important;
    box-shadow: 0 0 0 1px #f59e0b;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Smooth transitions for input states */
input[type="text"], input[type="email"], input[type="tel"] {
    transition: border-color 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}

/* Visual feedback for different validation states */
.phone-input-container .validation-icon {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    pointer-events: none;
}
</style>

<script>
class ProfileManager {
    constructor() {
        this.currentTab = 'profile';
        this.isEditing = false;
        this.selectedImageData = null;
        this.phoneValidationTimeout = null;
        this.initializeEventListeners();
        this.showTab('profile');
    }

    initializeEventListeners() {
        // Tab navigation
        document.querySelectorAll('.profile-nav-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const tab = e.currentTarget.getAttribute('data-tab');
                this.showTab(tab);
            });
        });
        
        // Initialize phone validation
        this.initializePhoneValidation();

        // Profile editing
        document.getElementById('edit-profile-btn').addEventListener('click', () => {
            this.toggleEditMode(true);
        });

        document.getElementById('cancel-edit-btn').addEventListener('click', () => {
            this.toggleEditMode(false);
        });

        document.getElementById('profile-edit-form').addEventListener('submit', (e) => {
            e.preventDefault();
            this.updateProfile();
        });

        // Password change
        document.getElementById('password-change-form').addEventListener('submit', (e) => {
            e.preventDefault();
            this.changePassword();
        });

        // Security questions
        document.getElementById('security-questions-form').addEventListener('submit', (e) => {
            e.preventDefault();
            this.updateSecurityQuestions();
        });

        // Feedback
        document.getElementById('feedback-form').addEventListener('submit', (e) => {
            e.preventDefault();
            this.submitFeedback();
        });

        // Profile picture modal
        document.getElementById('change-picture-btn').addEventListener('click', () => {
            document.getElementById('picture-upload-modal').classList.remove('hidden');
        });

        document.getElementById('cancel-picture-btn').addEventListener('click', () => {
            this.closeModal();
        });

        // Traditional file upload
        document.getElementById('picture-upload-form').addEventListener('submit', (e) => {
            e.preventDefault();
            this.uploadProfilePictureDatabase();
        });

        // Drag & Drop functionality
        this.initializeDragDrop();

        // Preview upload button
        document.getElementById('upload-preview-btn').addEventListener('click', () => {
            this.uploadImageFromPreview();
        });

        const deletePictureBtn = document.getElementById('delete-picture-btn');
        if (deletePictureBtn) {
            deletePictureBtn.addEventListener('click', () => {
                this.deleteProfilePicture();
            });
        }

        // Delete feedback buttons
        document.querySelectorAll('.delete-feedback-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const feedbackId = e.currentTarget.getAttribute('data-feedback-id');
                this.deleteFeedback(feedbackId);
            });
        });
    }

    initializePhoneValidation() {
        const phoneInput = document.getElementById('phone-input');
        if (phoneInput) {
            console.log('Initializing phone validation...');
            
            // Real-time validation as user types (with debounce)
            phoneInput.addEventListener('input', (e) => {
                clearTimeout(this.phoneValidationTimeout);
                this.phoneValidationTimeout = setTimeout(() => {
                    this.validatePhoneNumber(e.target);
                }, 300); // 300ms debounce
            });

            // Immediate validation on blur
            phoneInput.addEventListener('blur', (e) => {
                clearTimeout(this.phoneValidationTimeout);
                this.validatePhoneNumber(e.target);
            });

            // Format and restrict input
            phoneInput.addEventListener('keypress', (e) => {
                this.handlePhoneKeyPress(e);
            });

            // Handle paste events
            phoneInput.addEventListener('paste', (e) => {
                setTimeout(() => {
                    this.formatPhoneInput(e.target);
                    this.validatePhoneNumber(e.target);
                }, 0);
            });

            // Clear validation on focus if empty
            phoneInput.addEventListener('focus', (e) => {
                if (!e.target.value.trim()) {
                    this.clearPhoneValidation(e.target);
                }
            });
        } else {
            console.warn('Phone input not found during initialization');
        }
    }

    handlePhoneKeyPress(e) {
        const input = e.target;
        const key = e.key;
        
        // Allow backspace, delete, tab, escape, enter
        if (['Backspace', 'Delete', 'Tab', 'Escape', 'Enter'].includes(key)) {
            return;
        }
        
        // Allow Ctrl+A, Ctrl+C, Ctrl+V, Ctrl+X
        if (e.ctrlKey && ['a', 'c', 'v', 'x'].includes(key.toLowerCase())) {
            return;
        }
        
        // Only allow numbers
        if (!/^\d$/.test(key)) {
            e.preventDefault();
            return;
        }
        
        // Limit to 11 characters
        if (input.value.length >= 11) {
            e.preventDefault();
            return;
        }
        
        // Auto-format: ensure it starts with 01
        if (input.value.length === 0 && key !== '0') {
            e.preventDefault();
            return;
        }
        
        if (input.value.length === 1 && key !== '1') {
            e.preventDefault();
            return;
        }
    }

    formatPhoneInput(input) {
        let value = input.value.replace(/\D/g, ''); // Remove non-digits
        
        // Ensure it starts with 01
        if (value.length > 0 && !value.startsWith('01')) {
            if (value.startsWith('1')) {
                value = '0' + value;
            } else if (!value.startsWith('0')) {
                value = '01' + value;
            }
        }
        
        // Limit length
        if (value.length > 11) {
            value = value.substring(0, 11);
        }
        
        input.value = value;
    }

    validatePhoneNumber(input) {
        const value = input.value.trim();
        const container = input.closest('.phone-input-container');
        
        // Clear existing validation
        this.clearPhoneValidation(input);
        
        if (value === '') {
            return; // Don't validate empty field
        }
        
        const validationResult = this.getPhoneValidationResult(value);
        this.applyPhoneValidation(input, container, validationResult);
    }

    getPhoneValidationResult(phoneNumber) {
        const cleanPhone = phoneNumber.replace(/[\s\-]/g, '');
        
        if (cleanPhone.length === 0) {
            return { isValid: null, message: '', type: 'neutral' };
        }
        
        // Check length first
        if (cleanPhone.length < 10) {
            return { 
                isValid: false, 
                message: 'Phone number too short (minimum 10 digits)', 
                type: 'error' 
            };
        }
        
        if (cleanPhone.length > 11) {
            return { 
                isValid: false, 
                message: 'Phone number too long (maximum 11 digits)', 
                type: 'error' 
            };
        }
        
        // Check if starts with 01
        if (!cleanPhone.startsWith('01')) {
            return { 
                isValid: false, 
                message: 'Phone number must start with 01', 
                type: 'error' 
            };
        }
        
        // Check if it's valid Malaysian format
        if (!/^01[0-9]{8,9}$/.test(cleanPhone)) {
            return { 
                isValid: false, 
                message: 'Invalid Malaysian phone number format', 
                type: 'error' 
            };
        }
        
        // Valid!
        return { 
            isValid: true, 
            message: 'Valid Malaysian phone number ✓', 
            type: 'success' 
        };
    }

    applyPhoneValidation(input, container, result) {
        if (result.isValid === null) return;
        
        // Apply border color
        if (result.type === 'error') {
            input.classList.add('border-red-500');
            input.classList.remove('border-green-500', 'border-yellow-500');
        } else if (result.type === 'success') {
            input.classList.add('border-green-500');
            input.classList.remove('border-red-500', 'border-yellow-500');
        } else if (result.type === 'warning') {
            input.classList.add('border-yellow-500');
            input.classList.remove('border-red-500', 'border-green-500');
        }
        
        // Add validation message
        if (result.message) {
            this.addPhoneValidationMessage(container, result.message, result.type);
        }
    }

    clearPhoneValidation(input) {
        // Remove border colors
        input.classList.remove('border-red-500', 'border-green-500', 'border-yellow-500');
        
        // Remove validation message
        const container = input.closest('.phone-input-container');
        const existingMsg = container.querySelector('.phone-validation-msg');
        if (existingMsg) {
            existingMsg.remove();
        }
    }

    addPhoneValidationMessage(container, message, type) {
        const msgElement = document.createElement('p');
        msgElement.className = `phone-validation-msg text-sm mt-1 ${
            type === 'success' ? 'text-green-600' :
            type === 'error' ? 'text-red-600' :
            type === 'warning' ? 'text-yellow-600' :
            'text-gray-600'
        }`;
        
        // Add icon based on type
        const icon = type === 'success' ? '✓' : type === 'error' ? '✗' : '⚠';
        msgElement.innerHTML = `<span class="mr-1">${icon}</span>${message}`;
        
        container.appendChild(msgElement);
    }

    isValidMalaysianPhone(phoneNumber) {
        const cleanPhone = phoneNumber.replace(/[\s\-]/g, '');
        return /^01[0-9]{8,9}$/.test(cleanPhone);
    }

    // Rest of your existing methods...
    initializeDragDrop() {
        const dropZone = document.getElementById('drop-zone');
        const fileInput = document.getElementById('file-input');

        dropZone.addEventListener('click', () => {
            fileInput.click();
        });

        fileInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                this.handleImageFile(file);
            }
        });

        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('dragover');
        });

        dropZone.addEventListener('dragleave', () => {
            dropZone.classList.remove('dragover');
        });

        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('dragover');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                this.handleImageFile(files[0]);
            }
        });
    }

    handleImageFile(file) {
        console.log('Handling image file:', file.name, file.size, file.type);
        
        if (!file.type.startsWith('image/')) {
            this.showNotification('Please select an image file', 'error');
            return;
        }

        if (file.size > 2 * 1024 * 1024) { // 2MB limit
            this.showNotification('Image size must be less than 2MB', 'error');
            return;
        }

        const reader = new FileReader();
        reader.onload = (e) => {
            this.selectedImageData = e.target.result;
            console.log('Image converted to base64, size:', this.selectedImageData.length);
            this.showImagePreview(this.selectedImageData);
        };
        reader.onerror = (e) => {
            console.error('FileReader error:', e);
            this.showNotification('Failed to read image file', 'error');
        };
        reader.readAsDataURL(file);
    }

    showImagePreview(imageData) {
        const dropContent = document.getElementById('drop-content');
        const imagePreview = document.getElementById('image-preview');
        const previewImg = document.getElementById('preview-img');
        const uploadBtn = document.getElementById('upload-preview-btn');

        dropContent.classList.add('hidden');
        imagePreview.classList.remove('hidden');
        uploadBtn.classList.remove('hidden');
        
        previewImg.src = imageData;
    }

    hideImagePreview() {
        const dropContent = document.getElementById('drop-content');
        const imagePreview = document.getElementById('image-preview');
        const uploadBtn = document.getElementById('upload-preview-btn');

        dropContent.classList.remove('hidden');
        imagePreview.classList.add('hidden');
        uploadBtn.classList.add('hidden');
        
        this.selectedImageData = null;
    }

    closeModal() {
        document.getElementById('picture-upload-modal').classList.add('hidden');
        this.hideImagePreview();
        document.getElementById('picture-upload-form').reset();
        
        const fileInput = document.getElementById('file-input');
        fileInput.value = '';
    }

    showTab(tabName) {
        document.querySelectorAll('.profile-nav-btn').forEach(btn => {
            btn.classList.remove('active', 'bg-blue-50', 'text-blue-700', 'border-l-4', 'border-blue-500');
            btn.classList.add('hover:bg-gray-50', 'dark:hover:bg-gray-700', 'text-gray-700', 'dark:text-gray-200');
        });

        const activeBtn = document.querySelector(`[data-tab="${tabName}"]`);
        activeBtn.classList.add('active', 'bg-blue-50', 'text-blue-700', 'border-l-4', 'border-blue-500');
        activeBtn.classList.remove('hover:bg-gray-50', 'dark:hover:bg-gray-700', 'text-gray-700', 'dark:text-gray-200');

        document.querySelectorAll('.content-tab').forEach(tab => {
            tab.classList.add('hidden');
        });

        document.getElementById(`${tabName}-tab`).classList.remove('hidden');
        this.currentTab = tabName;
    }

    toggleEditMode(editing) {
        const displayDiv = document.getElementById('profile-display');
        const editForm = document.getElementById('profile-edit-form');
        const editBtn = document.getElementById('edit-profile-btn');

        if (editing) {
            displayDiv.classList.add('hidden');
            editForm.classList.remove('hidden');
            editBtn.style.display = 'none';
            
            // Initialize phone validation when edit mode is activated
            setTimeout(() => {
                this.initializePhoneValidation();
            }, 100);
        } else {
            displayDiv.classList.remove('hidden');
            editForm.classList.add('hidden');
            editBtn.style.display = 'block';
        }

        this.isEditing = editing;
    }

    async updateProfile() {
        const form = document.getElementById('profile-edit-form');
        const formData = new FormData(form);
        
        // Validate phone number before submitting
        const phoneInput = form.querySelector('#phone-input');
        if (phoneInput && !this.isValidMalaysianPhone(phoneInput.value)) {
            this.showNotification('Please enter a valid Malaysian phone number (starts with 01, 10-11 digits)', 'error');
            this.validatePhoneNumber(phoneInput);
            phoneInput.focus();
            return;
        }

        this.showLoading(true);

        try {
            console.log('Updating profile...');
            
            const response = await fetch('/profile/update', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            });

            const data = await response.json();
            console.log('Profile update response:', data);

            if (data.success) {
                this.showNotification('Profile updated successfully!', 'success');
                this.toggleEditMode(false);
                
                if (data.profile_picture_url) {
                    this.updateAllProfilePictures(data.profile_picture_url);
                }
                
                setTimeout(() => window.location.reload(), 1000);
            } else {
                this.showNotification(data.error || 'Failed to update profile', 'error');
            }
        } catch (error) {
            console.error('Error updating profile:', error);
            this.showNotification('Failed to update profile. Please try again.', 'error');
        } finally {
            this.showLoading(false);
        }
    }

    async changePassword() {
        const form = document.getElementById('password-change-form');
        const formData = new FormData(form);

        const newPassword = formData.get('new_password');
        const confirmPassword = formData.get('new_password_confirmation');

        if (newPassword !== confirmPassword) {
            this.showNotification('New passwords do not match', 'error');
            return;
        }

        this.showLoading(true);

        try {
            const response = await fetch('/profile/change-password', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    current_password: formData.get('current_password'),
                    new_password: newPassword,
                    new_password_confirmation: confirmPassword
                })
            });

            const data = await response.json();

            if (data.success) {
                this.showNotification('Password changed successfully!', 'success');
                form.reset();
            } else {
                this.showNotification(data.error || 'Failed to change password', 'error');
            }
        } catch (error) {
            console.error('Error changing password:', error);
            this.showNotification('Failed to change password. Please try again.', 'error');
        } finally {
            this.showLoading(false);
        }
    }

    async updateSecurityQuestions() {
        const form = document.getElementById('security-questions-form');
        const formData = new FormData(form);

        this.showLoading(true);

        try {
            const response = await fetch('/profile/security-questions', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    securityQuestion1: formData.get('securityQuestion1'),
                    securityAnswer1: formData.get('securityAnswer1'),
                    securityQuestion2: formData.get('securityQuestion2'),
                    securityAnswer2: formData.get('securityAnswer2'),
                    current_password: formData.get('current_password')
                })
            });

            const data = await response.json();

            if (data.success) {
                this.showNotification('Security questions updated successfully!', 'success');
                form.querySelector('input[name="securityAnswer1"]').value = '';
                form.querySelector('input[name="securityAnswer2"]').value = '';
                form.querySelector('input[name="current_password"]').value = '';
            } else {
                this.showNotification(data.error || 'Failed to update security questions', 'error');
            }
        } catch (error) {
            console.error('Error updating security questions:', error);
            this.showNotification('Failed to update security questions. Please try again.', 'error');
        } finally {
            this.showLoading(false);
        }
    }

    async submitFeedback() {
        const form = document.getElementById('feedback-form');
        const formData = new FormData(form);

        this.showLoading(true);

        try {
            const response = await fetch('/profile/feedback', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    comment: formData.get('comment')
                })
            });

            const data = await response.json();

            if (data.success) {
                this.showNotification('Thank you for your feedback!', 'success');
                form.reset();
                setTimeout(() => window.location.reload(), 1000);
            } else {
                this.showNotification(data.error || 'Failed to submit feedback', 'error');
            }
        } catch (error) {
            console.error('Error submitting feedback:', error);
            this.showNotification('Failed to submit feedback. Please try again.', 'error');
        } finally {
            this.showLoading(false);
        }
    }

    async uploadProfilePictureDatabase() {
        const form = document.getElementById('picture-upload-form');
        const fileInput = document.getElementById('file-input');
        
        if (!fileInput.files || fileInput.files.length === 0) {
            this.showNotification('Please select a file to upload', 'error');
            return;
        }

        const formData = new FormData(form);
        
        console.log('Uploading via database method...');

        this.showLoading(true);

        try {
            const response = await fetch('/profile/upload-picture-base64', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();

            if (data.success) {
                this.showNotification('Profile picture uploaded successfully!', 'success');
                this.closeModal();
                this.updateAllProfilePictures(data.image_url);
            } else {
                this.showNotification(data.error || 'Failed to upload picture', 'error');
            }
        } catch (error) {
            console.error('Error uploading picture:', error);
            this.showNotification('Failed to upload picture: ' + error.message, 'error');
        } finally {
            this.showLoading(false);
        }
    }

    async uploadImageFromPreview() {
        if (!this.selectedImageData) {
            this.showNotification('No image selected', 'error');
            return;
        }

        this.showLoading(true);

        try {
            const response = await fetch('/profile/upload-picture-ajax', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    image_data: this.selectedImageData
                })
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();

            if (data.success) {
                this.showNotification('Profile picture uploaded successfully!', 'success');
                this.closeModal();
                this.updateAllProfilePictures(data.image_url);
            } else {
                this.showNotification(data.error || 'Failed to upload picture', 'error');
            }
        } catch (error) {
            console.error('AJAX upload error:', error);
            this.showNotification('Failed to upload picture: ' + error.message, 'error');
        } finally {
            this.showLoading(false);
        }
    }

    updateAllProfilePictures(imageData) {
        console.log('Updating all profile pictures with new image data');
        
        const profileContainer = document.querySelector('.w-24.h-24.bg-gray-300.rounded-full');
        if (profileContainer) {
            const existingImg = profileContainer.querySelector('img');
            if (existingImg) {
                existingImg.src = imageData;
            } else {
                profileContainer.innerHTML = `<img src="${imageData}" alt="Profile Picture" class="w-full h-full object-cover rounded-full">`;
            }
        }
        
        const allProfileImages = document.querySelectorAll('img[alt="Profile Picture"]');
        allProfileImages.forEach((img) => {
            img.src = imageData;
        });
    }

    async deleteProfilePicture() {
        if (!confirm('Are you sure you want to delete your profile picture?')) {
            return;
        }

        this.showLoading(true);

        try {
            const response = await fetch('/profile/delete-picture', {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const data = await response.json();

            if (data.success) {
                this.showNotification('Profile picture deleted successfully!', 'success');
                this.closeModal();
                setTimeout(() => window.location.reload(), 1000);
            } else {
                this.showNotification(data.error || 'Failed to delete picture', 'error');
            }
        } catch (error) {
            console.error('Error deleting picture:', error);
            this.showNotification('Failed to delete picture. Please try again.', 'error');
        } finally {
            this.showLoading(false);
        }
    }

    async deleteFeedback(feedbackId) {
        if (!confirm('Are you sure you want to delete this feedback?')) {
            return;
        }

        this.showLoading(true);

        try {
            const response = await fetch(`/profile/feedback/${feedbackId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            });

            const data = await response.json();

            if (data.success) {
                this.showNotification('Feedback deleted successfully!', 'success');
                const feedbackItem = document.querySelector(`[data-feedback-id="${feedbackId}"]`);
                if (feedbackItem) {
                    feedbackItem.remove();
                }
            } else {
                this.showNotification(data.error || 'Failed to delete feedback', 'error');
            }
        } catch (error) {
            console.error('Error deleting feedback:', error);
            this.showNotification('Failed to delete feedback. Please try again.', 'error');
        } finally {
            this.showLoading(false);
        }
    }

    showLoading(show) {
        const loadingIndicator = document.getElementById('loading-indicator');
        if (show) {
            loadingIndicator.classList.remove('hidden');
        } else {
            loadingIndicator.classList.add('hidden');
        }
    }

    showNotification(message, type = 'info') {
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
}

// Initialize profile manager when page loads
document.addEventListener('DOMContentLoaded', () => {
    console.log('DOM loaded, initializing ProfileManager...');
    new ProfileManager();
});
</script>

@endsection