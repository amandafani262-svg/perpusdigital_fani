<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Proses login
     * ❗ JANGAN redirect by role di sini
     * ❗ BIARKAN route "/" yang atur
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Login
        $request->authenticate();

        // Regenerate session
        $request->session()->regenerate();

        /**
         * Redirect ke "/"
         * Route "/" akan:
         * - admin   → admin.dashboard
         * - petugas → petugas.dashboard
         * - user    → user.dashboard
         */
        return redirect()->intended('/');
    }

    /**
     * Logout
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
