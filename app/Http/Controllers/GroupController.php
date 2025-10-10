<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\GroupMember;
use App\Models\User;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    /**
     * Ambil semua grup di mana user login adalah member
     */
    public function index()
    {
        $userId = auth()->id();

        // hanya grup yang user login menjadi anggotanya
        $groups = Group::whereHas('members', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->with(['creator', 'members.user'])
        ->latest()
        ->get();

        return response()->json($groups);
    }

    /**
     * Membuat grup baru dan menambahkan anggota yang dipilih
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'members' => 'nullable|array',
        ]);

        // Buat grup baru
        $group = Group::create([
            'name' => $request->name,
            'creator_id' => auth()->id(),
        ]);

        // Tambahkan creator sebagai member (role: creator)
        GroupMember::create([
            'group_id' => $group->id,
            'user_id' => auth()->id(),
            'role' => 'creator',
        ]);

        // Tambahkan anggota tambahan (jika dikirim)
        if ($request->filled('members')) {
            foreach ($request->members as $userId) {
                if ($userId != auth()->id()) {
                    GroupMember::firstOrCreate([
                        'group_id' => $group->id,
                        'user_id' => $userId,
                    ]);
                }
            }
        }

        return response()->json(
            $group->load(['creator', 'members.user']),
            201
        );
    }

    /**
     * Endpoint untuk menampilkan semua user (untuk modal create group)
     */
    public function users()
    {
        $users = User::select('id', 'name', 'email')
            ->where('id', '!=', auth()->id())
            ->orderBy('name')
            ->get();

        return response()->json($users);
    }
}
