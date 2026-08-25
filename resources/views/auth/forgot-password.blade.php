<x-guest-layout>
    <x-slot name="title">Lupa Password - PT Primer Agro Lestari</x-slot>

    <div>
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#8fb339]">
            Pemulihan Akun
        </p>

        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-[#173c2a]">
            Lupa Password?
        </h1>

        <p class="mt-1.5 text-sm font-medium leading-6 text-[#748264]">
            Masukkan email akun Anda. Kami akan mengirimkan tautan untuk membuat password baru.
        </p>
    </div>

    @if (session('status'))
        <div class="mt-5 rounded-xl border border-[#d7e5bd] bg-[#f4f8ec] px-4 py-3">
            <div class="flex items-start gap-3">
                <div class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#dcebbf] text-[#638423]">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-3.5 w-3.5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2.5"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="m5 12 4 4L19 6"
                        />
                    </svg>
                </div>

                <p class="text-xs font-semibold leading-5 text-[#5f7b28]">
                    {{ session('status') }}
                </p>
            </div>
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('password.email') }}"
        class="mt-6"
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
                autocomplete="email"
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

        <button
            type="submit"
            class="mt-5 inline-flex h-11 w-full items-center justify-center rounded-xl bg-[#173c2a] px-5 text-sm font-bold text-white transition hover:bg-[#244f39] focus:outline-none focus:ring-2 focus:ring-[#173c2a]/20"
        >
            Kirim Tautan Reset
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