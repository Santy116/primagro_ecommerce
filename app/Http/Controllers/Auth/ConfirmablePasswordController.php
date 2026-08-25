<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConfirmablePasswordController extends Controller
{
    public function show(): View
    {
        return view('auth.confirm-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => [
                'required',
                'current_password',
            ],
        ]);

        $user = $request->user();

        $request->session()->put(
            'auth.password_confirmed_at',
            time()
        );

        ActivityLogger::log(
            activity: 'konfirmasi_password',
            description: 'Pengguna berhasil mengonfirmasi password untuk aksi sensitif.',
            model: $user,
            actor: $user,
        );

        return redirect()->intended(
            $this->destination($user->role)
        );
    }

    private function destination(string $role): string
    {
        return match ($role) {
            'admin' => route('admin.dashboard', absolute: false),
            'pemilik' => route('pemilik.dashboard', absolute: false),
            default => route('home', absolute: false),
        };
    }
}