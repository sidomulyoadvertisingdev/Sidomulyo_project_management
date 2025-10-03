<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Enums\RoleEnum;

class RedirectDashboard
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if ($user->hasRole(RoleEnum::SUPER_ADMIN)) {
            return redirect()->route('dashboard.admin');
        }

        if ($user->hasRole(RoleEnum::MARKETING)) {
            return redirect()->route('dashboard.marketing');
        }

        if ($user->hasRole(RoleEnum::STAFF)) {
            return redirect()->route('dashboard.staff');
        }

        return $next($request);
    }
}
