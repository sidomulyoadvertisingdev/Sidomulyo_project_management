<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use App\Enums\RoleEnum;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Redirect users after login.
     */
    protected function redirectTo(): string
    {
        $user = Auth::user();

        if ($user->hasAnyRole([RoleEnum::SUPER_ADMIN, RoleEnum::ADMIN])) {
            return route('dashboard.admin');
        }

        if ($user->hasRole(RoleEnum::MARKETING)) {
            return route('dashboard.marketing');
        }

        if ($user->hasRole(RoleEnum::STAFF)) {
            return route('dashboard.staff');
        }

        return route('dashboard.default'); // fallback kalau role belum di-handle
    }

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    protected function redirectTo(): string
{
    $user = Auth::user();

    if ($user->hasAnyRole([RoleEnum::SUPER_ADMIN, RoleEnum::ADMIN])) {
        return route('admin.dashboard');
    }

    if ($user->hasRole(RoleEnum::MARKETING)) {
        return route('marketing.dashboard');
    }

    if ($user->hasRole(RoleEnum::STAFF)) {
        return route('staff.dashboard');
    }

    return route('dashboard'); // fallback default
}

}
