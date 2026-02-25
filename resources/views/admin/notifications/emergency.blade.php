<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emergency Notification System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- ADD THIS: Load theme settings from localStorage -->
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
        })();
    </script>
    
    <!-- ADD THIS: Theme CSS Variables -->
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

        /* Apply theme variables to body and key elements */
        body {
            background-color: var(--bg-primary);
            color: var(--text-primary);
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* Override Tailwind classes with theme variables */
        .bg-gray-50 {
            background-color: var(--bg-primary) !important;
        }

        .bg-white {
            background-color: var(--bg-secondary) !important;
            color: var(--text-primary) !important;
        }

        .text-gray-900 {
            color: var(--text-primary) !important;
        }

        .text-gray-600,
        .text-gray-700 {
            color: var(--text-secondary) !important;
        }

        .border-gray-200 {
            border-color: var(--border-color) !important;
        }

        .border {
            border-color: var(--border-color) !important;
        }

        /* Custom button styles using theme variables */
        .btn-primary {
            background: var(--admin-primary) !important;
            color: white !important;
        }

        .btn-primary:hover {
            background: var(--admin-secondary) !important;
        }

        /* Emergency specific styles that respect theme */
        .emergency-card {
            background: var(--bg-secondary);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
        }

        .emergency-header {
            background: linear-gradient(135deg, var(--admin-primary), var(--admin-accent));
        }

        /* Form elements with theme support */
        textarea, input[type="text"] {
            background-color: var(--bg-secondary) !important;
            color: var(--text-primary) !important;
            border-color: var(--border-color) !important;
        }

        textarea:focus, input[type="text"]:focus {
            border-color: var(--admin-primary) !important;
            box-shadow: 0 0 0 1px var(--admin-primary) !important;
        }

        /* Dark mode specific overrides */
        [data-theme="dark"] .bg-red-50 {
            background-color: #2d1b1b !important;
        }

        [data-theme="dark"] .bg-yellow-50 {
            background-color: #2d2416 !important;
        }

        [data-theme="dark"] .bg-gray-50 {
            background-color: var(--bg-primary) !important;
        }

        [data-theme="dark"] .text-red-800 {
            color: #fca5a5 !important;
        }

        [data-theme="dark"] .text-yellow-800 {
            color: #fcd34d !important;
        }

        [data-theme="dark"] .text-yellow-700 {
            color: #f59e0b !important;
        }

        [data-theme="dark"] .border-red-200 {
            border-color: #7f1d1d !important;
        }

        [data-theme="dark"] .border-yellow-200 {
            border-color: #78350f !important;
        }

        /* Priority selection cards */
        .priority-card {
            background: var(--bg-secondary);
            border: 2px solid var(--border-color);
            color: var(--text-primary);
        }

        .priority-card:hover {
            border-color: var(--admin-primary);
        }

        /* Smooth transitions for theme switching */
        * {
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }
    </style>
</head>
<body>
@php use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;@endphp
    <div class="min-h-screen py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="mb-8">
                <div class="flex items-center mb-4">
                    <a href="{{ route('admin.notifications.index') }}" class="hover:text-blue-800 mr-4" onclick="goBack()" style="color: var(--admin-primary);">
                        <i class="fas fa-arrow-left text-xl"></i>
                    </a>
                    <div>
                        <h1 class="text-3xl font-bold text-red-600 flex items-center">
                            <i class="fas fa-exclamation-triangle mr-3"></i>
                            Emergency Notification System
                        </h1>
                        <p class="mt-2" style="color: var(--text-secondary);">Send critical alerts to all active users immediately</p>
                    </div>
                </div>
                
                <!-- Warning Banner -->
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-red-600 mr-3"></i>
                        <div class="text-red-800">
                            <p class="font-semibold">Warning: Emergency Notification</p>
                            <p class="text-sm">This will send an immediate notification to all active users. Use only for genuine emergencies.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Active Users Info -->
            <div class="emergency-card rounded-lg shadow-sm p-6 mb-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="fas fa-users text-2xl mr-4" style="color: var(--admin-primary);"></i>
                        <div>
                            <h3 class="text-lg font-semibold" style="color: var(--text-primary);">Active Users</h3>
                            <p style="color: var(--text-secondary);">Users who will receive this emergency notification</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-3xl font-bold" style="color: var(--admin-primary);" id="activeUsersCount">
                            {{ $activeUsers ?? 0 }}
                        </div>
                        <div class="text-sm" style="color: var(--text-secondary);">Active Users</div>
                        <button onclick="refreshActiveUsers()" class="text-xs mt-1 hover:opacity-80" style="color: var(--admin-primary);">
                            <i class="fas fa-refresh mr-1"></i>Refresh
                        </button>
                    </div>
                </div>
            </div>

            <!-- Emergency Notification Form -->
            <div class="emergency-card rounded-lg shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b text-white emergency-header" style="border-color: var(--border-color);">
                    <h3 class="text-lg font-medium flex items-center">
                        <i class="fas fa-broadcast-tower mr-2"></i>
                        Send Emergency Notification
                    </h3>
                </div>
                
                <form id="emergencyForm" class="p-6 space-y-6">
                    @csrf
                    <!-- Priority Level -->
                    <div>
                        <label class="block text-sm font-medium mb-3" style="color: var(--text-primary);">Priority Level *</label>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            <label class="cursor-pointer">
                                <input type="radio" name="priority" value="low" class="sr-only peer">
                                <div class="priority-card p-4 rounded-lg text-center peer-checked:border-yellow-500 peer-checked:bg-yellow-50 hover:border-yellow-300 transition-colors">
                                    <i class="fas fa-info-circle text-2xl text-yellow-600 mb-2"></i>
                                    <div class="font-medium" style="color: var(--text-primary);">Low</div>
                                    <div class="text-sm" style="color: var(--text-secondary);">Informational</div>
                                </div>
                            </label>
                            
                            <label class="cursor-pointer">
                                <input type="radio" name="priority" value="medium" class="sr-only peer">
                                <div class="priority-card p-4 rounded-lg text-center peer-checked:border-orange-500 peer-checked:bg-orange-50 hover:border-orange-300 transition-colors">
                                    <i class="fas fa-exclamation-triangle text-2xl text-orange-600 mb-2"></i>
                                    <div class="font-medium" style="color: var(--text-primary);">Medium</div>
                                    <div class="text-sm" style="color: var(--text-secondary);">Important</div>
                                </div>
                            </label>
                            
                            <label class="cursor-pointer">
                                <input type="radio" name="priority" value="high" class="sr-only peer" checked>
                                <div class="priority-card p-4 rounded-lg text-center peer-checked:border-red-500 peer-checked:bg-red-50 hover:border-red-300 transition-colors">
                                    <i class="fas fa-exclamation text-2xl text-red-600 mb-2"></i>
                                    <div class="font-medium" style="color: var(--text-primary);">High</div>
                                    <div class="text-sm" style="color: var(--text-secondary);">Urgent</div>
                                </div>
                            </label>
                            
                            <label class="cursor-pointer">
                                <input type="radio" name="priority" value="critical" class="sr-only peer">
                                <div class="priority-card p-4 rounded-lg text-center peer-checked:border-red-700 peer-checked:bg-red-100 hover:border-red-500 transition-colors">
                                    <i class="fas fa-skull-crossbones text-2xl text-red-700 mb-2"></i>
                                    <div class="font-medium" style="color: var(--text-primary);">Critical</div>
                                    <div class="text-sm" style="color: var(--text-secondary);">Emergency</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Message Content -->
                    <div>
                        <label for="message" class="block text-sm font-medium mb-2" style="color: var(--text-primary);">
                            Emergency Message *
                        </label>
                        <textarea id="message" name="message" rows="6" 
                                  class="w-full rounded-md shadow-sm focus:ring-2"
                                  style="border-color: var(--border-color); background: var(--bg-secondary); color: var(--text-primary);"
                                  placeholder="Enter your emergency message here. Be clear, concise, and provide necessary instructions..."
                                  maxlength="1000"></textarea>
                        <div class="mt-2 flex justify-between text-sm">
                            <span style="color: var(--text-secondary);">Maximum 1000 characters</span>
                            <span id="charCount" style="color: var(--text-secondary);">0/1000</span>
                        </div>
                    </div>

                    <!-- Message Preview -->
                    <div id="messagePreview" class="hidden">
                        <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Message Preview</label>
                        <div class="p-4 rounded-lg" style="background: var(--bg-primary); border: 1px solid var(--border-color);">
                            <div class="flex items-start space-x-3">
                                <div id="previewIcon" class="flex-shrink-0 mt-1">
                                    <i class="fas fa-exclamation text-red-600"></i>
                                </div>
                                <div class="flex-1">
                                    <div id="previewContent" class="font-medium" style="color: var(--text-primary);"></div>
                                    <div class="text-xs mt-1" style="color: var(--text-secondary);">
                                        Emergency notification • <span id="previewTime"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Confirmation Checkbox -->
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <label class="flex items-start space-x-3 cursor-pointer">
                            <input type="checkbox" id="confirmSend" name="confirm_send" 
                                   class="mt-1 rounded text-red-600"
                                   style="border-color: var(--border-color);">
                            <div class="text-sm">
                                <div class="font-medium text-yellow-800">Confirmation Required</div>
                                <div class="text-yellow-700">
                                    I understand that this emergency notification will be sent immediately to 
                                    <span id="confirmUserCount" class="font-semibold">{{ $activeUsers ?? 0 }}</span> active users 
                                    and cannot be recalled once sent.
                                </div>
                            </div>
                        </label>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-end space-x-3 pt-6" style="border-top: 1px solid var(--border-color);">
                        <button type="button" onclick="goBack()" 
                                class="px-6 py-2 border rounded-md hover:opacity-80 transition-colors"
                                style="border-color: var(--border-color); color: var(--text-primary); background: var(--bg-secondary);">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </button>
                        <button type="button" onclick="showPreview()" 
                                class="px-6 py-2 text-white rounded-md hover:opacity-80 transition-colors btn-primary">
                            <i class="fas fa-eye mr-2"></i>Preview
                        </button>
                        <button type="submit" id="sendButton" disabled
                                class="px-6 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 disabled:bg-gray-400 disabled:cursor-not-allowed transition-colors">
                            <i class="fas fa-paper-plane mr-2"></i>Send Emergency Alert
                        </button>
                    </div>
                </form>
            </div>

            <!-- Recent Emergency Alerts -->
            <div class="mt-8 emergency-card rounded-lg shadow-sm overflow-hidden">
                <div class="px-6 py-4" style="border-bottom: 1px solid var(--border-color);">
                    <h3 class="text-lg font-medium" style="color: var(--text-primary);">Recent Emergency Alerts</h3>
                </div>
                <div id="recentAlerts" class="divide-y" style="border-color: var(--border-color);">
                    @if(isset($recentEmergencyNotifications) && $recentEmergencyNotifications->count() > 0)
                        @foreach($recentEmergencyNotifications as $notification)
                        <div class="p-6 flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <div class="flex-shrink-0">
                                    @php
                                        $iconClass = 'fas fa-exclamation-triangle text-red-600';
                                        if (str_contains($notification['message'], 'CRITICAL')) {
                                            $iconClass = 'fas fa-skull-crossbones text-red-700';
                                        } elseif (str_contains($notification['message'], 'HIGH')) {
                                            $iconClass = 'fas fa-exclamation text-red-600';
                                        } elseif (str_contains($notification['message'], 'MEDIUM')) {
                                            $iconClass = 'fas fa-exclamation-triangle text-orange-600';
                                        } elseif (str_contains($notification['message'], 'LOW')) {
                                            $iconClass = 'fas fa-info-circle text-yellow-600';
                                        }
                                    @endphp
                                    <i class="{{ $iconClass }}"></i>
                                </div>
                                <div>
                                    <div class="text-sm font-medium" style="color: var(--text-primary);">
                                        {{ Str::limit($notification['message'], 60) }}
                                    </div>
                                    <div class="text-sm" style="color: var(--text-secondary);">
                                        Sent {{ $notification['timestamp']->diffForHumans() }} • 
                                        {{ ucfirst($notification['priority']) }} Priority • 
                                        {{ $notification['recipients_count'] }} recipients
                                    </div>
                                </div>
                            </div>
                            <div class="text-sm" style="color: var(--text-secondary);">{{ $notification['user_name'] }}</div>
                        </div>
                        @endforeach
                    @else
                        <div class="p-6 text-center" style="color: var(--text-secondary);">
                            <i class="fas fa-inbox text-3xl mb-2"></i>
                            <p>No recent emergency alerts</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- All your existing modals remain the same but with theme-aware styles -->
    <!-- Loading Modal -->
    <div id="loadingModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-1/2 mx-auto p-5 border w-96 shadow-lg rounded-md transform -translate-y-1/2" style="background: var(--bg-secondary); border-color: var(--border-color);">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                    <i class="fas fa-paper-plane text-red-600"></i>
                </div>
                <h3 class="text-lg font-medium mb-2" style="color: var(--text-primary);">Sending Emergency Alert</h3>
                <p class="text-sm mb-4" style="color: var(--text-secondary);">Please wait while we send the notification to all active users...</p>
                <div class="flex items-center justify-center">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-red-600"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="successModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-1/2 mx-auto p-5 border w-96 shadow-lg rounded-md transform -translate-y-1/2" style="background: var(--bg-secondary); border-color: var(--border-color);">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100 mb-4">
                    <i class="fas fa-check text-green-600"></i>
                </div>
                <h3 class="text-lg font-medium mb-2" style="color: var(--text-primary);">Alert Sent Successfully!</h3>
                <p id="successMessage" class="text-sm mb-6" style="color: var(--text-secondary);"></p>
                <button onclick="closeSuccessModal()" 
                        class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-md transition-colors">
                    OK
                </button>
            </div>
        </div>
    </div>

    <!-- Error Modal -->
    <div id="errorModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-1/2 mx-auto p-5 border w-96 shadow-lg rounded-md transform -translate-y-1/2" style="background: var(--bg-secondary); border-color: var(--border-color);">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                    <i class="fas fa-exclamation-triangle text-red-600"></i>
                </div>
                <h3 class="text-lg font-medium mb-2" style="color: var(--text-primary);">Error</h3>
                <p id="errorMessage" class="text-sm mb-6" style="color: var(--text-secondary);"></p>
                <button onclick="closeErrorModal()" 
                        class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-md transition-colors">
                    OK
                </button>
            </div>
        </div>
    </div>

    <!-- All your existing JavaScript remains the same -->
    <script>
        // Your existing JavaScript code here...
        // [Keep all your existing JavaScript functions]
        
        // Form elements
        const form = document.getElementById('emergencyForm');
        const messageTextarea = document.getElementById('message');
        const charCount = document.getElementById('charCount');
        const confirmCheckbox = document.getElementById('confirmSend');
        const sendButton = document.getElementById('sendButton');
        const messagePreview = document.getElementById('messagePreview');

        // Priority icons mapping
        const priorityIcons = {
            low: 'fas fa-info-circle text-yellow-600',
            medium: 'fas fa-exclamation-triangle text-orange-600',
            high: 'fas fa-exclamation text-red-600',
            critical: 'fas fa-skull-crossbones text-red-700'
        };

        // Character counter
        messageTextarea.addEventListener('input', function() {
            const currentLength = this.value.length;
            charCount.textContent = `${currentLength}/1000`;
            
            if (currentLength > 950) {
                charCount.classList.add('text-red-600');
            } else {
                charCount.classList.remove('text-red-600');
            }
            
            validateForm();
        });

        // Form validation
        function validateForm() {
            const message = messageTextarea.value.trim();
            const priority = document.querySelector('input[name="priority"]:checked');
            const confirmed = confirmCheckbox.checked;
            
            const isValid = message.length > 0 && priority && confirmed;
            sendButton.disabled = !isValid;
        }

        // Event listeners for validation
        document.querySelectorAll('input[name="priority"]').forEach(radio => {
            radio.addEventListener('change', validateForm);
        });

        confirmCheckbox.addEventListener('change', validateForm);

        // Refresh active users count
        function refreshActiveUsers() {
            fetch('{{ route("admin.notifications.active-users-count") }}', {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('activeUsersCount').textContent = data.count;
                    document.getElementById('confirmUserCount').textContent = data.count;
                }
            })
            .catch(error => {
                console.error('Error refreshing user count:', error);
            });
        }

        // Show message preview
        function showPreview() {
            const message = messageTextarea.value.trim();
            const priority = document.querySelector('input[name="priority"]:checked');
            
            if (!message || !priority) {
                alert('Please fill in the message and select a priority level.');
                return;
            }

            const previewContent = document.getElementById('previewContent');
            const previewIcon = document.getElementById('previewIcon');
            const previewTime = document.getElementById('previewTime');

            // Update preview content
            previewContent.textContent = `[EMERGENCY - ${priority.value.toUpperCase()}] ${message}`;
            previewIcon.innerHTML = `<i class="${priorityIcons[priority.value]}"></i>`;
            previewTime.textContent = new Date().toLocaleTimeString();

            // Show preview
            messagePreview.classList.remove('hidden');
            messagePreview.scrollIntoView({ behavior: 'smooth' });
        }

        // Handle form submission
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(form);
            const message = formData.get('message').trim();
            const priority = formData.get('priority');
            const confirmSend = formData.get('confirm_send');

            if (!message || !priority || !confirmSend) {
                alert('Please fill in all required fields and confirm the action.');
                return;
            }

            // Show loading modal
            document.getElementById('loadingModal').classList.remove('hidden');

            // Send emergency notification
            sendEmergencyNotification({
                message: message,
                priority: priority,
                confirm_send: true
            });
        });

        function sendEmergencyNotification(data) {
            console.log('Sending emergency notification with data:', data);
            
            fetch('{{ route("admin.notifications.send-emergency") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            })
            .then(response => {
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                
                return response.text().then(text => {
                    console.log('Raw response text:', text);
                    
                    try {
                        const jsonData = JSON.parse(text);
                        return { data: jsonData, status: response.status, ok: response.ok };
                    } catch (e) {
                        console.error('Failed to parse JSON response:', e);
                        console.error('Response text was:', text);
                        
                        if (text.includes('<html>') || text.includes('<!DOCTYPE')) {
                            throw new Error('Server returned HTML instead of JSON. This usually indicates a server error or redirect.');
                        }
                        
                        throw new Error('Invalid JSON response from server');
                    }
                });
            })
            .then(result => {
                console.log('Parsed result:', result);
                
                document.getElementById('loadingModal').classList.add('hidden');
                
                if (result.ok && result.data.success) {
                    console.log('Success! Recipients count:', result.data.recipients_count);
                    console.log('Debug info:', result.data.debug_info);
                    
                    const successMessage = document.getElementById('successMessage');
                    successMessage.textContent = result.data.message;
                    document.getElementById('successModal').classList.remove('hidden');
                    
                    // Reset form
                    form.reset();
                    messagePreview.classList.add('hidden');
                    validateForm();
                    
                    // Refresh recent alerts
                    refreshRecentAlerts();
                    
                    // Refresh active users count
                    refreshActiveUsers();
                    
                } else {
                    console.error('Request failed:', result);
                    let errorMessage = 'An error occurred while sending the notification.';
                    
                    if (result.data && result.data.message) {
                        errorMessage = result.data.message;
                    } else if (!result.ok) {
                        errorMessage = `Server error (${result.status}). The notification may have been sent despite this error.`;
                    }
                    
                    if (result.data && result.data.debug_info) {
                        console.log('Debug info:', result.data.debug_info);
                        
                        if (result.data.debug_info.verified_count > 0) {
                            errorMessage += ` Note: ${result.data.debug_info.verified_count} notifications were actually sent successfully.`;
                        }
                    }
                    
                    showError(errorMessage);
                }
            })
            .catch(error => {
                console.error('Network or parsing error:', error);
                document.getElementById('loadingModal').classList.add('hidden');
                
                let errorMessage = 'Network error occurred. ';
                
                if (error.message.includes('HTML instead of JSON')) {
                    errorMessage += 'The server may have encountered an error. Please check the server logs and try again.';
                } else {
                    errorMessage += 'Please check your connection and try again. The notification may have been sent despite this error.';
                }
                
                showError(errorMessage);
            });
        }

        // Show error modal
        function showError(message) {
            document.getElementById('errorMessage').textContent = message;
            document.getElementById('errorModal').classList.remove('hidden');
        }

        // Close success modal
        function closeSuccessModal() {
            document.getElementById('successModal').classList.add('hidden');
        }

        // Close error modal
        function closeErrorModal() {
            document.getElementById('errorModal').classList.add('hidden');
        }

        // Go back function
        function goBack() {
            if (messageTextarea.value.trim() !== '' && !confirm('Are you sure you want to leave? Any unsaved changes will be lost.')) {
                return;
            }
            window.location.href = '{{ route("admin.notifications.index") }}';
        }

        // Refresh recent alerts
        function refreshRecentAlerts() {
            fetch('{{ route("admin.notifications.recent-emergency") }}', {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.notifications.length > 0) {
                    const recentAlertsContainer = document.getElementById('recentAlerts');
                    recentAlertsContainer.innerHTML = '';
                    
                    data.notifications.forEach(notification => {
                        const alertDiv = document.createElement('div');
                        alertDiv.className = 'p-6 flex items-center justify-between';
                        
                        let iconClass = 'fas fa-exclamation-triangle text-red-600';
                        if (notification.priority === 'critical') {
                            iconClass = 'fas fa-skull-crossbones text-red-700';
                        } else if (notification.priority === 'high') {
                            iconClass = 'fas fa-exclamation text-red-600';
                        } else if (notification.priority === 'medium') {
                            iconClass = 'fas fa-exclamation-triangle text-orange-600';
                        } else if (notification.priority === 'low') {
                            iconClass = 'fas fa-info-circle text-yellow-600';
                        }
                        
                        alertDiv.innerHTML = `
                            <div class="flex items-center space-x-4">
                                <div class="flex-shrink-0">
                                    <i class="${iconClass}"></i>
                                </div>
                                <div>
                                    <div class="text-sm font-medium" style="color: var(--text-primary);">
                                        ${notification.message.length > 60 ? notification.message.substring(0, 60) + '...' : notification.message}
                                    </div>
                                    <div class="text-sm" style="color: var(--text-secondary);">
                                        Sent ${notification.timestamp} • 
                                        ${notification.priority.charAt(0).toUpperCase() + notification.priority.slice(1)} Priority • 
                                        ${notification.recipients_count} recipients
                                    </div>
                                </div>
                            </div>
                            <div class="text-sm" style="color: var(--text-secondary);">${notification.sent_by}</div>
                        `;
                        
                        recentAlertsContainer.appendChild(alertDiv);
                    });
                }
            })
            .catch(error => {
                console.error('Error refreshing recent alerts:', error);
            });
        }

        // Initialize form
        document.addEventListener('DOMContentLoaded', function() {
            validateForm();
            
            // Update user count in confirmation text
            const activeUsersCount = document.getElementById('activeUsersCount').textContent;
            document.getElementById('confirmUserCount').textContent = activeUsersCount;
            
            // Auto-refresh active users count every 30 seconds
            setInterval(refreshActiveUsers, 30000);
        });

        // Close modals when clicking outside
        document.getElementById('loadingModal').addEventListener('click', function(e) {
            if (e.target === this) {
                // Don't allow closing loading modal by clicking outside
            }
        });

        document.getElementById('successModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeSuccessModal();
            }
        });

        document.getElementById('errorModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeErrorModal();
            }
        });
    </script>
</body>
</html>