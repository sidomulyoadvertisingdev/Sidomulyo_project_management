@props(['route', 'icon', 'label'])

@php
    $active = request()->routeIs($route . '*');
@endphp

<a href="{{ route($route) }}"
   class="flex items-center p-2 rounded 
          {{ $active ? 'bg-green-100 text-green-700' : 'text-gray-700 dark:text-gray-200' }}">
    <span class="material-icons mr-2">{{ $icon }}</span> 
    {{ $label }}
</a>
