<?php

namespace App\Http\Controllers\Admin\Marketplace;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Domain;

class DomainController extends Controller
{
    /**
     * Menampilkan daftar domain user
     */
    public function index()
    {
        // ✅ Gunakan paginate() agar bisa pakai {{ $domains->links() }}
        $domains = Domain::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.marketplace.domain.index', compact('domains'));
    }

    /**
     * Update status domain
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $domain = Domain::findOrFail($id);
        $domain->update(['status' => $request->status]);

        return back()->with('success', 'Status domain berhasil diperbarui');
    }
}
