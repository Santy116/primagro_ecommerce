<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->hasVerifiedEmail()) {
            $request->fulfill();

            ActivityLogger::log(
                activity: 'verifikasi_email',
                description: 'Pengguna berhasil memverifikasi alamat email.',
                model: $user,
                newValues: [
                    'email' => $user->email,
                    'email_verified' => true,
                ],
                actor: $user,
            );
        }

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