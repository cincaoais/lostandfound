<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Already Verified - Lost & Found System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <!-- Header -->
            <div class="text-center">
                <div class="mx-auto h-16 w-16 bg-green-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                </div>
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">Already Verified</h2>
                <p class="mt-2 text-sm text-gray-600">This item collection has already been completed.</p>
            </div>

            <!-- Claim Information Card -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="border-b border-gray-200 pb-4 mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Claim Details</h3>
                    <p class="text-sm text-gray-500">Verification Code: {{ $Claim->verification_code }}</p>
                </div>

                <!-- Verification Status -->
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle text-green-400"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-green-800">Verification Completed</h3>
                            <div class="mt-2 text-sm text-green-700">
                                <p>This claim was verified on {{ $Claim->verified_at->format('M d, Y \a\t H:i') }}.</p>
                                @if($Claim->verifiedBy)
                                <p class="mt-1">Verified by: {{ $Claim->verifiedBy->adminName }}</p>
                                @endif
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
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check mr-1"></i>
                                Collected
                            </span>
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

                    <!-- Verification Details -->
                    @if($Claim->verification_notes)
                    <div class="bg-blue-50 p-3 rounded-lg">
                        <h5 class="text-sm font-medium text-blue-700 mb-2">Verification Notes</h5>
                        <p class="text-sm text-blue-900">{{ $Claim->verification_notes }}</p>
                    </div>
                    @endif

                    <!-- Complete Timeline -->
                    <div class="bg-gray-50 p-3 rounded-lg">
                        <h5 class="text-sm font-medium text-gray-700 mb-2">Process Timeline</h5>
                        <div class="space-y-2">
                            <div class="flex items-center text-xs text-gray-600">
                                <div class="w-2 h-2 bg-blue-400 rounded-full mr-2"></div>
                                <span class="font-medium">Claim Submitted:</span>
                                <span class="ml-auto">{{ $Claim->created_at->format('M d, Y H:i') }}</span>
                            </div>
                            <div class="flex items-center text-xs text-gray-600">
                                <div class="w-2 h-2 bg-yellow-400 rounded-full mr-2"></div>
                                <span class="font-medium">Approved:</span>
                                <span class="ml-auto">{{ $Claim->approved_at->format('M d, Y H:i') }}</span>
                            </div>
                            <div class="flex items-center text-xs text-gray-600">
                                <div class="w-2 h-2 bg-green-400 rounded-full mr-2"></div>
                                <span class="font-medium">Verified & Collected:</span>
                                <span class="ml-auto">{{ $Claim->verified_at->format('M d, Y H:i') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Process Complete -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Process Complete</h3>
                <div class="space-y-3">
                    <div class="flex items-start">
                        <i class="fas fa-check-double text-green-500 mt-1 mr-3"></i>
                        <div>
                            <p class="text-sm text-gray-700">
                                The item has been successfully collected by the claimer. The verification process is now complete.
                            </p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-archive text-blue-500 mt-1 mr-3"></i>
                        <div>
                            <p class="text-sm text-gray-700">
                                This claim record has been archived and the item is no longer available for collection.
                            </p>
                        </div>
                    </div>
                    @if($Claim->verifiedBy)
                    <div class="flex items-start">
                        <i class="fas fa-user-shield text-purple-500 mt-1 mr-3"></i>
                        <div>
                            <p class="text-sm text-gray-700">
                                Verification was completed by administrator: <strong>{{ $Claim->verifiedBy->adminName }}</strong>
                            </p>
                        </div>
                    </div>
                    @endif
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
                
                <button onclick="generateReport()" 
                        class="w-full flex justify-center py-3 px-4 border border-gray-300 rounded-md 
                               shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 
                               focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    <i class="fas fa-file-alt mr-2"></i>
                    Generate Report
                </button>
            </div>

            <!-- Help Information -->
            <div class="text-center text-xs text-gray-500">
                <p>If you believe this is an error, please contact the system administrator.</p>
                <p>Support: <a href="mailto:support@lostandfound.com" class="text-blue-600">support@lostandfound.com</a></p>
            </div>
        </div>
    </div>

    <!-- Report Modal -->
    <div id="reportModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Claim Report</h3>
                    <button onclick="closeReportModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <div class="space-y-4">
                    <div class="bg-gray-50 p-3 rounded-lg text-sm">
                        <p><strong>Claim ID:</strong> #{{ str_pad($Claim->id, 6, '0', STR_PAD_LEFT) }}</p>
                        <p><strong>Item:</strong> {{ $Claim->item->description }}</p>
                        <p><strong>Claimer:</strong> {{ $Claim->claimer->userName }}</p>
                        <p><strong>Status:</strong> {{ $Claim->status_text }}</p>
                        <p><strong>Verified:</strong> {{ $Claim->verified_at->format('M d, Y H:i') }}</p>
                        @if($Claim->verifiedBy)
                        <p><strong>Verified By:</strong> {{ $Claim->verifiedBy->adminName }}</p>
                        @endif
                    </div>
                    
                    <div class="flex space-x-3">
                        <button onclick="downloadReport('pdf')" 
                                class="flex-1 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm">
                            <i class="fas fa-file-pdf mr-2"></i>PDF
                        </button>
                        <button onclick="downloadReport('csv')" 
                                class="flex-1 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm">
                            <i class="fas fa-file-csv mr-2"></i>CSV
                        </button>
                        <button onclick="emailReport()" 
                                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm">
                            <i class="fas fa-envelope mr-2"></i>Email
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function generateReport() {
            document.getElementById('reportModal').classList.remove('hidden');
        }

        function closeReportModal() {
            document.getElementById('reportModal').classList.add('hidden');
        }

        function downloadReport(format) {
            const claimData = {
                id: '{{ str_pad($Claim->id, 6, "0", STR_PAD_LEFT) }}',
                item: '{{ $Claim->item->description }}',
                category: '{{ $Claim->item->category }}',
                location: '{{ $Claim->item->location }}',
                claimer: '{{ $Claim->claimer->userName }}',
                claimer_email: '{{ $Claim->claimer->userEmail }}',
                status: '{{ $Claim->status_text }}',
                submitted: '{{ $Claim->created_at->format("Y-m-d H:i:s") }}',
                approved: '{{ $Claim->approved_at->format("Y-m-d H:i:s") }}',
                verified: '{{ $Claim->verified_at->format("Y-m-d H:i:s") }}',
                verified_by: '{{ $Claim->verifiedBy ? $Claim->verifiedBy->adminName : "" }}',
                verification_code: '{{ $Claim->verification_code }}'
            };

            if (format === 'pdf') {
                generatePDFReport(claimData);
            } else if (format === 'csv') {
                generateCSVReport(claimData);
            }
            
            closeReportModal();
        }

        function generatePDFReport(data) {
            // Create a simple HTML report for PDF generation
            const reportContent = `
                <html>
                <head>
                    <title>Claim Verification Report</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        .header { text-align: center; margin-bottom: 30px; }
                        .section { margin-bottom: 20px; }
                        .label { font-weight: bold; display: inline-block; width: 150px; }
                        .status { color: green; font-weight: bold; }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <h1>Lost & Found System</h1>
                        <h2>Claim Verification Report</h2>
                        <p>Generated on: ${new Date().toLocaleString()}</p>
                    </div>
                    
                    <div class="section">
                        <h3>Claim Information</h3>
                        <p><span class="label">Claim ID:</span> ${data.id}</p>
                        <p><span class="label">Status:</span> <span class="status">${data.status}</span></p>
                        <p><span class="label">Verification Code:</span> ${data.verification_code}</p>
                    </div>
                    
                    <div class="section">
                        <h3>Item Details</h3>
                        <p><span class="label">Description:</span> ${data.item}</p>
                        <p><span class="label">Category:</span> ${data.category}</p>
                        <p><span class="label">Location:</span> ${data.location}</p>
                    </div>
                    
                    <div class="section">
                        <h3>Claimer Information</h3>
                        <p><span class="label">Name:</span> ${data.claimer}</p>
                        <p><span class="label">Email:</span> ${data.claimer_email}</p>
                    </div>
                    
                    <div class="section">
                        <h3>Timeline</h3>
                        <p><span class="label">Submitted:</span> ${data.submitted}</p>
                        <p><span class="label">Approved:</span> ${data.approved}</p>
                        <p><span class="label">Verified:</span> ${data.verified}</p>
                        <p><span class="label">Verified By:</span> ${data.verified_by}</p>
                    </div>
                </body>
                </html>
            `;
            
            // Open in new window for printing
            const newWindow = window.open('', '_blank');
            newWindow.document.write(reportContent);
            newWindow.document.close();
            newWindow.print();
        }

        function generateCSVReport(data) {
            const csvContent = [
                ['Field', 'Value'],
                ['Claim ID', data.id],
                ['Item Description', data.item],
                ['Category', data.category],
                ['Location', data.location],
                ['Claimer Name', data.claimer],
                ['Claimer Email', data.claimer_email],
                ['Status', data.status],
                ['Submitted Date', data.submitted],
                ['Approved Date', data.approved],
                ['Verified Date', data.verified],
                ['Verified By', data.verified_by],
                ['Verification Code', data.verification_code]
            ].map(row => row.map(field => `"${field}"`).join(',')).join('\n');

            const blob = new Blob([csvContent], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `claim_report_${data.id}.csv`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
        }

        function emailReport() {
            const subject = encodeURIComponent(`Claim Verification Report - #{{ str_pad($Claim->id, 6, "0", STR_PAD_LEFT) }}`);
            const body = encodeURIComponent(`Dear Team,

Please find below the verification report for the completed claim:

CLAIM INFORMATION
- Claim ID: #{{ str_pad($Claim->id, 6, "0", STR_PAD_LEFT) }}
- Status: {{ $Claim->status_text }}
- Verification Code: {{ $Claim->verification_code }}

ITEM DETAILS
- Description: {{ $Claim->item->description }}
- Category: {{ $Claim->item->category }}
- Location: {{ $Claim->item->location }}

CLAIMER INFORMATION
- Name: {{ $Claim->claimer->userName }}
- Email: {{ $Claim->claimer->userEmail }}

TIMELINE
- Submitted: {{ $Claim->created_at->format('M d, Y H:i') }}
- Approved: {{ $Claim->approved_at->format('M d, Y H:i') }}
- Verified: {{ $Claim->verified_at->format('M d, Y H:i') }}
@if($Claim->verifiedBy)
- Verified By: {{ $Claim->verifiedBy->adminName }}
@endif

The item has been successfully collected and the claim process is complete.

Best regards,
Lost & Found System`);
            
            window.location.href = `mailto:?subject=${subject}&body=${body}`;
            closeReportModal();
        }

        // Close modal when clicking outside
        document.addEventListener('click', (e) => {
            if (e.target.id === 'reportModal') {
                closeReportModal();
            }
        });

        // Auto-redirect to admin dashboard after 45 seconds
        let countdown = 45;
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

        // Allow users to stop auto-redirect by interacting with the page
        let userInteracted = false;
        document.addEventListener('click', () => {
            if (!userInteracted) {
                userInteracted = true;
                clearInterval(countdownInterval);
                countdownElement.textContent = 'Auto-redirect cancelled due to user interaction.';
                setTimeout(() => {
                    countdownElement.style.display = 'none';
                }, 3000);
            }
        });
    </script>
</body>
</html>