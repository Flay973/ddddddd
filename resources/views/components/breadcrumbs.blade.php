@props(['items' => []])

@php
    $items = is_array($items) ? $items : [];
    array_unshift($items, ['label' => 'Accueil', 'url' => route('home')]);
@endphp

<nav aria-label="Fil d'Ariane" class="text-sm">
    <ol class="flex flex-wrap items-center gap-2 text-navy-200">
        @foreach ($items as $index => $item)
            <li class="flex items-center gap-2">
                @if ($index > 0)
                    <span class="breadcrumb-sep">›</span>
                @endif
                @if (! empty($item['url']) && ! $loop->last)
                    <a href="{{ $item['url'] }}" class="hover:text-gold-300">{{ $item['label'] }}</a>
                @else
                    <span class="text-gold-200 font-medium">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
