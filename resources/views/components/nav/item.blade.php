@props(['route', 'icon', 'label'])

@php
    $active = request()->routeIs($route . '*');
@endphp

<a href="{{ route($route) }}"
   class="flex items-center p-2 rounded transition-colors duration-200
          {{ $active ? 'bg-green-100 text-green-700 dark:bg-gray-700' 
                     : 'text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
    
    <span class="material-icons">{{ $icon }}</span>
    <span class="ml-3" x-show="sidebarOpen" x-cloak>{{ $label }}</span>
</a>
