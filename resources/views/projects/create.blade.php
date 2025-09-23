@extends('layouts.app')

@section('title', 'Tambah Project')

@section('content')
<div class="container mx-auto bg-white dark:bg-gray-800 p-6 rounded shadow" x-data="{ openModal: false }">
    <h1 class="text-xl font-bold mb-4 text-gray-700 dark:text-gray-200">Tambah Project</h1>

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

    <form action="{{ route('projects.store') }}" method="POST" class="grid grid-cols-2 gap-6">
        @csrf

        <!-- Kiri: Form Project -->
        <div class="space-y-4">
            <!-- Client -->
            <div>
                <label class="block text-sm font-semibold text-gray-600">Client:</label>
                <div class="flex items-center space-x-2">
                    <select name="client_id" class="w-full border rounded px-3 py-2" required>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}">{{ $client->name }}</option>
                        @endforeach
                    </select>
                    <button type="button" 
                            @click="openModal = true"
                            class="bg-blue-500 text-white px-3 py-2 rounded">
                        + Tambah Client
                    </button>
                </div>
            </div>

            <!-- Target User -->
            <div>
                <label class="block text-sm font-semibold text-gray-600">Ditujukan Untuk User:</label>
                <select name="target_user_id" class="w-full border rounded px-3 py-2" required>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Nama Project -->
            <div>
                <label class="block text-sm font-semibold text-gray-600">Nama Project:</label>
                <input type="text" name="name" class="w-full border rounded px-3 py-2" value="{{ old('name') }}" required>
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-sm font-semibold text-gray-600">Deskripsi:</label>
                <textarea name="description" class="w-full border rounded px-3 py-2">{{ old('description') }}</textarea>
            </div>

            <!-- Jenis Pembayaran -->
            <div>
                <label class="block text-sm font-semibold text-gray-600">Jenis Pembayaran:</label>
                <select name="payment_type" id="payment_type" class="w-full border rounded px-3 py-2" required>
                    <option value="lunas" {{ old('payment_type') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="tempo" {{ old('payment_type') == 'tempo' ? 'selected' : '' }}>Tempo</option>
                </select>
            </div>

            <!-- Tanggal Jatuh Tempo -->
            <div id="payment_due_date_wrapper" class="{{ old('payment_type') == 'tempo' ? '' : 'hidden' }}">
                <label class="block text-sm font-semibold text-gray-600">Tanggal Jatuh Tempo:</label>
                <input type="date" name="payment_due_date" id="payment_due_date"
                       class="w-full border rounded px-3 py-2"
                       value="{{ old('payment_due_date') }}">
            </div>

            <input type="hidden" name="user_id" value="{{ Auth::id() }}">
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
                <tbody></tbody>
                <tfoot>
                    <tr class="bg-gray-100">
                        <td colspan="3" class="text-right font-bold px-3 py-2">Total:</td>
                        <td id="grandTotal" class="font-bold px-3 py-2">Rp 0</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Submit & Negosiasi -->
        <div class="col-span-2 flex justify-between mt-4">
            <div>
                <label class="flex items-center space-x-2">
                    <input type="checkbox" name="is_negotiated" value="1">
                    <span>Negosiasi</span>
                </label>
            </div>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded">Kirim</button>
        </div>
    </form>

    <!-- Modal Tambah Client -->
    <div x-show="openModal" 
         class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50"
         x-cloak>
        <div class="bg-white dark:bg-gray-800 p-6 rounded shadow-lg w-1/3">
            <h2 class="text-lg font-bold mb-4">Tambah Client</h2>

            <!-- Tempat pesan error -->
            <div id="clientError" class="hidden mb-3 p-2 rounded bg-red-100 text-red-700 text-sm"></div>

            <form id="formAddClient" method="POST" action="{{ route('clients.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="block text-sm font-semibold">Nama Client</label>
                    <input type="text" name="name" class="w-full border rounded px-3 py-2" required>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-semibold">Email</label>
                    <input type="email" name="email" class="w-full border rounded px-3 py-2">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-semibold">Telepon</label>
                    <input type="text" name="phone" class="w-full border rounded px-3 py-2">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-semibold">NPWP</label>
                    <input type="text" name="npwp" class="w-full border rounded px-3 py-2" required>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-semibold">Kontak Finance</label>
                    <input type="text" name="finance_contact" class="w-full border rounded px-3 py-2" required>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-semibold">Alamat</label>
                    <textarea name="address" class="w-full border rounded px-3 py-2"></textarea>
                </div>

                <div class="flex justify-end space-x-2">
                    <button type="button" @click="openModal = false" class="px-4 py-2 rounded bg-gray-400 text-white">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 rounded bg-blue-600 text-white">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- JS --}}
<script>
    const paymentType = document.getElementById('payment_type');
    const paymentDueDateWrapper = document.getElementById('payment_due_date_wrapper');
    const orderTableBody = document.querySelector('#orderTable tbody');
    const grandTotalEl = document.getElementById('grandTotal');

    let grandTotal = 0;

    paymentType.addEventListener('change', function () {
        if (this.value === 'tempo') {
            paymentDueDateWrapper.classList.remove('hidden');
        } else {
            paymentDueDateWrapper.classList.add('hidden');
            document.getElementById('payment_due_date').value = '';
        }
    });

    function formatRupiah(value) {
        return "Rp " + (value).toLocaleString('id-ID');
    }

    function updateGrandTotal() {
        grandTotal = 0;
        orderTableBody.querySelectorAll('tr').forEach(row => {
            const subtotal = parseFloat(row.dataset.subtotal);
            grandTotal += subtotal;
        });
        grandTotalEl.textContent = formatRupiah(grandTotal);
    }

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

    // AJAX Tambah Client
    document.getElementById('formAddClient').addEventListener('submit', function(e) {
        e.preventDefault();

        let form = this;
        let formData = new FormData(form);
        let errorBox = document.getElementById('clientError');
        errorBox.classList.add('hidden');
        errorBox.innerHTML = "";

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
        })
        .then(async res => {
            const contentType = res.headers.get('content-type') || '';
            if (!res.ok) {
                if (contentType.includes('application/json')) {
                    const err = await res.json();
                    if (err.errors) {
                        errorBox.innerHTML = Object.values(err.errors).flat().join('<br>');
                        errorBox.classList.remove('hidden');
                    } else if (err.message) {
                        errorBox.innerText = err.message;
                        errorBox.classList.remove('hidden');
                    }
                } else {
                    errorBox.innerText = 'Terjadi kesalahan pada server.';
                    errorBox.classList.remove('hidden');
                }
                throw new Error('Validation failed');
            }
            return res.json();
        })
        .then(data => {
            if (data.success) {
                // Tambahkan ke dropdown client
                let select = document.querySelector('select[name="client_id"]');
                let option = document.createElement('option');
                option.value = data.client.id;
                option.text = data.client.name;
                option.selected = true;
                select.add(option);

                // ✅ Kosongkan form
                form.reset();

                // ✅ Tutup modal
                document.querySelector('[x-data]').__x.$data.openModal = false;

                // ✅ Notifikasi sukses
                alert('Client berhasil disimpan!');
            }
        })
        .catch(err => console.error(err));
    });
</script>
@endsection
