<?php

namespace App\Http\Controllers\Admin\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::latest()->paginate(10);
        return view('admin.marketplace.slider.index', compact('sliders'));
    }

    public function create()
    {
        return view('admin.marketplace.slider.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:150',
            'link' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $destination = public_path('storage/sliders');
        if (!File::exists($destination)) {
            File::makeDirectory($destination, 0755, true);
        }

        $file = $request->file('image');
        $fileName = uniqid() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        $file->move($destination, $fileName);

        Slider::create([
            'title' => $request->title,
            'link' => $request->link,
            'image' => $fileName,
            'active' => true,
        ]);

        return redirect()->route('admin.marketplace.slider.index')->with('success', 'Slider berhasil ditambahkan.');
    }

    public function edit(Slider $slider)
    {
        return view('admin.marketplace.slider.edit', compact('slider'));
    }

    public function update(Request $request, Slider $slider)
    {
        $request->validate([
            'title' => 'nullable|string|max:150',
            'link' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'active' => 'boolean',
        ]);

        $data = $request->only(['title', 'link', 'active']);

        if ($request->hasFile('image')) {
            if ($slider->image && File::exists(public_path('storage/sliders/' . $slider->image))) {
                File::delete(public_path('storage/sliders/' . $slider->image));
            }

            $destination = public_path('storage/sliders');
            if (!File::exists($destination)) {
                File::makeDirectory($destination, 0755, true);
            }

            $file = $request->file('image');
            $fileName = uniqid() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move($destination, $fileName);
            $data['image'] = $fileName;
        }

        $slider->update($data);

        return redirect()->route('admin.marketplace.slider.index')->with('success', 'Slider berhasil diperbarui.');
    }

    public function destroy(Slider $slider)
    {
        if ($slider->image && File::exists(public_path('storage/sliders/' . $slider->image))) {
            File::delete(public_path('storage/sliders/' . $slider->image));
        }

        $slider->delete();

        return back()->with('success', 'Slider berhasil dihapus.');
    }
}
