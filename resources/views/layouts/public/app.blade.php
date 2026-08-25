<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'PT Primer Agro Lestari')</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo/primagro-logo.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/logo/primagro-logo.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f9f2] text-[#173c2a] antialiased">
    <div class="flex min-h-screen flex-col">
        <x-public.navbar />

        <main class="flex-1">
            @yield('content')
        </main>

        <x-public.footer />
    </div>
</body>
</html>