<div>
    <h2 class="text-xl font-bold mb-4">📦 Detail Produksi - {{ $production->project->name }}</h2>

    <p><strong>Status:</strong> {{ ucfirst($production->status) }}</p>
    <p><strong>Dibuat:</strong> {{ $production->created_at->format('d/m/Y') }}</p>

    <hr class="my-4">

    <h3 class="font-semibold mb-2">📈 Progress Updates</h3>
    @forelse($production->progressUpdates as $progress)
        <div class="p-2 border rounded mb-2">
            <strong>{{ $progress->title }}</strong> - {{ $progress->percent_complete }}%
            <p class="text-sm">{{ $progress->description }}</p>
        </div>
    @empty
        <p class="text-gray-500">Belum ada progress.</p>
    @endforelse

    <h3 class="font-semibold mt-4 mb-2">💸 Biaya Produksi</h3>
    @forelse($production->expenses as $expense)
        <div class="p-2 border rounded mb-2">
            Rp {{ number_format($expense->amount, 0, ',', '.') }} - {{ $expense->description }}
        </div>
    @empty
        <p class="text-gray-500">Belum ada biaya produksi.</p>
    @endforelse

    <h3 class="font-semibold mt-4 mb-2">🚚 Mobilitas</h3>
    @forelse($production->mobilityCosts as $mobility)
        <div class="p-2 border rounded mb-2">
            Rp {{ number_format($mobility->amount, 0, ',', '.') }} - {{ $mobility->description }}
        </div>
    @empty
        <p class="text-gray-500">Belum ada biaya mobilitas.</p>
    @endforelse

    <h3 class="font-semibold mt-4 mb-2">👥 Manpower</h3>
    @forelse($production->manpowerInvites as $invite)
        <div class="p-2 border rounded mb-2">
            {{ $invite->user->name ?? 'Undangan Belum Diterima' }} ({{ $invite->status }})
        </div>
    @empty
        <p class="text-gray-500">Belum ada manpower yang diundang.</p>
    @endforelse
</div>
