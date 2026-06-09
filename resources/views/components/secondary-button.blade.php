@props(['radius' => null, 'href' => null])

@php
    $radius = $radius ?? (request()->routeIs(['dashboard', 'add', 'employee.*']) ? 'base' : 'md');
    $classes = "inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-{$radius} font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none disabled:opacity-25 transition ease-in-out duration-150";
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['type' => 'button', 'class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
