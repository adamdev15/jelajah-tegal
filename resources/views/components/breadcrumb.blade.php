@props(['items' => []])

@if(!empty($items))
<nav aria-label="Breadcrumb" class="mb-4">
    <ol class="flex items-center space-x-2 text-sm text-on-surface-variant font-medium">
        @foreach($items as $index => $item)
            <li class="flex items-center">
                @if($index < count($items) - 1)
                    <a href="{{ $item['url'] ?? '#' }}" class="hover:text-primary transition-colors duration-200">
                        {{ $item['name'] }}
                    </a>
                    <i data-lucide="chevron-right" class="w-4 h-4 mx-2 text-outline-variant"></i>
                @else
                    <span class="text-on-surface font-semibold" aria-current="page">
                        {{ $item['name'] }}
                    </span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
@endif
