<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => [
                'required',
                'current_password',
            ],
            'password' => [
                'required',
                Password::defaults(),
                'confirmed',
            ],
        ]);

        $user = $request->user();

        DB::transaction(function () use (
            $user,
            $validated
        ): void {
            $user->update([
                'password' => $validated['password'],
            ]);

            ActivityLogger::log(
                activity: 'ubah_password_sendiri',
                description: 'Password akun '.$user->name.' diperbarui.',
                model: $user,
            );
        });

        return back()->with('status', 'password-updated');
    }
}