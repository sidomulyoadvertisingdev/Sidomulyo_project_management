<?php

namespace App\Http\Controllers;

use App\Models\Production;
use App\Models\ProductionProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductionController extends Controller
{
    public function __construct()
    {
        // 🔒 Pastikan hanya user login yang bisa akses
        $this->middleware('auth');
    }

    /**
     * 📌 List produksi
     */
    public function index(Request $request)
    {
        $query = Production::with(['project.client']);

        // 🔍 Filter status
        if ($request->has('status') && in_array($request->status, ['pending', 'progress', 'done'])) {
            $query->where('status', $request->status);
        }

        // 🔍 Filter berdasarkan nama project
        if ($request->filled('project')) {
            $query->whereHas('project', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->project . '%');
            });
        }

        $productions = $query->latest()->paginate(10);

        return view('production.index', compact('productions'));
    }

    /**
     * 📌 Detail produksi per project
     */
    public function show($id)
    {
        $production = Production::with([
            'project.client',
            'progressUpdates.user',   // relasi ke user pada progress
            'expenses',
            'mobilityCosts',
            'manpowerInvites.user',
        ])->findOrFail($id);

        // 🟢 Tambahan: jika request via AJAX, return partial view (modal)
        if (request()->ajax()) {
            return view('production.show', compact('production'))->render();
        }

        // default fallback
        return view('production.show', compact('production'));
    }

    /**
     * 📌 Update status produksi (pending, progress, done)
     */
    public function updateStatus(Request $request, Production $production)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,progress,done',
        ]);

        $production->update($validated);

        return back()->with('success', '✅ Status produksi berhasil diperbarui!');
    }

    /**
     * 📌 Tambah progress produksi
     */
    public function updateProgress(Request $request, Production $production)
    {
        $validated = $request->validate([
            'ready_qty' => 'required|integer|min:0',
            'note'      => 'nullable|string',
            'photo'     => 'nullable|image|max:2048', // max 2MB
        ]);

        $data = [
            'production_id' => $production->id,
            'user_id'       => Auth::id(),
            'ready_qty'     => $validated['ready_qty'],
            'note'          => $validated['note'] ?? null,
        ];

        // 📂 Upload foto progress jika ada
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('progress_photos', 'public');
        }

        ProductionProgress::create($data);

        // 🔄 Auto update status jadi "progress" jika belum selesai
        if ($production->status !== 'done') {
            $production->update(['status' => 'progress']);
        }

        return back()->with('success', '✅ Progress produksi berhasil ditambahkan!');
    }
}
