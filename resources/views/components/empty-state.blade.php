@props([
    'icon' => 'fas fa-inbox',
    'title' => 'Nothing here yet',
    'message' => 'No items to display.',
    'actionUrl' => null,
    'actionLabel' => null,
    'actionIcon' => 'fas fa-plus',
    'type' => 'default'
])

@php
    $colors = match($type) {
        'lost' => ['from-red-50 to-red-100 dark:from-red-900/20 dark:to-red-800/10', 'text-red-300 dark:text-red-600', 'bg-red-500 hover:bg-red-600'],
        'found' => ['from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-800/10', 'text-green-300 dark:text-green-600', 'bg-green-500 hover:bg-green-600'],
        'claim' => ['from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/10', 'text-blue-300 dark:text-blue-600', 'bg-blue-500 hover:bg-blue-600'],
        default => ['from-gray-50 to-gray-100 dark:from-gray-800/50 dark:to-gray-700/30', 'text-gray-300 dark:text-gray-600', 'bg-blue-500 hover:bg-blue-600'],
    };
@endphp

<div class="py-16 px-6 text-center">
    <div class="max-w-sm mx-auto">
        <!-- Icon with gradient background -->
        <div class="w-24 h-24 mx-auto mb-6 rounded-full bg-gradient-to-br {{ $colors[0] }} flex items-center justify-center">
            <i class="{{ $icon }} text-4xl {{ $colors[1] }}"></i>
        </div>

        <!-- Decorative dots -->
        <div class="flex justify-center gap-1.5 mb-5">
            <div class="w-1.5 h-1.5 rounded-full bg-gray-200 dark:bg-gray-700"></div>
            <div class="w-1.5 h-1.5 rounded-full bg-gray-300 dark:bg-gray-600"></div>
            <div class="w-1.5 h-1.5 rounded-full bg-gray-200 dark:bg-gray-700"></div>
        </div>

        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-2">{{ $title }}</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed mb-6">{{ $message }}</p>

        @if($actionUrl)
            <a href="{{ $actionUrl }}" class="{{ $colors[2] }} text-white px-5 py-2.5 rounded-lg text-sm font-medium transition-colors inline-flex items-center gap-2">
                <i class="{{ $actionIcon }}"></i>
                {{ $actionLabel }}
            </a>
        @endif
    </div>
</div>
