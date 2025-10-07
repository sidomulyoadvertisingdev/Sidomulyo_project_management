@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
<style>
    .form-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 0 25px rgba(0,0,0,0.1);
        padding: 2rem;
        max-width: 600px;
        margin: 2rem auto;
        font-family: 'Poppins', sans-serif;
    }

    h1 {
        font-size: 1.6rem;
        font-weight: 700;
        color: #000;
        margin-bottom: 1.5rem;
    }

    label {
        font-weight: 600;
        font-size: 0.9rem;
        color: #444;
        margin-bottom: 4px;
        display: block;
    }

    input, select {
        width: 100%;
        border-radius: 9999px;
        border: 1px solid #ccc;
        padding: 10px 15px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        outline: none;
        color: #000;
        background: #fff;
    }

    input:focus, select:focus {
        border-color: #03a9f4;
        box-shadow: 0 0 0 3px rgba(3,169,244,0.2);
    }

    .btn {
        border-radius: 9999px;
        padding: 10px 20px;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        font-size: 0.9rem;
    }

    .btn-blue {
        background: #4fc3f7;
        color: #fff;
    }

    .btn-blue:hover {
        background: #03a9f4;
        transform: scale(1.05);
    }

    .btn-gray {
        background: #9e9e9e;
        color: #fff;
    }

    .btn-gray:hover {
        background: #757575;
        transform: scale(1.05);
    }

    .alert-error {
        background: #ffebee;
        color: #c62828;
        padding: 10px 15px;
        border-radius: 10px;
        margin-bottom: 15px;
        font-weight: 500;
    }
</style>

<div class="form-card">
    <h1>➕ Tambah User</h1>

    {{-- Error Handling --}}
    @if ($errors->any())
        <div class="alert-error">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5">
        @csrf

        <div>
            <label>Nama</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <div>
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required>
        </div>

        <div>
            <label>Role</label>
            <select name="role" required>
                <option value="">-- Pilih Role --</option>
                @foreach($roles as $role)
                    <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>
                        {{ ucfirst($role->name) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex justify-end gap-3 pt-3">
            <a href="{{ route('admin.users.index') }}" class="btn btn-gray">Batal</a>
            <button type="submit" class="btn btn-blue">💾 Simpan</button>
        </div>
    </form>
</div>
@endsection
