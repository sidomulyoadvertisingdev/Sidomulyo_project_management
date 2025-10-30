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

        // ✅ Simpan langsung ke public/storage/progress_photos
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $destination = public_path('storage/progress_photos');

            // Pastikan folder ada
            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }

            $file->move($destination, $filename);
            $data['photo'] = 'progress_photos/' . $filename;
        }

        $progress = ProductionProgress::create($data);

        // 🔄 update status produksi otomatis
        $this->updateProductionStatus($production);

        // ✅ Deteksi AJAX / Fetch Request
        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'message' => '✅ Progress produksi berhasil ditambahkan.',
                'data'    => $progress,
            ]);
        }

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

        // ✅ Update foto langsung ke public/storage/progress_photos
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $destination = public_path('storage/progress_photos');

            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }

            // hapus foto lama jika ada
            if ($progress->photo && file_exists(public_path('storage/' . $progress->photo))) {
                unlink(public_path('storage/' . $progress->photo));
            }

            $file->move($destination, $filename);
            $progress->photo = 'progress_photos/' . $filename;
        }

        $progress->save();

        // 🔄 update status produksi otomatis
        $this->updateProductionStatus($production);

        // ✅ Jika AJAX, kembalikan JSON agar tidak muncul "Koneksi Gagal"
        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'message' => '✏️ Progress produksi berhasil diperbarui.',
                'data'    => $progress,
            ]);
        }

        return redirect()
            ->route('production.show', $production->id)
            ->with('success', '✏️ Progress produksi berhasil diperbarui.');
    }

    /**
     * 🗑️ Hapus progress produksi
     */
    public function destroy(Production $production, ProductionProgress $progress, Request $request)
    {
        // Hapus foto dari public/storage jika ada
        if ($progress->photo && file_exists(public_path('storage/' . $progress->photo))) {
            unlink(public_path('storage/' . $progress->photo));
        }

        $progress->delete();

        // 🔄 update status produksi otomatis
        $this->updateProductionStatus($production);

        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'message' => '🗑️ Progress berhasil dihapus.',
            ]);
        }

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
