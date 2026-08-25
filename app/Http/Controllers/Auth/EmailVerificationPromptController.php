<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationPromptController extends Controller
{
    public function __invoke(Request $request): RedirectResponse|View
    {
        if (! $request->user()->hasVerifiedEmail()) {
            return view('auth.verify-email');
        }

        return redirect()->intended(
            $this->destination($request->user()->role)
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