@props(['title', 'value' => 0, 'color' => 'text-gray-700'])

<div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow text-center">
    <p class="text-sm text-gray-500">{{ $title }}</p>
    <p class="text-xl font-bold {{ $color }}">{{ $value ?? 0 }}</p>
</div>
