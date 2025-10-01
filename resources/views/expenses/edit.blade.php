@extends('layouts.app')

@section('title', 'Edit Pengeluaran')

@section('content')
<div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-xl font-bold mb-6">✏️ Edit Pengeluaran</h1>

    <form method="POST" action="{{ route('expenses.update', $expense->id) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Project</label>
            <select name="project_id" class="w-full border rounded px-2 py-1">
                <option value="">- Pilih Project -</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}" {{ $expense->project_id == $project->id ? 'selected' : '' }}>
                        {{ $project->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <input type="text" name="description" class="w-full border rounded px-2 py-1" value="{{ $expense->description }}" required>
        </div>
        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="amount" class="w-full border rounded px-2 py-1" value="{{ $expense->amount }}" required>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="w-full border rounded px-2 py-1">
                <option value="pending" {{ $expense->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ $expense->status == 'approved' ? 'selected' : '' }}>Disetujui</option>
                <option value="rejected" {{ $expense->status == 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
    </form>
</div>
@endsection
