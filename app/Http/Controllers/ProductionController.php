<?php

namespace App\Http\Controllers;

use App\Models\Production;
use Illuminate\Http\Request;

class ProductionController extends Controller
{
    /**
     * List produksi
     */
    public function index(Request $request)
    {
        $query = Production::with(['project.client']);

        // 🔍 Filter status
        if ($request->has('status') && in_array($request->status, ['pending', 'progress', 'done'])) {
            $query->where('status', $request->status);
        }

        // 🔍 Filter project name
        if ($request->filled('project')) {
            $query->whereHas('project', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->project . '%');
            });
        }

        $productions = $query->latest()->paginate(10);

        return view('production.index', compact('productions'));
    }

    /**
     * Detail produksi per project
     */
    public function show($id)
    {
        $production = Production::with([
            'project.client',
            'progressUpdates',
            'expenses',
            'mobilityCosts',
            'manpowerInvites.user',
        ])->findOrFail($id);

        return view('production.show', compact('production'));
    }

    /**
     * Update status produksi (pending, progress, done)
     */
    public function updateStatus(Request $request, Production $production)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,progress,done',
        ]);

        $production->update($validated);

        return back()->with('success', 'Status produksi diperbarui!');
    }

    /**
     * Update progress produksi
     */
    public function updateProgress(Request $request, Production $production)
    {
        $request->validate([
            'ready_qty' => 'required|integer|min:0',
            'note'      => 'nullable|string',
            'photo'     => 'nullable|image|max:2048',
        ]);

        $data = [
            'production_id' => $production->id,
            'user_id'       => auth()->id(),
            'ready_qty'     => $request->ready_qty,
            'note'          => $request->note,
        ];

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('progress_photos', 'public');
        }

        \App\Models\ProductionProgress::create($data);

        // auto update status jadi progress jika belum done
        if ($production->status !== 'done') {
            $production->update(['status' => 'progress']);
        }

        return back()->with('success', 'Progress berhasil ditambahkan');
    }
}
