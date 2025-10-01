<?php

namespace App\Http\Controllers;

use App\Models\MobilityCost;
use App\Models\Project;
use Illuminate\Http\Request;

class MobilityCostController extends Controller
{
    public function index()
    {
        $costs = MobilityCost::with('project')->latest()->paginate(10);
        return view('mobility.index', compact('costs'));
    }

    public function create()
    {
        $projects = Project::all();
        return view('mobility.create', compact('projects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id'  => 'required|exists:projects,id',
            'deskripsi'   => 'required|string|max:255',
            'jumlah'      => 'required|numeric|min:0',
            'driver_name' => 'nullable|string|max:100',
            'tanggal'     => 'required|date',
        ]);

        MobilityCost::create($validated);

        return redirect()->route('mobility.index')->with('success', 'Biaya mobilitas berhasil ditambahkan');
    }

    public function edit(MobilityCost $mobility)
    {
        $projects = Project::all();
        return view('mobility.edit', compact('mobility', 'projects'));
    }

    public function update(Request $request, MobilityCost $mobility)
    {
        $validated = $request->validate([
            'project_id'  => 'required|exists:projects,id',
            'deskripsi'   => 'required|string|max:255',
            'jumlah'      => 'required|numeric|min:0',
            'driver_name' => 'nullable|string|max:100',
            'tanggal'     => 'required|date',
        ]);

        $mobility->update($validated);

        return redirect()->route('mobility.index')->with('success', 'Biaya mobilitas berhasil diperbarui');
    }

    public function destroy(MobilityCost $mobility)
    {
        $mobility->delete();
        return redirect()->route('mobility.index')->with('success', 'Biaya mobilitas berhasil dihapus');
    }
}
