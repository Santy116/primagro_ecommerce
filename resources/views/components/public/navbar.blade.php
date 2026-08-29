@php
    $profile = \App\Models\CompanyProfile::first();
    $user = auth()->user();
    $role = $user?->role;

    $dashboardRoute = match ($role) {
        'admin' => 'admin.dashboard',
        'pemilik' => 'pemilik.dashboard',
        default => null,
    };

    $isPelanggan = auth()->check() && $role === 'pelanggan';

    $locales = [
        'id' => 'Indonesia',
        'en' => 'English',
        'es' => 'Español',
        'de' => 'Deutsch',
        'ja' => '日本語',
        'ar' => 'العربية',
    ];

    $currentLocale = app()->getLocale();
    $logoUrl = asset('images/logo/primagro-logo.png');
@endphp

<header class="sticky top-0 z-50 border-b border-[#e4ead7] bg-white/95 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-[72px] items-center justify-between gap-3 lg:h-20">
            <a
                href="{{ route('home') }}"
                class="flex shrink-0 items-center"
            >
                <img
                    src="{{ $logoUrl }}"
                    alt="PT Primer Agro Lestari"
                    class="h-12 w-auto object-contain sm:h-14 lg:h-16"
                >
            </a>

            <nav class="hidden items-center gap-6 text-sm font-semibold text-[#254832] xl:flex">
                <a
                    href="{{ route('home') }}"
                    class="transition {{ request()->routeIs('home') ? 'text-[#8fb339]' : 'hover:text-[#8fb339]' }}"
                >
                    {{ ui_text('navigation.home', 'Beranda') }}
                </a>

                <a
                    href="{{ route('about') }}"
                    class="transition {{ request()->routeIs('about') ? 'text-[#8fb339]' : 'hover:text-[#8fb339]' }}"
                >
                    {{ ui_text('navigation.about', 'Tentang Kami') }}
                </a>

                <a
                    href="{{ route('products') }}"
                    class="transition {{ request()->routeIs('products*') ? 'text-[#8fb339]' : 'hover:text-[#8fb339]' }}"
                >
                    {{ ui_text('navigation.products', 'Produk') }}
                </a>

                <a
                    href="{{ route('gallery') }}"
                    class="transition {{ request()->routeIs('gallery') ? 'text-[#8fb339]' : 'hover:text-[#8fb339]' }}"
                >
                    {{ ui_text('navigation.gallery', 'Galeri') }}
                </a>

                <a
                    href="{{ route('articles') }}"
                    class="transition {{ request()->routeIs('articles*') ? 'text-[#8fb339]' : 'hover:text-[#8fb339]' }}"
                >
                    {{ ui_text('navigation.articles', 'Artikel') }}
                </a>

                <a
                    href="{{ route('contact') }}"
                    class="transition {{ request()->routeIs('contact') ? 'text-[#8fb339]' : 'hover:text-[#8fb339]' }}"
                >
                    {{ ui_text('navigation.contact', 'Kontak') }}
                </a>
            </nav>

                <div class="flex items-center gap-2 sm:gap-3">
@if ($isPelanggan)
    <x-public.cart-dropdown />
@else
    @guest
        <a
            href="{{ route('login') }}"
            class="relative inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#dfe9c7] bg-white text-[#254832] transition hover:border-[#8fb339] hover:bg-[#eaf1dc] hover:text-[#6f8f2a] sm:h-11 sm:w-11"
            aria-label="Keranjang"
            title="Masuk untuk menggunakan keranjang"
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
                    d="M2.25 3h1.5l2.4 12.15a2.25 2.25 0 0 0 2.2 1.8h8.72a2.25 2.25 0 0 0 2.18-1.7L21 7.5H5.25"
                />

                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M9 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM18 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"
                />
            </svg>
        </a>
    @endguest
