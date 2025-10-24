<?php

namespace App\Http\Controllers\Admin\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Reseller;
use Illuminate\Http\Request;

class ResellerController extends Controller
{
    public function index()
    {
        $resellers = Reseller::with('user')->paginate(20);
        return view('admin.marketplace.reseller.index', compact('resellers'));
    }

    public function store(Request $request, User $user)
    {
        // Pastikan user belum jadi reseller
        if ($user->reseller) {
            return back()->with('error', 'User ini sudah menjadi reseller.');
        }

        Reseller::create([
            'user_id' => $user->id,
            'status' => 'active',
            'commission_balance' => 0
        ]);

        $user->update(['is_reseller' => true]);

        return back()->with('success', 'User berhasil dijadikan reseller.');
    }

    public function update(Request $request, Reseller $reseller)
    {
        $request->validate(['status' => 'required|in:pending,active,suspended']);
        $reseller->update(['status' => $request->status]);
        return back()->with('success', 'Status reseller diperbarui.');
    }

    public function destroy(Reseller $reseller)
    {
        $user = $reseller->user;
        $reseller->delete();
        $user->update(['is_reseller' => false]);
        return back()->with('success', 'Reseller berhasil dihapus.');
    }
}
