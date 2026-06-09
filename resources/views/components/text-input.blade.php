@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-white rounded-base shadow border-none focus:outline-none focus:ring-0 focus:shadow-md focus:bg-gray-50 transition duration-200 sm:text-sm placeholder-gray-400']) }}>
