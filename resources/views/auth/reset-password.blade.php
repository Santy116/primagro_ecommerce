<x-guest-layout>
    <x-slot name="title">Reset Password - PT Primer Agro Lestari</x-slot>

    <div>
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#8fb339]">
            Keamanan Akun
        </p>

        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-[#173c2a]">
            Buat Password Baru
        </h1>

        <p class="mt-1.5 text-sm font-medium leading-6 text-[#748264]">
            Masukkan password baru untuk memulihkan akses ke akun Anda.
        </p>
    </div>

    <form
        method="POST"
        action="{{ route('password.store') }}"
        class="mt-6 space-y-4"
    >
        @csrf

        <input
            type="hidden"
            name="token"
            value="{{ $request->route('token') }}"
        >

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
                value="{{ old('email', $request->email) }}"
                autocomplete="username"
                required
                autofocus
                class="h-11 w-full rounded-xl border border-[#cedbbd] bg-[#f8faf5] px-3.5 text-sm text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
            >

            @error('email')
                <p class="mt-1.5 text-xs font-semibold text-[#b9483f]">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div>
            <label
                for="password"
                class="mb-1.5 block text-xs font-bold text-[#35573f]"
            >
                Password Baru
            </label>

            <input
                id="password"
                name="password"
                type="password"
                autocomplete="new-password"
                placeholder="Minimal 8 karakter"
                required
                class="h-11 w-full rounded-xl border border-[#cedbbd] bg-white px-3.5 text-sm text-[#173c2a] outline-none transition placeholder:text-[#a3ae9a] focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
            >

            @error('password')
                <p class="mt-1.5 text-xs font-semibold text-[#b9483f]">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div>
            <label
                for="password_confirmation"
                class="mb-1.5 block text-xs font-bold text-[#35573f]"
            >
                Konfirmasi Password Baru
            </label>

            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                placeholder="Ulangi password baru"
                required
                class="h-11 w-full rounded-xl border border-[#cedbbd] bg-white px-3.5 text-sm text-[#173c2a] outline-none transition placeholder:text-[#a3ae9a] focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
            >
        </div>

        <div class="rounded-xl bg-[#f5f8ef] px-3.5 py-3">
            <p class="text-xs font-medium leading-5 text-[#718064]">
                Gunakan password yang sulit ditebak dan berbeda dari password akun lainnya.
            </p>
        </div>

        <button
            type="submit"
            class="inline-flex h-11 w-full items-center justify-center rounded-xl bg-[#173c2a] px-5 text-sm font-bold text-white transition hover:bg-[#244f39] focus:outline-none focus:ring-2 focus:ring-[#173c2a]/20"
        >
            Reset Password
        </button>
    </form>

    <div class="mt-6 border-t border-[#edf0e8] pt-5 text-center">
        <a
            href="{{ route('login') }}"
            class="inline-flex items-center gap-1.5 text-sm font-bold text-[#6f8f2a] transition hover:text-[#173c2a]"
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

            Kembali ke Login
        </a>
    </div>
</x-guest-layout>