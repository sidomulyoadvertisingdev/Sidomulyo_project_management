@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')
<div class="container mx-auto bg-white dark:bg-gray-800 p-6 rounded shadow">
    <h1 class="text-xl font-bold mb-4 text-gray-700 dark:text-gray-200">Edit Project</h1>

    {{-- Error Handling --}}
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('projects.update', $project->id) }}" method="POST" class="grid grid-cols-2 gap-6">
        @csrf
        @method('PUT')

        <!-- Kiri: Form Project -->
        <div class="space-y-4">
            <!-- Client -->
            <div>
                <label class="block text-sm font-semibold text-gray-600">Client:</label>
                <select name="client_id" class="w-full border rounded px-3 py-2" required>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ $project->client_id == $client->id ? 'selected' : '' }}>
                            {{ $client->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Nama Project -->
            <div>
                <label class="block text-sm font-semibold text-gray-600">Nama Project:</label>
                <input type="text" name="name" class="w-full border rounded px-3 py-2"
                       value="{{ old('name', $project->name) }}" required>
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-sm font-semibold text-gray-600">Deskripsi:</label>
                <textarea name="description" class="w-full border rounded px-3 py-2">{{ old('description', $project->description) }}</textarea>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-semibold text-gray-600">Status:</label>
                <select name="status" class="w-full border rounded px-3 py-2" required>
                    @foreach(['pengajuan','negosiasi','deal','progress','completed','on_hold','cancelled'] as $status)
                        <option value="{{ $status }}" {{ $project->status == $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Tanggal -->
            <div>
                <label class="block text-sm font-semibold text-gray-600">Tanggal Mulai:</label>
                <input type="date" name="start_date" class="w-full border rounded px-3 py-2"
                       value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-600">Tanggal Selesai:</label>
                <input type="date" name="end_date" class="w-full border rounded px-3 py-2"
                       value="{{ old('end_date', $project->end_date?->format('Y-m-d')) }}">
            </div>
        </div>

        <!-- Kanan: Detail Pesanan -->
        <div class="space-y-4">
            <label class="block text-sm font-semibold text-gray-600">Detail Pesanan:</label>

            <!-- Form Input Produk -->
            <div class="grid grid-cols-12 gap-2 items-center">
                <div class="col-span-3">
                    <select id="product_id" class="w-full border rounded px-3 py-2">
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" 
                                data-name="{{ $product->name }}" 
                                data-price="{{ $product->unit_price }}">
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-2">
                    <input type="number" id="dim_x" placeholder="Panjang (m)" value="1" min="1"
                           class="w-full border rounded px-3 py-2">
                </div>
                <div class="col-span-2">
                    <input type="number" id="dim_y" placeholder="Lebar (m)" value="1" min="1"
                           class="w-full border rounded px-3 py-2">
                </div>
                <div class="col-span-2">
                    <input type="number" id="quantity" placeholder="Jumlah (pcs)" value="1" min="1"
                           class="w-full border rounded px-3 py-2">
                </div>
                <div class="col-span-3 flex justify-end">
                    <button type="button" id="addProduct"
                            class="bg-blue-500 text-white px-3 py-2 rounded">
                        + Tambah
                    </button>
                </div>
            </div>

            <!-- Tabel Pesanan -->
            <table class="w-full border" id="orderTable">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="border px-3 py-2">Produk</th>
                        <th class="border px-3 py-2">PCS</th>
                        <th class="border px-3 py-2">Harga Satuan</th>
                        <th class="border px-3 py-2">Subtotal</th>
                        <th class="border px-3 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Load dari tabel baru (project_products) --}}
                    @foreach($project->projectProducts as $order)
                        <tr data-subtotal="{{ $order->total_price }}">
                            <td class="border px-3 py-2" title="Dimensi: {{ $order->width }}m x {{ $order->height }}m | {{ $order->quantity }} pcs = {{ $order->total_area }} m²">
                                <input type="hidden" name="product_id[]" value="{{ $order->product_id }}">
                                <input type="hidden" name="width[]" value="{{ $order->width }}">
                                <input type="hidden" name="height[]" value="{{ $order->height }}">
                                <input type="hidden" name="quantity[]" value="{{ $order->quantity }}">
                                <input type="hidden" name="price[]" value="{{ $order->price }}">
                                <input type="hidden" name="total_price[]" value="{{ $order->total_price }}">
                                {{ $order->product->name ?? '-' }}
                            </td>
                            <td class="border px-3 py-2">{{ $order->quantity }} pcs</td>
                            <td class="border px-3 py-2">Rp {{ number_format($order->price, 0, ',', '.') }}</td>
                            <td class="border px-3 py-2">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td class="border px-3 py-2 text-center">
                                <button type="button" class="text-red-600 removeRow">Hapus</button>
                            </td>
                        </tr>
                    @endforeach

                    {{-- Load dari tabel lama (pivot products) --}}
                    @foreach($project->products as $p)
                        <tr data-subtotal="{{ $p->pivot->total_price ?? ($p->pivot->quantity * $p->pivot->unit_price) }}">
                            <td class="border px-3 py-2" title="Dimensi: {{ $p->pivot->width ?? 1 }}m x {{ $p->pivot->height ?? 1 }}m | {{ $p->pivot->quantity }} pcs">
                                <input type="hidden" name="product_id[]" value="{{ $p->id }}">
                                <input type="hidden" name="width[]" value="{{ $p->pivot->width ?? 1 }}">
                                <input type="hidden" name="height[]" value="{{ $p->pivot->height ?? 1 }}">
                                <input type="hidden" name="quantity[]" value="{{ $p->pivot->quantity }}">
                                <input type="hidden" name="price[]" value="{{ $p->pivot->price ?? $p->pivot->unit_price }}">
                                <input type="hidden" name="total_price[]" value="{{ $p->pivot->total_price ?? ($p->pivot->quantity * $p->pivot->unit_price) }}">
                                {{ $p->name }}
                            </td>
                            <td class="border px-3 py-2">{{ $p->pivot->quantity }} pcs</td>
                            <td class="border px-3 py-2">Rp {{ number_format($p->pivot->price ?? $p->pivot->unit_price, 0, ',', '.') }}</td>
                            <td class="border px-3 py-2">Rp {{ number_format($p->pivot->total_price ?? ($p->pivot->quantity * $p->pivot->unit_price), 0, ',', '.') }}</td>
                            <td class="border px-3 py-2 text-center">
                                <button type="button" class="text-red-600 removeRow">Hapus</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-gray-100">
                        <td colspan="3" class="text-right font-bold px-3 py-2">Total:</td>
                        <td id="grandTotal" class="font-bold px-3 py-2">
                            Rp {{ number_format(
                                $project->projectProducts->sum('total_price') + 
                                $project->products->sum(fn($p) => $p->pivot->total_price ?? ($p->pivot->quantity * $p->pivot->unit_price)),
                                0, ',', '.'
                            ) }}
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Submit -->
        <div class="col-span-2 flex justify-end mt-4">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded">Update</button>
        </div>
    </form>
</div>

{{-- JS --}}
<script>
    const orderTableBody = document.querySelector('#orderTable tbody');
    const grandTotalEl = document.getElementById('grandTotal');

    function formatRupiah(value) {
        return "Rp " + (value).toLocaleString('id-ID');
    }

    function updateGrandTotal() {
        let grandTotal = 0;
        orderTableBody.querySelectorAll('tr').forEach(row => {
            const subtotal = parseFloat(row.dataset.subtotal);
            grandTotal += subtotal;
        });
        grandTotalEl.textContent = formatRupiah(grandTotal);
    }

    // hapus produk
    document.querySelectorAll('.removeRow').forEach(btn => {
        btn.addEventListener('click', function () {
            btn.closest('tr').remove();
            updateGrandTotal();
        });
    });

    // tambah produk baru
    document.getElementById('addProduct').addEventListener('click', function() {
        let productSelect = document.getElementById('product_id');
        let productId = productSelect.value;
        let productName = productSelect.options[productSelect.selectedIndex].dataset.name;
        let productPrice = parseFloat(productSelect.options[productSelect.selectedIndex].dataset.price);

        let dimX = parseFloat(document.getElementById('dim_x').value);
        let dimY = parseFloat(document.getElementById('dim_y').value);
        let quantity = parseInt(document.getElementById('quantity').value);

        if (dimX < 1 || dimY < 1 || quantity < 1) return;

        let totalLuas = dimX * dimY * quantity;
        let subtotal = productPrice * totalLuas;

        let row = document.createElement('tr');
        row.dataset.subtotal = subtotal;
        row.innerHTML = `
            <td class="border px-3 py-2" title="Dimensi: ${dimX}m x ${dimY}m | ${quantity} pcs = ${totalLuas} m²">
                <input type="hidden" name="product_id[]" value="${productId}">
                <input type="hidden" name="width[]" value="${dimX}">
                <input type="hidden" name="height[]" value="${dimY}">
                <input type="hidden" name="quantity[]" value="${quantity}">
                <input type="hidden" name="price[]" value="${productPrice}">
                <input type="hidden" name="total_price[]" value="${subtotal}">
                ${productName}
            </td>
            <td class="border px-3 py-2">${quantity} pcs</td>
            <td class="border px-3 py-2">${formatRupiah(productPrice)}</td>
            <td class="border px-3 py-2">${formatRupiah(subtotal)}</td>
            <td class="border px-3 py-2 text-center">
                <button type="button" class="text-red-600 removeRow">Hapus</button>
            </td>
        `;
        orderTableBody.appendChild(row);

        updateGrandTotal();

        row.querySelector('.removeRow').addEventListener('click', function() {
            row.remove();
            updateGrandTotal();
        });

        document.getElementById('dim_x').value = 1;
        document.getElementById('dim_y').value = 1;
        document.getElementById('quantity').value = 1;
    });
</script>
@endsection
