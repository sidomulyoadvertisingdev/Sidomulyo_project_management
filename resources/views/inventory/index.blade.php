@extends('layouts.app')

@section('content')
<h1>Daftar Inventory</h1>

<a href="{{ route('inventory.create') }}">+ Tambah Item</a>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif
@if(session('error'))
    <p style="color: red;">{{ session('error') }}</p>
@endif

<table border="1" cellpadding="6" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>Nama</th>
            <th>SKU</th>
            <th>Kategori</th>
            <th>Stock</th>
            <th>Reorder Point</th>
            <th>Unit</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($items as $item)
        <tr @if($item->isBelowReorderPoint()) style="background:#ffe5e5;" @endif>
            <td>{{ $item->name }}</td>
            <td>{{ $item->sku }}</td>
            <td>{{ $item->category }}</td>
            <td>{{ $item->stock }}</td>
            <td>{{ $item->min_stock }}</td>
            <td>{{ $item->unit }}</td>
            <td>Rp {{ number_format($item->price,0,',','.') }}</td>
            <td>
                <a href="{{ route('inventory.edit', $item->id) }}">Edit</a>
                <form action="{{ route('inventory.destroy', $item->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
                <form action="{{ route('inventory.stockIn', $item->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <input type="number" name="qty" min="1" placeholder="Qty">
                    <button type="submit">Stock In</button>
                </form>
                <form action="{{ route('inventory.stockOut', $item->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <input type="number" name="qty" min="1" placeholder="Qty">
                    <button type="submit">Stock Out</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
