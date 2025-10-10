<?php

namespace App\Http\Controllers;

use App\Models\ChatGroup;
use Illuminate\Http\Request;

class ChatifyController extends Controller
{
    // Halaman utama Chatify (list grup + chat)
    public function index()
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }

        // Super admin lihat semua grup; user biasa hanya grup yg dia ikut
        $isSuper = $user->hasAnyRole(['Super Admin', 'super-admin']);

        if ($isSuper) {
            $groups = ChatGroup::withCount('users')->latest()->get();
        } else {
            $groups = ChatGroup::whereHas('users', function ($q) use ($user) {
                $q->where('id', $user->id);
            })->withCount('users')->latest()->get();
        }

        // Kirim $groups ke view Chatify
        return view('Chatify::pages.app', compact('groups'));
    }

    // Store group via AJAX
    public function storeGroup(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);

        $group = ChatGroup::create([
            'name' => $request->name,
            'creator_id' => auth()->id(),
        ]);

        // attach creator sebagai anggota
        $group->users()->attach(auth()->id());

        $group->loadCount('users');

        return response()->json(['group' => $group], 201);
    }

    // Menampilkan halaman single group (chat)
    public function showGroup($id)
    {
        $group = ChatGroup::with(['users', 'messages'])->findOrFail($id);
        return view('Chatify::group.chat', compact('group'));
    }
}
