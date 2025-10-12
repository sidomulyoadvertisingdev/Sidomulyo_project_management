@extends('layouts.crm')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-100 mb-6">📲 Kirim Produk via WhatsApp</h2>

    {{-- ✅ Notifikasi --}}
    @if(session('success'))
        <div class="p-3 mb-4 bg-green-100 text-green-800 border border-green-300 rounded">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-3 mb-4 bg-red-100 text-red-800 border border-red-300 rounded">
            {!! session('error') !!}
        </div>
    @endif

    {{-- 🚀 Form --}}
    <form id="whatsappForm" method="POST" action="{{ route('crm.whatsapp.send') }}" 
          class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-4">
        @csrf

        {{-- Customer dengan Pencarian --}}
        <div>
            <label class="block text-gray-700 dark:text-gray-200 font-semibold mb-1">👤 Pilih Customer</label>
            <select id="customerSelect" name="customer_id" required
                    class="select2 w-full p-2 border rounded bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100">
                <option value="">-- Cari Nama atau Nomor Customer --</option>
                @foreach($customers as $c)
                    <option value="{{ $c->id }}" 
                            data-name="{{ $c->name }}" 
                            data-phone="{{ $c->phone }}">
                        {{ $c->name }} ({{ $c->phone }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Produk --}}
        <div>
            <label class="block text-gray-700 dark:text-gray-200 font-semibold mb-1">📦 Pilih Produk</label>
            <select id="productSelect" name="product_id" required
                    class="w-full p-2 border rounded bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100">
                <option value="">-- Pilih Produk --</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}"
                            data-name="{{ $p->name }}"
                            data-price="{{ $p->unit_price }}"
                            data-description="{{ $p->description ?? '' }}">
                        {{ $p->name }} - Rp {{ number_format($p->unit_price, 0, ',', '.') }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Ukuran --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 dark:text-gray-200 font-semibold mb-1">📏 Panjang (meter)</label>
                <input type="number" step="0.01" min="0" name="panjang" id="panjang"
                       class="w-full p-2 border rounded bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100"
                       placeholder="contoh: 2.5">
            </div>
            <div>
                <label class="block text-gray-700 dark:text-gray-200 font-semibold mb-1">📐 Lebar (meter)</label>
                <input type="number" step="0.01" min="0" name="lebar" id="lebar"
                       class="w-full p-2 border rounded bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100"
                       placeholder="contoh: 1.2">
            </div>
        </div>

        {{-- Lebihan Bahan --}}
        <div>
            <label class="block text-gray-700 dark:text-gray-200 font-semibold mb-1">📏 Lebihan Bahan (meter)</label>
            <input type="number" step="0.01" min="0" name="lebihan_bahan" id="lebihanBahan"
                   placeholder="contoh: 0.5"
                   class="w-full p-2 border rounded bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100">
        </div>

        {{-- Harga Satuan --}}
        <div>
            <label class="block text-gray-700 dark:text-gray-200 font-semibold mb-1">💰 Harga Satuan (per m²)</label>
            <input type="text" id="hargaProduk" name="harga_produk" readonly
                   class="w-full p-2 border rounded bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-100"
                   placeholder="Harga produk akan muncul otomatis">
        </div>

        {{-- Tambahan Harga --}}
        <div>
            <label class="block text-gray-700 dark:text-gray-200 font-semibold mb-1">➕ Tambahan Harga (opsional)</label>
            <input type="number" name="extra_price" id="extraPrice" min="0" value="0"
                   class="w-full p-2 border rounded bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100"
                   placeholder="contoh: 50000">
        </div>

        {{-- Finishing --}}
        <div>
            <label class="block text-gray-700 dark:text-gray-200 font-semibold mb-1">🛠️ Finishing</label>
            <select name="finishing" id="finishing"
                    class="w-full p-2 border rounded bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100">
                <option value="">-- Pilih Finishing --</option>
                <option value="Laminasi Doff">Laminasi Doff</option>
                <option value="Laminasi Glossy">Laminasi Glossy</option>
                <option value="Spot UV">Spot UV</option>
                <option value="Keling">Keling</option>
                <option value="Saming">Saming</option>
                <option value="Kolong">Kolong</option>
                <option value="Pond">Pond</option>
                <option value="Tanpa Finishing">Tanpa Finishing</option>
            </select>
        </div>

        {{-- Tombol Preview --}}
        <div class="flex justify-end space-x-3 mt-4">
            <button type="button" id="previewBtn"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded shadow">
                👁️ Preview Pesan
            </button>
        </div>

        {{-- Total Harga --}}
        <div class="mt-6 border-t pt-4">
            <label class="block text-gray-700 dark:text-gray-200 font-bold mb-1 text-lg">🧮 Total Harga</label>
            <input type="text" id="totalHarga" readonly
                   class="w-full p-3 border rounded bg-green-50 dark:bg-gray-900 text-green-800 dark:text-green-200 font-bold text-xl text-right"
                   placeholder="Total harga akan dihitung otomatis">
        </div>

        {{-- Tombol Kirim --}}
        <div class="flex justify-end mt-4">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded shadow text-lg font-semibold">
                🚀 Kirim WhatsApp
            </button>
        </div>
    </form>
</div>

{{-- Modal Preview Pesan --}}
<div id="previewModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg w-full max-w-md p-6 relative">
        <button id="closeModal" class="absolute top-2 right-2 text-gray-500 hover:text-gray-800 dark:hover:text-gray-200">
            ✖
        </button>

        <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">📄 Preview Pesan WhatsApp</h3>
        <div id="previewContent" class="text-gray-700 dark:text-gray-200 whitespace-pre-line bg-gray-50 dark:bg-gray-900 p-4 rounded border"></div>

        <div class="flex justify-end mt-4">
            <button id="sendConfirmBtn"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow">
                ✅ Kirim Sekarang
            </button>
        </div>
    </div>
</div>

{{-- 🔍 Select2 (Pencarian Customer) --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

{{-- ✨ Script --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 🔍 Aktifkan pencarian Select2
    $('.select2').select2({
        placeholder: 'Ketik nama atau nomor HP...',
        allowClear: true,
        width: '100%'
    });

    const productSelect = document.getElementById('productSelect');
    const panjang = document.getElementById('panjang');
    const lebar = document.getElementById('lebar');
    const hargaProduk = document.getElementById('hargaProduk');
    const extraPrice = document.getElementById('extraPrice');
    const totalHarga = document.getElementById('totalHarga');
    const lebihanBahan = document.getElementById('lebihanBahan');
    const previewBtn = document.getElementById('previewBtn');
    const previewModal = document.getElementById('previewModal');
    const closeModal = document.getElementById('closeModal');
    const previewContent = document.getElementById('previewContent');
    const sendConfirmBtn = document.getElementById('sendConfirmBtn');
    const form = document.getElementById('whatsappForm');

    let hargaSatuan = 0;

    // 🧮 Hitung total otomatis
    function hitungTotal() {
        const p = parseFloat(panjang.value || 0);
        const l = parseFloat(lebar.value || 0);
        const extra = parseFloat(extraPrice.value || 0);
        const lebihan = parseFloat(lebihanBahan.value || 0);
        const area = p * l;
        const totalArea = area + lebihan;
        const total = (hargaSatuan * totalArea) + extra;

        totalHarga.value = hargaSatuan > 0 ? 'Rp ' + total.toLocaleString('id-ID') : '-';
    }

    // 🔄 Update harga ketika produk dipilih
    productSelect.addEventListener('change', () => {
        const selected = productSelect.selectedOptions[0];
        const price = selected?.dataset.price;

        hargaSatuan = price ? parseInt(price) : 0;
        hargaProduk.value = hargaSatuan > 0 ? 'Rp ' + hargaSatuan.toLocaleString('id-ID') : 'Harga belum tersedia';
        hitungTotal();
    });

    [panjang, lebar, lebihanBahan, extraPrice].forEach(el => el.addEventListener('input', hitungTotal));

    // 👁️ Preview Pesan
    previewBtn.addEventListener('click', () => {
        const cSelect = document.getElementById('customerSelect');
        const cName = cSelect.selectedOptions[0]?.dataset.name;
        const cPhone = cSelect.selectedOptions[0]?.dataset.phone;
        const pSelect = document.getElementById('productSelect');
        const pName = pSelect.selectedOptions[0]?.dataset.name;
        const pDesc = pSelect.selectedOptions[0]?.dataset.description;
        const finishing = document.getElementById('finishing').value;

        const p = parseFloat(panjang.value || 0);
        const l = parseFloat(lebar.value || 0);
        const lebihan = parseFloat(lebihanBahan.value || 0);
        const extra = parseFloat(extraPrice.value || 0);
        const area = p * l;
        const totalArea = area + lebihan;
        const total = (hargaSatuan * totalArea) + extra;

        if (!cName || !pName) {
            alert('⚠️ Harap pilih customer dan produk terlebih dahulu.');
            return;
        }

        let msg = `*📦 Detail Pesanan:*\n`;
        msg += `Nama Produk: ${pName}\n`;
        if (p && l) msg += `Ukuran: ${p}m x ${l}m (${area.toFixed(2)} m²)\n`;
        if (lebihan) msg += `Lebihan Bahan: ${lebihan} m²\n`;
        msg += `Total Area: ${totalArea.toFixed(2)} m²\n`;
        msg += `Harga Satuan: Rp ${hargaSatuan.toLocaleString('id-ID')} /m²\n`;
        msg += `Subtotal: Rp ${(hargaSatuan * totalArea).toLocaleString('id-ID')}\n`;
        if (extra > 0) msg += `Tambahan Harga: Rp ${extra.toLocaleString('id-ID')}\n`;
        if (pDesc) msg += `Deskripsi: ${pDesc}\n`;
        if (finishing) msg += `Finishing: ${finishing}\n`;
        msg += `\n*Total Harga:* Rp ${total.toLocaleString('id-ID')}\n`;
        msg += `\nTerima kasih telah menghubungi kami, ${cName} (${cPhone}) 🙏`;

        previewContent.textContent = msg;
        previewModal.classList.remove('hidden');
    });

    closeModal.addEventListener('click', () => previewModal.classList.add('hidden'));
    sendConfirmBtn.addEventListener('click', () => {
        previewModal.classList.add('hidden');
        form.submit();
    });
});
</script>
@endsection
