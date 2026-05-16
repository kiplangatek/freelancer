@props(['active' => false, 'icon' => '', 'iconFilled' => ''])

@php
    $color = $active ? 'text-blue-600 font-semibold' : 'text-gray-700 hover:text-blue-600';
    $iconName = $active ? $iconFilled : $icon;
@endphp

<a {{ $attributes->merge(['class' => "relative flex items-center gap-1 $color text-[15px] font-medium"]) }}>
    <ion-icon name="{{ $iconName }}" class="text-lg"></ion-icon>

    {{ $slot }}

    <span class="absolute -bottom-1 left-0 w-full h-[2px] bg-blue-600 scale-x-0 origin-left
        transition-transform duration-300
        {{ $active ? 'scale-x-100' : 'group-hover:scale-x-100' }}">
    </span>
</a>