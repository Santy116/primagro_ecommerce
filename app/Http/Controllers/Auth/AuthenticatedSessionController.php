<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\ActivityLogger;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(
        LoginRequest $request,
        CartService $cartService
    ): RedirectResponse {
        $guestCartToken = $cartService->guestToken();

        $request->authenticate();

        $user = $request->user();

        if ($user->status !== 'aktif') {
            ActivityLogger::log(
                activity: 'login_ditolak',
                description: 'Login ditolak karena akun berstatus nonaktif.',
                model: $user,
                newValues: [
                    'email' => $user->email,
                    'role' => $user->role,
                    'status' => $user->status,
                ],
                actor: $user,
            );

            Auth::guard('web')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $cartService->restoreGuestToken(
                $guestCartToken
            );

            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Akun Anda tidak aktif.',
                ]);
        }

        $request->session()->regenerate();

        if ($user->role === 'pelanggan') {
            $cartService->mergeGuestCartInto($user);
        }

        ActivityLogger::log(
            activity: 'login_berhasil',
            description: 'Pengguna berhasil masuk ke sistem.',
            model: $user,
            newValues: [
                'email' => $user->email,
                'role' => $user->role,
                'status' => $user->status,
            ],
            actor: $user,
        );

        if ($user->role === 'admin') {
            return redirect()->intended(
                route('admin.dashboard', absolute: false)
            );
        }

        if ($user->role === 'pemilik') {
            return redirect()->intended(
                route('pemilik.dashboard', absolute: false)
            );
        }

        if ($user->role === 'pelanggan') {
            return redirect()->intended(
                route('home', absolute: false)
            );
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->withErrors([
                'email' => 'Role akun tidak dikenali.',
            ]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user) {
            ActivityLogger::log(
                activity: 'logout',
                description: 'Pengguna keluar dari sistem.',
                model: $user,
                oldValues: [
                    'email' => $user->email,
                    'role' => $user->role,
                    'status' => $user->status,
                ],
                actor: $user,
            );
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}