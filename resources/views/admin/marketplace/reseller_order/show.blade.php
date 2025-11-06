@extends('admin.marketplace.layouts.marketplace')

@section('content')
<div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">

    {{-- 🧾 Header --}}
    <h1 class="text-2xl font-bold mb-4 text-gray-800 dark:text-gray-200">
        📄 Detail Pesanan <span class="text-green-600">#{{ $order->number }}</span>
    </h1>

    {{-- 🔍 Info Pelanggan --}}
    <div class="bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-lg p-4 mb-6">
        <p class="text-gray-700 dark:text-gray-300">
            <strong>👤 Pelanggan:</strong> {{ $order->user->name ?? 'Guest' }}
        </p>
        <p class="text-gray-700 dark:text-gray-300">
            <strong>📍 Alamat Pengiriman:</strong> 
            {{ $order->shipping_address['address'] ?? '-' }}
        </p>
        <p class="text-gray-700 dark:text-gray-300">
            <strong>💰 Total Pesanan:</strong> Rp {{ number_format($order->total, 0, ',', '.') }}
        </p>
        <p class="text-gray-700 dark:text-gray-300">
            <strong>📅 Tanggal Pesanan:</strong> {{ $order->created_at->format('d M Y, H:i') }}
        </p>
        <p class="text-gray-700 dark:text-gray-300">
            <strong>🚚 Status:</strong>
            @php
                $color = match($order->status) {
                    'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
                    'awaiting_verification' => 'bg-orange-100 text-orange-800 border-orange-300',
                    'paid' => 'bg-blue-100 text-blue-800 border-blue-300',
                    'processing' => 'bg-indigo-100 text-indigo-800 border-indigo-300',
                    'shipped' => 'bg-purple-100 text-purple-800 border-purple-300',
                    'completed' => 'bg-green-100 text-green-800 border-green-300',
                    'canceled' => 'bg-red-100 text-red-800 border-red-300',
                    default => 'bg-gray-100 text-gray-800 border-gray-300'
                };
            @endphp
            <span class="px-3 py-1 border rounded-full text-xs font-semibold {{ $color }}">
                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
            </span>
        </p>
    </div>

    {{-- 🔄 Form Ubah Status --}}
    <form action="{{ route('admin.marketplace.order.updateStatus', $order) }}" 
          method="POST" 
          class="mb-8 flex flex-wrap items-center gap-3">
        @csrf
        @method('PUT')
        <label for="status" class="text-gray-700 dark:text-gray-300 font-semibold">Ubah Status:</label>
        <select name="status" id="status" 
                class="border px-3 py-2 rounded-lg dark:bg-gray-900 dark:text-gray-100">
            @foreach(['pending','awaiting_verification','paid','processing','shipped','completed','canceled'] as $status)
                <option value="{{ $status }}" @selected($order->status === $status)>
                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                </option>
            @endforeach
        </select>
        <button type="submit" 
                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
            💾 Simpan
        </button>
    </form>

    {{-- 🧱 Daftar Item --}}
    <h2 class="text-xl font-bold mb-3 text-gray-800 dark:text-gray-200">🧾 Item Pesanan</h2>
    <div class="overflow-x-auto">
        <table class="table-auto w-full border-collapse">
            <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                <tr>
                    <th class="px-4 py-2 text-left">Produk</th>
                    <th class="px-4 py-2 text-center">Ukuran (m)</th>
                    <th class="px-4 py-2 text-center">Qty</th>
                    <th class="px-4 py-2 text-center">Harga/m²</th>
                    <th class="px-4 py-2 text-center">Varian</th>
                    <th class="px-4 py-2 text-center">Catatan</th>
                    <th class="px-4 py-2 text-center">Desain</th>
                    <th class="px-4 py-2 text-center">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                        <td class="px-4 py-3 text-gray-800 dark:text-gray-200">
                            {{ $item->name }}
                        </td>

                        <td class="px-4 py-3 text-center text-gray-700 dark:text-gray-300">
                            {{ $item->length }} × {{ $item->width }} = 
                            <strong>{{ $item->area }}</strong> m²
                        </td>

                        <td class="px-4 py-3 text-center">{{ $item->qty }}</td>
                        <td class="px-4 py-3 text-center">Rp {{ number_format($item->price, 0, ',', '.') }}</td>

                        {{-- Varian --}}
                        <td class="px-4 py-3 text-center text-sm">
                            @if(!empty($item->variants))
                                @foreach($item->variants as $variant)
                                    <span class="block">
                                        {{ $variant['name'] ?? '-' }} 
                                        (+Rp {{ number_format($variant['price'] ?? 0, 0, ',', '.') }})
                                    </span>
                                @endforeach
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>

                        {{-- Catatan --}}
                        <td class="px-4 py-3 text-center text-gray-700 dark:text-gray-300 text-sm">
                            {{ $item->note ?? '-' }}
                        </td>

                        {{-- Desain --}}
                        <td class="px-4 py-3 text-center">
                            @if($item->design_file && file_exists(public_path($item->design_file)))
                                <a href="{{ route('admin.marketplace.order.downloadDesign', $item->id) }}" 
                                   class="text-blue-600 hover:underline text-sm">
                                    📎 Unduh
                                </a>
                            @else
                                <span class="text-gray-400 text-sm">Tidak ada</span>
                            @endif
                        </td>

                        {{-- Subtotal --}}
                        <td class="px-4 py-3 text-center text-green-600 dark:text-green-400 font-semibold">
                            Rp {{ number_format(($item->price * $item->qty) + collect($item->variants)->sum('price'), 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- 💳 Verifikasi Pembayaran --}}
    @if($order->payment_proof)
    <div class="mt-8 bg-gray-50 dark:bg-gray-900 p-5 rounded-lg border dark:border-gray-700">
        <h2 class="text-xl font-bold mb-3 text-gray-800 dark:text-gray-200">💳 Bukti Pembayaran</h2>
        <a href="{{ asset($order->payment_proof) }}" target="_blank" class="inline-block mb-4 text-blue-600 hover:underline">
            📎 Lihat Bukti Transfer
        </a>

        {{-- Tombol Aksi --}}
        @if($order->status === 'awaiting_verification')
            <form action="{{ route('admin.marketplace.order.approvePayment', $order) }}" method="POST" class="inline-block mr-2">
                @csrf
                @method('PUT')
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                    ✅ Setujui Pembayaran
                </button>
            </form>

            <form action="{{ route('admin.marketplace.order.rejectPayment', $order) }}" method="POST" class="inline-block">
                @csrf
                @method('PUT')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                    ❌ Tolak Pembayaran
                </button>
            </form>
        @elseif($order->status === 'paid')
            <p class="text-green-600 font-semibold">✅ Pembayaran telah diverifikasi.</p>
        @elseif($order->status === 'canceled')
            <p class="text-red-600 font-semibold">🚫 Pembayaran telah ditolak.</p>
        @endif
    </div>
    @endif

    {{-- 🔙 Tombol kembali --}}
    <div class="mt-6">
        <a href="{{ route('admin.marketplace.order.index') }}" 
           class="inline-block px-4 py-2 bg-gray-300 dark:bg-gray-700 hover:bg-gray-400 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 rounded-lg transition">
            ← Kembali ke Daftar Pesanan
        </a>
    </div>
</div>
@endsection
