<x-guest-layout>
    <x-slot:title>Daftar - PT Primer Agro Lestari</x-slot:title>

    <div>
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#8fb339]">
            Buat Akun
        </p>

        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-[#173c2a]">
            Daftar sebagai Pelanggan
        </h1>

        <p class="mt-1.5 text-sm font-medium leading-6 text-[#748264]">
            Buat akun untuk mulai berbelanja di PT Primer Agro Lestari.
        </p>
    </div>

    <form
        method="POST"
        action="{{ route('register') }}"
        class="mt-6 space-y-4"
    >
        @csrf

        <div>
            <label
                for="name"
                class="mb-1.5 block text-xs font-bold text-[#35573f]"
            >
                Nama Lengkap
            </label>

            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name') }}"
                autocomplete="name"
                placeholder="Nama lengkap"
                required
                autofocus
                class="h-11 w-full rounded-xl border border-[#cedbbd] bg-white px-3.5 text-sm text-[#173c2a] outline-none transition placeholder:text-[#a3ae9a] focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
            >

            @error('name')
                <p class="mt-1.5 text-xs font-semibold text-[#b9483f]">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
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
                    class="h-11 w-full rounded-xl border border-[#cedbbd] bg-white px-3.5 text-sm text-[#173c2a] outline-none transition placeholder:text-[#a3ae9a] focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                >

                @error('email')
                    <p class="mt-1.5 text-xs font-semibold text-[#b9483f]">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div>
                <label
                    for="phone"
                    class="mb-1.5 block text-xs font-bold text-[#35573f]"
                >
                    Nomor Telepon
                    <span class="font-medium text-[#9aa490]">
                        (Opsional)
                    </span>
                </label>

                <input
                    id="phone"
                    name="phone"
                    type="tel"
                    value="{{ old('phone') }}"
                    autocomplete="tel"
                    placeholder="081234567890"
                    class="h-11 w-full rounded-xl border border-[#cedbbd] bg-white px-3.5 text-sm text-[#173c2a] outline-none transition placeholder:text-[#a3ae9a] focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                >

                @error('phone')
                    <p class="mt-1.5 text-xs font-semibold text-[#b9483f]">
                        {{ $message }}
                    </p>
                @enderror
            </div>
        </div>

        <div>
            <label
                for="password"
                class="mb-1.5 block text-xs font-bold text-[#35573f]"
            >
                Password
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
                Konfirmasi Password
            </label>

            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                placeholder="Ulangi password"
                required
                class="h-11 w-full rounded-xl border border-[#cedbbd] bg-white px-3.5 text-sm text-[#173c2a] outline-none transition placeholder:text-[#a3ae9a] focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
            >
        </div>

        <button
            type="submit"
            class="inline-flex h-11 w-full items-center justify-center rounded-xl bg-[#173c2a] px-5 text-sm font-bold text-white transition hover:bg-[#244f39] focus:outline-none focus:ring-2 focus:ring-[#173c2a]/20"
        >
            Daftar
        </button>
    </form>

    <div class="mt-6 border-t border-[#edf0e8] pt-5 text-center">
        <p class="text-sm font-medium text-[#748264]">
            Sudah punya akun?

            <a
                href="{{ route('login') }}"
                class="font-bold text-[#6f8f2a] transition hover:text-[#173c2a]"
            >
                Masuk
            </a>
        </p>
    </div>
</x-guest-layout>