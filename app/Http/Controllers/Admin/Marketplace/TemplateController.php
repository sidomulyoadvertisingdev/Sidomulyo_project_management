<?php

namespace App\Http\Controllers\Admin\Marketplace;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Template;
use App\Helpers\ImageUpload;

class TemplateController extends Controller
{
    public function index()
    {
        $templates = Template::latest()->paginate(20);
        return view('admin.marketplace.template.index', compact('templates'));
    }

    public function create()
    {
        return view('admin.marketplace.template.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'meta' => 'nullable|string'
        ]);

        $thumb = null;
        if ($request->hasFile('thumbnail')) {
            $thumb = ImageUpload::upload($request->file('thumbnail'), 'templates', 800);
        }

        Template::create([
            'name' => $request->name,
            'thumbnail' => $thumb,
            'meta' => $request->meta,
            'active' => $request->boolean('active')
        ]);

        return redirect()->route('admin.marketplace.template.index')->with('success', 'Template berhasil ditambahkan.');
    }

    public function edit(Template $template)
    {
        return view('admin.marketplace.template.edit', compact('template'));
    }

    public function update(Request $request, Template $template)
    {
        $request->validate([
            'name' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'meta' => 'nullable|string'
        ]);

        $thumb = $template->thumbnail;
        if ($request->hasFile('thumbnail')) {
            ImageUpload::delete($template->thumbnail);
            $thumb = ImageUpload::upload($request->file('thumbnail'), 'templates', 800);
        }

        $template->update([
            'name' => $request->name,
            'thumbnail' => $thumb,
            'meta' => $request->meta,
            'active' => $request->boolean('active')
        ]);

        return redirect()->route('admin.marketplace.template.index')->with('success', 'Template berhasil diperbarui.');
    }

    public function destroy(Template $template)
    {
        ImageUpload::delete($template->thumbnail);
        $template->delete();
        return back()->with('success', 'Template berhasil dihapus.');
    }
}
