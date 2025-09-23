{{-- resources/views/production/show.blade.php --}}

<div class="p-6 max-w-6xl mx-auto bg-white dark:bg-gray-800 rounded-lg shadow-md">
    <h2 class="text-2xl font-extrabold mb-6 text-gray-900 dark:text-gray-100">
        📦 Detail Produksi - {{ optional($production->project)->name ?? '-' }}
    </h2>

    {{-- Info Produksi --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div>
            <p class="text-gray-700 dark:text-gray-300 font-semibold">Status</p>
            <p class="text-lg">{{ ucfirst($production->status) }}</p>
        </div>
        <div>
            <p class="text-gray-700 dark:text-gray-300 font-semibold">Dibuat</p>
            <p class="text-lg">{{ optional($production->created_at)->format('d/m/Y') ?? '-' }}</p>
        </div>
    </div>

    <hr class="border-gray-300 dark:border-gray-600 mb-6">

    {{-- Progress Updates --}}
    <section class="mb-8">
        <h3 class="text-xl font-semibold mb-4 text-gray-800 dark:text-gray-200">📈 Progress Updates</h3>

        @if($production->progressUpdates->isNotEmpty())
            <table class="w-full text-sm border border-gray-200 rounded-lg overflow-hidden">
                <thead class="bg-gray-100 dark:bg-gray-700 text-left">
                    <tr>
                        <th class="px-3 py-2">Tanggal</th>
                        <th class="px-3 py-2">Jumlah Selesai</th>
                        <th class="px-3 py-2">Catatan</th>
                        <th class="px-3 py-2">Foto</th>
                        <th class="px-3 py-2">Dibuat Oleh</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($production->progressUpdates as $progress)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            <td class="px-3 py-2">
                                {{ optional($progress->created_at)->format('d/m/Y H:i') ?? '-' }}
                            </td>
                            <td class="px-3 py-2">{{ $progress->ready_qty }}</td>
                            <td class="px-3 py-2">{{ $progress->note ?? '-' }}</td>
                            <td class="px-3 py-2">
                                @if($progress->photo)
                                    <img src="{{ asset('storage/' . $progress->photo) }}" 
                                         alt="Progress Photo" class="h-12 w-12 object-cover rounded">
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-3 py-2">{{ optional($progress->user)->name ?? 'System' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-500 dark:text-gray-400 italic">Belum ada progress.</p>
        @endif
    </section>

    {{-- Biaya Produksi --}}
    <section class="mb-8">
        <h3 class="text-xl font-semibold mb-4 text-gray-800 dark:text-gray-200">💸 Biaya Produksi</h3>

        @php $totalExpenses = 0; @endphp

        @if($production->expenses->isNotEmpty())
            <table class="w-full text-sm border border-gray-200 rounded-lg overflow-hidden">
                <thead class="bg-gray-100 dark:bg-gray-700 text-left">
                    <tr>
                        <th class="px-3 py-2">Deskripsi</th>
                        <th class="px-3 py-2">Status</th>
                        <th class="px-3 py-2">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($production->expenses as $expense)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            <td class="px-3 py-2">{{ $expense->description ?? '-' }}</td>
                            <td class="px-3 py-2">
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
                            <td class="px-3 py-2 font-mono font-semibold">
                                Rp {{ number_format($expense->amount ?? 0, 0, ',', '.') }}
                            </td>
                        </tr>
                        @if($expense->status === 'approved')
                            @php $totalExpenses += $expense->amount ?? 0; @endphp
                        @endif
                    @endforeach
                </tbody>
            </table>

            <div class="mt-4 font-bold text-lg text-gray-900 dark:text-gray-100 border-t pt-3">
                Total Biaya Disetujui: Rp {{ number_format($totalExpenses, 0, ',', '.') }}
            </div>
        @else
            <p class="text-gray-500 dark:text-gray-400 italic">Belum ada biaya produksi.</p>
        @endif
    </section>

    {{-- Mobilitas --}}
    <section class="mb-8">
        <h3 class="text-xl font-semibold mb-4 text-gray-800 dark:text-gray-200">🚚 Mobilitas</h3>

        @if($production->mobilityCosts->isNotEmpty())
            <table class="w-full text-sm border border-gray-200 rounded-lg overflow-hidden">
                <thead class="bg-gray-100 dark:bg-gray-700 text-left">
                    <tr>
                        <th class="px-3 py-2">Deskripsi</th>
                        <th class="px-3 py-2">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($production->mobilityCosts as $mobility)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            <td class="px-3 py-2">{{ $mobility->description ?? '-' }}</td>
                            <td class="px-3 py-2 font-mono font-semibold">
                                Rp {{ number_format($mobility->amount ?? 0, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-500 dark:text-gray-400 italic">Belum ada biaya mobilitas.</p>
        @endif
    </section>

    {{-- Manpower --}}
    <section>
        <h3 class="text-xl font-semibold mb-4 text-gray-800 dark:text-gray-200">👥 Manpower</h3>

        @if($production->manpowerInvites->isNotEmpty())
            <table class="w-full text-sm border border-gray-200 rounded-lg overflow-hidden">
                <thead class="bg-gray-100 dark:bg-gray-700 text-left">
                    <tr>
                        <th class="px-3 py-2">Nama</th>
                        <th class="px-3 py-2">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($production->manpowerInvites as $invite)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            <td class="px-3 py-2">{{ optional($invite->user)->name ?? 'Undangan Belum Diterima' }}</td>
                            <td class="px-3 py-2 italic text-gray-600 dark:text-gray-400">{{ $invite->status ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-500 dark:text-gray-400 italic">Belum ada manpower yang diundang.</p>
        @endif
    </section>
</div>
