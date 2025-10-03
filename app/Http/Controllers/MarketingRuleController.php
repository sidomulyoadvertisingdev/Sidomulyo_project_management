<?php

namespace App\Http\Controllers;

use App\Models\MarketingRule;
use App\Models\User;
use Illuminate\Http\Request;
use App\Enums\RoleEnum; // ✅ import enum

class MarketingRuleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * 📌 Daftar semua aturan marketing
     */
    public function index()
    {
        $rules = MarketingRule::with('user')->latest()->paginate(10);
        return view('marketing.rules.index', compact('rules'));
    }

    /**
     * 📌 Form tambah aturan baru
     */
    public function create()
    {
        $users = User::role(RoleEnum::MARKETING)->get(); // ✅ pakai enum
        return view('marketing.rules.create', compact('users'));
    }

    /**
     * 📌 Simpan aturan baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'    => 'required|exists:users,id',
            'percentage' => 'required|numeric|min:0|max:100',
        ]);

        MarketingRule::create($validated);

        return redirect()->route('marketing_rules.index')
            ->with('success', '✅ Aturan marketing berhasil ditambahkan!');
    }

    /**
     * 📌 Form edit aturan marketing
     */
    public function edit(MarketingRule $rule)
    {
        $users = User::role(RoleEnum::MARKETING)->get(); // ✅ pakai enum
        return view('marketing.rules.edit', compact('rule', 'users'));
    }

    /**
     * 📌 Update aturan marketing
     */
    public function update(Request $request, MarketingRule $rule)
    {
        $validated = $request->validate([
            'user_id'    => 'required|exists:users,id',
            'percentage' => 'required|numeric|min:0|max:100',
        ]);

        $rule->update($validated);

        return redirect()->route('marketing_rules.index')
            ->with('success', '✅ Aturan marketing berhasil diperbarui!');
    }

    /**
     * 📌 Hapus aturan marketing
     */
    public function destroy(MarketingRule $rule)
    {
        $rule->delete();

        return redirect()->route('marketing_rules.index')
            ->with('success', '🗑️ Aturan marketing berhasil dihapus!');
    }
}
