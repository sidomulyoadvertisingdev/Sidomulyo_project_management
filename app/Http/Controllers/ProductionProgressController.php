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
     * Form tambah progress produksi
     */
    public function create(Production $production)
    {
        return view('production.progress.create', compact('production'));
    }

    /**
     * Simpan progress produksi baru
     */
    public function store(Request $request, Production $production)
    {
        $validated = $request->validate([
            'title'     => 'required|string|max:255',  // ✅ tambahin validasi title
            'ready_qty' => 'required|integer|min:0',
            'note'      => 'nullable|string',
            'photo'     => 'nullable|image|max:2048',
        ]);

        $data = $validated;
        $data['production_id'] = $production->id;
        $data['user_id']       = Auth::id();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('progress_photos', 'public');
        }

        ProductionProgress::create($data);

        // ✅ update status otomatis jika belum selesai
        if ($production->status !== 'done') {
            $production->update(['status' => 'progress']);
        }

        return redirect()
            ->route('production.show', $production->id)
            ->with('success', '✅ Progress produksi berhasil ditambahkan');
    }

    /**
     * Form edit progress produksi
     */
    public function edit(Production $production, ProductionProgress $progress)
    {
        return view('production.progress.edit', compact('production', 'progress'));
    }

    /**
     * Update progress produksi
     */
    public function update(Request $request, Production $production, ProductionProgress $progress)
    {
        $validated = $request->validate([
            'title'     => 'required|string|max:255',  // ✅ tambahin validasi title
            'ready_qty' => 'required|integer|min:0',
            'note'      => 'nullable|string',
            'photo'     => 'nullable|image|max:2048',
        ]);

        $progress->title     = $validated['title'];
        $progress->ready_qty = $validated['ready_qty'];
        $progress->note      = $validated['note'] ?? null;

        if ($request->hasFile('photo')) {
            // hapus foto lama kalau ada
            if ($progress->photo && Storage::disk('public')->exists($progress->photo)) {
                Storage::disk('public')->delete($progress->photo);
            }
            $progress->photo = $request->file('photo')->store('progress_photos', 'public');
        }

        $progress->save();

        return redirect()
            ->route('production.show', $production->id)
            ->with('success', '✏️ Progress produksi berhasil diperbarui');
    }

    /**
     * Hapus progress produksi
     */
    public function destroy(Production $production, ProductionProgress $progress)
    {
        if ($progress->photo && Storage::disk('public')->exists($progress->photo)) {
            Storage::disk('public')->delete($progress->photo);
        }

        $progress->delete();

        return redirect()
            ->route('production.show', $production->id)
            ->with('success', '🗑️ Progress produksi berhasil dihapus');
    }
}
