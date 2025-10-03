@extends('layouts.app')

@section('title', 'Edit Aturan Marketing')

@section('content')
<div class="max-w-lg mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-xl font-bold mb-4">✏️ Edit Aturan Marketing</h1>

    {{-- ✅ Ubah route pakai underscore --}}
    <form method="POST" action="{{ route('marketing_rules.update', $rule->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-medium">Pilih Marketing</label>
            <select name="user_id" class="w-full border rounded px-3 py-2 mt-1">
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ $rule->user_id == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
            @error('user_id') 
                <p class="text-red-500 text-sm">{{ $message }}</p> 
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium">Persentase Profit (%)</label>
            <input type="number" name="percentage" 
                   class="w-full border rounded px-3 py-2 mt-1" 
                   step="0.01" min="0" max="100" 
                   value="{{ old('percentage', $rule->percentage) }}">
            @error('percentage') 
                <p class="text-red-500 text-sm">{{ $message }}</p> 
            @enderror
        </div>

        <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update</button>

        {{-- ✅ Ubah link back ke index --}}
        <a href="{{ route('marketing_rules.index') }}" class="ml-2 text-gray-600">Batal</a>
    </form>
</div>
@endsection
