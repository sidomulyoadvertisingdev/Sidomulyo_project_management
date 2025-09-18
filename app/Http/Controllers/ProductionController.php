<?php

namespace App\Http\Controllers;

use App\Models\Production;
use Illuminate\Http\Request;

class ProductionController extends Controller
{
    /**
     * List produksi
     */
    public function index()
    {
        $productions = Production::with('project')->paginate(10);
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
}
