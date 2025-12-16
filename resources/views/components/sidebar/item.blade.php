@props([
    'route' => '#',
    'icon' => 'circle',
])

@php
    $active = request()->routeIs($route) ? 
        'bg-blue-100 text-blue-600 dark:bg-gray-700' : 
        'text-gray-700 dark:text-gray-200';
@endphp

<a href="{{ route($route) }}"
   class="flex items-center px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 text-sm {{ $active }}">
    <span class="material-icons mr-2 text-gray-500">{{ $icon }}</span>
    <span>{{ $slot }}</span>
</a>
