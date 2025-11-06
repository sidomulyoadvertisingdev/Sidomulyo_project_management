@extends('admin.marketplace.layouts.marketplace')

@section('content')
<div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
    <div class="flex items-center justify-between mb-5">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-200">
            📦 Daftar Pesanan Marketplace
        </h1>
        <span class="text-sm text-gray-500 dark:text-gray-400">
            Total: {{ $orders->total() }} pesanan
        </span>
    </div>

    {{-- ✅ Flash message --}}
    @if(session('success'))
        <div class="p-3 bg-green-100 border border-green-300 text-green-800 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- 📋 Tabel daftar pesanan --}}
    <div class="overflow-x-auto">
        <table class="table-auto w-full border-collapse">
            <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                <tr>
                    <th class="px-4 py-2 text-left">Nomor Order</th>
                    <th class="px-4 py-2 text-left">Pelanggan</th>
                    <th class="px-4 py-2 text-center">Subtotal</th>
                    <th class="px-4 py-2 text-center">Total</th>
                    <th class="px-4 py-2 text-center">Status</th>
                    <th class="px-4 py-2 text-center">Tanggal</th>
                    <th class="px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="orders-table-body">
                @forelse($orders as $order)
                    <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/40 transition">
                        <td class="px-4 py-2 font-medium text-gray-800 dark:text-gray-100">
                            {{ $order->number }}
                        </td>
                        <td class="px-4 py-2 text-gray-700 dark:text-gray-300">
                            {{ $order->user->name ?? 'Guest' }}
                        </td>
                        <td class="px-4 py-2 text-center text-gray-700 dark:text-gray-300">
                            Rp {{ number_format($order->subtotal, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-2 text-center text-green-600 dark:text-green-400 font-semibold">
                            Rp {{ number_format($order->total, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-2 text-center">
                            @php
                                $statusColor = match($order->status) {
                                    'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
                                    'awaiting_verification' => 'bg-orange-100 text-orange-800 border-orange-300',
                                    'paid' => 'bg-blue-100 text-blue-800 border-blue-300',
                                    'processing' => 'bg-indigo-100 text-indigo-800 border-indigo-300',
                                    'shipped' => 'bg-purple-100 text-purple-800 border-purple-300',
                                    'completed' => 'bg-green-100 text-green-800 border-green-300',
                                    'canceled' => 'bg-red-100 text-red-800 border-red-300',
                                    default => 'bg-gray-100 text-gray-800 border-gray-300',
                                };
                            @endphp
                            <span class="px-3 py-1 text-xs font-semibold rounded-full border {{ $statusColor }}">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </td>
                        <td class="px-4 py-2 text-center text-gray-600 dark:text-gray-400 text-sm">
                            {{ $order->created_at->format('d M Y, H:i') }}
                        </td>
                        <td class="px-4 py-2 text-center">
                            <a href="{{ route('admin.marketplace.order.show', $order) }}"
                               class="inline-block px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition">
                                🔍 Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center p-5 text-gray-500 dark:text-gray-400">
                            Belum ada pesanan yang masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- 📄 Pagination --}}
    <div class="mt-5">
        {{ $orders->links() }}
    </div>
</div>

{{-- 🔔 Pusher JS + SweetAlert2 untuk realtime notification --}}
<script src="https://js.pusher.com/7.2/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    Pusher.logToConsole = false;

    const pusher = new Pusher("{{ env('PUSHER_APP_KEY') }}", {
        cluster: "{{ env('PUSHER_APP_CLUSTER') }}",
        forceTLS: true,
    });

    const channel = pusher.subscribe("admin-notifications");

    channel.bind("payment.proof.uploaded", function (data) {
        // 🔥 Popup notifikasi cantik pakai SweetAlert2
        Swal.fire({
            title: '💰 Bukti Pembayaran Diterima!',
            html: `
                <p><strong>${data.user_name}</strong> baru saja mengupload bukti pembayaran.</p>
                <p>Nomor Pesanan: <strong>#${data.order_number}</strong></p>
            `,
            icon: 'info',
            confirmButtonText: 'Lihat Detail',
            confirmButtonColor: '#3085d6',
            showCancelButton: true,
            cancelButtonText: 'Tutup',
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `/admin/marketplace/orders/${data.order_id}`;
            }
        });
    });
</script>
@endsection
