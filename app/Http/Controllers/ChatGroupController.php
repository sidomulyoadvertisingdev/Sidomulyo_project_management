<?php

namespace App\Http\Controllers;

use App\Models\ChatGroup;
use App\Models\ChatGroupMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatGroupController extends Controller
{
    /**
     * 🔹 Tampilkan daftar grup tempat user login tergabung.
     */
    public function index()
    {
        $groups = Auth::user()
            ->chatGroups()
            ->withCount('users')
            ->latest()
            ->get();

        // Pastikan $groups tidak null agar tidak error di view
        if (!isset($groups)) {
            $groups = collect();
        }

        return view('Chatify::pages.app', compact('groups'));
    }

    /**
     * 🔹 Buat grup baru (AJAX request dari modal).
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Buat grup baru
        $group = ChatGroup::create([
            'name' => $request->name,
            'created_by' => Auth::id(),
        ]);

        // Tambahkan pembuat grup sebagai anggota pertama
        $group->users()->attach(Auth::id());

        return response()->json([
            'success' => true,
            'message' => 'Group created successfully!',
            'group' => [
                'id' => $group->id,
                'name' => $group->name,
                'users_count' => 1,
            ],
        ]);
    }

    /**
     * 🔹 Tambahkan anggota baru ke grup (hanya creator yang boleh).
     */
    public function addMember(Request $request, ChatGroup $group)
    {
        if ($group->created_by !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to add members to this group.',
            ], 403);
        }

        $request->validate([
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id',
        ]);

        $group->users()->syncWithoutDetaching($request->user_ids);

        return response()->json([
            'success' => true,
            'message' => 'Members added successfully!',
        ]);
    }

    /**
     * 🔹 Tampilkan halaman chat grup.
     */
    public function show(ChatGroup $group)
    {
        // Pastikan user adalah anggota grup
        if (! $group->users->contains(Auth::id())) {
            abort(403, 'You are not a member of this group.');
        }

        // Muat data lengkap grup beserta pesan & user-nya
        $group->load(['users', 'messages.user']);

        // Variabel $id dibutuhkan oleh Chatify
        $id = $group->id;

        // Langsung arahkan ke view utama Chatify
        return view('Chatify::group.chat', compact('group', 'id'));
    }

    /**
     * 🔹 Kirim pesan ke grup (fungsi tambahan agar bisa chat antar anggota).
     */
    public function sendMessage(Request $request, ChatGroup $group)
    {
        if (! $group->users->contains(Auth::id())) {
            return response()->json(['error' => 'Not a member of this group'], 403);
        }

        $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        $msg = ChatGroupMessage::create([
            'chat_group_id' => $group->id,
            'user_id' => Auth::id(),
            'body' => $request->message,
        ]);

        // Broadcast ke anggota grup (opsional untuk real-time)
        if (class_exists(\App\Events\GroupMessageSent::class)) {
            broadcast(new \App\Events\GroupMessageSent($msg))->toOthers();
        }

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $msg->id,
                'body' => $msg->body,
                'user' => $msg->user->only('id', 'name'),
                'created_at' => $msg->created_at->diffForHumans(),
            ],
        ]);
    }

    /**
     * 🔹 Pencarian user (untuk tambah anggota via modal).
     */
    public function searchUsers(Request $request)
    {
        $query = trim($request->input('q', ''));

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $users = User::where('id', '!=', Auth::id())
            ->where('name', 'like', "%{$query}%")
            ->orderBy('name')
            ->limit(10)
            ->get(['id', 'name']);

        return response()->json($users);
    }
}
