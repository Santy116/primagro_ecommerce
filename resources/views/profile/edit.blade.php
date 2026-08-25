@php
    $isAdmin = $user->role === 'admin';
    $isPemilik = $user->role === 'pemilik';
    $isPelanggan = $user->role === 'pelanggan';

    $profileLayout = match ($user->role) {
        'admin' => 'layouts.admin.app',
        'pemilik' => 'layouts.pemilik.app',
        default => 'layouts.public.app',
    };

    $backHref = match ($user->role) {
        'admin' => route('admin.dashboard'),
        'pemilik' => route('pemilik.dashboard'),
        default => route('home'),
    };

    $roleLabel = match ($user->role) {
        'admin' => 'Admin',
        'pemilik' => 'Pemilik Perusahaan',
        default => 'Pelanggan',
    };
@endphp

@extends($profileLayout)

@section('title', 'Akun Saya - PT Primer Agro Lestari')
@section('page_title', 'Akun Saya')

@section('content')
    <div class="{{ $isPelanggan ? 'bg-[#f7f9f2]' : '' }}">
        <div class="{{ $isPelanggan ? 'mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8' : 'mx-auto w-full max-w-6xl' }}">
            <div class="space-y-5">
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                    <div>
                        <a
                            href="{{ $backHref }}"
                            class="inline-flex items-center gap-1.5 text-xs font-bold text-[#6f8f2a] transition hover:text-[#173c2a]"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="m15 18-6-6 6-6"
                                />
                            </svg>

                            {{ $isPelanggan ? 'Kembali ke Website' : 'Kembali' }}
                        </a>

                        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-[#173c2a]">
                            Akun Saya
                        </h1>

                        <p class="mt-1 text-sm font-medium text-[#748264]">
                            Kelola informasi pribadi dan keamanan akun.
                        </p>
                    </div>

                    <span class="w-fit rounded-full bg-[#eaf1dc] px-3 py-1.5 text-xs font-bold text-[#6f8f2a]">
                        {{ ucfirst($user->status) }}
                    </span>
                </div>

                <div class="grid grid-cols-1 items-start gap-5 lg:grid-cols-[250px_minmax(0,1fr)]">
                    <aside class="overflow-hidden rounded-2xl border border-[#dbe5cd] bg-white shadow-sm lg:sticky lg:top-24">
                        <div class="p-4 sm:p-5">
                            <div class="flex items-center gap-3">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#8fb339] text-lg font-extrabold text-white">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>

                                <div class="min-w-0">
                                    <p class="truncate text-sm font-extrabold text-[#173c2a]">
                                        {{ $user->name }}
                                    </p>

                                    <p class="mt-0.5 truncate text-xs font-medium text-[#7b8c61]">
                                        {{ $user->email }}
                                    </p>

                                    <span class="mt-1.5 inline-flex rounded-full bg-[#f1f5ea] px-2.5 py-1 text-[10px] font-bold text-[#5d6f50]">
                                        {{ $roleLabel }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <nav class="border-t border-[#edf0e8] p-2">
                            <a
                                href="#profil"
                                class="flex items-center gap-3 rounded-xl bg-[#eef4e6] px-3 py-2.5 text-sm font-bold text-[#173c2a]"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5 text-[#7da22e]"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M15.75 7.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0"
                                    />
                                </svg>

                                Profil
                            </a>

                            <a
                                href="#keamanan"
                                class="mt-1 flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-[#5d6f50] transition hover:bg-[#f7f9f2] hover:text-[#173c2a]"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5 text-[#7da22e]"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M7.5 10V7.5a4.5 4.5 0 0 1 9 0V10M6 10h12v10H6V10Z"
                                    />
                                </svg>

                                Keamanan
                            </a>

                            @if ($isPelanggan)
                                <a
                                    href="#hapus-akun"
                                    class="mt-1 flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-[#7b8c61] transition hover:bg-[#fff4f2] hover:text-[#b9483f]"
                                >
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="h-5 w-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M6 7h12m-8 0V5h4v2m-7 0 .75 12h8.5L17 7M10 11v5m4-5v5"
                                        />
                                    </svg>

                                    Hapus Akun
                                </a>
                            @endif
                        </nav>
                    </aside>

                    <div class="space-y-5">
                        <section
                            id="profil"
                            class="scroll-mt-28 overflow-hidden rounded-2xl border border-[#dbe5cd] bg-white shadow-sm"
                        >
                            <div class="border-b border-[#edf0e8] px-5 py-4 sm:px-6">
                                <h2 class="text-base font-extrabold text-[#173c2a]">
                                    Informasi Pribadi
                                </h2>

                                <p class="mt-1 text-xs font-medium text-[#7b8c61]">
                                    Data utama yang digunakan pada akun Anda.
                                </p>
                            </div>

                            <div class="p-5 sm:p-6">
                                @include('profile.partials.update-profile-information-form')
                            </div>
                        </section>

                        <section
                            id="keamanan"
                            class="scroll-mt-28 overflow-hidden rounded-2xl border border-[#dbe5cd] bg-white shadow-sm"
                        >
                            <div class="border-b border-[#edf0e8] px-5 py-4 sm:px-6">
                                <h2 class="text-base font-extrabold text-[#173c2a]">
                                    Keamanan Akun
                                </h2>

                                <p class="mt-1 text-xs font-medium text-[#7b8c61]">
                                    Perbarui password untuk menjaga keamanan akun.
                                </p>
                            </div>

                            <div class="p-5 sm:p-6">
                                @include('profile.partials.update-password-form')
                            </div>
                        </section>

                        @if ($isPelanggan)
                            <section
                                id="hapus-akun"
                                class="scroll-mt-28 overflow-hidden rounded-2xl border border-[#ead8d5] bg-white shadow-sm"
                            >
                                <div class="p-5 sm:p-6">
                                    @include('profile.partials.delete-user-form')
                                </div>
                            </section>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection