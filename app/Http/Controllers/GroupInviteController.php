<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\GroupInvite;
use App\Models\GroupMember;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class GroupInviteController extends Controller
{
    /**
     * Mengundang user ke grup via email atau user_id.
     */
    public function invite(Request $request, Group $group)
    {
        $request->validate([
            'email' => 'nullable|email',
            'user_id' => 'nullable|integer|exists:users,id',
        ]);

        // ✅ Hanya creator/admin yang boleh invite
        $isAllowed = $group->members()
            ->where('user_id', auth()->id())
            ->whereIn('role', ['creator', 'admin'])
            ->exists();

        if (! $isAllowed) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // ✅ Cek jika user_id dikirim
        if ($request->filled('user_id')) {
            $userId = $request->user_id;

            // Kalau user sudah anggota grup
            if (GroupMember::where('group_id', $group->id)->where('user_id', $userId)->exists()) {
                return response()->json(['message' => 'User already in the group'], 409);
            }

            GroupMember::create([
                'group_id' => $group->id,
                'user_id' => $userId,
                'role' => 'member',
            ]);

            return response()->json(['message' => 'User added successfully']);
        }

        // ✅ Invite by email (optional)
        if ($request->filled('email')) {
            $email = $request->email;

            // Cegah invite ganda ke email yang sama
            $existingInvite = GroupInvite::where('group_id', $group->id)
                ->where('email', $email)
                ->where('accepted', false)
                ->first();

            if ($existingInvite) {
                return response()->json(['message' => 'Invitation already sent'], 409);
            }

            $invite = GroupInvite::create([
                'group_id' => $group->id,
                'invited_by' => auth()->id(),
                'email' => $email,
                'token' => Str::random(32),
            ]);

            // (Opsional) kirim email undangan
            // Mail::to($email)->send(new GroupInviteMail($invite));

            return response()->json([
                'message' => 'Invitation created successfully',
                'invite_link' => url("/api/groups/invite/accept/{$invite->token}")
            ]);
        }

        return response()->json(['message' => 'No invite target specified'], 422);
    }

    /**
     * Terima undangan grup (via token)
     */
    public function accept($token)
    {
        $invite = GroupInvite::where('token', $token)
            ->where('accepted', false)
            ->firstOrFail();

        $user = auth()->user();

        // Tambahkan user ke grup
        GroupMember::firstOrCreate(
            [
                'group_id' => $invite->group_id,
                'user_id' => $user->id,
            ],
            ['role' => 'member']
        );

        $invite->update(['accepted' => true]);

        return response()->json(['message' => 'You have joined the group']);
    }
}
