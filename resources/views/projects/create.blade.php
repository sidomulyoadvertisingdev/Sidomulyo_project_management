@extends('layouts.app')

@section('title', 'Tambah Project')

@section('content')
<style>
    body {
        background: #fff;
        font-family: 'Poppins', sans-serif;
    }

    .project-container {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 0 25px rgba(0, 0, 0, 0.1);
        padding: 2.5rem;
        max-width: 1200px;
        margin: 2rem auto;
    }

    h1 {
        font-size: 1.8rem;
        font-weight: 700;
        color: #000;
        margin-bottom: 1.5rem;
    }

    label {
        font-weight: 600;
        color: #333;
        font-size: 0.9rem;
        margin-bottom: 4px;
        display: block;
    }

    input[type="text"],
    input[type="number"],
    input[type="email"],
    input[type="date"],
    select,
    textarea {
        width: 100%;
        border: 1px solid #ccc;
        border-radius: 9999px;
        padding: 10px 16px;
        font-size: 0.9rem;
        color: #000;
        background: #fff;
        transition: all 0.3s ease;
    }

    textarea {
        border-radius: 20px;
        min-height: 80px;
        resize: vertical;
    }

    input:focus,
    select:focus,
    textarea:focus {
        outline: none;
        border-color: #4fc3f7;
        box-shadow: 0 0 10px rgba(79, 195, 247, 0.4);
    }

    .btn {
        border-radius: 9999px;
        padding: 10px 20px;
        font-weight: 600;
        font-size: 0.9rem;
        color: #fff;
        text-decoration: none;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .btn-blue {
        background: #4fc3f7;
    }

    .btn-blue:hover {
        background: #03a9f4;
        transform: scale(1.05);
        box-shadow: 0 0 10px rgba(3, 169, 244, 0.4);
    }

    .btn-gray {
        background: #607d8b;
    }

    .btn-gray:hover {
        background: #546e7a;
        transform: scale(1.05);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.9rem;
        margin-top: 1rem;
    }

    th, td {
        padding: 10px;
        border-bottom: 1px solid #eee;
    }

    th {
        background: #e0f7fa;
        font-weight: 600;
    }

    tr:hover {
        background: #f1f9ff;
    }

    .modal {
        position: fixed;
        inset: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        background: rgba(0,0,0,0.5);
        z-index: 50;
    }

    .modal-content {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 0 25px rgba(0,0,0,0.2);
        padding: 2rem;
        width: 400px;
    }

    .modal-content h2 {
        font-weight: 700;
        margin-bottom: 1rem;
        color: #000;
    }
</style>

<div class="project-container" x-data="{ openModal: false }">
    <h1>📁 Tambah Project</h1>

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

    {{-- Form Tambah Project --}}
    <form action="{{ route('projects.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-8">
        @csrf

        {{-- Kolom Kiri --}}
        <div class="space-y-5">
            <div>
                <label>Client:</label>
                <div class="flex gap-2">
                    <select name="client_id" required>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}">{{ $client->name }}</option>
                        @endforeach
                    </select>
                    <button type="button" @click="openModal = true" class="btn btn-blue">+ Tambah Client</button>
                </div>
            </div>

            <div>
                <label>Ditujukan Untuk User:</label>
                <select name="target_user_id" required>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Nama Project:</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
            </div>

            <div>
                <label>Deskripsi:</label>
                <textarea name="description">{{ old('description') }}</textarea>
            </div>

            <div>
                <label>Jenis Pembayaran:</label>
                <select name="terms" id="terms" required>
                    <option value="cash" {{ old('terms') == 'cash' ? 'selected' : '' }}>Lunas (Cash)</option>
                    <option value="tempo" {{ old('terms') == 'tempo' ? 'selected' : '' }}>Tempo</option>
                </select>
            </div>

            <div id="tempo_due_date_wrapper" class="{{ old('terms') == 'tempo' ? '' : 'hidden' }}">
                <label>Tanggal Jatuh Tempo:</label>
                <input type="date" name="tempo_due_date" id="tempo_due_date" value="{{ old('tempo_due_date') }}">
            </div>

            <input type="hidden" name="user_id" value="{{ Auth::id() }}">
        </div>

        {{-- Kolom Kanan --}}
        <div class="space-y-4">
            <label>Detail Pesanan:</label>
            <div class="grid grid-cols-12 gap-2 items-center">
                <div class="col-span-3">
                    <select id="product_id">
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" data-name="{{ $product->name }}" data-price="{{ $product->unit_price }}">
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-2">
                    <input type="number" id="dim_x" placeholder="Panjang (m)" value="1" min="1">
                </div>
                <div class="col-span-2">
                    <input type="number" id="dim_y" placeholder="Lebar (m)" value="1" min="1">
                </div>
                <div class="col-span-2">
                    <input type="number" id="quantity" placeholder="Jumlah (pcs)" value="1" min="1">
                </div>
                <div class="col-span-3 text-right">
                    <button type="button" id="addProduct" class="btn btn-blue">+ Tambah</button>
                </div>
            </div>

            <table id="orderTable">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>PCS</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-right font-semibold">Total:</td>
                        <td id="grandTotal" class="font-bold">Rp 0</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="col-span-2 flex justify-between items-center mt-6">
            <label class="flex items-center gap-2">
                <input type="checkbox" name="is_negotiated" value="1">
                <span>Negosiasi</span>
            </label>
            <button type="submit" class="btn btn-blue">Kirim</button>
        </div>
    </form>

    {{-- Modal Tambah Client --}}
    <div x-show="openModal" x-cloak class="modal">
        <div class="modal-content">
            <h2>Tambah Client</h2>
            <div id="clientError" class="hidden mb-3 p-2 rounded bg-red-100 text-red-700 text-sm"></div>

            <form id="formAddClient" method="POST" action="{{ route('clients.store') }}">
                @csrf
                <label>Nama Client</label>
                <input type="text" name="name" required>
                <label>Email</label>
                <input type="email" name="email">
                <label>Telepon</label>
                <input type="text" name="phone">
                <label>NPWP</label>
                <input type="text" name="npwp" required>
                <label>Kontak Finance</label>
                <input type="text" name="finance_contact" required>
                <label>Alamat</label>
                <textarea name="address"></textarea>

                <div class="flex justify-end gap-3 mt-4">
                    <button type="button" @click="openModal = false" class="btn btn-gray">Batal</button>
                    <button type="submit" class="btn btn-blue">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const termsSelect = document.getElementById('terms');
