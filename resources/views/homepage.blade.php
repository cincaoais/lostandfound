@extends('layouts.app')
@section('title', 'Home')
@section('content')
<style>
    .gradient-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .card-hover {
        transition: all 0.3s ease;
    }
    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    .animate-float {
        animation: float 3s ease-in-out infinite;
    }
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    .glass-effect {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    .stats-number {
        font-weight: 800;
        font-size: 2.5rem;
        line-height: 1;
    }
</style>

<!-- Hero Section -->
<section class="gradient-hero text-white relative overflow-hidden">
    <div class="absolute inset-0 bg-black opacity-10"></div>
    
    <!-- Floating Security Elements -->
    <div class="absolute top-10 left-10 glass-effect p-3 rounded-full animate-float" style="animation-delay: -1s;">
        <i class="fas fa-lock text-2xl text-white"></i>
    </div>
    <div class="absolute bottom-10 right-10 glass-effect p-3 rounded-full animate-float" style="animation-delay: -2s;">
        <i class="fas fa-qrcode text-2xl text-white"></i>
    </div>
    
    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center">
            <div class="animate-float mb-8">
                <i class="fas fa-search-location text-6xl text-white opacity-80"></i>
            </div>
            <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight">
                Secure Lost & Found
                <span class="block text-blue-200">Recovery System</span>
            </h1>
            <p class="text-xl md:text-2xl text-blue-100 max-w-3xl mx-auto mb-8 leading-relaxed">
                Advanced security protocols meet intuitive design. Help community members recover their belongings with confidence and ease.
            </p>
            <div class="flex justify-center">
                <a href="{{ route('user.login') }}" class="bg-white text-blue-600 px-10 py-4 rounded-xl font-semibold text-lg hover:bg-blue-50 transition-all duration-300 shadow-lg hover:shadow-xl inline-flex items-center">
                    <i class="fas fa-search mr-3"></i>Get Started
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Quick Stats -->
<section class="bg-white dark:bg-gray-800 py-12 -mt-8 relative z-10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl dark:shadow-gray-900/50 p-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="stats-number text-blue-600" data-target="{{ $itemsRecovered }}">{{ $itemsRecovered }}</div>
                    <p class="text-gray-600 dark:text-gray-300 font-medium">Items Recovered</p>
                </div>
                <div>
                    <div class="stats-number text-green-600" data-target="{{ $successRate }}">{{ $successRate }}%</div>
                    <p class="text-gray-600 dark:text-gray-300 font-medium">Success Rate</p>
                </div>
                <div>
                    <div class="stats-number text-purple-600" data-target="{{ $activeUsers }}">{{ number_format($activeUsers) }}+</div>
                    <p class="text-gray-600 dark:text-gray-300 font-medium">Active Users</p>
                </div>
                <div>
                    <div class="stats-number text-orange-600" data-target="24">24/7</div>
                    <p class="text-gray-600 dark:text-gray-300 font-medium">System Monitoring</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Enhanced Features Section -->
<section class="py-20 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 dark:text-gray-100 mb-4">Advanced Security Features</h2>
            <p class="text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
                Our platform combines cutting-edge technology with user-friendly design to ensure maximum security and efficiency.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Enhanced Search Feature -->
            <div class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-lg dark:shadow-gray-900/30 card-hover">
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-search text-2xl text-white"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-4">Smart Search Engine</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">
                    AI-powered search with image recognition, category filtering, and location-based results for faster item discovery.
                </p>
                <ul class="text-sm text-gray-500 dark:text-gray-400 space-y-1 mb-4">
                    <li>• Visual similarity matching</li>
                    <li>• Advanced filtering options</li>
                    <li>• Campus location mapping</li>
                </ul>

            </div>

            <!-- QR Code Verification -->
            <div class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-lg dark:shadow-gray-900/30 card-hover">
                <div class="bg-gradient-to-br from-green-500 to-green-600 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-qrcode text-2xl text-white"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-4">QR Code Verification</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">
                    Secure ownership verification through encrypted QR codes, preventing fraudulent claims and ensuring rightful recovery.
                </p>
                <ul class="text-sm text-gray-500 dark:text-gray-400 space-y-1 mb-4">
                    <li>• Encrypted ownership proof</li>
                    <li>• Time-stamped verification</li>
                    <li>• Anti-fraud protection</li>
                </ul>

            </div>

            <!-- Real-time Notifications -->
            <div class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-lg dark:shadow-gray-900/30 card-hover">
                <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-bell text-2xl text-white"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-4">Real-time Alerts</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">
                    Instant notifications when matching items are found, with customizable alert preferences and push notifications.
                </p>
                <ul class="text-sm text-gray-500 dark:text-gray-400 space-y-1 mb-4">
                    <li>• Instant match alerts</li>
                    <li>• Customizable preferences</li>
                    <li>• Multi-channel notifications</li>
                </ul>

            </div>

            <!-- Data Security -->
            <div class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-lg dark:shadow-gray-900/30 card-hover">
                <div class="bg-gradient-to-br from-purple-500 to-purple-600 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-shield-alt text-2xl text-white"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-4">Data Encryption</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">
                    End-to-end encryption protects all personal information and item details with bank-level security standards.
                </p>
                <ul class="text-sm text-gray-500 dark:text-gray-400 space-y-1 mb-4">
                    <li>• AES-256 encryption</li>
                    <li>• Secure data transmission</li>
                    <li>• Privacy compliance</li>
                </ul>

            </div>

            <!-- Identity Verification -->
            <div class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-lg dark:shadow-gray-900/30 card-hover">
                <div class="bg-gradient-to-br from-red-500 to-red-600 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-user-check text-2xl text-white"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-4">Identity Verification</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">
                    Multi-factor authentication with student ID integration ensures only authorized users can access the system.
                </p>
                <ul class="text-sm text-gray-500 dark:text-gray-400 space-y-1 mb-4">
                    <li>• Student ID integration</li>
                    <li>• Multi-factor authentication</li>
                    <li>• Role-based access control</li>
                </ul>

            </div>

            <!-- Analytics Dashboard -->
            <div class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-lg dark:shadow-gray-900/30 card-hover">
                <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-chart-line text-2xl text-white"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-4">Analytics Dashboard</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-4">
                    Comprehensive reporting and analytics for campus administrators to track recovery rates and system performance.
                </p>
                <ul class="text-sm text-gray-500 dark:text-gray-400 space-y-1 mb-4">
                    <li>• Recovery rate tracking</li>
                    <li>• Performance metrics</li>
                    <li>• Custom reporting</li>
                </ul>

            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="py-20 bg-white dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 dark:text-gray-100 mb-4">How It Works</h2>
            <p class="text-xl text-gray-600 dark:text-gray-300">Simple steps to recover your lost items securely</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            <div class="text-center relative">
                <!-- Step Number -->
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl font-bold shadow-lg">
                    1
                </div>
                <!-- Connection Line -->
                <div class="hidden md:block absolute top-10 left-full w-full h-0.5 bg-gray-200 dark:bg-gray-700 -translate-x-1/2" style="width: calc(100% - 2.5rem);"></div>
                
                <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-4">Report or Search</h3>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                    Report your lost item with detailed descriptions and photos, or search our secure database for found items using our intelligent matching system.
                </p>
            </div>
            
            <div class="text-center relative">
                <div class="bg-gradient-to-br from-green-500 to-green-600 text-white w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl font-bold shadow-lg">
                    2
                </div>
                <div class="hidden md:block absolute top-10 left-full w-full h-0.5 bg-gray-200 dark:bg-gray-700 -translate-x-1/2" style="width: calc(100% - 2.5rem);"></div>
                
                <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-4">Get Matched</h3>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                    Our AI system analyzes item characteristics and sends you instant notifications when potential matches are discovered in our database.
                </p>
            </div>
            
            <div class="text-center">
                <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl font-bold shadow-lg">
                    3
                </div>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-4">Verify & Claim</h3>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                    Verify ownership through our secure QR code system and coordinate with campus security to safely claim your belongings.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 gradient-hero text-white relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute -top-10 -left-10 w-40 h-40 bg-white/5 rounded-full"></div>
        <div class="absolute -bottom-16 -right-16 w-64 h-64 bg-white/5 rounded-full"></div>
    </div>
    <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8 relative z-10">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">Ready to Get Started?</h2>
        <p class="text-lg mb-8 text-blue-100 max-w-2xl mx-auto">
            Join the community in creating a more secure lost & found system. Report, search, and recover items with ease.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center mb-10">
            <a href="{{ route('register.form') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-blue-50 transition-all duration-300 inline-flex items-center justify-center shadow-lg">
                <i class="fas fa-user-plus mr-2"></i>Create Account
            </a>
            <a href="{{ route('items.found') }}" class="bg-white/10 backdrop-blur-sm text-white border border-white/20 px-8 py-3 rounded-lg font-semibold hover:bg-white/20 transition-all duration-300 inline-flex items-center justify-center">
                <i class="fas fa-search mr-2"></i>Browse Found Items
            </a>
        </div>
        <div class="flex flex-wrap justify-center gap-6 text-sm text-blue-100">
            <div class="flex items-center gap-2">
                <i class="fas fa-shield-alt"></i>
                <span>Secure & Verified</span>
            </div>
            <div class="flex items-center gap-2">
                <i class="fas fa-bolt"></i>
                <span>Smart Matching</span>
            </div>
            <div class="flex items-center gap-2">
                <i class="fas fa-clock"></i>
                <span>24/7 AI Assistant</span>
            </div>
        </div>
    </div>
</section>

<script>
    // Animate stats counters when they come into view
    function animateCounter(element, target) {
        let current = 0;
        const increment = target / 50;
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                if (element.textContent.includes('%')) {
                    element.textContent = target + '%';
                } else if (element.textContent.includes('+')) {
                    element.textContent = target.toLocaleString() + '+';
                } else if (element.textContent.includes('/')) {
                    element.textContent = target + '/7';
                } else {
                    element.textContent = target.toLocaleString();
                }
                clearInterval(timer);
            } else {
                let displayValue = Math.floor(current);
                if (element.textContent.includes('%')) {
                    element.textContent = displayValue + '%';
                } else if (element.textContent.includes('+')) {
                    element.textContent = displayValue.toLocaleString() + '+';
                } else if (element.textContent.includes('/')) {
                    element.textContent = displayValue + '/7';
                } else {
                    element.textContent = displayValue.toLocaleString();
                }
            }
        }, 30);
    }

    // Intersection Observer for stats animation
    const observerOptions = {
        threshold: 0.5,
        rootMargin: '0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counters = entry.target.querySelectorAll('.stats-number');
                const targets = [{{ $itemsRecovered }}, {{ $successRate }}, {{ $activeUsers }}, 24];
                counters.forEach((counter, index) => {
                    animateCounter(counter, targets[index]);
                });
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Start observing the stats section
    document.addEventListener('DOMContentLoaded', function() {
        const statsSection = document.querySelector('.bg-white.py-12.-mt-8');
        if (statsSection) {
            observer.observe(statsSection);
        }
    });
</script>
@endsection