@extends('layouts.admin.app')

@section('title', 'Pengguna - Admin Panel')
@section('page_title', 'Pengguna')

@section('content')
    @php
        $roleLabels = [
            'pelanggan' => 'Pelanggan',
            'admin' => 'Admin',
            'pemilik' => 'Pemilik',
        ];

        $roleClass = [
            'pelanggan' => 'bg-[#e8f1ff] text-[#2f5f9f]',
            'admin' => 'bg-[#eaf1dc] text-[#6f8f2a]',
            'pemilik' => 'bg-[#edf0ff] text-[#4d5aa8]',
        ];

        $statusClass = [
            'aktif' => 'bg-[#eaf1dc] text-[#6f8f2a]',
            'nonaktif' => 'bg-[#fff4f2] text-[#b9483f]',
        ];
    @endphp

    <x-admin.page-header
        title="Kelola Pengguna"
        :subtitle="'Total: ' . $users->total() . ' pengguna'"
    >
        <x-slot name="actions">
            <x-admin.button.primary :href="route('admin.users.create')" size="sm">
                Tambah Pengguna
            </x-admin.button.primary>
        </x-slot>
    </x-admin.page-header>

    @if (session('success'))
        <x-admin.alert>
            {{ session('success') }}
        </x-admin.alert>
    @endif

    @if ($errors->any())
        <x-admin.alert type="error">
            {{ $errors->first() }}
        </x-admin.alert>
    @endif

    <x-admin.card class="mb-4 bg-[#eaf1dc] p-4 sm:p-4">
        <form method="GET" action="{{ route('admin.users.index') }}" class="grid grid-cols-1 gap-3 xl:grid-cols-[1fr_170px_170px_auto]">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama, email, atau telepon..."
                class="h-10 rounded-full border border-[#cddcb4] bg-white px-4 text-sm font-medium text-[#173c2a] outline-none transition placeholder:text-[#7b8c61] focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
            >

            <select
                name="role"
                class="h-10 rounded-full border border-[#cddcb4] bg-white px-4 text-sm font-semibold text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
            >
                <option value="">Semua Role</option>
                <option value="pelanggan" {{ request('role') === 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="pemilik" {{ request('role') === 'pemilik' ? 'selected' : '' }}>Pemilik</option>
            </select>

            <select
                name="status"
                class="h-10 rounded-full border border-[#cddcb4] bg-white px-4 text-sm font-semibold text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
            >
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>

            <div class="{{ request('search') || request('role') || request('status') ? 'grid grid-cols-2 gap-3' : 'grid grid-cols-1' }}">
                <button
                    type="submit"
                    class="inline-flex h-10 items-center justify-center rounded-full bg-[#173c2a] px-5 text-sm font-bold text-white transition hover:bg-[#254832]"
                >
                    Filter
                </button>

                @if (request('search') || request('role') || request('status'))
                    <a
                        href="{{ route('admin.users.index') }}"
                        class="inline-flex h-10 items-center justify-center rounded-full border border-[#d96b5f] bg-[#fff4f2] px-5 text-sm font-bold text-[#b9483f] transition hover:bg-[#d96b5f] hover:text-white"
                    >
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </x-admin.card>

    <div class="overflow-hidden rounded-[1.6rem] border border-[#cddcb4] bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-[900px] w-full divide-y divide-[#dfe9c7]">
                <thead class="bg-[#173c2a]">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-white/80">Pengguna</th>
                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-white/80">Kontak</th>
                        <th class="px-5 py-3 text-center text-xs font-bold uppercase tracking-wider text-white/80">Role</th>
                        <th class="px-5 py-3 text-center text-xs font-bold uppercase tracking-wider text-white/80">Status</th>
                        <th class="px-5 py-3 text-right text-xs font-bold uppercase tracking-wider text-white/80">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#e4ead7] bg-white">
                    @forelse ($users as $user)
                        <tr class="transition hover:bg-[#f7f9f2]">
                            <td class="px-5 py-3 align-middle">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#eaf1dc] text-sm font-bold text-[#6f8f2a]">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>

                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-bold text-[#173c2a]">
                                            {{ $user->name }}
                                        </p>

                                        <p class="mt-0.5 truncate text-xs font-semibold text-[#7b8c61]">
                                            {{ $user->email }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-3 align-middle">
                                <p class="text-sm font-semibold text-[#173c2a]">
                                    {{ $user->phone ?: '-' }}
                                </p>

                                <p class="mt-0.5 max-w-[260px] truncate text-xs font-medium text-[#7b8c61]">
                                    {{ $user->address ?: 'Alamat belum diisi' }}
                                </p>
                            </td>

                            <td class="px-5 py-3 text-center align-middle">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $roleClass[$user->role] ?? 'bg-[#f1f1f1] text-[#6b7280]' }}">
                                    {{ $roleLabels[$user->role] ?? ucfirst($user->role) }}
                                </span>
                            </td>

                            <td class="px-5 py-3 text-center align-middle">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $statusClass[$user->status] ?? 'bg-[#f1f1f1] text-[#6b7280]' }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>

                            <td class="px-5 py-3 text-right align-middle">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a
                                        href="{{ route('admin.users.edit', $user) }}"
                                        title="Edit Pengguna"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#eaf1dc] text-[#6f8f2a] transition hover:bg-[#8fb339] hover:text-white"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.9 4.6a2.1 2.1 0 0 1 3 3L8.7 18.8 4.5 19.5l.7-4.2L16.9 4.6Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.5 6 18.5 9" />
                                        </svg>
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.users.destroy', $user) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus pengguna ini? Jika memiliki data terkait, status akan diubah menjadi nonaktif.')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            title="Hapus Pengguna"
                                            @disabled($user->id === auth()->id())
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#fff4f2] text-[#b9483f] transition hover:bg-[#d96b5f] hover:text-white disabled:pointer-events-none disabled:opacity-50"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12M9 7V5.5A1.5 1.5 0 0 1 10.5 4h3A1.5 1.5 0 0 1 15 5.5V7m-7.5 0 .7 11A2 2 0 0 0 10.2 20h3.6a2 2 0 0 0 2-1.9l.7-11M10 11v5M14 11v5" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-9 text-center text-sm font-medium text-[#7b8c61]">
                                Pengguna belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-[#e4ead7] px-5 py-4">
            {{ $users->links() }}
        </div>
    </div>
@endsection