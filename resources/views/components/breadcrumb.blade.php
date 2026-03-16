@props(['items' => []])

@if(count($items) > 0)
<nav class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-4" aria-label="Breadcrumb">
    <a href="{{ url('/') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
        <i class="fas fa-home"></i>
    </a>
    @foreach($items as $item)
        <i class="fas fa-chevron-right mx-2 text-gray-300 dark:text-gray-600 text-xs"></i>
        @if($loop->last)
            <span class="text-gray-800 dark:text-gray-100 font-medium truncate max-w-[200px]">{{ $item['label'] }}</span>
        @else
            <a href="{{ $item['url'] }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors truncate max-w-[200px]">{{ $item['label'] }}</a>
        @endif
    @endforeach
</nav>
@endif
