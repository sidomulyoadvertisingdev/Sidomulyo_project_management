@props(['title', 'value' => 0, 'color' => 'text-gray-800', 'prefix' => 'Rp '])

<div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow text-center">
    <p class="text-sm text-gray-500">{{ $title }}</p>
    <p class="text-xl font-bold {{ $color }}">
        {{ $prefix }}{{ number_format($value ?? 0, 0, ',', '.') }}
    </p>
</div>
