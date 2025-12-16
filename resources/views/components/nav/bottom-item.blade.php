@props(['route', 'icon', 'label'])

@php
    $active = request()->routeIs($route . '*');
@endphp

<a href="{{ route($route) }}"
   class="flex flex-col items-center text-sm 
          {{ $active ? 'text-green-600' : 'text-gray-500 dark:text-gray-300' }}">
    <span class="material-icons">{{ $icon }}</span>
    <span>{{ $label }}</span>
</a>
