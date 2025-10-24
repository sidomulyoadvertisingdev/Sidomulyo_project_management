<?php

namespace App\Http\Controllers\Api\Reseller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{User, Reseller};
use Illuminate\Support\Facades\Hash;

class ResellerAuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email'=> $request->email,
            'password'=> Hash::make($request->password)
        ]);

        Reseller::create([
            'user_id' => $user->id,
            'status'  => 'pending'
        ]);

        return response()->json(['message' => 'Pendaftaran reseller berhasil, menunggu verifikasi admin.']);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Email atau password salah'], 401);
        }

        $token = $user->createToken('reseller_token')->plainTextToken;
        return response()->json(['token' => $token, 'user' => $user]);
    }
}
