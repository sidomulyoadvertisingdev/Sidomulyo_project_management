<?php

namespace App\Http\Controllers\Api\Marketplace;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\ImageUpload;
use Illuminate\Support\Facades\Auth;

class UploadController extends Controller
{
    /**
     * Upload gambar umum (produk, slider, dsb)
     * POST /api/marketplace/upload
     */
    public function store(Request $request)
    {
        $request->validate([
            'file'   => 'required|image|mimes:jpg,jpeg,png|max:4096',
            'folder' => 'required|string', // contoh: marketplace/products
            'width'  => 'nullable|integer',
            'height' => 'nullable|integer'
        ]);

        $width = $request->width ?? 800;
        $height = $request->height;

        $path = ImageUpload::upload($request->file('file'), $request->folder, $width, $height);

        return response()->json([
            'success' => true,
            'url' => $path,
            'folder' => $request->folder,
        ], 201);
    }

    /**
     * Hapus file yang diupload
     * DELETE /api/marketplace/upload
     */
    public function destroy(Request $request)
    {
        $request->validate([
            'file_url' => 'required|string'
        ]);

        ImageUpload::delete($request->file_url);

        return response()->json([
            'success' => true,
            'message' => 'File berhasil dihapus'
        ]);
    }
}
