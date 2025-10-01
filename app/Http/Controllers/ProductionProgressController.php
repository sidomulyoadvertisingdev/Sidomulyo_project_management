<?php

namespace App\Http\Controllers;

use App\Models\Production;
use App\Models\ProductionProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductionProgressController extends Controller
{
    /**
     * 📋 Tampilkan semua progress (akses global via menu Progress)
     */
    public function index()
    {
        $progress = ProductionProgress::with(['production.project', 'user'])
            ->whereHas('production')
            ->latest()
            ->paginate(15);

        return view('production.progress.index', compact('progress'));
    }

    /**
     * ➕ Form tambah progress produksi
     */
    public function create(Production $production)
    {
        $products = $production->project->projectProducts->map(fn($pp) => $pp->product);

        return view('production.progress.create', compact('production', 'products'));
    }

    /**
     * 💾 Simpan progress produksi baru
     */
    public function store(Request $request, Production $production)
    {
        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'ready_qty'  => 'required|integer|min:0',
            'note'       => 'nullable|string',
            'photo'      => 'nullable|image|max:2048',
            'status'     => 'required|in:pending,in_progress,done',
            'product_id' => 'nullable|exists:products,id',
        ]);

        $data = $validated;
        $data['production_id'] = $production->id;
        $data['user_id']       = Auth::id();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('progress_photos', 'public');
        }

        ProductionProgress::create($data);

        // 🔄 update status produksi otomatis
        $this->updateProductionStatus($production);

        return redirect()
            ->route('production.show', $production->id)
            ->with('success', '✅ Progress produksi berhasil ditambahkan.');
    }

    /**
     * ✏️ Form edit progress produksi
     */
    public function edit(Production $production, ProductionProgress $progress)
    {
        $products = $production->project->projectProducts->map(fn($pp) => $pp->product);

        return view('production.progress.edit', compact('production', 'progress', 'products'));
    }

    /**
     * 🔄 Update progress produksi
     */
    public function update(Request $request, Production $production, ProductionProgress $progress)
    {
        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'ready_qty'  => 'required|integer|min:0',
            'note'       => 'nullable|string',
            'photo'      => 'nullable|image|max:2048',
            'status'     => 'required|in:pending,in_progress,done',
            'product_id' => 'nullable|exists:products,id',
        ]);

        $progress->fill($validated);

        if ($request->hasFile('photo')) {
            // hapus foto lama jika ada
            if ($progress->photo && Storage::disk('public')->exists($progress->photo)) {
                Storage::disk('public')->delete($progress->photo);
            }
            $progress->photo = $request->file('photo')->store('progress_photos', 'public');
        }

        $progress->save();

        // 🔄 update status produksi otomatis
        $this->updateProductionStatus($production);

        return redirect()
            ->route('production.show', $production->id)
            ->with('success', '✏️ Progress produksi berhasil diperbarui.');
    }

    /**
     * 🗑️ Hapus progress produksi
     */
    public function destroy(Production $production, ProductionProgress $progress, Request $request)
    {
        if ($progress->photo && Storage::disk('public')->exists($progress->photo)) {
            Storage::disk('public')->delete($progress->photo);
        }

        $progress->delete();

        // 🔄 update status produksi otomatis
        $this->updateProductionStatus($production);

        // jika hapus dari halaman global progress
        if ($request->is('progress*')) {
            return redirect()
                ->route('progress.index')
                ->with('success', '🗑️ Progress berhasil dihapus.');
        }

        return redirect()
            ->route('production.show', $production->id)
            ->with('success', '🗑️ Progress produksi berhasil dihapus.');
    }

    /**
     * 🔧 Helper untuk update status produksi
     */
    private function updateProductionStatus(Production $production)
    {
        $doneQty   = $production->progressUpdates()->sum('ready_qty');
        $targetQty = $production->project?->projectProducts->sum('quantity') ?? 1;

        if ($doneQty >= $targetQty) {
            $production->status = 'done';
        } elseif ($production->progressUpdates()->where('status', 'in_progress')->exists()) {
            $production->status = 'progress';
        } elseif ($production->progressUpdates()->where('status', 'pending')->exists()) {
            $production->status = 'pending';
        } else {
            $production->status = 'pending';
        }

        $production->save();
    }
}
