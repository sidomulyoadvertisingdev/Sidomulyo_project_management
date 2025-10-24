<?php

namespace App\Http\Controllers\Api\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\Slider;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::where('active', true)
            ->orderBy('created_at', 'desc')
            ->get(['id', 'title', 'link', 'image']);

        $sliders->transform(function ($s) {
            return [
                'id' => $s->id,
                'title' => $s->title,
                'link' => $s->link,
                'image_url' => $s->image ? asset('storage/sliders/' . $s->image) : asset('images/default-slider.jpg'),
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Daftar slider berhasil dimuat.',
            'data' => $sliders,
        ]);
    }
}
