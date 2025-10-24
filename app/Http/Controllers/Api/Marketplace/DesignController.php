<?php

namespace App\Http\Controllers\Api\Marketplace;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\ImageUpload;
use App\Models\Design;
use Illuminate\Support\Facades\Auth;

class DesignController extends Controller
{
    /**
     * Upload file desain user
     * POST /api/marketplace/design/upload
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpg,jpeg,png|max:4096',
            'name' => 'required|string|max:255'
        ]);

        $path = ImageUpload::upload($request->file('file'), 'designs/'.Auth::id(), 1200);

        $design = Design::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'file_path' => $path,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Desain berhasil diupload',
            'data' => $design
        ]);
    }

    /**
     * Daftar desain user
     * GET /api/marketplace/design
     */
    public function index()
    {
        $designs = Design::where('user_id', Auth::id())->latest()->get();
        return response()->json([
            'success' => true,
            'data' => $designs
        ]);
    }

    /**
     * Hapus desain
     * DELETE /api/marketplace/design/{id}
     */
    public function destroy($id)
    {
        $design = Design::where('user_id', Auth::id())->findOrFail($id);
        ImageUpload::delete($design->file_path);
        $design->delete();

        return response()->json([
            'success' => true,
            'message' => 'Desain berhasil dihapus'
        ]);
    }
}
