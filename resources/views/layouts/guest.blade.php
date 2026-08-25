<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'PT Primer Agro Lestari' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#f5f8f0] text-[#173c2a] antialiased">
    <main class="min-h-screen lg:grid lg:grid-cols-[0.9fr_1.1fr]">
        <section class="relative hidden overflow-hidden bg-[#173c2a] lg:flex lg:min-h-screen lg:flex-col lg:justify-between lg:p-12">
            <div class="absolute -left-24 top-20 h-72 w-72 rounded-full bg-[#8fb339]/10"></div>
            <div class="absolute -bottom-32 -right-20 h-96 w-96 rounded-full bg-white/5"></div>

            <a
                href="{{ route('home') }}"
                class="relative z-10 inline-flex w-fit items-center"
            >
                <div class="rounded-2xl bg-white px-5 py-3 shadow-sm">
                    <img
                        src="{{ asset('images/logo/primagro-logo.png') }}"
                        alt="PT Primer Agro Lestari"
                        class="h-14 w-auto object-contain"
                    >
                </div>
            </a>

            <div class="relative z-10 max-w-lg py-12">
                <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#b9d271]">
                    PT Primer Agro Lestari
                </p>

                <h1 class="mt-4 text-4xl font-extrabold leading-tight text-white">
                    Agribisnis berkualitas untuk pasar yang lebih luas.
                </h1>

                <p class="mt-4 max-w-md text-sm font-medium leading-7 text-white/70">
                    Akses akun Anda untuk berbelanja, mengelola profil, serta mengikuti informasi pesanan dan pembayaran.
                </p>

                <div class="mt-8 flex flex-wrap gap-2">
                    <span class="rounded-full border border-white/15 bg-white/10 px-4 py-2 text-xs font-semibold text-white/85">
                        Citronella Oil
                    </span>

                    <span class="rounded-full border border-white/15 bg-white/10 px-4 py-2 text-xs font-semibold text-white/85">
                        Agribisnis
                    </span>

                    <span class="rounded-full border border-white/15 bg-white/10 px-4 py-2 text-xs font-semibold text-white/85">
                        PT Primer Agro Lestari
                    </span>
                </div>
            </div>

            <p class="relative z-10 text-xs font-medium text-white/45">
                © {{ now()->year }} PT Primer Agro Lestari
            </p>
        </section>

        <section class="flex min-h-screen items-center justify-center px-4 py-6 sm:px-6 sm:py-10 lg:px-10">
            <div class="w-full max-w-[460px]">
                <div class="mb-6 flex justify-center lg:hidden">
                    <a
                        href="{{ route('home') }}"
                        class="inline-flex items-center"
                    >
                        <img
                            src="{{ asset('images/logo/primagro-logo.png') }}"
                            alt="PT Primer Agro Lestari"
                            class="h-14 w-auto object-contain sm:h-16"
                        >
                    </a>
                </div>

                <div class="rounded-[1.5rem] border border-[#dfe8d2] bg-white p-5 shadow-sm sm:p-7">
                    {{ $slot }}
                </div>

                <div class="mt-5 text-center">
                    <a
                        href="{{ route('home') }}"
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

                        Kembali ke website
                    </a>
                </div>
            </div>
        </section>
    </main>
</body>
</html>