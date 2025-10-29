@props(['id', 'title'])

<div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow h-80">
    <h3 class="text-gray-700 dark:text-gray-200 mb-2 font-semibold text-sm">{{ $title }}</h3>
    <canvas id="{{ $id }}"></canvas>
</div>
