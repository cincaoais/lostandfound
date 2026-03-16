<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verification Code Expired - Lost & Found System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <!-- Header -->
            <div class="text-center">
                <div class="mx-auto h-16 w-16 bg-red-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-clock text-red-600 text-2xl"></i>
                </div>
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">Verification Code Expired</h2>
                <p class="mt-2 text-sm text-gray-600">This QR code is no longer valid for item collection.</p>
            </div>

            <!-- Claim Information Card -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="border-b border-gray-200 pb-4 mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Claim Details</h3>
                    <p class="text-sm text-gray-500">Verification Code: {{ $Claim->verification_code }}</p>
                </div>

                <!-- Expired Notice -->
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-red-400"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">Code Expired</h3>
                            <div class="mt-2 text-sm text-red-700">
                                <p>This verification code expired on {{ $Claim->expires_at->format('M d, Y \a\t H:i') }}.</p>
                                <p class="mt-1">The QR code was valid for 7 days from approval.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Item Information -->
                <div class="space-y-3">
                    <div class="flex items-center space-x-3">
                        @if($Claim->item->imageUrl)
                        <img src="{{ $Claim->item->imageUrl }}" alt="{{ $Claim->item->description }}" 
                             class="h-12 w-12 rounded-lg object-cover">
                        @else
                        <div class="h-12 w-12 rounded-lg bg-gray-200 flex items-center justify-center">
                            <i class="fas fa-image text-gray-400"></i>
                        </div>
                        @endif
                        <div class="flex-1">
                            <h4 class="text-base font-medium text-gray-900">{{ $Claim->item->description }}</h4>
                            <p class="text-sm text-gray-500">{{ $Claim->item->category }} • {{ $Claim->item->location }}</p>
                        </div>
                    </div>

                    <!-- Claimer Information -->
                    <div class="bg-gray-50 p-3 rounded-lg">
                        <h5 class="text-sm font-medium text-gray-700 mb-2">Claimer Information</h5>
                        <div class="space-y-1">
                            <p class="text-sm text-gray-900">
                                <i class="fas fa-user text-gray-400 mr-2"></i>
                                {{ $Claim->claimer->userName }}
                            </p>
                            <p class="text-sm text-gray-900">
                                <i class="fas fa-envelope text-gray-400 mr-2"></i>
                                {{ $Claim->claimer->userEmail }}
                            </p>
                        </div>
                    </div>

                    <!-- Timeline -->
                    <div class="bg-yellow-50 p-3 rounded-lg">
                        <h5 class="text-sm font-medium text-yellow-700 mb-2">Timeline</h5>
                        <div class="space-y-1 text-xs text-yellow-900">
                            <p><strong>Claim Submitted:</strong> {{ $Claim->created_at->format('M d, Y H:i') }}</p>
                            <p><strong>Approved:</strong> {{ $Claim->approved_at->format('M d, Y H:i') }}</p>
                            <p><strong>Expired:</strong> {{ $Claim->expires_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Next Steps -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">What happens next?</h3>
                <div class="space-y-3">
                    <div class="flex items-start">
                        <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                        <div>
                            <p class="text-sm text-gray-700">
                                <strong>For the claimer:</strong> Contact the system administrator to request a new verification code or discuss alternative collection arrangements.
                            </p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-user-shield text-green-500 mt-1 mr-3"></i>
                        <div>
                            <p class="text-sm text-gray-700">
                                <strong>For administrators:</strong> You can manually verify this claim through the admin dashboard or generate a new QR code if appropriate.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="space-y-3">
                <a href="{{ route('admin.verification') }}" 
                   class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md 
                          shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 
                          focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    <i class="fas fa-tachometer-alt mr-2"></i>
                    Go to Admin Dashboard
                </a>
                
                <button onclick="contactSupport()" 
                        class="w-full flex justify-center py-3 px-4 border border-gray-300 rounded-md 
                               shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 
                               focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    <i class="fas fa-headset mr-2"></i>
                    Contact Support
                </button>
            </div>

            <!-- Contact Information -->
            <div class="text-center text-xs text-gray-500">
                <p>Need immediate assistance?</p>
                <p>Contact IT Support: <a href="mailto:support@lostandfound.com" class="text-blue-600">support@lostandfound.com</a></p>
            </div>
        </div>
    </div>

    <script>
        function contactSupport() {
            const subject = encodeURIComponent(`Expired Verification Code - Claim #${String({{ $Claim->id }}).padStart(6, '0')}`);
            const body = encodeURIComponent(`Dear Support Team,

The verification code for the following claim has expired and requires assistance:

Claim ID: #${String({{ $Claim->id }}).padStart(6, '0')}
Verification Code: {{ $Claim->verification_code }}
Item: {{ $Claim->item->description }}
Claimer: {{ $Claim->claimer->userName }} ({{ $Claim->claimer->userEmail }})
Expired On: {{ $Claim->expires_at->format('M d, Y H:i') }}

Please assist with generating a new verification code or arranging alternative collection method.

Thank you.`);
            
            window.location.href = `mailto:support@lostandfound.com?subject=${subject}&body=${body}`;
        }

        // Auto-redirect to admin dashboard after 30 seconds
        let countdown = 30;
        const countdownElement = document.createElement('p');
        countdownElement.className = 'text-xs text-gray-500 text-center mt-4';
        countdownElement.textContent = `Auto-redirecting to admin dashboard in ${countdown} seconds...`;
        document.body.querySelector('.space-y-8').appendChild(countdownElement);

        const countdownInterval = setInterval(() => {
            countdown--;
            countdownElement.textContent = `Auto-redirecting to admin dashboard in ${countdown} seconds...`;
            
            if (countdown <= 0) {
                clearInterval(countdownInterval);
                window.location.href = '{{ route("admin.verification") }}';
            }
        }, 1000);
    </script>
</body>
</html>