@endif

            @if ($isPelanggan)
                <x-notification-dropdown variant="public" />
            @endif

                <details class="group relative hidden sm:block">
                    <summary class="inline-flex h-11 cursor-pointer list-none items-center gap-2 rounded-full border border-[#dfe9c7] px-4 text-sm font-semibold text-[#254832] transition hover:bg-[#eaf1dc]">
                        <span>
                            {{ strtoupper($currentLocale) }}
                        </span>

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-4 w-4 transition group-open:rotate-180"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m6 9 6 6 6-6"
                            />
                        </svg>
                    </summary>

                    <div class="absolute right-0 z-50 mt-3 w-44 rounded-2xl border border-[#e4ead7] bg-white p-2 shadow-xl">
                        @foreach ($locales as $localeCode => $localeName)
                            <a
                                href="{{ route('language.switch', $localeCode) }}"
                                class="flex items-center justify-between rounded-xl px-4 py-2.5 text-sm text-[#254832] transition hover:bg-[#eaf1dc] {{ $currentLocale === $localeCode ? 'bg-[#eaf1dc] font-semibold' : '' }}"
                            >
                                <span>
                                    {{ $localeName }}
                                </span>

                                <span class="text-xs text-[#7b8c61]">
                                    {{ strtoupper($localeCode) }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                </details>

                @guest
                    <div class="hidden items-center gap-2 lg:flex">
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex h-11 items-center justify-center rounded-full border border-[#cddcb4] bg-white px-5 text-sm font-bold text-[#173c2a] transition hover:bg-[#eef4e6]"
                        >
                            Masuk
                        </a>

                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="inline-flex h-11 items-center justify-center rounded-full bg-[#8fb339] px-5 text-sm font-bold text-white transition hover:bg-[#789b2f]"
                            >
                                Daftar
                            </a>
                        @endif
                    </div>
                @endguest

                @auth
                    @if ($isPelanggan)
                        <details class="group relative hidden lg:block">
                            <summary class="flex h-11 cursor-pointer list-none items-center gap-2 rounded-full border border-[#dfe9c7] bg-white pl-2 pr-3 transition hover:bg-[#f7f9f2]">
                                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-[#8fb339] text-xs font-extrabold text-white">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>

                                <span class="max-w-[120px] truncate text-sm font-bold text-[#173c2a]">
                                    {{ $user->name }}
                                </span>

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4 text-[#7b8c61] transition group-open:rotate-180"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="m6 9 6 6 6-6"
                                    />
                                </svg>
                            </summary>

                            <div class="absolute right-0 z-50 mt-3 w-72 overflow-hidden rounded-2xl border border-[#e4ead7] bg-white shadow-xl">
                                <div class="border-b border-[#edf0e8] bg-[#f8faf5] px-4 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#8fb339] text-sm font-extrabold text-white">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>

                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-extrabold text-[#173c2a]">
                                                {{ $user->name }}
                                            </p>

                                            <p class="mt-0.5 truncate text-xs text-[#7b8c61]">
                                                {{ $user->email }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="p-2">
    <a
        href="{{ route('profile.edit') }}"
        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('profile.*') ? 'bg-[#eef4e6] text-[#173c2a]' : 'text-[#35573f] hover:bg-[#eef4e6]' }}"
    >
        <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-5 w-5 shrink-0 text-[#7da22e]"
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

        <span class="flex-1">
            Akun Saya
        </span>
    </a>

    <a
        href="{{ route('pelanggan.orders.index') }}"
        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('pelanggan.orders.*') ? 'bg-[#eef4e6] text-[#173c2a]' : 'text-[#35573f] hover:bg-[#eef4e6]' }}"
    >
        <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-5 w-5 shrink-0 text-[#7da22e]"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="1.8"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M6 6h12v14H6zM9 3h6v3H9z"
            />
        </svg>

        <span class="flex-1">
            Pesanan Saya
        </span>
    </a>

    <a
        href="{{ route('pelanggan.addresses.index') }}"
        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('pelanggan.addresses.*') ? 'bg-[#eef4e6] text-[#173c2a]' : 'text-[#35573f] hover:bg-[#eef4e6]' }}"
    >
        <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-5 w-5 shrink-0 text-[#7da22e]"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="1.8"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M12 21s6-5.25 6-11a6 6 0 1 0-12 0c0 5.75 6 11 6 11Z"
            />
            <circle cx="12" cy="10" r="2" />
        </svg>

        <span class="flex-1">
            Alamat Saya
        </span>
    </a>

    <a
        href="{{ route('help') }}"
        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-[#35573f] transition hover:bg-[#eef4e6]"
    >
        <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-5 w-5 shrink-0 text-[#7da22e]"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="1.8"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M9.5 9a2.5 2.5 0 1 1 3.9 2.1c-.9.6-1.4 1.1-1.4 2.4v.3"
            />
            <circle cx="12" cy="18" r=".7" />
            <circle cx="12" cy="12" r="9" />
        </svg>

        <span class="flex-1">
            Bantuan
        </span>
    </a>
</div>
                                <div class="border-t border-[#edf0e8] p-2">
                                    <form
                                        method="POST"
                                        action="{{ route('logout') }}"
                                    >
                                        @csrf

                                        <button
                                            type="submit"
                                            class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-semibold text-[#b9483f] transition hover:bg-[#fff4f2]"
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
                                                    d="M15.5 8V6.5A2.5 2.5 0 0 0 13 4H6.5A2.5 2.5 0 0 0 4 6.5v11A2.5 2.5 0 0 0 6.5 20H13a2.5 2.5 0 0 0 2.5-2.5V16M10 12h10m0 0-3-3m3 3-3 3"
                                                />
                                            </svg>

                                            Keluar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </details>
                    @elseif ($dashboardRoute)
                        <a
                            href="{{ route($dashboardRoute) }}"
                            class="hidden h-11 items-center justify-center rounded-full bg-[#8fb339] px-6 text-sm font-bold text-white transition hover:bg-[#789b2f] lg:inline-flex"
                        >
                            Dashboard
                        </a>
                    @endif
                @endauth

                <details class="group relative xl:hidden">
                    <summary class="inline-flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-full border border-[#dfe9c7] text-[#254832] transition hover:bg-[#eaf1dc] sm:h-11 sm:w-11">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5 group-open:hidden"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M4 7h16M4 12h16M4 17h16"
                            />
                        </svg>

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="hidden h-5 w-5 group-open:block"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M6 18 18 6M6 6l12 12"
                            />
                        </svg>
                    </summary>

                    <div class="absolute right-0 z-50 mt-3 w-[320px] max-w-[calc(100vw-1.5rem)] overflow-hidden rounded-2xl border border-[#e4ead7] bg-white shadow-xl">
                        @auth
                            @if ($isPelanggan)
                                <div class="border-b border-[#edf0e8] bg-[#f8faf5] p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#8fb339] text-sm font-extrabold text-white">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>

                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-extrabold text-[#173c2a]">
                                                {{ $user->name }}
                                            </p>

                                            <p class="truncate text-xs text-[#7b8c61]">
                                                {{ $user->email }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endauth

                        <nav class="grid gap-1 p-3 text-sm font-semibold text-[#254832]">
                            <a
                                href="{{ route('home') }}"
                                class="rounded-xl px-3 py-2.5 transition {{ request()->routeIs('home') ? 'bg-[#eaf1dc] text-[#7da22e]' : 'hover:bg-[#f7f9f2]' }}"
                            >
                                {{ ui_text('navigation.home', 'Beranda') }}
                            </a>

                            <a
                                href="{{ route('about') }}"
                                class="rounded-xl px-3 py-2.5 transition {{ request()->routeIs('about') ? 'bg-[#eaf1dc] text-[#7da22e]' : 'hover:bg-[#f7f9f2]' }}"
                            >
                                {{ ui_text('navigation.about', 'Tentang Kami') }}
                            </a>

                            <a
                                href="{{ route('products') }}"
                                class="rounded-xl px-3 py-2.5 transition {{ request()->routeIs('products*') ? 'bg-[#eaf1dc] text-[#7da22e]' : 'hover:bg-[#f7f9f2]' }}"
                            >
                                {{ ui_text('navigation.products', 'Produk') }}
                            </a>

                            <a
                                href="{{ route('gallery') }}"
                                class="rounded-xl px-3 py-2.5 transition {{ request()->routeIs('gallery') ? 'bg-[#eaf1dc] text-[#7da22e]' : 'hover:bg-[#f7f9f2]' }}"
                            >
                                {{ ui_text('navigation.gallery', 'Galeri') }}
                            </a>

                            <a
                                href="{{ route('articles') }}"
                                class="rounded-xl px-3 py-2.5 transition {{ request()->routeIs('articles*') ? 'bg-[#eaf1dc] text-[#7da22e]' : 'hover:bg-[#f7f9f2]' }}"
                            >
                                {{ ui_text('navigation.articles', 'Artikel') }}
                            </a>

                            <a
                                href="{{ route('contact') }}"
                                class="rounded-xl px-3 py-2.5 transition {{ request()->routeIs('contact') ? 'bg-[#eaf1dc] text-[#7da22e]' : 'hover:bg-[#f7f9f2]' }}"
                            >
                                {{ ui_text('navigation.contact', 'Kontak') }}
                            </a>
                        </nav>

                        <div class="border-t border-[#edf0e8] p-3">
                            <p class="mb-2 px-2 text-[10px] font-bold uppercase tracking-wider text-[#8b9980]">
                                Bahasa
                            </p>

                            <div class="grid grid-cols-3 gap-2">
                                @foreach ($locales as $localeCode => $localeName)
                                    <a
                                        href="{{ route('language.switch', $localeCode) }}"
                                        class="rounded-xl px-2 py-2 text-center text-xs font-bold transition {{ $currentLocale === $localeCode ? 'bg-[#eaf1dc] text-[#6f8f2a]' : 'bg-[#f7f9f2] text-[#5d6f50] hover:bg-[#eef4e6]' }}"
                                    >
                                        {{ strtoupper($localeCode) }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        @guest
                            <div class="grid grid-cols-2 gap-2 border-t border-[#edf0e8] p-3">
                                <a
                                    href="{{ route('login') }}"
                                    class="inline-flex h-10 items-center justify-center rounded-xl border border-[#cddcb4] text-sm font-bold text-[#173c2a]"
                                >
                                    Masuk
                                </a>

                                @if (Route::has('register'))
                                    <a
                                        href="{{ route('register') }}"
                                        class="inline-flex h-10 items-center justify-center rounded-xl bg-[#8fb339] text-sm font-bold text-white"
                                    >
                                        Daftar
                                    </a>
                                @endif
                            </div>
                        @endguest

                        @auth
                            <div class="border-t border-[#edf0e8] p-3">
                                @if ($isPelanggan)
    <a
        href="{{ route('profile.edit') }}"
        class="flex items-center rounded-xl px-3 py-2.5 text-sm font-bold transition {{ request()->routeIs('profile.*') ? 'bg-[#eef4e6] text-[#173c2a]' : 'text-[#173c2a] hover:bg-[#eef4e6]' }}"
    >
        Akun Saya
    </a>

    <a
        href="{{ route('pelanggan.orders.index') }}"
        class="mt-1 flex items-center rounded-xl px-3 py-2.5 text-sm font-bold transition {{ request()->routeIs('pelanggan.orders.*') ? 'bg-[#eef4e6] text-[#173c2a]' : 'text-[#173c2a] hover:bg-[#eef4e6]' }}"
    >
        Pesanan Saya
    </a>

    <a
        href="{{ route('pelanggan.addresses.index') }}"
        class="mt-1 flex items-center rounded-xl px-3 py-2.5 text-sm font-bold transition {{ request()->routeIs('pelanggan.addresses.*') ? 'bg-[#eef4e6] text-[#173c2a]' : 'text-[#173c2a] hover:bg-[#eef4e6]' }}"
    >
        Alamat Saya
    </a>

    <a
        href="{{ route('help') }}"
        class="mt-1 flex items-center rounded-xl px-3 py-2.5 text-sm font-bold text-[#173c2a] transition hover:bg-[#eef4e6]"
    >
        Bantuan
    </a>

@elseif ($dashboardRoute)
                                    <a
                                        href="{{ route($dashboardRoute) }}"
                                        class="flex items-center rounded-xl px-3 py-2.5 text-sm font-bold text-[#173c2a] transition hover:bg-[#eef4e6]"
                                    >
                                        Dashboard
                                    </a>
                                @endif

                                <form
                                    method="POST"
                                    action="{{ route('logout') }}"
                                    class="mt-1"
                                >
                                    @csrf

                                    <button
                                        type="submit"
                                        class="w-full rounded-xl px-3 py-2.5 text-left text-sm font-bold text-[#b9483f] transition hover:bg-[#fff4f2]"
                                    >
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        @endauth
                    </div>
                </details>
            </div>
        </div>
    </div>
</header>