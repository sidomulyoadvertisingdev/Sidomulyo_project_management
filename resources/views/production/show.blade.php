{{-- resources/views/production/show.blade.php --}}
<div class="p-6 max-w-6xl mx-auto bg-white dark:bg-gray-800 rounded-lg shadow-md">
    <h2 class="text-2xl font-extrabold mb-6 text-gray-900 dark:text-gray-100">
        📦 Detail Produksi - {{ optional($production->project)->name ?? '-' }}
    </h2>

    {{-- Info Produksi --}}
    <section class="mb-6 border rounded-lg p-4 bg-gray-50 dark:bg-gray-700">
        <table class="w-full text-sm border border-gray-400 rounded-lg">
            <tbody>
                <tr>
                    <th class="px-3 py-2 border border-gray-400 w-40">Status</th>
                    <td class="px-3 py-2 border border-gray-400">{{ ucfirst($production->status) }}</td>
                </tr>
                <tr>
                    <th class="px-3 py-2 border border-gray-400">Dibuat</th>
                    <td class="px-3 py-2 border border-gray-400">
                        {{ optional($production->created_at)->format('d/m/Y') ?? '-' }}
                    </td>
                </tr>
            </tbody>
        </table>
    </section>

    {{-- Produk Pesanan --}}
    <section class="mb-6 border rounded-lg p-4 bg-gray-50 dark:bg-gray-700">
        <h3 class="text-xl font-semibold mb-4 text-gray-800 dark:text-gray-200">🛒 Produk Pesanan</h3>

        @if(optional($production->project)->projectProducts->isNotEmpty())
            @php $totalPesanan = 0; @endphp
            <table class="w-full text-sm border border-gray-400 rounded-lg">
                <thead class="bg-gray-100 dark:bg-gray-600">
                    <tr>
                        <th class="px-3 py-2 border border-gray-400">Produk</th>
                        <th class="px-3 py-2 border border-gray-400">Jumlah</th>
                        <th class="px-3 py-2 border border-gray-400">Ukuran</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($production->project->projectProducts as $pp)
                        <tr>
                            <td class="px-3 py-2 border border-gray-400">{{ optional($pp->product)->name ?? '-' }}</td>
                            <td class="px-3 py-2 border border-gray-400 text-center">{{ $pp->quantity }}</td>
                            <td class="px-3 py-2 border border-gray-400">{{ $pp->width }} x {{ $pp->height }}</td>
                        </tr>
                        @php $totalPesanan += $pp->quantity; @endphp
                    @endforeach
                </tbody>
            </table>

            <div class="mt-4 font-bold text-lg text-gray-900 dark:text-gray-100 border-t border-gray-400 pt-3">
                Total Pesanan: {{ $totalPesanan }}
            </div>
        @else
            <p class="text-gray-500 dark:text-gray-400 italic">Belum ada produk yang dipesan.</p>
        @endif
    </section>

    {{-- Progress Updates --}}
    <section class="mb-6 border rounded-lg p-4 bg-gray-50 dark:bg-gray-700">
        <h3 class="text-xl font-semibold mb-4 text-gray-800 dark:text-gray-200">📈 Progress Updates</h3>

        @if($production->progresses->isNotEmpty())
            <table class="w-full text-sm border border-gray-400 rounded-lg">
                <thead class="bg-gray-100 dark:bg-gray-600">
                    <tr>
                        <th class="px-3 py-2 border border-gray-400">Tanggal</th>
                        <th class="px-3 py-2 border border-gray-400">Judul</th>
                        <th class="px-3 py-2 border border-gray-400">Jumlah Selesai</th>
                        <th class="px-3 py-2 border border-gray-400">Catatan</th>
                        <th class="px-3 py-2 border border-gray-400">Foto</th>
                        <th class="px-3 py-2 border border-gray-400">Dibuat Oleh</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($production->progresses as $progress)
                        <tr>
                            <td class="px-3 py-2 border border-gray-400">
                                {{ optional($progress->created_at)->format('d/m/Y H:i') ?? '-' }}
                            </td>
                            <td class="px-3 py-2 border border-gray-400">{{ $progress->title ?? '-' }}</td>
                            <td class="px-3 py-2 border border-gray-400 text-center">{{ $progress->ready_qty }}</td>
                            <td class="px-3 py-2 border border-gray-400">{{ $progress->note ?? '-' }}</td>
                            <td class="px-3 py-2 border border-gray-400 text-center">
                                @if($progress->photo)
                                    <a href="{{ asset('storage/' . $progress->photo) }}" 
                                       target="_blank" 
                                       class="text-blue-600 underline">
                                        📎 Lihat File
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-3 py-2 border border-gray-400">{{ optional($progress->user)->name ?? 'System' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-500 dark:text-gray-400 italic">Belum ada progress.</p>
        @endif
    </section>

    {{-- Biaya Produksi --}}
    <section class="mb-6 border rounded-lg p-4 bg-gray-50 dark:bg-gray-700">
        <h3 class="text-xl font-semibold mb-4 text-gray-800 dark:text-gray-200">💸 Biaya Produksi</h3>

        @php $totalExpenses = 0; @endphp

        @if($production->expenses->isNotEmpty())
            <table class="w-full text-sm border border-gray-400 rounded-lg">
                <thead class="bg-gray-100 dark:bg-gray-600">
                    <tr>
                        <th class="px-3 py-2 border border-gray-400">Deskripsi</th>
                        <th class="px-3 py-2 border border-gray-400">Status</th>
                        <th class="px-3 py-2 border border-gray-400">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($production->expenses as $expense)
                        <tr>
                            <td class="px-3 py-2 border border-gray-400">{{ $expense->description ?? '-' }}</td>
                            <td class="px-3 py-2 border border-gray-400">
                                @if($expense->status === 'pending')
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded bg-yellow-300 text-yellow-900">
                                        Pending
                                    </span>
                                @elseif($expense->status === 'approved')
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded bg-green-100 text-green-700">
                                        Disetujui
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded bg-red-100 text-red-700">
                                        Ditolak
                                    </span>
                                @endif
                            </td>
                            <td class="px-3 py-2 border border-gray-400 font-mono font-semibold">
                                Rp {{ number_format($expense->amount ?? 0, 0, ',', '.') }}
                            </td>
                        </tr>
                        @if($expense->status === 'approved')
                            @php $totalExpenses += $expense->amount ?? 0; @endphp
                        @endif
                    @endforeach
                </tbody>
            </table>

            <div class="mt-4 font-bold text-lg text-gray-900 dark:text-gray-100 border-t border-gray-400 pt-3">
                Total Biaya Disetujui: Rp {{ number_format($totalExpenses, 0, ',', '.') }}
            </div>
        @else
            <p class="text-gray-500 dark:text-gray-400 italic">Belum ada biaya produksi.</p>
        @endif
    </section>

    {{-- Manpower --}}
    <section class="border rounded-lg p-4 bg-gray-50 dark:bg-gray-700">
        <h3 class="text-xl font-semibold mb-4 text-gray-800 dark:text-gray-200">👥 Manpower</h3>

        @if($production->manpowerInvites->isNotEmpty())
            <table class="w-full text-sm border border-gray-400 rounded-lg">
                <thead class="bg-gray-100 dark:bg-gray-600">
                    <tr>
                        <th class="px-3 py-2 border border-gray-400">Nama</th>
                        <th class="px-3 py-2 border border-gray-400">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($production->manpowerInvites as $invite)
                        <tr>
                            <td class="px-3 py-2 border border-gray-400">
                                {{ optional($invite->user)->name ?? 'Undangan Belum Diterima' }}
                            </td>
                            <td class="px-3 py-2 border border-gray-400 italic text-gray-600 dark:text-gray-400">
                                {{ $invite->status ?? '-' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-500 dark:text-gray-400 italic">Belum ada manpower yang diundang.</p>
        @endif
    </section>
</div>
