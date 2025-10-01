<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use App\Models\ManpowerInvite;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

class ManpowerInviteController extends Controller
{
    public function invite(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $user = User::findOrFail($validated['user_id']);

        // Generate unique token
        $token = Str::uuid()->toString();

        $invite = ManpowerInvite::create([
            'project_id' => $project->id,
            'user_id'    => $user->id,
            'token'      => $token,
            'status'     => 'pending',
        ]);

        // Kirim email (bisa juga pakai Notification)
        Mail::raw("Anda diundang ke project {$project->name}. Klik link berikut untuk menerima: " . 
            route('manpower.invites.respond', ['token' => $token, 'action' => 'accept']), function ($message) use ($user) {
            $message->to($user->email)->subject('Undangan Proyek');
        });

        return response()->json([
            'message' => "Undangan manpower terkirim ke {$user->email}",
            'invite'  => $invite,
        ], 201);
    }

    public function respond(Request $request, $token, $action)
    {
        $invite = ManpowerInvite::where('token', $token)->firstOrFail();

        if (!in_array($action, ['accept', 'decline'])) {
            return response()->json(['error' => 'Aksi tidak valid'], 400);
        }

        $invite->status = $action === 'accept' ? 'accepted' : 'declined';
        $invite->save();

        return response()->json([
            'message' => "Undangan berhasil di-{$invite->status}",
            'invite'  => $invite,
        ]);
    }
}
