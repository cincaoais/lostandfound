<!DOCTYPE html>
<html lang="en">
<head>
    <script>
        (function() {
            var theme = localStorage.getItem('theme');
            if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Item Collection Verification - Lost & Found System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Dark mode styles - class-based */
        html.dark body { background-color: #0f172a; color: #e2e8f0; }
        html.dark .bg-white { background-color: #1e293b; }
        html.dark .bg-gray-100 { background-color: #0f172a; }
        html.dark .bg-gray-50 { background-color: #374151; }
        html.dark .bg-gray-200 { background-color: #374151; }
        html.dark .text-gray-900 { color: #f1f5f9; }
        html.dark .text-gray-800 { color: #e2e8f0; }
        html.dark .text-gray-700 { color: #cbd5e1; }
        html.dark .text-gray-600 { color: #94a3b8; }
        html.dark .text-gray-500 { color: #94a3b8; }
        html.dark .text-gray-400 { color: #64748b; }
        html.dark .border-gray-200 { border-color: #334155; }
        html.dark .border-gray-300 { border-color: #334155; }
        html.dark .bg-blue-50 { background-color: #1e3a5f; }
        html.dark .text-blue-700 { color: #93c5fd; }
        html.dark .text-blue-900 { color: #dbeafe; }
        html.dark .text-blue-600 { color: #60a5fa; }
        html.dark .bg-blue-100 { background-color: #1e3a5f; }
        html.dark .bg-yellow-50 { background-color: #422006; }
        html.dark .border-yellow-200 { border-color: #854d0e; }
        html.dark .text-yellow-700 { color: #fcd34d; }
        html.dark .text-yellow-800 { color: #fde68a; }
        html.dark .text-yellow-900 { color: #fef3c7; }
        html.dark .text-yellow-600 { color: #fbbf24; }
        html.dark .bg-red-50 { background-color: #450a0a; }
        html.dark .border-red-200 { border-color: #991b1b; }
        html.dark .text-red-800 { color: #fca5a5; }
        html.dark .text-red-700 { color: #fca5a5; }
        html.dark .text-red-400 { color: #f87171; }
        html.dark .bg-red-100 { background-color: #450a0a; }
        html.dark .bg-green-100 { background-color: #052e16; }
        html.dark .text-green-800 { color: #86efac; }
        html.dark input,
        html.dark textarea {
            background-color: #0f172a;
            color: #e2e8f0;
            border-color: #334155;
        }
        html.dark input::placeholder,
        html.dark textarea::placeholder {
            color: #64748b;
        }
        html.dark .hover\:text-blue-500:hover { color: #93c5fd; }
        html.dark .shadow-md { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3), 0 2px 4px -2px rgba(0, 0, 0, 0.2); }

        /* Dark mode styles - OS preference fallback */
        @media (prefers-color-scheme: dark) {
            html:not(.light) body { background-color: #0f172a; color: #e2e8f0; }
            html:not(.light) .bg-white { background-color: #1e293b; }
            html:not(.light) .bg-gray-100 { background-color: #0f172a; }
            html:not(.light) .bg-gray-50 { background-color: #374151; }
            html:not(.light) .bg-gray-200 { background-color: #374151; }
            html:not(.light) .text-gray-900 { color: #f1f5f9; }
            html:not(.light) .text-gray-800 { color: #e2e8f0; }
            html:not(.light) .text-gray-700 { color: #cbd5e1; }
            html:not(.light) .text-gray-600 { color: #94a3b8; }
            html:not(.light) .text-gray-500 { color: #94a3b8; }
            html:not(.light) .text-gray-400 { color: #64748b; }
            html:not(.light) .border-gray-200 { border-color: #334155; }
            html:not(.light) .border-gray-300 { border-color: #334155; }
            html:not(.light) .bg-blue-50 { background-color: #1e3a5f; }
            html:not(.light) .text-blue-700 { color: #93c5fd; }
            html:not(.light) .text-blue-900 { color: #dbeafe; }
            html:not(.light) .text-blue-600 { color: #60a5fa; }
            html:not(.light) .bg-blue-100 { background-color: #1e3a5f; }
            html:not(.light) .bg-yellow-50 { background-color: #422006; }
            html:not(.light) .border-yellow-200 { border-color: #854d0e; }
            html:not(.light) .text-yellow-700 { color: #fcd34d; }
            html:not(.light) .text-yellow-800 { color: #fde68a; }
            html:not(.light) .text-yellow-900 { color: #fef3c7; }
            html:not(.light) .text-yellow-600 { color: #fbbf24; }
            html:not(.light) .bg-red-50 { background-color: #450a0a; }
            html:not(.light) .border-red-200 { border-color: #991b1b; }
            html:not(.light) .text-red-800 { color: #fca5a5; }
            html:not(.light) .text-red-700 { color: #fca5a5; }
            html:not(.light) .text-red-400 { color: #f87171; }
            html:not(.light) .bg-red-100 { background-color: #450a0a; }
            html:not(.light) .bg-green-100 { background-color: #052e16; }
            html:not(.light) .text-green-800 { color: #86efac; }
            html:not(.light) input,
            html:not(.light) textarea {
                background-color: #0f172a;
                color: #e2e8f0;
                border-color: #334155;
            }
            html:not(.light) input::placeholder,
            html:not(.light) textarea::placeholder {
                color: #64748b;
            }
            html:not(.light) .hover\:text-blue-500:hover { color: #93c5fd; }
            html:not(.light) .shadow-md { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3), 0 2px 4px -2px rgba(0, 0, 0, 0.2); }
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <!-- Header -->
            <div class="text-center">
                <div class="mx-auto h-12 w-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-qrcode text-blue-600 text-xl"></i>
                </div>
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">Item Collection Verification</h2>
                <p class="mt-2 text-sm text-gray-600">Scan successful! Please verify the collection details below.</p>
            </div>

            <!-- Claim Information Card -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="border-b border-gray-200 pb-4 mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Claim Details</h3>
                    <p class="text-sm text-gray-500">Verification Code: {{ $claim->verification_code }}</p>
                </div>

                <!-- Item Information -->
                <div class="space-y-4">
                    <div class="flex items-center space-x-3">
                        @if($claim->item->imageUrl)
                        <img src="{{ $claim->item->imageUrl }}" alt="{{ $claim->item->description }}" 
                             class="h-16 w-16 rounded-lg object-cover">
                        @else
                        <div class="h-16 w-16 rounded-lg bg-gray-200 flex items-center justify-center">
                            <i class="fas fa-image text-gray-400"></i>
                        </div>
                        @endif
                        <div class="flex-1">
                            <h4 class="text-base font-medium text-gray-900">{{ $claim->item->description }}</h4>
                            <p class="text-sm text-gray-500">{{ $claim->item->category }} • {{ $claim->item->location }}</p>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                {{ $claim->item->itemType === 'found' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($claim->item->itemType) }} Item
                            </span>
                        </div>
                    </div>

                    <!-- Claimer Information -->
                    <div class="bg-gray-50 p-3 rounded-lg">
                        <h5 class="text-sm font-medium text-gray-700 mb-2">Claimer Information</h5>
                        <div class="space-y-1">
                            <p class="text-sm text-gray-900">
                                <i class="fas fa-user text-gray-400 mr-2"></i>
                                {{ $claim->claimer->userName }}
                            </p>
                            <p class="text-sm text-gray-900">
                                <i class="fas fa-envelope text-gray-400 mr-2"></i>
                                {{ $claim->claimer->userEmail }}
                            </p>
                        </div>
                    </div>

                    <!-- Claim Message -->
                    <div class="bg-blue-50 p-3 rounded-lg">
                        <h5 class="text-sm font-medium text-blue-700 mb-2">Claim Message</h5>
                        <p class="text-sm text-blue-900">{{ $claim->claim_message }}</p>
                    </div>

                    <!-- Evidence Description -->
                    @if($claim->evidence_description)
                    <div class="bg-yellow-50 p-3 rounded-lg">
                        <h5 class="text-sm font-medium text-yellow-700 mb-2">Evidence Provided</h5>
                        <p class="text-sm text-yellow-900">{{ $claim->evidence_description }}</p>
                    </div>
                    @endif

                    <!-- Timing Information -->
                    <div class="grid grid-cols-2 gap-3 text-xs text-gray-500">
                        <div>
                            <span class="font-medium">Claim Submitted:</span>
                            <br>{{ $claim->created_at->format('M d, Y H:i') }}
                        </div>
                        <div>
                            <span class="font-medium">Approved:</span>
                            <br>{{ $claim->approved_at->format('M d, Y H:i') }}
                        </div>
                    </div>

                    <!-- Expiration Warning -->
                    @if($claim->expires_at)
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                        <div class="flex items-center">
                            <i class="fas fa-clock text-yellow-600 mr-2"></i>
                            <span class="text-sm font-medium text-yellow-800">
                                Verification expires: {{ $claim->expires_at->format('M d, Y H:i') }}
                            </span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Verification Form -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <form id="verificationForm" class="space-y-4">
                    <div>
                        <label for="admin_username" class="block text-sm font-medium text-gray-700">Admin Username</label>
                        <input type="text" id="admin_username" name="admin_username" required
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm 
                                      focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Enter admin username">
                    </div>

                    <div>
                        <label for="admin_password" class="block text-sm font-medium text-gray-700">Admin Password</label>
                        <div class="relative">
                            <input type="password" id="admin_password" name="admin_password" required
                                   class="mt-1 block w-full px-3 py-2 pr-10 border border-gray-300 rounded-md shadow-sm 
                                          focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Enter admin password">
                            <button type="button" id="togglePassword" 
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <i class="fas fa-eye text-gray-400" id="passwordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="verification_notes" class="block text-sm font-medium text-gray-700">
                            Verification Notes (Optional)
                        </label>
                        <textarea id="verification_notes" name="verification_notes" rows="3"
                                  class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm 
                                         focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Add any notes about the verification process..."></textarea>
                    </div>

                    <div class="pt-4">
                        <button type="submit" id="verifyButton"
                                class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md 
                                       shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 
                                       focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 
                                       disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                            <i class="fas fa-check-circle mr-2"></i>
                            Verify Collection
                        </button>
                    </div>
                </form>
            </div>

            <!-- Security Notice -->
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-shield-alt text-red-400"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Security Notice</h3>
                        <div class="mt-2 text-sm text-red-700">
                            <ul class="list-disc pl-5 space-y-1">
                                <li>Only authorized administrators can verify item collections</li>
                                <li>Ensure the claimer has proper identification</li>
                                <li>Verify the item matches the description and evidence provided</li>
                                <li>This action will complete the claim process permanently</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Back Link -->
            <div class="text-center">
                <a href="{{ route('admin.verification') }}" 
                   class="text-sm text-blue-600 hover:text-blue-500">
                    ← Back to Admin Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Loading Modal -->
    <div id="loadingModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white rounded-lg p-6 text-center">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto mb-4"></div>
            <p class="text-gray-600">Processing verification...</p>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="successModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white rounded-lg p-6 text-center max-w-md">
            <div class="mx-auto h-12 w-12 bg-green-100 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-check text-green-600 text-xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Verification Completed!</h3>
            <p class="text-sm text-gray-600 mb-4">The item collection has been successfully verified and recorded.</p>
            <button onclick="redirectToAdmin()" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-md">
                Return to Admin Dashboard
            </button>
        </div>
    </div>

    <!-- Error Modal -->
    <div id="errorModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white rounded-lg p-6 text-center max-w-md">
            <div class="mx-auto h-12 w-12 bg-red-100 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-times text-red-600 text-xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Verification Failed</h3>
            <p id="errorMessage" class="text-sm text-gray-600 mb-4"></p>
            <button onclick="closeErrorModal()" 
                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-md">
                Try Again
            </button>
        </div>
    </div>

    <script>
        document.getElementById('verificationForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            const verifyButton = document.getElementById('verifyButton');
            
            // Show loading state
            verifyButton.disabled = true;
            verifyButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Verifying...';
            document.getElementById('loadingModal').classList.remove('hidden');
            
            try {
                const response = await fetch(`/admin/claim-verification/{{ $claim->verification_code }}/verify`, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                
                const data = await response.json();
                
                // Hide loading modal
                document.getElementById('loadingModal').classList.add('hidden');
                
                if (data.success) {
                    // Show success modal
                    document.getElementById('successModal').classList.remove('hidden');
                } else {
                    // Show error modal
                    document.getElementById('errorMessage').textContent = data.message || 'Verification failed. Please try again.';
                    document.getElementById('errorModal').classList.remove('hidden');
                }
            } catch (error) {
                console.error('Verification error:', error);
                
                // Hide loading modal
                document.getElementById('loadingModal').classList.add('hidden');
                
                // Show error modal
                document.getElementById('errorMessage').textContent = 'Network error. Please check your connection and try again.';
                document.getElementById('errorModal').classList.remove('hidden');
            } finally {
                // Reset button state
                verifyButton.disabled = false;
                verifyButton.innerHTML = '<i class="fas fa-check-circle mr-2"></i>Verify Collection';
            }
        });

        function redirectToAdmin() {
            window.location.href = '{{ route("admin.verification") }}';
        }

        function closeErrorModal() {
            document.getElementById('errorModal').classList.add('hidden');
        }

        // Password toggle functionality
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordField = document.getElementById('admin_password');
            const passwordIcon = document.getElementById('passwordIcon');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                passwordIcon.className = 'fas fa-eye-slash text-gray-400';
            } else {
                passwordField.type = 'password';
                passwordIcon.className = 'fas fa-eye text-gray-400';
            }
        });

        // Auto-focus on username field
        document.getElementById('admin_username').focus();

        // Handle Enter key submission
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                const form = document.getElementById('verificationForm');
                if (document.activeElement.tagName !== 'TEXTAREA') {
                    e.preventDefault();
                    form.dispatchEvent(new Event('submit'));
                }
            }
        });
    </script>
</body>
</html>