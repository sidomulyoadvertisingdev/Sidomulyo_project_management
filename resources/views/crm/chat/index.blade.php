@extends('layouts.crm')

@section('content')
<div class="flex flex-col md:flex-row h-[calc(100vh-4rem)] bg-gray-100 dark:bg-gray-900">

    {{-- =======================
        SIDEBAR KIRI (LIST CUSTOMER)
    ======================= --}}
    <aside class="hidden md:flex w-80 border-r border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 flex-col">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">💬 Chat Pelanggan</h2>
        </div>

        <div class="flex-1 overflow-y-auto">
            @forelse($customers as $c)
                <a href="{{ route('crm.chat.index', ['chat_id' => $c->id]) }}" 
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
        AREA CHAT
    ======================= --}}
    <main class="flex-1 flex flex-col bg-gray-50 dark:bg-gray-900">
        @php
            $selected = $customers->where('id', request('chat_id'))->first();
        @endphp

        @if($selected)
            {{-- Header chat --}}
            <div class="border-b border-gray-200 dark:border-gray-800 p-4 bg-white dark:bg-gray-800">
                <div class="font-semibold text-gray-800 dark:text-gray-100">{{ $selected->name }}</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $selected->phone }}</div>
            </div>

            {{-- Riwayat pesan --}}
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
            <form method="POST" action="{{ route('crm.chat.message') }}" class="p-4 border-t bg-white dark:bg-gray-800 flex gap-2">
                @csrf
                <input type="hidden" name="customer_id" value="{{ $selected->id }}">
                <textarea name="body" rows="1" placeholder="Ketik pesan..." class="flex-1 resize-none p-2 border rounded dark:bg-gray-700 dark:text-gray-100" required></textarea>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                    🚀
                </button>
            </form>
        @else
            <div class="flex-1 flex items-center justify-center text-gray-400 text-center p-6">
                👈 Pilih pelanggan di sebelah kiri untuk mulai chat
            </div>
        @endif
    </main>

    {{-- =======================
        PANEL KANAN (DETAIL + TICKET)
    ======================= --}}
    @if($selected)
    <aside class="hidden md:flex w-96 border-l border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 flex-col">
        <div x-data="{ tab: 'detail' }" class="flex flex-col h-full">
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

                        <div>
                            <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">📦 Produk</label>
                            <select id="productSelect" name="product_id" required class="w-full p-2 border rounded bg-gray-50 dark:bg-gray-700 dark:text-gray-100">
                                <option value="">-- Pilih Produk --</option>
                                @foreach($products as $p)
                                    <option value="{{ $p->id }}"
                                            data-name="{{ $p->name }}"
                                            data-price="{{ $p->unit_price ?? 0 }}"
                                            data-description="{{ $p->description ?? '' }}">
                                        {{ $p->name }} - Rp {{ number_format($p->unit_price ?? 0, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="text-sm font-semibold">📏 Panjang (m)</label>
                                <input type="number" step="0.01" id="panjang" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-100">
                            </div>
                            <div>
                                <label class="text-sm font-semibold">📐 Lebar (m)</label>
                                <input type="number" step="0.01" id="lebar" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-100">
                            </div>
                        </div>

                        <div>
                            <label class="text-sm font-semibold">📏 Lebihan Bahan (m²)</label>
                            <input type="number" step="0.01" id="lebihanBahan" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-100">
                        </div>

                        <div>
                            <label class="text-sm font-semibold">💰 Harga Satuan</label>
                            <input type="text" id="hargaProduk" readonly class="w-full p-2 border rounded bg-gray-100 dark:bg-gray-900 dark:text-gray-100">
                        </div>

                        <div>
                            <label class="text-sm font-semibold">➕ Tambahan Harga (Rp)</label>
                            <input type="number" id="extraPrice" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-100" value="0">
                        </div>

                        <div>
                            <label class="text-sm font-semibold">🛠️ Finishing</label>
                            <select id="finishing" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-gray-100">
                                <option value="">-- Pilih Finishing --</option>
                                <option>Laminasi Doff</option>
                                <option>Laminasi Glossy</option>
                                <option>Spot UV</option>
                                <option>Keling</option>
                                <option>Saming</option>
                                <option>Kolong</option>
                                <option>Pond</option>
                                <option>Tanpa Finishing</option>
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
    </aside>
    @endif
</div>

{{-- 🔹 Bottom Navbar (Mobile) --}}
<nav class="fixed bottom-0 left-0 right-0 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 flex justify-around items-center py-2 md:hidden z-50">
    <a href="{{ route('crm.chat.index') }}" class="flex flex-col items-center text-sm {{ request()->routeIs('crm.chat.index') ? 'text-green-600' : 'text-gray-500 dark:text-gray-300' }}">
        <span class="material-icons">chat</span>
        <span>Chat</span>
    </a>
    <a href="{{ route('crm.customers.index') }}" class="flex flex-col items-center text-sm text-gray-500 dark:text-gray-300">
        <span class="material-icons">people</span>
        <span>Customer</span>
    </a>
    <a href="{{ route('crm.dashboard') }}" class="flex flex-col items-center text-sm text-gray-500 dark:text-gray-300">
        <span class="material-icons">dashboard</span>
        <span>Dashboard</span>
    </a>
</nav>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const els = {
        product: document.getElementById('productSelect'),
        panjang: document.getElementById('panjang'),
        lebar: document.getElementById('lebar'),
        harga: document.getElementById('hargaProduk'),
        extra: document.getElementById('extraPrice'),
        total: document.getElementById('totalHarga'),
        lebihan: document.getElementById('lebihanBahan'),
        finishing: document.getElementById('finishing'),
        previewBtn: document.getElementById('previewBtn'),
        form: document.getElementById('ticketForm'),
        finalMessage: document.getElementById('finalMessage'),
        previewContent: document.getElementById('previewContent'),
    };

    let hargaSatuan = 0;

    const hitung = () => {
        const p = parseFloat(els.panjang.value || 0);
        const l = parseFloat(els.lebar.value || 0);
        const area = p * l + parseFloat(els.lebihan.value || 0);
        const extra = parseFloat(els.extra.value || 0);
        const total = hargaSatuan * area + extra;
        els.total.value = hargaSatuan > 0 ? 'Rp ' + total.toLocaleString('id-ID') : '-';
    };

    els.product?.addEventListener('change', () => {
        const sel = els.product.selectedOptions[0];
        hargaSatuan = parseInt(sel?.dataset.price || 0);
        els.harga.value = hargaSatuan > 0 ? 'Rp ' + hargaSatuan.toLocaleString('id-ID') : 'Harga belum tersedia';
        hitung();
    });

    [els.panjang, els.lebar, els.lebihan, els.extra].forEach(el => el?.addEventListener('input', hitung));

    els.previewBtn?.addEventListener('click', () => {
        const sel = els.product.selectedOptions[0];
        if (!sel) return alert('Pilih produk terlebih dahulu.');
        const pName = sel.dataset.name;
        const desc = sel.dataset.description;
        const finishing = els.finishing.value;
        const p = parseFloat(els.panjang.value || 0);
        const l = parseFloat(els.lebar.value || 0);
        const lebihan = parseFloat(els.lebihan.value || 0);
        const extra = parseFloat(els.extra.value || 0);
        const area = p * l + lebihan;
        const total = hargaSatuan * area + extra;

        let msg = `*📦 Detail Pesanan:*\nNama Produk: ${pName}\n`;
        if (p && l) msg += `Ukuran: ${p}m x ${l}m\n`;
        msg += `Total Area: ${area.toFixed(2)} m²\nHarga Satuan: Rp ${hargaSatuan.toLocaleString('id-ID')}\n`;
        msg += `Total Harga: Rp ${total.toLocaleString('id-ID')}\n`;
        if (desc) msg += `Deskripsi: ${desc}\n`;
        if (finishing) msg += `Finishing: ${finishing}\n`;

        els.finalMessage.value = msg;
        alert('📄 Preview Pesan:\n\n' + msg);
    });
});
</script>

<script src="//unpkg.com/alpinejs" defer></script>
@endsection
