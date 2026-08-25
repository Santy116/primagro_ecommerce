<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard Admin - PT Primer Agro Lestari')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo/favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#eef4e6] text-[#173c2a] antialiased">
    @php
        $logoUrl = asset('images/logo/primagro-logo.png');
        $user = auth()->user();

    $menus = [
        [
            'label' => 'Dashboard',
            'href' => route('admin.dashboard'),
            'icon' => 'dashboard',
            'active' => request()->routeIs('admin.dashboard'),
        ],
        [
            'label' => 'Kelola Produk',
            'href' => route('admin.products.index'),
            'icon' => 'product',
            'active' => request()->routeIs('admin.products.*'),
        ],
        [
            'label' => 'Kategori',
            'href' => route('admin.categories.index'),
            'icon' => 'category',
            'active' => request()->routeIs('admin.categories.*'),
        ],
        [
            'label' => 'Stok',
            'href' => route('admin.stocks.index'),
            'icon' => 'stock',
            'active' => request()->routeIs('admin.stocks.*'),
        ],
        [
            'label' => 'Pesanan',
            'href' => route('admin.orders.index'),
            'icon' => 'order',
            'active' => request()->routeIs('admin.orders.*'),
        ],
        [
            'label' => 'Pengguna',
            'href' => route('admin.users.index'),
            'icon' => 'users',
            'active' => request()->routeIs('admin.users.*'),
        ],
        [
            'label' => 'Artikel',
            'href' => route('admin.articles.index'),
            'icon' => 'article',
            'active' => request()->routeIs('admin.articles.*'),
        ],
        [
            'label' => 'Galeri',
            'href' => route('admin.galleries.index'),
            'icon' => 'gallery',
            'active' => request()->routeIs('admin.galleries.*'),
        ],
        [
            'label' => 'Laporan',
            'href' => route('admin.reports.index'),
            'icon' => 'report',
            'active' => request()->routeIs('admin.reports.*'),
        ],
        [
            'label' => 'Profil',
            'href' => route('profile.edit'),
            'icon' => 'profile',
            'active' => request()->routeIs('profile.*'),
        ],
    ];
    @endphp

    <div x-data="{ sidebarOpen: true }" class="min-h-screen">
        <header class="sticky top-0 z-50 border-b border-[#dbe5cd] bg-white">
            <div class="flex h-18 items-center justify-between gap-4 px-5 py-3 sm:px-6 lg:px-8">
                <div class="flex items-center gap-4">
                    <details class="relative lg:hidden">
                        <summary class="flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-xl border border-[#dbe5cd] text-[#173c2a] transition hover:bg-[#f7f9f2]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                            </svg>
                        </summary>

                        <div class="absolute left-0 top-12 z-50 w-72 rounded-2xl border border-[#dbe5cd] bg-white p-3 shadow-xl">
                            <div class="grid gap-2">
                                @foreach ($menus as $menu)
                                    <a
                                        href="{{ $menu['href'] }}"
                                        class="rounded-xl px-4 py-3 text-sm font-semibold {{ $menu['active'] ? 'bg-[#173c2a] text-white' : 'text-[#35573f] hover:bg-[#eaf1dc]' }}"
                                    >
                                        {{ $menu['label'] }}
                                    </a>
                                @endforeach

                                <div class="my-1 border-t border-[#e4ead7]"></div>

                                <a href="{{ route('home') }}" class="rounded-xl px-4 py-3 text-sm font-semibold text-[#35573f] hover:bg-[#eaf1dc]">
                                    Lihat Website
                                </a>
                                <a
                                    href="{{ route('help') }}"
                                    class="rounded-xl px-4 py-3 text-sm font-semibold text-[#35573f] hover:bg-[#eaf1dc]"
                                >
                                    Bantuan
                                </a>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full rounded-xl px-4 py-3 text-left text-sm font-semibold text-[#b9483f] hover:bg-[#fff4f2]">
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </details>

                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center">
                        <img
                            src="{{ $logoUrl }}"
                            alt="PT Primer Agro Lestari"
                            class="h-12 w-auto max-w-[200px] object-contain"
                        >
                    </a>
                </div>

                <div class="flex items-center gap-3">
<a
    href="{{ route('help') }}"
    title="Bantuan"
    class="hidden h-10 w-10 items-center justify-center rounded-xl border border-[#dbe5cd] text-[#173c2a] transition hover:bg-[#f7f9f2] sm:inline-flex"
>
    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 9a2.5 2.5 0 1 1 3.9 2.1c-.9.6-1.4 1.1-1.4 2.4v.3" />
        <circle cx="12" cy="18" r=".7" />
        <circle cx="12" cy="12" r="9" />
    </svg>
</a>
<x-notification-dropdown />

                    <details class="relative">
                        <summary class="flex cursor-pointer list-none items-center gap-3 rounded-2xl border border-[#dbe5cd] bg-white px-3 py-2 transition hover:bg-[#f7f9f2]">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#8fb339] text-sm font-bold text-white">
                                {{ strtoupper(substr($user?->name ?? 'A', 0, 1)) }}
                            </div>

                            <div class="hidden min-w-0 text-left sm:block">
                                <p class="max-w-[170px] truncate text-sm font-bold text-[#173c2a]">
                                    {{ $user?->name ?? 'Admin' }}
                                </p>
                                <p class="max-w-[190px] truncate text-xs text-[#7b8c61]">
                                    {{ $user?->email ?? 'admin@primagro.test' }}
                                </p>
                            </div>

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#7b8c61]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                            </svg>
                        </summary>

                        <div class="absolute right-0 top-14 z-50 w-64 overflow-hidden rounded-2xl border border-[#dbe5cd] bg-white shadow-xl">
                            <div class="border-b border-[#e4ead7] bg-[#f7f9f2] px-4 py-3">
                                <p class="truncate text-sm font-bold text-[#173c2a]">
                                    {{ $user?->name ?? 'Admin' }}
                                </p>
                                <p class="truncate text-xs text-[#7b8c61]">
                                    {{ $user?->email ?? 'admin@primagro.test' }}
                                </p>
                            </div>

                            <div class="grid gap-1 p-2">
                                <a
                                    href="{{ route('profile.edit') }}"
                                    class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-[#5d6f50] transition hover:bg-[#eaf1dc] hover:text-[#173c2a]"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#8fb339]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 7.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />
                                    </svg>
                                    Profil
                                </a>

                                <a
                                    href="{{ route('home') }}"
                                    class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-[#5d6f50] transition hover:bg-[#eaf1dc] hover:text-[#173c2a]"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#8fb339]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 12 12 4l8.5 8M5.5 10.5V20h13v-9.5" />
                                    </svg>
                                    Lihat Website
                                </a>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-semibold text-[#b9483f] transition hover:bg-[#fff4f2]"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.5 8V6.5A2.5 2.5 0 0 0 13 4H6.5A2.5 2.5 0 0 0 4 6.5v11A2.5 2.5 0 0 0 6.5 20H13a2.5 2.5 0 0 0 2.5-2.5V16M10 12h10m0 0-3-3m3 3-3 3" />
                                        </svg>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </details>
                </div>
            </div>
        </header>

        <div class="flex">
            <aside
                class="sticky top-[72px] hidden h-[calc(100vh-72px)] shrink-0 border-r border-[#dbe5cd] bg-[#f4f8ee] transition-all duration-300 lg:block"
                :class="sidebarOpen ? 'w-72' : 'w-20'"
            >
                <button
                    type="button"
                    @click="sidebarOpen = !sidebarOpen"
                    class="absolute -right-4 top-5 z-20 flex h-8 w-8 items-center justify-center rounded-full border border-[#dbe5cd] bg-white text-[#173c2a] shadow-sm transition hover:bg-[#eaf1dc]"
                    title="Tutup/Buka Sidebar"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4 transition"
                        :class="sidebarOpen ? 'rotate-180' : ''"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2.2"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 6 6 6-6 6" />
                    </svg>
                </button>

                <div class="flex h-full flex-col px-4 py-3">
                    <nav class="grid gap-1">
                        @foreach ($menus as $menu)
                            <a
                                href="{{ $menu['href'] }}"
                                class="group flex items-center gap-3 rounded-2xl px-3 py-2 text-sm font-semibold transition {{ $menu['active'] ? 'bg-[#173c2a] text-white shadow-sm' : 'text-[#35573f] hover:bg-white hover:text-[#173c2a]' }}"
                                :class="sidebarOpen ? 'justify-start' : 'justify-center'"
                                title="{{ $menu['label'] }}"
                            >
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl {{ $menu['active'] ? 'bg-white/15 text-white' : 'bg-white text-[#173c2a] group-hover:bg-[#eaf1dc]' }}">
                                    @if ($menu['icon'] === 'dashboard')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 13h7V4H4v9Zm9 7h7V4h-7v16ZM4 20h7v-5H4v5Z" />
                                        </svg>
                                    @elseif ($menu['icon'] === 'product')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7.5 12 3 4 7.5m16 0L12 12m8-4.5v9L12 21m0-9L4 7.5m8 4.5v9M4 7.5v9L12 21" />
                                        </svg>
                                    @elseif ($menu['icon'] === 'category')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6.5A2.5 2.5 0 0 1 6.5 4h3A2.5 2.5 0 0 1 12 6.5v3A2.5 2.5 0 0 1 9.5 12h-3A2.5 2.5 0 0 1 4 9.5v-3ZM14 6.5A2.5 2.5 0 0 1 16.5 4h1A2.5 2.5 0 0 1 20 6.5v1A2.5 2.5 0 0 1 17.5 10h-1A2.5 2.5 0 0 1 14 7.5v-1ZM14 15.5A2.5 2.5 0 0 1 16.5 13h1A2.5 2.5 0 0 1 20 15.5v1A2.5 2.5 0 0 1 17.5 19h-1A2.5 2.5 0 0 1 14 16.5v-1ZM4 16.5A2.5 2.5 0 0 1 6.5 14h3a2.5 2.5 0 0 1 0 5h-3A2.5 2.5 0 0 1 4 16.5Z" />
                                        </svg>
                                    @elseif ($menu['icon'] === 'stock')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M6 7v12h12V7M9 11h6M9 15h6M8 7V5h8v2" />
                                        </svg>
                                    @elseif ($menu['icon'] === 'order')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 4h12v16l-2-1.2-2 1.2-2-1.2-2 1.2-2-1.2L6 20V4Zm3 5h6m-6 4h6m-6 4h3" />
                                        </svg>
                                    @elseif ($menu['icon'] === 'report')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 20V10m7 10V4m7 16v-7" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 20.5h17" />
                                        </svg>
                                    @elseif ($menu['icon'] === 'users')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 7.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />
                                        </svg>
                                    @elseif ($menu['icon'] === 'gallery')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16.5V7.5A2.5 2.5 0 0 1 6.5 5h11A2.5 2.5 0 0 1 20 7.5v9A2.5 2.5 0 0 1 17.5 19h-11A2.5 2.5 0 0 1 4 16.5Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m4 15 4.2-4.2a1.5 1.5 0 0 1 2.1 0L14.5 15m-2-2 1.2-1.2a1.5 1.5 0 0 1 2.1 0L20 16" />
                                        </svg>
                                    @elseif ($menu['icon'] === 'profile')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 7.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />
                                        </svg>
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 5.75A2.75 2.75 0 0 1 7.75 3h8.5A2.75 2.75 0 0 1 19 5.75v12.5A2.75 2.75 0 0 1 16.25 21h-8.5A2.75 2.75 0 0 1 5 18.25V5.75Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 8h8M8 12h8M8 16h5" />
                                        </svg>
                                    @endif
                                </span>

                                <span x-show="sidebarOpen" x-transition class="truncate">
                                    {{ $menu['label'] }}
                                </span>
                            </a>
                        @endforeach
                    </nav>

                    <div class="mt-2 grid gap-1 border-t border-[#dbe5cd] pt-2">
                        <a
                            href="{{ route('home') }}"
                            class="group flex items-center gap-3 rounded-2xl px-3 py-2 text-sm font-semibold text-[#35573f] transition hover:bg-white hover:text-[#173c2a]"
                            :class="sidebarOpen ? 'justify-start' : 'justify-center'"
                            title="Lihat Website"
                        >
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white text-[#173c2a] group-hover:bg-[#eaf1dc]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 12 12 4l8.5 8M5.5 10.5V20h13v-9.5" />
                                </svg>
                            </span>

                            <span x-show="sidebarOpen" x-transition class="truncate">
                                Lihat Website
                            </span>
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button
                                type="submit"
                                class="group flex w-full items-center gap-3 rounded-2xl px-3 py-2 text-sm font-semibold text-[#b9483f] transition hover:bg-[#fff4f2]"
                                :class="sidebarOpen ? 'justify-start' : 'justify-center'"
                                title="Keluar"
                            >
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white text-[#b9483f]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.5 8V6.5A2.5 2.5 0 0 0 13 4H6.5A2.5 2.5 0 0 0 4 6.5v11A2.5 2.5 0 0 0 6.5 20H13a2.5 2.5 0 0 0 2.5-2.5V16M10 12h10m0 0-3-3m3 3-3 3" />
                                    </svg>
                                </span>

                                <span x-show="sidebarOpen" x-transition class="truncate">
                                    Keluar
                                </span>
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <main class="min-w-0 flex-1 px-5 py-6 sm:px-6 lg:px-8">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>