<x-guest-layout>
    <x-slot:title>Masuk - PT Primer Agro Lestari</x-slot:title>

    <div>
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#8fb339]">
            Selamat Datang
        </p>

        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-[#173c2a]">
            Masuk ke Akun
        </h1>

        <p class="mt-1.5 text-sm font-medium leading-6 text-[#748264]">
            Masukkan email dan password untuk melanjutkan.
        </p>
    </div>

    @if (session('status'))
        <div class="mt-5 rounded-xl border border-[#d7e5bd] bg-[#f4f8ec] px-4 py-3 text-xs font-semibold text-[#5f7b28]">
            {{ session('status') }}
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('login') }}"
        class="mt-6 space-y-4"
    >
        @csrf

        <div>
            <label
                for="email"
                class="mb-1.5 block text-xs font-bold text-[#35573f]"
            >
                Email
            </label>

            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                autocomplete="username"
                placeholder="nama@email.com"
                required
                autofocus
                class="h-11 w-full rounded-xl border border-[#cedbbd] bg-white px-3.5 text-sm text-[#173c2a] outline-none transition placeholder:text-[#a3ae9a] focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
            >

            @error('email')
                <p class="mt-1.5 text-xs font-semibold text-[#b9483f]">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div>
            <div class="mb-1.5 flex items-center justify-between gap-3">
                <label
                    for="password"
                    class="block text-xs font-bold text-[#35573f]"
                >
                    Password
                </label>

                @if (Route::has('password.request'))
                    <a
                        href="{{ route('password.request') }}"
                        class="text-xs font-bold text-[#6f8f2a] transition hover:text-[#173c2a]"
                    >
                        Lupa password?
                    </a>
                @endif
            </div>

            <input
                id="password"
                name="password"
                type="password"
                autocomplete="current-password"
                placeholder="Masukkan password"
                required
                class="h-11 w-full rounded-xl border border-[#cedbbd] bg-white px-3.5 text-sm text-[#173c2a] outline-none transition placeholder:text-[#a3ae9a] focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
            >

            @error('password')
                <p class="mt-1.5 text-xs font-semibold text-[#b9483f]">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <label class="flex w-fit cursor-pointer items-center gap-2.5">
            <input
                id="remember"
                name="remember"
                type="checkbox"
                value="1"
                class="h-4 w-4 rounded border-[#bacaa6] text-[#8fb339] focus:ring-[#8fb339]"
                {{ old('remember') ? 'checked' : '' }}
            >

            <span class="text-xs font-semibold text-[#66735b]">
                Ingat saya
            </span>
        </label>

        <button
            type="submit"
            class="inline-flex h-11 w-full items-center justify-center rounded-xl bg-[#173c2a] px-5 text-sm font-bold text-white transition hover:bg-[#244f39] focus:outline-none focus:ring-2 focus:ring-[#173c2a]/20"
        >
            Masuk
        </button>
    </form>

    <div class="mt-6 border-t border-[#edf0e8] pt-5 text-center">
        <p class="text-sm font-medium text-[#748264]">
            Belum punya akun?

            <a
                href="{{ route('register') }}"
                class="font-bold text-[#6f8f2a] transition hover:text-[#173c2a]"
            >
                Daftar
            </a>
        </p>
    </div>
</x-guest-layout>