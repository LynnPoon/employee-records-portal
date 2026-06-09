@props(['radius' => null])

@php
    $radius = $radius ?? (request()->routeIs(['dashboard', 'add', 'employee.*']) ? 'base' : 'md');
@endphp

<button {{ $attributes->merge(['type' => 'submit', 'class' => "inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-{$radius} font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-950 focus-visible:ring-offset-2 transition ease-in-out duration-150"]) }}>
    {{ $slot }}
</button>
