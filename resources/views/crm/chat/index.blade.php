@extends('layouts.app')

@section('content')
<div class="h-screen bg-gray-100 dark:bg-gray-900 flex">

    {{-- =======================
        SIDEBAR KIRI
    ======================= --}}
    <aside class="w-80 border-r border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 flex flex-col">
        {{-- Header sidebar --}}
        <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex-shrink-0">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">💬 Chat Pelanggan</h2>
        </div>

        {{-- Kontak scrollable --}}
        <div class="flex-1 overflow-y-auto">
            @forelse($customers as $c)
                <a href="{{ route('crm.chat', ['chat_id' => $c->id]) }}" 
                   class="block p-3 border-b border-gray-100 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-700 {{ request('chat_id') == $c->id ? 'bg-gray-100 dark:bg-gray-700' : '' }}">
                    <div class="font-medium text-gray-800 dark:text-gray-100">{{ $c->name }}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ $c->phone }}</div>
                </a>
            @empty
                <div class="p-4 text-gray-500 dark:text-gray-400 text-center">📭 Belum ada pelanggan</div>
            @endforelse
        </div>
    </aside>

    {{-- =======================
        AREA CHAT TENGAH
    ======================= --}}
    <main class="flex-1 flex flex-col bg-gray-50 dark:bg-gray-900">
        @php
            $selected = $customers->where('id', request('chat_id'))->first();
        @endphp

        @if($selected)
            {{-- Header chat --}}
            <div class="border-b border-gray-200 dark:border-gray-800 p-4 flex-shrink-0 bg-white dark:bg-gray-800">
                <div class="font-semibold text-gray-800 dark:text-gray-100">{{ $selected->name }}</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $selected->phone }}</div>
            </div>

            {{-- Area scroll chat --}}
            <div class="flex-1 overflow-y-auto p-4 space-y-3">
                @php
                    $messages = \App\Models\Message::where('customer_id', $selected->id)
                        ->orderBy('created_at')
                        ->get();
                @endphp

                @forelse($messages as $m)
                    <div class="flex {{ $m->is_incoming ? 'justify-start' : 'justify-end' }}">
                        <div class="{{ $m->is_incoming ? 'bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-100' : 'bg-green-600 text-white' }} px-4 py-2 rounded-lg max-w-xs whitespace-pre-line">
                            {!! nl2br(e($m->body)) !!}
                            <div class="text-xs mt-1 opacity-70 text-right">{{ $m->created_at->format('H:i') }}</div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-400 text-center mt-10">Belum ada pesan dengan pelanggan ini.</p>
                @endforelse
            </div>

            {{-- Input chat bawah --}}
            <form method="POST" action="{{ route('crm.chat.message') }}" class="p-4 border-t bg-white dark:bg-gray-800 flex gap-2 flex-shrink-0">
                @csrf
                <input type="hidden" name="customer_id" value="{{ $selected->id }}">
                <textarea name="body" rows="1" placeholder="Ketik pesan..." class="flex-1 resize-none p-2 border rounded dark:bg-gray-700 dark:text-gray-100" required></textarea>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                    🚀
                </button>
            </form>
        @else
            <div class="flex-1 flex items-center justify-center text-gray-400">
                👈 Pilih pelanggan di sebelah kiri untuk mulai chat
            </div>
        @endif
    </main>

    {{-- =======================
        PANEL KANAN
    ======================= --}}
    <aside class="w-96 border-l border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 flex flex-col">
        @if($selected)
        <div x-data="{ tab: 'detail' }" class="flex flex-col h-full">

            {{-- Header kanan --}}
            <div class="border-b border-gray-200 dark:border-gray-700 flex-shrink-0 flex">
                <button @click="tab='detail'" 
                        :class="tab === 'detail' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-500'"
                        class="flex-1 text-sm font-medium py-3 text-center focus:outline-none">
                    Detail
                </button>
                <button @click="tab='ticket'" 
                        :class="tab === 'ticket' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-500'"
                        class="flex-1 text-sm font-medium py-3 text-center focus:outline-none">
                    Ticket
                </button>
            </div>

            {{-- Konten scroll kanan --}}
            <div class="flex-1 overflow-y-auto">
                {{-- DETAIL --}}
                <div x-show="tab === 'detail'" class="p-4 space-y-3">
                    <h4 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Detail Pelanggan</h4>
                    <p><strong>Nama:</strong> {{ $selected->name }}</p>
                    <p><strong>Telepon:</strong> {{ $selected->phone }}</p>
                    <p><strong>Email:</strong> {{ $selected->email ?? '-' }}</p>
                    <p><strong>Catatan:</strong> {{ $selected->note ?? '-' }}</p>
                </div>

                {{-- TICKET --}}
                <div x-show="tab === 'ticket'" class="p-4 space-y-3">
                    <h4 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-2">🎫 Buat Pesanan Produk</h4>

                    <form id="ticketForm" method="POST" action="{{ route('crm.whatsapp.send') }}" class="space-y-4">
                        @csrf
                        <input type="hidden" name="customer_id" value="{{ $selected->id }}">
                        <input type="hidden" name="message" id="finalMessage">

                        {{-- Produk --}}
                        <div>
                            <label class="text-sm text-gray-700 dark:text-gray-300 font-semibold">📦 Produk</label>
                            <select id="productSelect" name="product_id" required class="w-full p-2 border rounded bg-gray-50 dark:bg-gray-700 dark:text-gray-100">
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

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="text-sm font-semibold">📏 Panjang (m)</label>
                                <input type="number" step="0.01" name="panjang" id="panjang" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-100">
                            </div>
                            <div>
                                <label class="text-sm font-semibold">📐 Lebar (m)</label>
                                <input type="number" step="0.01" name="lebar" id="lebar" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-100">
                            </div>
                        </div>

                        <div>
                            <label class="text-sm font-semibold">📏 Lebihan Bahan (m²)</label>
                            <input type="number" step="0.01" name="lebihan_bahan" id="lebihanBahan" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-100">
                        </div>

                        <div>
                            <label class="text-sm font-semibold">💰 Harga Satuan (otomatis)</label>
                            <input type="text" id="hargaProduk" readonly class="w-full p-2 border rounded bg-gray-100 dark:bg-gray-900 dark:text-gray-100">
                        </div>

                        <div>
                            <label class="text-sm font-semibold">➕ Tambahan Harga (Rp)</label>
                            <input type="number" name="extra_price" id="extraPrice" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-100" value="0">
                        </div>

                        <div>
                            <label class="text-sm font-semibold">🛠️ Finishing</label>
                            <select name="finishing" id="finishing" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-100">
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

                        <div>
                            <label class="text-sm font-bold text-lg">🧮 Total Harga</label>
                            <input type="text" id="totalHarga" readonly class="w-full p-3 border rounded bg-green-50 dark:bg-gray-900 text-green-800 dark:text-green-200 font-bold text-right">
                        </div>

                        <div class="flex justify-end gap-3">
                            <button type="button" id="previewBtn" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">
                                👁️ Preview Pesan
                            </button>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded">
                                🚀 Kirim WhatsApp
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif
    </aside>
