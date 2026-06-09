@props(['radius' => null])

@php
    $radius = $radius ?? (request()->routeIs(['dashboard', 'add', 'employee.*']) ? 'base' : 'md');
@endphp

<button {{ $attributes->merge(['type' => 'submit', 'class' => "inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-{$radius} font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none transition ease-in-out duration-150"]) }}>
    {{ $slot }}
</button>
