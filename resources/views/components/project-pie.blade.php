@props(['title', 'projects', 'colors', 'id', 'sumField'])

<div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow h-80 flex">
    <div class="w-1/2 pr-4 overflow-y-auto">
        <h3 class="text-gray-700 dark:text-gray-200 mb-3 font-semibold text-sm">{{ $title }}</h3>
        <ul class="space-y-2 text-sm">
            @foreach(($projects ?? collect()) as $i => $project)
                <li class="flex items-center justify-between">
                    <span class="flex items-center">
                        <span class="inline-block w-3 h-3 rounded-full mr-2"
                              style="background-color: {{ $colors[$i % count($colors)] }}"></span>
                        {{ $project->name ?? '-' }}
                    </span>
                    <span class="font-semibold text-gray-700 dark:text-gray-300">
                        Rp {{ number_format($project->{$sumField} ?? 0, 0, ',', '.') }}
                    </span>
                </li>
            @endforeach
        </ul>
    </div>
    <div class="w-1/2 flex items-center justify-center">
        <canvas id="{{ $id }}"></canvas>
    </div>
</div>
