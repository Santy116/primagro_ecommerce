<x-guest-layout>
    <x-slot name="title">Verifikasi Email - PT Primer Agro Lestari</x-slot>

    <div class="text-center">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#eaf1dc] text-[#6f8f2a]">
            <svg
                xmlns="http://www.w3.org/2000/svg"
                class="h-7 w-7"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="1.8"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M3.75 6.75 12 12.75l8.25-6M5.25 5.25h13.5A2.25 2.25 0 0 1 21 7.5v9A2.25 2.25 0 0 1 18.75 18.75H5.25A2.25 2.25 0 0 1 3 16.5v-9a2.25 2.25 0 0 1 2.25-2.25Z"
                />
            </svg>
        </div>

        <p class="mt-5 text-xs font-bold uppercase tracking-[0.16em] text-[#8fb339]">
            Verifikasi Akun
        </p>

        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-[#173c2a]">
            Verifikasi Email Anda
        </h1>

        <p class="mt-2 text-sm font-medium leading-6 text-[#748264]">
            Tautan verifikasi telah dikirim ke
        </p>

        <p class="mt-1 break-all text-sm font-extrabold text-[#173c2a]">
            {{ auth()->user()->email }}
        </p>
    </div>

    @if (session('status') === 'verification-link-sent')
        <div class="mt-5 rounded-xl border border-[#d7e5bd] bg-[#f4f8ec] px-4 py-3">
            <p class="text-xs font-semibold leading-5 text-[#5f7b28]">
                Tautan verifikasi baru telah dikirim. Periksa kotak masuk atau folder spam.
            </p>
        </div>
    @endif

    <div class="mt-6 rounded-xl bg-[#f6f8f2] px-4 py-3">
        <p class="text-xs font-medium leading-5 text-[#718064]">
            Klik tautan pada email untuk mengaktifkan verifikasi akun Anda.
        </p>
    </div>

    <form
        method="POST"
        action="{{ route('verification.send') }}"
        class="mt-5"
    >
        @csrf

        <button
            type="submit"
            class="inline-flex h-11 w-full items-center justify-center rounded-xl bg-[#173c2a] px-5 text-sm font-bold text-white transition hover:bg-[#244f39]"
        >
            Kirim Ulang Email
        </button>
    </form>

    <div class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2">
        <a
            href="{{ route('home') }}"
            class="inline-flex h-10 items-center justify-center rounded-xl border border-[#dbe5cd] bg-white px-4 text-xs font-bold text-[#5d6f50] transition hover:bg-[#f7f9f2]"
        >
            Ke Website
        </a>

        <form
            method="POST"
            action="{{ route('logout') }}"
        >
            @csrf

            <button
                type="submit"
                class="inline-flex h-10 w-full items-center justify-center rounded-xl border border-[#ead8d5] bg-white px-4 text-xs font-bold text-[#b9483f] transition hover:bg-[#fff4f2]"
            >
                Keluar
            </button>
        </form>
    </div>
</x-guest-layout>