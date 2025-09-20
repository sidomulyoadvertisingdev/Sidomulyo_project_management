<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectProgressController extends Controller
{
    public function create(Project $project)
    {
        return view('projects.progress.create', compact('project'));
    }

    public function store(Request $request, Project $project)
    {
        $request->validate([
            'ready_qty' => 'required|integer|min:0',
            'note' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['ready_qty', 'note']);
        $data['project_id'] = $project->id;
        $data['user_id'] = Auth::id(); // siapa yang update

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('progress_photos', 'public');
        }

        ProjectProgress::create($data);

        return redirect()->route('projects.show', $project->id)->with('success', 'Progress berhasil diupdate');
    }
}
