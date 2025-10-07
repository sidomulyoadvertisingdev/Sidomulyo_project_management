@extends('layouts.app')

@section('title', 'Daftar Project')

@section('content')
<style>
    body {
        background: #fff;
        font-family: 'Poppins', sans-serif;
    }

    .project-container {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 0 25px rgba(0,0,0,0.1);
        padding: 2rem;
        margin: 2rem auto;
        max-width: 1300px;
    }

    h2 {
        font-size: 1.6rem;
        font-weight: 700;
        color: #000;
    }

    .btn {
        border-radius: 9999px;
        padding: 8px 18px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        cursor: pointer;
        border: none;
        text-decoration: none;
    }

    .btn-blue {
        background: #4fc3f7;
        color: #fff;
    }

    .btn-blue:hover {
        background: #03a9f4;
        transform: scale(1.05);
        box-shadow: 0 0 10px rgba(3,169,244,0.3);
    }

    .btn-indigo {
        background: #3f51b5;
        color: #fff;
    }

    .btn-indigo:hover {
        background: #303f9f;
        transform: scale(1.05);
        box-shadow: 0 0 10px rgba(63,81,181,0.3);
    }

    .filter-btn {
        border-radius: 9999px;
        padding: 6px 14px;
        font-weight: 500;
        font-size: 0.8rem;
        border: 1px solid transparent;
        transition: all 0.2s;
    }

    .filter-btn.active {
        background: #4fc3f7;
        color: white;
    }

    .filter-btn.inactive {
        background: #f3f4f6;
        color: #444;
    }

    .filter-btn.inactive:hover {
        background: #e0f7fa;
        color: #000;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.9rem;
        margin-top: 1rem;
    }

    th, td {
        padding: 12px 10px;
        border-bottom: 1px solid #eee;
        text-align: left;
    }

    th {
        background: #e0f7fa;
        font-weight: 600;
        color: #333;
    }

    tr:hover {
        background: #f9fcff;
    }

    .status-badge {
        padding: 4px 10px;
        border-radius: 9999px;
        font-weight: 600;
        font-size: 0.75rem;
        display: inline-block;
        text-transform: capitalize;
    }

    .status-pengajuan { background: #fff8e1; color: #f57f17; }
    .status-negosiasi { background: #e3f2fd; color: #0288d1; }
    .status-deal { background: #e8f5e9; color: #2e7d32; }
    .status-cancelled { background: #ffebee; color: #c62828; }
    .status-default { background: #eceff1; color: #37474f; }
</style>

<div class="project-container">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b pb-4 mb-4">
        <h2>📁 Daftar Project</h2>

        <div class="flex items-center gap-2 flex-wrap">
            {{-- Form Search --}}
            <form action="{{ route('projects.index') }}" method="GET" class="flex items-center gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="🔍 Cari project..."
                       class="px-3 py-2 rounded-full border border-gray-300 focus:ring-2 focus:ring-sky-300 outline-none text-sm">
                <button type="submit" class="btn btn-blue text-sm">Cari</button>
            </form>

            {{-- Tambah Project --}}
            @can('create_project')
                <a href="{{ route('projects.create') }}" class="btn btn-indigo text-sm flex items-center gap-1">
                    ➕ Tambah Project
                </a>
            @endcan
        </div>
    </div>

    {{-- Filter Status --}}
    <div class="flex flex-wrap gap-2 mb-5">
        @php
            $statuses = [
                '' => 'Semua',
                'pengajuan' => 'Pengajuan',
                'negosiasi' => 'Negosiasi',
                'deal' => 'Deal',
                'cancelled' => 'Cancel',
            ];
        @endphp

        @foreach($statuses as $value => $label)
            <a href="{{ route('projects.index', array_merge(request()->except('page'), ['status' => $value ?: null])) }}"
               class="filter-btn {{ request('status') === $value || (empty(request('status')) && $value === '') ? 'active' : 'inactive' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Tabel Project --}}
    <div class="overflow-x-auto">
        <table>
            <thead>
                <tr>
                    <th>Nama Project</th>
                    <th>Client</th>
                    <th>Marketing</th>
                    <th>Ditujukan</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $project)
                    <tr>
                        <td class="font-semibold">{{ $project->name }}</td>
                        <td>{{ $project->client->name ?? '-' }}</td>
                        <td>{{ $project->owner->name ?? '-' }}</td>
                        <td>{{ $project->targetUser->name ?? '-' }}</td>
                        <td class="text-green-600 font-semibold">
                            Rp {{ number_format($project->offer ?? 0, 0, ',', '.') }}
                        </td>
                        <td>
                            @php
                                $statusClass = match($project->status) {
                                    'pengajuan' => 'status-pengajuan',
                                    'negosiasi' => 'status-negosiasi',
                                    'deal' => 'status-deal',
                                    'cancelled' => 'status-cancelled',
                                    default => 'status-default',
                                };
                            @endphp
                            <span class="status-badge {{ $statusClass }}">{{ $project->status ?? '-' }}</span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('projects.show', $project->id) }}" class="btn btn-indigo text-xs">
                                📋 Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-gray-500">Belum ada project.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-5">
        {{ $projects->withQueryString()->links() }}
    </div>
</div>
@endsection
