@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Pelanggaran</h3>

    <form action="{{ route('admin.violations.update',$v->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <label>Karyawan</label>
        <select name="employee_id" class="form-control">
            @foreach($employees as $e)
                <option value="{{ $e->id }}" {{ $e->id==$v->employee_id?'selected':'' }}>
                    {{ $e->name }}
                </option>
            @endforeach
        </select>

        <label>Jenis Pelanggaran</label>
        <input name="type" class="form-control" value="{{ $v->type }}">

        <label>Level</label>
        <select name="level" class="form-control">
            <option value="ringan" {{ $v->level=='ringan'?'selected':'' }}>Ringan</option>
            <option value="sedang" {{ $v->level=='sedang'?'selected':'' }}>Sedang</option>
            <option value="berat"  {{ $v->level=='berat'?'selected':'' }}>Berat</option>
        </select>

        <label>Kronologi</label>
        <textarea name="summary" class="form-control">{{ $v->summary }}</textarea>

        <label>Bukti (opsional)</label>
        <input type="file" name="evidence" class="form-control">

        <button class="btn btn-success mt-3">Update</button>
    </form>
</div>
@endsection
