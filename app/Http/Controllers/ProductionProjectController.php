<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProgressUpdate;
use Illuminate\Http\Request;

class ProductionProjectController extends Controller
{
    public function storeProgress(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string',
            'percent_complete' => 'required|integer|min:0|max:100',
            'images.*'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('progress_images', 'public');
                $imagePaths[] = $path;
            }
        }

        ProgressUpdate::create([
            'project_id'       => $project->id,
            'title'            => $validated['title'],
            'description'      => $validated['description'] ?? null,
            'percent_complete' => $validated['percent_complete'],
            'images'           => $imagePaths,
        ]);

        return response()->json([
            'message' => 'Progress update berhasil ditambahkan',
            'project' => $project->id,
        ], 201);
    }
}
