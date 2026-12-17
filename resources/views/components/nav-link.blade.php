@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-[#F5B700] text-sm font-semibold leading-5 text-[#4A2511] focus:outline-none focus:border-[#C48200] transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-[#7D685A] hover:text-[#4A2511] hover:border-[#DECBB0] focus:outline-none focus:text-[#4A2511] focus:border-[#DECBB0] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