</div>

{{-- Script hitung & preview --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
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
    const form = document.getElementById('ticketForm');
    const finalMessageInput = document.getElementById('finalMessage');

    let hargaSatuan = 0;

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

    productSelect?.addEventListener('change', () => {
        const selected = productSelect.selectedOptions[0];
        hargaSatuan = parseInt(selected?.dataset.price || 0);
        hargaProduk.value = hargaSatuan > 0 ? 'Rp ' + hargaSatuan.toLocaleString('id-ID') : 'Harga belum tersedia';
        hitungTotal();
    });

    [panjang, lebar, lebihanBahan, extraPrice].forEach(el => el?.addEventListener('input', hitungTotal));

    previewBtn?.addEventListener('click', () => {
        const pName = productSelect.selectedOptions[0]?.dataset.name;
        const pDesc = productSelect.selectedOptions[0]?.dataset.description;
        const finishing = document.getElementById('finishing').value;
        const p = parseFloat(panjang.value || 0);
        const l = parseFloat(lebar.value || 0);
        const lebihan = parseFloat(lebihanBahan.value || 0);
        const extra = parseFloat(extraPrice.value || 0);
        const area = p * l;
        const totalArea = area + lebihan;
        const total = (hargaSatuan * totalArea) + extra;

        if (!pName) {
            alert('⚠️ Harap pilih produk terlebih dahulu.');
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
        msg += `\n*Total Harga:* Rp ${total.toLocaleString('id-ID')}`;

        previewContent.textContent = msg;
        finalMessageInput.value = msg;
        previewModal.classList.remove('hidden');
    });

    closeModal?.addEventListener('click', () => previewModal.classList.add('hidden'));
    sendConfirmBtn?.addEventListener('click', () => {
        previewModal.classList.add('hidden');
        form.submit();
    });
});
</script>

{{-- Modal preview WA --}}
<div id="previewModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg w-full max-w-md p-6 relative">
        <button id="closeModal" class="absolute top-2 right-2 text-gray-500 hover:text-gray-800">✖</button>
        <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">📄 Preview Pesan WhatsApp</h3>
        <div id="previewContent" class="text-gray-700 dark:text-gray-200 whitespace-pre-line bg-gray-50 dark:bg-gray-900 p-4 rounded border"></div>
        <div class="flex justify-end mt-4">
            <button id="sendConfirmBtn" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">✅ Kirim Sekarang</button>
        </div>
    </div>
</div>

<script src="//unpkg.com/alpinejs" defer></script>
@endsection