const tempoWrapper = document.getElementById('tempo_due_date_wrapper');
const orderTableBody = document.querySelector('#orderTable tbody');
const grandTotalEl = document.getElementById('grandTotal');
let grandTotal = 0;

// === Tempo toggle ===
termsSelect.addEventListener('change', function () {
    if (this.value === 'tempo') tempoWrapper.classList.remove('hidden');
    else {
        tempoWrapper.classList.add('hidden');
        document.getElementById('tempo_due_date').value = '';
    }
});

function formatRupiah(value) {
    return "Rp " + (value).toLocaleString('id-ID');
}

function updateGrandTotal() {
    grandTotal = 0;
    orderTableBody.querySelectorAll('tr').forEach(row => {
        grandTotal += parseFloat(row.dataset.subtotal);
    });
    grandTotalEl.textContent = formatRupiah(grandTotal);
}

// === Tambah produk ===
document.getElementById('addProduct').addEventListener('click', function() {
    let select = document.getElementById('product_id');
    let id = select.value;
    let name = select.options[select.selectedIndex].dataset.name;
    let price = parseFloat(select.options[select.selectedIndex].dataset.price);
    let dimX = parseFloat(document.getElementById('dim_x').value);
    let dimY = parseFloat(document.getElementById('dim_y').value);
    let qty = parseInt(document.getElementById('quantity').value);
    if (dimX < 1 || dimY < 1 || qty < 1) return;

    let subtotal = price * dimX * dimY * qty;
    let row = document.createElement('tr');
    row.dataset.subtotal = subtotal;
    row.innerHTML = `
        <td>${name}</td>
        <td>${qty} pcs</td>
        <td>${formatRupiah(price)}</td>
        <td>${formatRupiah(subtotal)}</td>
        <td class="text-center"><button type="button" class="text-red-600 removeRow">Hapus</button></td>
        <input type="hidden" name="product_id[]" value="${id}">
        <input type="hidden" name="width[]" value="${dimX}">
        <input type="hidden" name="height[]" value="${dimY}">
        <input type="hidden" name="quantity[]" value="${qty}">
        <input type="hidden" name="price[]" value="${price}">
        <input type="hidden" name="total_price[]" value="${subtotal}">
    `;
    orderTableBody.appendChild(row);
    updateGrandTotal();

    row.querySelector('.removeRow').addEventListener('click', () => {
        row.remove();
        updateGrandTotal();
    });
});

// === Modal Tambah Client (AJAX versi profesional) ===
document.getElementById('formAddClient').addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);
    const errorBox = document.getElementById('clientError');
    errorBox.classList.add('hidden');
    errorBox.innerHTML = "";

    try {
        const res = await fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            redirect: 'follow'
        });

        const text = await res.text();
        let data;
        try { data = JSON.parse(text); }
        catch {
            Swal.fire({
                icon: 'error',
                title: 'Format Data Tidak Valid',
                text: 'Server tidak mengembalikan JSON yang valid.',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK'
            });
            console.error('⚠️ JSON parse error:', text);
            return;
        }

        if (!res.ok) {
            if (data.errors) {
                errorBox.classList.remove('hidden');
                errorBox.innerText = Object.values(data.errors).flat().join('\n');

                Swal.fire({
                    icon: 'warning',
                    title: 'Validasi Gagal',
                    text: Object.values(data.errors).flat().join(', '),
                    timer: 3000,
                    showConfirmButton: false
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Menambahkan Client',
                    text: data.message ?? 'Terjadi kesalahan tidak dikenal.',
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Tutup'
                });
            }
            return;
        }

        if (data.success && data.client) {
            // Tambahkan client baru ke select
            const select = document.querySelector('select[name="client_id"]');
            const option = document.createElement('option');
            option.value = data.client.id;
            option.text = data.client.name;
            option.selected = true;
            select.add(option);

            // Reset dan tutup modal
            form.reset();
            document.querySelector('.modal').style.display = 'none';

            // ✅ Popup sukses profesional
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Client berhasil ditambahkan ke daftar.',
                showConfirmButton: false,
                timer: 2000
            });
        } else {
            Swal.fire({
                icon: 'info',
                title: 'Respons Tidak Sesuai',
                text: JSON.stringify(data),
                confirmButtonText: 'OK'
            });
        }

    } catch (err) {
        console.error('❌ Fetch Error:', err);
        Swal.fire({
            icon: 'error',
            title: 'Kesalahan Koneksi',
            text: 'Tidak dapat terhubung ke server. Coba lagi nanti.',
            confirmButtonColor: '#d33',
            confirmButtonText: 'Tutup'
        });
    }
});

</script>
@endsection
