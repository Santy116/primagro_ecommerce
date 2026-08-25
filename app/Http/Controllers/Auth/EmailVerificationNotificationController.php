<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(
                $this->destination($request->user()->role)
            );
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with(
            'status',
            'verification-link-sent'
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