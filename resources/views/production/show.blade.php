<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produksi - {{ optional($production->project)->name ?? 'Project' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 font-sans leading-relaxed tracking-wide">

    <div class="max-w-6xl mx-auto bg-white dark:bg-gray-800 rounded-xl shadow-md p-8 my-10">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">
                    📦 Detail Produksi
                </h1>
                <p class="text-gray-600 dark:text-gray-400 mt-1 text-sm">
                    Project: <strong>{{ optional($production->project)->name ?? '-' }}</strong>
                </p>
            </div>

            <span class="mt-3 md:mt-0 inline-flex items-center px-4 py-1.5 rounded-full text-sm font-medium
                {{ $production->status === 'completed' ? 'bg-green-100 text-green-700' : 
                   ($production->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-700') }}">
                {{ ucfirst($production->status) }}
            </span>
        </div>

        {{-- Info Produksi --}}
        <section class="mb-8">
            <h2 class="text-lg font-semibold mb-3 text-gray-800 dark:text-gray-200">🗂️ Informasi Produksi</h2>
            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3 text-sm">
                    <div>
                        <dt class="text-gray-500 dark:text-gray-400">Status</dt>
                        <dd class="text-gray-900 dark:text-gray-100 font-medium capitalize">
                            {{ ucfirst($production->status) }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-gray-500 dark:text-gray-400">Tanggal Dibuat</dt>
                        <dd class="text-gray-900 dark:text-gray-100 font-medium">
                            {{ optional($production->created_at)->format('d F Y') ?? '-' }}
                        </dd>
                    </div>
                </dl>
            </div>
        </section>

        {{-- Produk Pesanan --}}
        <section class="mb-8">
            <h2 class="text-lg font-semibold mb-3 text-gray-800 dark:text-gray-200">🛒 Produk Pesanan</h2>

            @if(optional($production->project)->projectProducts->isNotEmpty())
                @php $totalPesanan = 0; @endphp
                <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-600">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                            <tr>
                                <th class="px-4 py-2 text-left">Produk</th>
                                <th class="px-4 py-2 text-center">Jumlah</th>
                                <th class="px-4 py-2 text-center">Ukuran (m)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-600">
                            @foreach($production->project->projectProducts as $pp)
                                <tr>
                                    <td class="px-4 py-2">{{ optional($pp->product)->name ?? '-' }}</td>
                                    <td class="px-4 py-2 text-center">{{ $pp->quantity }}</td>
                                    <td class="px-4 py-2 text-center">{{ $pp->width }} × {{ $pp->height }}</td>
                                </tr>
                                @php $totalPesanan += $pp->quantity; @endphp
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="text-right mt-4 text-gray-800 dark:text-gray-100 font-semibold">
                    Total Pesanan: {{ $totalPesanan }}
                </div>
            @else
                <p class="text-gray-500 dark:text-gray-400 italic">Belum ada produk yang dipesan.</p>
            @endif
        </section>

        {{-- Progress Updates --}}
        <section class="mb-8">
            <h2 class="text-lg font-semibold mb-3 text-gray-800 dark:text-gray-200">📈 Progress Produksi</h2>

            @if($production->progresses->isNotEmpty())
                <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-600">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                            <tr>
                                <th class="px-4 py-2 text-left">Tanggal</th>
                                <th class="px-4 py-2 text-left">Judul</th>
                                <th class="px-4 py-2 text-center">Selesai</th>
                                <th class="px-4 py-2 text-left">Catatan</th>
                                <th class="px-4 py-2 text-center">Foto</th>
                                <th class="px-4 py-2 text-left">Dibuat Oleh</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-600">
                            @foreach($production->progresses as $progress)
                                <tr>
                                    <td class="px-4 py-2">{{ optional($progress->created_at)->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 py-2">{{ $progress->title ?? '-' }}</td>
                                    <td class="px-4 py-2 text-center">{{ $progress->ready_qty }}</td>
                                    <td class="px-4 py-2">{{ $progress->note ?? '-' }}</td>
                                    <td class="px-4 py-2 text-center">
                                        @if($progress->photo)
                                            <a href="{{ asset('storage/' . $progress->photo) }}" target="_blank"
                                               class="text-blue-600 underline hover:text-blue-800">📎 Lihat</a>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2">{{ optional($progress->user)->name ?? 'System' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 dark:text-gray-400 italic">Belum ada progress produksi.</p>
            @endif
        </section>

        {{-- Biaya Produksi --}}
        <section class="mb-8">
            <h2 class="text-lg font-semibold mb-3 text-gray-800 dark:text-gray-200">💸 Biaya Produksi</h2>

            @php $totalExpenses = 0; @endphp

            @if($production->expenses->isNotEmpty())
                <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-600">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                            <tr>
                                <th class="px-4 py-2 text-left">Deskripsi</th>
                                <th class="px-4 py-2 text-center">Status</th>
                                <th class="px-4 py-2 text-right">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-600">
                            @foreach($production->expenses as $expense)
                                <tr>
                                    <td class="px-4 py-2">{{ $expense->description ?? '-' }}</td>
                                    <td class="px-4 py-2 text-center">
                                        @switch($expense->status)
                                            @case('pending')
                                                <span class="bg-yellow-100 text-yellow-700 text-xs px-2 py-1 rounded-full font-medium">Pending</span>
                                                @break
                                            @case('approved')
                                                <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full font-medium">Disetujui</span>
                                                @break
                                            @default
                                                <span class="bg-red-100 text-red-700 text-xs px-2 py-1 rounded-full font-medium">Ditolak</span>
                                        @endswitch
                                    </td>
                                    <td class="px-4 py-2 text-right font-mono font-semibold">
                                        Rp {{ number_format($expense->amount ?? 0, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @if($expense->status === 'approved')
                                    @php $totalExpenses += $expense->amount ?? 0; @endphp
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="text-right mt-4 text-gray-800 dark:text-gray-100 font-semibold">
                    Total Biaya Disetujui: Rp {{ number_format($totalExpenses, 0, ',', '.') }}
                </div>
            @else
                <p class="text-gray-500 dark:text-gray-400 italic">Belum ada data biaya produksi.</p>
            @endif
        </section>

        {{-- Manpower --}}
        <section>
            <h2 class="text-lg font-semibold mb-3 text-gray-800 dark:text-gray-200">👥 Tenaga Kerja (Manpower)</h2>

            @if($production->manpowerInvites->isNotEmpty())
                <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-600">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                            <tr>
                                <th class="px-4 py-2 text-left">Nama</th>
                                <th class="px-4 py-2 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-600">
                            @foreach($production->manpowerInvites as $invite)
                                <tr>
                                    <td class="px-4 py-2">
                                        {{ optional($invite->user)->name ?? 'Undangan Belum Diterima' }}
                                    </td>
                                    <td class="px-4 py-2 text-center capitalize text-gray-700 dark:text-gray-300">
                                        {{ $invite->status ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 dark:text-gray-400 italic">Belum ada tenaga kerja yang diundang.</p>
            @endif
        </section>
    </div>

</body>
</html>
