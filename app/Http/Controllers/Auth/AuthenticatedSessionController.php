<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Enums\RoleEnum;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        $user = Auth::user();

        // 🔀 Redirect sesuai role
        if ($user->hasRole(RoleEnum::SUPER_ADMIN) || $user->hasRole(RoleEnum::ADMIN)) {
            return redirect()->route('dashboard');
        }

        if ($user->hasRole(RoleEnum::PRODUKSI)) {
            return redirect()->route('production.index');
        }

        if ($user->hasRole(RoleEnum::KEUANGAN)) {
            return redirect()->route('keuangan.index');
        }

        if ($user->hasRole(RoleEnum::MARKETING)) {
            return redirect()->route('marketing.dashboard');
        }

        // Default redirect
        return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
