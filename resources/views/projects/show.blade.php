@extends('layouts.app')

@section('title', 'Detail Project')

@section('content')
<<<<<<< HEAD
<div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
=======
<div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
>>>>>>> 2e18da491b55f91d21ef36fd97fcc9430bcb4ab7
    <h1 class="text-2xl font-bold mb-4 text-gray-800 dark:text-gray-100">{{ $project->name }}</h1>

    {{-- ====== Info Project ====== --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">Client</h3>
            <p class="text-gray-800 dark:text-gray-100">{{ $project->client->name ?? '-' }}</p>
        </div>

        <div>
            <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">Owner / Marketing</h3>
            <p class="text-gray-800 dark:text-gray-100">{{ $project->owner->name ?? '-' }}</p>
        </div>

        <div>
            <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">Status</h3>
            <p class="text-gray-800 dark:text-gray-100">{{ ucfirst($project->status) }}</p>
        </div>

        <div>
            <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">Total Harga Diajukan</h3>
            <p class="text-green-600 dark:text-green-400 font-semibold">
                Rp {{ number_format($project->offer ?? 0, 0, ',', '.') }}
            </p>
        </div>
    </div>

    {{-- Info siapa yang menerima negosiasi --}}
    @if($project->status === 'deal' && $project->acceptedBy)
        <div class="mt-2 text-sm text-green-600 dark:text-green-400">
            ✅ Negosiasi diterima oleh <strong>{{ $project->acceptedBy->name }}</strong>
            pada {{ $project->accepted_at?->format('d M Y H:i') }}
        </div>
    @endif

<<<<<<< HEAD
    {{-- Deskripsi --}}
=======
>>>>>>> 2e18da491b55f91d21ef36fd97fcc9430bcb4ab7
    <div class="mt-6">
        <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">Deskripsi</h3>
        <p class="text-gray-700 dark:text-gray-200 whitespace-pre-line">{{ $project->description ?? '-' }}</p>
    </div>

<<<<<<< HEAD
    {{-- ====== Produk ====== --}}
=======
    {{-- ====== Produk (ProjectProducts) ====== --}}
>>>>>>> 2e18da491b55f91d21ef36fd97fcc9430bcb4ab7
    <div class="mt-6">
        <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">Pesanan Produk</h3>
        @if($project->projectProducts->count())
            <table class="w-full border mt-2 text-sm">
                <thead class="bg-gray-100 dark:bg-gray-700">
                    <tr>
                        <th class="border px-3 py-2">Nama Produk</th>
                        <th class="border px-3 py-2 text-center">Panjang</th>
                        <th class="border px-3 py-2 text-center">Lebar</th>
                        <th class="border px-3 py-2 text-center">Qty</th>
                        <th class="border px-3 py-2 text-right">Harga</th>
                        <th class="border px-3 py-2 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php $grandTotal = 0; @endphp
                    @foreach($project->projectProducts as $order)
                        @php $grandTotal += $order->total_price; @endphp
                        <tr>
                            <td class="border px-3 py-2">{{ $order->product->name ?? '-' }}</td>
                            <td class="border px-3 py-2 text-center">{{ $order->width }}</td>
                            <td class="border px-3 py-2 text-center">{{ $order->height }}</td>
                            <td class="border px-3 py-2 text-center">{{ $order->quantity }}</td>
                            <td class="border px-3 py-2 text-right">Rp {{ number_format($order->price, 0, ',', '.') }}</td>
                            <td class="border px-3 py-2 text-right">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    <tr class="font-bold bg-gray-50 dark:bg-gray-700">
                        <td colspan="5" class="border px-3 py-2 text-right">Total</td>
                        <td class="border px-3 py-2 text-right">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        @else
            <p class="text-gray-700 dark:text-gray-200">Belum ada pesanan produk.</p>
        @endif
    </div>

    {{-- ====== Riwayat Negosiasi ====== --}}
    <div class="mt-6">
        <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">📜 Riwayat Negosiasi</h3>
        @if($project->negotiations->count())
            <table class="w-full border mt-2 text-sm">
                <thead class="bg-gray-100 dark:bg-gray-700">
                    <tr>
                        <th class="border px-3 py-2">Tanggal</th>
                        <th class="border px-3 py-2">Diajukan Oleh</th>
                        <th class="border px-3 py-2 text-right">Harga Ditawarkan</th>
                        <th class="border px-3 py-2">Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($project->negotiations as $nego)
                        <tr>
                            <td class="border px-3 py-2">{{ $nego->created_at->format('d M Y H:i') }}</td>
                            <td class="border px-3 py-2">{{ $nego->user->name ?? '-' }}</td>
                            <td class="border px-3 py-2 text-right">Rp {{ number_format($nego->offer, 0, ',', '.') }}</td>
                            <td class="border px-3 py-2">{{ $nego->notes ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-700 dark:text-gray-200">Belum ada riwayat negosiasi.</p>
        @endif
    </div>

    {{-- ====== Action Buttons ====== --}}
    <div class="mt-6 flex flex-wrap gap-2">
        @can('edit_project')
            <a href="{{ route('projects.edit', $project->id) }}" class="px-4 py-2 bg-yellow-500 text-white rounded">✏️ Edit</a>
        @endcan

<<<<<<< HEAD
=======
        {{-- Tombol Negosiasi, Terima Negosiasi, Cancel (hanya jika belum deal/cancelled) --}}
>>>>>>> 2e18da491b55f91d21ef36fd97fcc9430bcb4ab7
        @if($project->status !== 'deal' && $project->status !== 'cancelled')
            @can('negosiasi_project')
                <a href="{{ route('projects.negosiasi', $project->id) }}"
                   class="px-4 py-2 bg-blue-500 text-white rounded">🗨️ Negosiasi</a>
            @endcan

<<<<<<< HEAD
=======
            {{-- Semua user bisa terima negosiasi --}}
>>>>>>> 2e18da491b55f91d21ef36fd97fcc9430bcb4ab7
            @if($project->negotiations->count())
                @php $lastNego = $project->negotiations->last(); @endphp
                <form action="{{ route('projects.acceptNegotiation', [$project->id, $lastNego->id]) }}" method="POST"
                      onsubmit="return confirm('Terima negosiasi terakhir untuk project ini?')">
                    @csrf
<<<<<<< HEAD
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">✅ Terima Negosiasi</button>
=======
                    <button type="submit"
                            class="px-4 py-2 bg-green-600 text-white rounded">✅ Terima Negosiasi</button>
>>>>>>> 2e18da491b55f91d21ef36fd97fcc9430bcb4ab7
                </form>
            @endif

            @can('cancel_project')
                <form action="{{ route('projects.cancel', $project->id) }}" method="POST"
                      onsubmit="return confirm('Batalkan project ini?')">
                    @csrf
<<<<<<< HEAD
                    <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded">❌ Cancel</button>
=======
                    <button type="submit"
                            class="px-4 py-2 bg-red-500 text-white rounded">❌ Cancel</button>
>>>>>>> 2e18da491b55f91d21ef36fd97fcc9430bcb4ab7
                </form>
            @endcan
        @endif

<<<<<<< HEAD
        @if($project->status === 'pengajuan')
            <a href="{{ route('projects.exportPdf', $project->id) }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded" target="_blank">📄 Export Surat Penawaran</a>
        @endif

        @if($project->status === 'deal')
            <a href="{{ route('projects.exportPdf', $project->id) }}"
               class="px-4 py-2 bg-purple-600 text-white rounded" target="_blank">📄 Export PO</a>
=======
        {{-- Tombol Export PO (hanya muncul jika project sudah deal) --}}
        @if($project->status === 'deal')
            <a href="{{ route('projects.exportPdf', $project->id) }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded" target="_blank">
                📄 Export PO
            </a>
>>>>>>> 2e18da491b55f91d21ef36fd97fcc9430bcb4ab7
        @endif

        @can('delete_project')
            <form action="{{ route('projects.destroy', $project->id) }}" method="POST"
                  onsubmit="return confirm('Hapus project?')">
                @csrf @method('DELETE')
                <button class="px-4 py-2 bg-red-600 text-white rounded">🗑️ Hapus</button>
            </form>
        @endcan

        <a href="{{ route('projects.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded">🔙 Kembali</a>
    </div>
<<<<<<< HEAD

    {{-- ====== Upload & List PO ====== --}}
    @if($project->status === 'deal')
        <div class="mt-8">
            <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">📂 Purchase Order (PO)</h3>

            {{-- Form Upload --}}
            <form action="{{ route('projects.uploadPo', $project->id) }}" method="POST" enctype="multipart/form-data" class="mt-2 flex items-center gap-3">
                @csrf
                <input type="file" name="po_file" accept="application/pdf,image/*" required
                       class="border p-2 rounded w-full dark:bg-gray-700 dark:text-gray-200">
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">⬆️ Upload PO</button>
            </form>

            {{-- List semua PO --}}
            <div class="mt-4">
                @if($project->pos->count())
                    <table class="w-full border text-sm">
                        <thead class="bg-gray-100 dark:bg-gray-700">
                            <tr>
                                <th class="border px-3 py-2">Nama File</th>
                                <th class="border px-3 py-2">Tanggal Upload</th>
                                <th class="border px-3 py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($project->pos as $po)
                                <tr>
                                    <td class="border px-3 py-2">{{ $po->original_name }}</td>
                                    <td class="border px-3 py-2">{{ $po->created_at->format('d M Y H:i') }}</td>
                                    <td class="border px-3 py-2">
                                        <a href="{{ asset('storage/' . $po->file_path) }}" target="_blank"
                                           class="px-3 py-1 bg-blue-600 text-white rounded">📄 Lihat / Download</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-sm text-red-500">❌ Belum ada PO yang diupload.</p>
                @endif
            </div>
        </div>
    @endif
=======
>>>>>>> 2e18da491b55f91d21ef36fd97fcc9430bcb4ab7
</div>
@endsection
