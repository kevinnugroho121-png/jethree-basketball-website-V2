@props([
    'label',
    'param',
    'route',
    'options' => [],
    'allLabel' => 'Semua',
    'align' => 'center',
    'width' => 'w-44',
])

@php
    $current = request($param);
    $isActive = $current !== null && $current !== '';
@endphp

<div x-data="{ open: false, top: 0, left: 0 }" @click.outside="open = false"
    class="inline-flex items-center {{ $align === 'center' ? 'justify-center' : '' }}">
    <button type="button"
        @click="const r = $el.getBoundingClientRect(); top = r.bottom + 6; left = Math.min(r.left, window.innerWidth - 190); open = !open"
        class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded hover:bg-green-700/70 transition {{ $isActive ? 'bg-green-800/80 text-yellow-200' : '' }}"
        title="Filter {{ $label }}">
        <span>{{ $label }}</span>
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
    </button>
    <div x-show="open" x-cloak :style="`top:${top}px; left:${left}px`"
        class="fixed z-50 {{ $width }} max-h-64 overflow-y-auto bg-white rounded-lg shadow-xl border border-gray-200 py-1 text-left text-xs font-medium text-gray-700">
        <a href="{{ route($route, request()->except('page', $param)) }}"
           class="block px-3 py-1.5 hover:bg-green-50 {{ !$isActive ? 'font-bold text-green-700 bg-green-50/70' : '' }}">
            {{ $allLabel }}
        </a>
        @foreach($options as $val => $text)
            <a href="{{ route($route, array_merge(request()->except('page'), [$param => $val])) }}"
               class="block px-3 py-1.5 hover:bg-green-50 {{ (string) $current === (string) $val ? 'font-bold text-green-700 bg-green-50/70' : '' }}">
                {{ $text }}
            </a>
        @endforeach
    </div>
</div>
