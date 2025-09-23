<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProjectProgressController extends Controller
{
    /**
     * Form tambah progress.
     */
    public function create(Project $project)
    {
        return view('projects.progress.create', compact('project'));
    }

    /**
     * Simpan progress baru.
     */
    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'ready_qty' => 'required|integer|min:0',
            'note'      => 'nullable|string',
            'photo'     => 'nullable|image|max:2048',
        ]);

        $data = $validated;
        $data['project_id'] = $project->id;
        $data['user_id']    = Auth::id();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('progress_photos', 'public');
        }

        ProjectProgress::create($data);

        return redirect()
            ->route('projects.show', $project->id)
            ->with('success', '✅ Progress berhasil ditambahkan');
    }

    /**
     * Form edit progress.
     */
    public function edit(Project $project, ProjectProgress $progress)
    {
        return view('projects.progress.edit', compact('project', 'progress'));
    }

    /**
     * Update progress.
     */
    public function update(Request $request, Project $project, ProjectProgress $progress)
    {
        $validated = $request->validate([
            'ready_qty' => 'required|integer|min:0',
            'note'      => 'nullable|string',
            'photo'     => 'nullable|image|max:2048',
        ]);

        $progress->ready_qty = $validated['ready_qty'];
        $progress->note      = $validated['note'] ?? null;

        if ($request->hasFile('photo')) {
            // hapus foto lama
            if ($progress->photo && Storage::disk('public')->exists($progress->photo)) {
                Storage::disk('public')->delete($progress->photo);
            }
            $progress->photo = $request->file('photo')->store('progress_photos', 'public');
        }

        $progress->save();

        return redirect()
            ->route('projects.show', $project->id)
            ->with('success', '✏️ Progress berhasil diperbarui');
    }

    /**
     * Hapus progress.
     */
    public function destroy(Project $project, ProjectProgress $progress)
    {
        if ($progress->photo && Storage::disk('public')->exists($progress->photo)) {
            Storage::disk('public')->delete($progress->photo);
        }

        $progress->delete();

        return redirect()
            ->route('projects.show', $project->id)
            ->with('success', '🗑️ Progress berhasil dihapus');
    }
}
