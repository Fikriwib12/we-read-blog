@props(['href', 'current' => false, 'ariaCurrent' => false])

@php
    if($current) {
        $classes = 'border-b-2 border-black font-semibold';
        $ariaCurrent = 'page';
    } else {
        $classes = 'border-b-2 border-transparent hover:border-gray-400';
    }
@endphp

<li class="{{ $classes }} pb-0.5 transition-all duration-150" aria-current="{{ $ariaCurrent }}">
    <a href="{{ $href }}" class="text-xs font-semibold uppercase tracking-widest text-black">{{ $slot }}</a>
</li>
