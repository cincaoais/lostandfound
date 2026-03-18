@props(['items' => []])

<nav class="mb-4" style="font-size: 0.875rem;">
    <ol class="flex items-center flex-wrap gap-1">
        <li class="flex items-center">
            <a href="{{ route('admin.homepage') }}" style="color: var(--text-secondary);" class="hover:opacity-80 transition-opacity">
                <i class="fas fa-home"></i>
            </a>
        </li>
        @foreach($items as $item)
            <li class="flex items-center">
                <i class="fas fa-chevron-right mx-2" style="color: var(--text-secondary); opacity: 0.4; font-size: 0.65rem;"></i>
                @if(!$loop->last && isset($item['url']))
                    <a href="{{ $item['url'] }}" style="color: var(--text-secondary);" class="hover:opacity-80 transition-opacity">{{ $item['label'] }}</a>
                @else
                    <span style="color: var(--text-primary); font-weight: 500;">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
