<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->search;

                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('role'), function ($query) use ($request): void {
                $query->where('role', $request->role);
            })
            ->when($request->filled('status'), function ($query) use ($request): void {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],
            'address' => [
                'nullable',
                'string',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
            'role' => [
                'required',
                'in:pelanggan,admin,pemilik',
            ],
            'status' => [
                'required',
                'in:aktif,nonaktif',
            ],
        ]);

        DB::transaction(function () use ($validated): void {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'password' => $validated['password'],
                'role' => $validated['role'],
                'status' => $validated['status'],
                'locale' => 'id',
            ]);

            ActivityLogger::log(
                activity: 'tambah_pengguna',
                description: 'Pengguna '.$user->name.' ditambahkan.',
                model: $user,
                newValues: $this->userAuditSnapshot($user),
            );
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(
        Request $request,
        User $user
    ): RedirectResponse {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],
            'address' => [
                'nullable',
                'string',
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
            'role' => [
                'required',
                'in:pelanggan,admin,pemilik',
            ],
            'status' => [
                'required',
                'in:aktif,nonaktif',
            ],
        ]);

        if (
            $user->id === Auth::id()
            && $validated['role'] !== $user->role
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'role' => 'Role akun yang sedang login tidak boleh diubah.',
                ]);
        }

        if (
            $user->id === Auth::id()
            && $validated['status'] === 'nonaktif'
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'status' => 'Akun yang sedang login tidak boleh dinonaktifkan.',
                ]);
        }

        DB::transaction(function () use (
            $validated,
            $user
        ): void {
            $oldValues = $this->userAuditSnapshot($user);

            $oldStatus = $user->status;

            $passwordChanged = ! empty(
                $validated['password']
            );

            $data = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'role' => $validated['role'],
                'status' => $validated['status'],
                'locale' => $user->locale ?: 'id',
            ];

            if ($passwordChanged) {
                $data['password'] = $validated['password'];
            }

            $user->update($data);

            $user->refresh();

            $newValues = $this->userAuditSnapshot($user);

            [
                $changedOldValues,
                $changedNewValues,
            ] = $this->changedAuditValues(
                $oldValues,
                $newValues
            );

            /*
             * Password tidak pernah disimpan dalam audit.
             * Hanya informasi bahwa password telah diganti.
             */
            if ($passwordChanged) {
                $changedOldValues['password_changed'] = false;
                $changedNewValues['password_changed'] = true;
            }

            if (
                $changedOldValues === []
                && $changedNewValues === []
            ) {
                return;
            }

            $becameInactive = $oldStatus !== 'nonaktif'
                && $user->status === 'nonaktif';

            ActivityLogger::log(
                activity: $becameInactive
                    ? 'nonaktifkan_pengguna'
                    : 'ubah_pengguna',
                description: $becameInactive
                    ? 'Pengguna '.$user->name.' dinonaktifkan.'
                    : 'Data pengguna '.$user->name.' diperbarui.',
                model: $user,
                oldValues: $changedOldValues,
                newValues: $changedNewValues,
            );
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()
                ->withErrors([
                    'user' => 'Akun yang sedang login tidak boleh dihapus.',
                ]);
        }

        $message = DB::transaction(function () use ($user): string {
            $user->refresh();

            $hasRelatedData =
                $user->orders()->exists()
                || $user->articles()->exists()
                || $user->updatedStocks()->exists()
                || $user->stockMovements()->exists()
                || $user->activityLogs()->exists();

            if ($hasRelatedData) {
                $oldValues = $this->userAuditSnapshot($user);

                if ($user->status !== 'nonaktif') {
                    $user->update([
                        'status' => 'nonaktif',
                    ]);

                    $user->refresh();
                }

                $newValues = $this->userAuditSnapshot($user);

                [
                    $changedOldValues,
                    $changedNewValues,
                ] = $this->changedAuditValues(
                    $oldValues,
                    $newValues
                );

                ActivityLogger::log(
                    activity: 'nonaktifkan_pengguna',
                    description: 'Pengguna '.$user->name
                        .' tidak dihapus karena memiliki data terkait dan dipertahankan sebagai akun nonaktif.',
                    model: $user,
                    oldValues: $changedOldValues,
                    newValues: $changedNewValues,
                );

                return 'Pengguna memiliki data terkait, sehingga statusnya diubah menjadi nonaktif.';
            }

            $oldValues = $this->userAuditSnapshot($user);
            $userName = $user->name;

            ActivityLogger::log(
                activity: 'hapus_pengguna',
                description: 'Pengguna '.$userName.' dihapus.',
                model: $user,
                oldValues: $oldValues,
            );

            $user->delete();

            return 'Pengguna berhasil dihapus.';
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', $message);
    }

    /**
     * Data pengguna yang aman dan relevan untuk audit.
     *
     * Password, remember_token, token autentikasi,
     * dan field sensitif lain tidak disertakan.
     */
    private function userAuditSnapshot(User $user): array
    {
        return [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'address' => $user->address,
            'role' => $user->role,
            'status' => $user->status,
            'locale' => $user->locale,
        ];
    }

    /**
     * Mengambil hanya field yang benar-benar berubah.
     *
     * @return array{0: array<string, mixed>, 1: array<string, mixed>}
     */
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