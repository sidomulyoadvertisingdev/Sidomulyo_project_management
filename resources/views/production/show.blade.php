{{-- resources/views/production/show.blade.php --}}

<div class="p-4">
    <h2 class="text-xl font-bold mb-4">
        📦 Detail Produksi - {{ optional($production->project)->name ?? '-' }}
    </h2>

    <p><strong>Status:</strong> {{ ucfirst($production->status) }}</p>
    <p><strong>Dibuat:</strong> {{ optional($production->created_at)->format('d/m/Y') ?? '-' }}</p>

    <hr class="my-4">

    {{-- ======================= --}}
    {{-- Progress Updates --}}
    {{-- ======================= --}}
    <h3 class="font-semibold mb-2">📈 Progress Updates</h3>
    @forelse($production->progressUpdates as $progress)
        <div class="p-3 border rounded mb-3 bg-gray-50 dark:bg-gray-700">
            <p><strong>Jumlah Selesai:</strong> {{ $progress->ready_qty }}</p>

            @if($progress->note)
                <p class="text-sm text-gray-700 dark:text-gray-300">
                    <strong>Catatan:</strong> {{ $progress->note }}
                </p>
            @endif

            @if($progress->photo)
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $progress->photo) }}"
                         alt="Progress Photo"
                         class="w-40 rounded shadow">
                </div>
            @endif

            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                Oleh: {{ optional($progress->user)->name ?? 'System' }},
                {{ optional($progress->created_at)->format('d/m/Y H:i') ?? '-' }}
            </p>
        </div>
    @empty
        <p class="text-gray-500 dark:text-gray-400">Belum ada progress.</p>
    @endforelse

    {{-- ======================= --}}
    {{-- Biaya Produksi --}}
    {{-- ======================= --}}
    <h3 class="font-semibold mt-4 mb-2">💸 Biaya Produksi</h3>
    @php
        $totalExpenses = 0;
    @endphp

    @forelse($production->expenses as $expense)
        <div class="p-2 border rounded mb-2">
            Rp {{ number_format($expense->amount ?? 0, 0, ',', '.') }}
            - {{ $expense->description ?? '-' }}

            @if($expense->status === 'pending')
                <span class="text-yellow-600 text-xs font-semibold">(Pending Approval)</span>
            @else
                @php
                    $totalExpenses += $expense->amount ?? 0;
                @endphp
            @endif
        </div>
    @empty
        <p class="text-gray-500 dark:text-gray-400">Belum ada biaya produksi.</p>
    @endforelse

    {{-- ✅ Total hanya approved --}}
    <div class="mt-2 font-bold">
        Total Biaya Disetujui: Rp {{ number_format($totalExpenses, 0, ',', '.') }}
    </div>

    {{-- ======================= --}}
    {{-- Mobilitas --}}
    {{-- ======================= --}}
    <h3 class="font-semibold mt-4 mb-2">🚚 Mobilitas</h3>
    @forelse($production->mobilityCosts as $mobility)
        <div class="p-2 border rounded mb-2">
            Rp {{ number_format($mobility->amount ?? 0, 0, ',', '.') }} - {{ $mobility->description ?? '-' }}
        </div>
    @empty
        <p class="text-gray-500 dark:text-gray-400">Belum ada biaya mobilitas.</p>
    @endforelse

    {{-- ======================= --}}
    {{-- Manpower --}}
    {{-- ======================= --}}
    <h3 class="font-semibold mt-4 mb-2">👥 Manpower</h3>
    @forelse($production->manpowerInvites as $invite)
        <div class="p-2 border rounded mb-2">
            {{ optional($invite->user)->name ?? 'Undangan Belum Diterima' }}
            ({{ $invite->status ?? '-' }})
        </div>
    @empty
        <p class="text-gray-500 dark:text-gray-400">Belum ada manpower yang diundang.</p>
    @endforelse
</div>
