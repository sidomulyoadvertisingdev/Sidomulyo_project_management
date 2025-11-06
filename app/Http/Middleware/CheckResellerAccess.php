<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class CheckResellerAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user(); // gunakan guard default 'web' atau sesuaikan jika multi-auth

        if (!$user) {
            Log::warning('❌ CheckResellerAccess: user not logged in');
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        Log::info('✅ CheckResellerAccess:', [
            'id' => $user->id,
            'email' => $user->email,
            'role' => $user->role ?? 'undefined',
        ]);

        $role = strtolower(trim($user->role ?? ''));

        // tambahkan dukungan untuk role lain jika diperlukan
        $allowedRoles = ['reseller', 'super admin', 'super_admin'];

        if (!in_array($role, $allowedRoles, true)) {
            Log::warning("❌ Access denied for role: {$role}");
            return abort(403, 'Akses ditolak. Hanya Reseller dan Super Admin yang dapat mengakses halaman ini.');
        }

        Log::info("✅ Access granted for role: {$role}");

        return $next($request);
    }
}
