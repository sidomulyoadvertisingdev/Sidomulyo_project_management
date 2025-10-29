@extends('layouts.app')

@section('title', 'Detail Project')

@section('content')
<div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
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
            <p class="text-gray-800 dark:text-gray-100 capitalize">
                {{ $project->status }}
                @if($project->terms === 'tempo')
                    <span class="ml-2 text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded-full">Tempo</span>
                @endif
            </p>
        </div>

        <div>
            <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">Total Harga Diajukan</h3>
            <p class="text-green-600 dark:text-green-400 font-semibold">
                Rp {{ number_format($project->offer ?? 0, 0, ',', '.') }}
            </p>
        </div>

        {{-- ✅ Tanggal Jatuh Tempo --}}
        @if($project->terms === 'tempo' && $project->tempo_due_date)
        <div class="col-span-2">
            <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">Tanggal Jatuh Tempo</h3>
            <p class="text-red-600 dark:text-red-400 font-semibold">
                {{ \Carbon\Carbon::parse($project->tempo_due_date)->translatedFormat('d F Y') }}
            </p>
        </div>
        @endif
    </div>

    {{-- Info penerimaan negosiasi --}}
    @if($project->status === 'deal' && $project->acceptedBy)
        <div class="mt-2 text-sm text-green-600 dark:text-green-400">
            ✅ Negosiasi diterima oleh <strong>{{ $project->acceptedBy->name }}</strong>
            pada {{ $project->accepted_at?->format('d M Y H:i') }}
        </div>
    @endif

    {{-- Deskripsi --}}
    <div class="mt-6">
        <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">Deskripsi</h3>
        <p class="text-gray-700 dark:text-gray-200 whitespace-pre-line">{{ $project->description ?? '-' }}</p>
    </div>

    {{-- ====== Produk ====== --}}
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

    {{-- ====== Purchase Order Section ====== --}}
    <div class="mt-8 border-t pt-4">
        <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300 mb-2">📄 Purchase Order (PO)</h3>

        {{-- ✅ Daftar PO yang sudah diupload --}}
        @if($project->pos && $project->pos->count())
            <ul class="list-disc ml-5 text-gray-800 dark:text-gray-200">
                @foreach($project->pos as $po)
                    <li class="mb-1">
                        <a href="{{ asset('storage/'.$po->file_path) }}" target="_blank" class="text-blue-600 underline">
                            {{ $po->original_name }}
                        </a>
                        <span class="text-xs text-gray-500">
                            — diupload {{ $po->created_at->format('d M Y H:i') }}
                            oleh {{ $po->uploader->name ?? 'Unknown' }}
                        </span>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-gray-500 dark:text-gray-400 italic">Belum ada file PO diupload.</p>
        @endif

        {{-- ✅ Upload PO hanya untuk Marketing & Client --}}
        @hasanyrole('Marketing|Client')
            @if($project->status === 'deal' && $project->pos->count() === 0)
                <form action="{{ route('projects.uploadPo', $project->id) }}" method="POST" enctype="multipart/form-data" class="mt-4">
                    @csrf
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Upload File PO (PDF/JPG/PNG)
                    </label>
                    <input type="file" name="po_file" accept=".pdf,.jpg,.jpeg,.png"
                        class="border rounded p-2 w-full text-sm mb-2" required>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        📤 Upload PO
                    </button>
                </form>
            @endif
        @else
            @if($project->pos->count() === 0)
                <p class="text-gray-400 text-sm italic mt-2">
                    Menunggu upload PO dari tim Marketing atau Client...
                </p>
            @endif
        @endhasanyrole
    </div>

    {{-- ====== Riwayat Negosiasi ====== --}}
    <div class="mt-8">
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
    <div class="mt-8 flex flex-wrap gap-2">
        @php $lastNego = $project->negotiations->last(); @endphp

        {{-- Tombol Edit --}}
        @can('edit_project')
            <a href="{{ route('projects.edit', $project->id) }}" class="px-4 py-2 bg-yellow-500 text-white rounded">✏️ Edit</a>
        @endcan

        {{-- Tombol Negosiasi / Terima Negosiasi --}}
        @if(!in_array($project->status, ['deal', 'progress', 'completed', 'cancelled']))
            @if(!$lastNego || $lastNego->user_id !== auth()->id())
                <a href="{{ route('projects.negosiasi', $project->id) }}" class="px-4 py-2 bg-blue-500 text-white rounded">💬 Negosiasi</a>
            @endif

            @if($lastNego && $lastNego->user_id !== auth()->id())
                <form action="{{ route('projects.acceptNegotiation', [$project->id, $lastNego->id]) }}" method="POST"
                      onsubmit="return confirm('Terima negosiasi terakhir untuk project ini?')">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">✅ Terima Negosiasi</button>
                </form>
            @endif
        @endif

        {{-- Export PDF hanya untuk penawaran --}}
        @if($project->status === 'pengajuan')
            <a href="{{ route('projects.exportPdf', $project->id) }}" class="px-4 py-2 bg-indigo-600 text-white rounded" target="_blank">
                📄 Surat Penawaran
            </a>
        @endif

        <a href="{{ route('projects.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded">🔙 Kembali</a>
    </div>
</div>
@endsection
