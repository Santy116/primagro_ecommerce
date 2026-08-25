<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        $oldValues = [
            'name' => $user->name,
            'email' => $user->email,
        ];

        $user->fill($request->validated());

        $emailChanged = $user->isDirty('email');

        if ($emailChanged) {
            $user->email_verified_at = null;
        }

        $newValues = [
            'name' => $user->name,
            'email' => $user->email,
        ];

        [
            $changedOldValues,
            $changedNewValues,
        ] = $this->changedAuditValues(
            $oldValues,
            $newValues
        );

        if (
            $changedOldValues === []
            && $changedNewValues === []
        ) {
            return Redirect::route('profile.edit')
                ->with('status', 'profile-updated');
        }

        DB::transaction(function () use (
            $user,
            $changedOldValues,
            $changedNewValues
        ): void {
            $user->save();

            ActivityLogger::log(
                activity: 'ubah_profil_sendiri',
                description: 'Pengguna '.$user->name.' memperbarui profil akun.',
                model: $user,
                oldValues: $changedOldValues,
                newValues: $changedNewValues,
            );
        });

        return Redirect::route('profile.edit')
            ->with('status', 'profile-updated');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (in_array($user->role, ['admin', 'pemilik'], true)) {
            return Redirect::route('profile.edit')
                ->withErrors([
                    'password' => 'Akun Admin atau Pemilik tidak dapat dihapus melalui halaman profil.',
                ], 'userDeletion');
        }

        $request->validateWithBag('userDeletion', [
            'password' => [
                'required',
                'current_password',
            ],
        ]);

        $hasRelatedData =
            $user->orders()->exists()
            || $user->articles()->exists()
            || $user->updatedStocks()->exists()
            || $user->stockMovements()->exists();

        if ($hasRelatedData) {
            DB::transaction(function () use ($user): void {
                $oldValues = [
                    'status' => $user->status,
                ];

                $user->update([
                    'status' => 'nonaktif',
                ]);

                ActivityLogger::log(
                    activity: 'nonaktifkan_akun_sendiri',
                    description: 'Akun '.$user->name.' dinonaktifkan karena memiliki data terkait.',
                    model: $user,
                    oldValues: $oldValues,
                    newValues: [
                        'status' => 'nonaktif',
                    ],
                );
            });

            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return Redirect::to('/');
        }

        DB::transaction(function () use ($user): void {
            ActivityLogger::log(
                activity: 'hapus_akun_sendiri',
                description: 'Pengguna '.$user->name.' menghapus akun sendiri.',
                model: $user,
                oldValues: [
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'status' => $user->status,
                ],
            );

            $user->delete();
        });

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    private function changedAuditValues(
        array $oldValues,
        array $newValues
    ): array {
        $changedOldValues = [];
        $changedNewValues = [];

        foreach ($newValues as $key => $newValue) {
            $oldValue = $oldValues[$key] ?? null;

            if ($oldValue === $newValue) {
                continue;
            }

            $changedOldValues[$key] = $oldValue;
            $changedNewValues[$key] = $newValue;
        }

        return [
            $changedOldValues,
            $changedNewValues,
        ];
    }
}