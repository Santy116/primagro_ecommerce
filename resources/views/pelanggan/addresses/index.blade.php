@extends('layouts.public.app')

@section('title', 'Alamat Saya - PT Primer Agro Lestari')

@section('content')
    <section class="min-h-[70vh] bg-[#f7f9f2] py-8 sm:py-10 lg:py-12">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#8fb339]">
                        Akun Saya
                    </p>

                    <h1 class="mt-2 text-2xl font-extrabold text-[#173c2a] sm:text-3xl">
                        Alamat Saya
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm leading-6 text-[#66735b]">
                        Kelola alamat penerima yang dapat digunakan untuk proses pemesanan.
                    </p>
                </div>

                <div class="rounded-full border border-[#d8e2ca] bg-white px-4 py-2 text-xs font-bold text-[#66735b]">
                    {{ $addresses->count() }} alamat tersimpan
                </div>
            </div>

            @if (session('status'))
                <div class="mb-6 rounded-2xl border border-[#cddcb4] bg-[#eef4e6] px-4 py-3 text-sm font-semibold text-[#35573f]">
                    @if (session('status') === 'address-created')
                        Alamat berhasil ditambahkan.
                    @elseif (session('status') === 'address-updated')
                        Alamat berhasil diperbarui.
                    @elseif (session('status') === 'address-default')
                        Alamat utama berhasil diubah.
                    @elseif (session('status') === 'address-deleted')
                        Alamat berhasil dihapus.
                    @endif
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-[#efc4bf] bg-[#fff4f2] px-4 py-4">
                    <p class="text-sm font-bold text-[#b9483f]">
                        Data alamat belum dapat disimpan.
                    </p>

                    <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-[#9c443b]">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-[360px_minmax(0,1fr)]">
                <aside class="rounded-[1.75rem] border border-[#dfe9c7] bg-white p-5 shadow-sm sm:p-6">
                    <div>
                        <h2 class="text-lg font-extrabold text-[#173c2a]">
                            Tambah Alamat
                        </h2>

                        <p class="mt-1 text-xs leading-5 text-[#7b8c61]">
                            Simpan alamat baru untuk akun Anda.
                        </p>
                    </div>

                    <form
                        method="POST"
                        action="{{ route('pelanggan.addresses.store') }}"
                        class="mt-6 space-y-4"
                    >
                        @csrf

                        <div>
                            <label
                                for="label"
                                class="mb-1.5 block text-sm font-bold text-[#35573f]"
                            >
                                Label Alamat
                            </label>

                            <input
                                id="label"
                                name="label"
                                type="text"
                                value="{{ old('label') }}"
                                placeholder="Contoh: Rumah"
                                maxlength="50"
                                required
                                class="h-11 w-full rounded-xl border border-[#dbe5cd] bg-white px-3.5 text-sm text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                            >
                        </div>

                        <div>
                            <label
                                for="recipient_name"
                                class="mb-1.5 block text-sm font-bold text-[#35573f]"
                            >
                                Nama Penerima
                            </label>

                            <input
                                id="recipient_name"
                                name="recipient_name"
                                type="text"
                                value="{{ old('recipient_name', auth()->user()->name) }}"
                                maxlength="255"
                                required
                                class="h-11 w-full rounded-xl border border-[#dbe5cd] bg-white px-3.5 text-sm text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                            >
                        </div>

                        <div>
                            <label
                                for="phone"
                                class="mb-1.5 block text-sm font-bold text-[#35573f]"
                            >
                                Nomor Telepon
                            </label>

                            <input
                                id="phone"
                                name="phone"
                                type="text"
                                value="{{ old('phone', auth()->user()->phone) }}"
                                placeholder="08xxxxxxxxxx"
                                maxlength="30"
                                required
                                class="h-11 w-full rounded-xl border border-[#dbe5cd] bg-white px-3.5 text-sm text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                            >
                        </div>

                        <div>
                            <label
                                for="address"
                                class="mb-1.5 block text-sm font-bold text-[#35573f]"
                            >
                                Alamat Lengkap
                            </label>

                            <textarea
                                id="address"
                                name="address"
                                rows="5"
                                maxlength="2000"
                                required
                                placeholder="Masukkan alamat lengkap penerima."
                                class="w-full resize-none rounded-xl border border-[#dbe5cd] bg-white px-3.5 py-3 text-sm leading-6 text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                            >{{ old('address') }}</textarea>
                        </div>

                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-[#e2e9d7] bg-[#f7f9f2] p-3">
                            <input
                                type="checkbox"
                                name="is_default"
                                value="1"
                                {{ old('is_default') ? 'checked' : '' }}
                                class="mt-0.5 rounded border-[#cddcb4] text-[#8fb339] focus:ring-[#8fb339]"
                            >

                            <span>
                                <span class="block text-sm font-bold text-[#35573f]">
                                    Jadikan alamat utama
                                </span>

                                <span class="mt-0.5 block text-xs leading-5 text-[#7b8c61]">
                                    Alamat utama akan menjadi pilihan utama akun.
                                </span>
                            </span>
                        </label>

                        <button
                            type="submit"
                            class="inline-flex h-11 w-full items-center justify-center rounded-xl bg-[#8fb339] px-5 text-sm font-bold text-white transition hover:bg-[#789b2f]"
                        >
                            Simpan Alamat
                        </button>
                    </form>
                </aside>

                <div>
                    <div class="mb-4">
                        <h2 class="text-lg font-extrabold text-[#173c2a]">
                            Alamat Tersimpan
                        </h2>

                        <p class="mt-1 text-xs leading-5 text-[#7b8c61]">
                            Alamat utama ditampilkan paling atas.
                        </p>
                    </div>

                    <div class="space-y-4">
                        @forelse ($addresses as $address)
                            <article
                                class="rounded-[1.5rem] border bg-white p-5 shadow-sm transition sm:p-6 {{ $address->is_default ? 'border-[#8fb339]' : 'border-[#dfe9c7]' }}"
                            >
                                <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 class="text-base font-extrabold text-[#173c2a]">
                                                {{ $address->label }}
                                            </h3>

                                            @if ($address->is_default)
                                                <span class="rounded-full bg-[#eaf1dc] px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-[0.08em] text-[#6f8f2a]">
                                                    Utama
                                                </span>
                                            @endif
                                        </div>

                                        <div class="mt-4">
                                            <p class="text-sm font-bold text-[#35573f]">
                                                {{ $address->recipient_name }}
                                            </p>

                                            <p class="mt-1 text-sm text-[#66735b]">
                                                {{ $address->phone }}
                                            </p>

                                            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-[#66735b]">{{ $address->address }}</p>
                                        </div>
                                    </div>

                                    @if (! $address->is_default)
                                        <form
                                            method="POST"
                                            action="{{ route('pelanggan.addresses.default', $address) }}"
                                            class="shrink-0"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="inline-flex h-9 items-center justify-center rounded-xl border border-[#cddcb4] px-3 text-xs font-bold text-[#6f8f2a] transition hover:border-[#8fb339] hover:bg-[#eef4e6]"
                                            >
                                                Jadikan Utama
                                            </button>
                                        </form>
                                    @endif
                                </div>

                                <div class="mt-5 border-t border-[#edf0e8] pt-4">
                                    <details>
                                        <summary class="inline-flex cursor-pointer list-none items-center text-sm font-bold text-[#6f8f2a] transition hover:text-[#173c2a]">
                                            Edit Alamat
                                        </summary>

                                        <form
                                            method="POST"
                                            action="{{ route('pelanggan.addresses.update', $address) }}"
                                            class="mt-5 space-y-4 rounded-2xl bg-[#f7f9f2] p-4"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                                <div>
                                                    <label class="mb-1.5 block text-xs font-bold text-[#35573f]">
                                                        Label Alamat
                                                    </label>

                                                    <input
                                                        name="label"
                                                        type="text"
                                                        value="{{ $address->label }}"
                                                        maxlength="50"
                                                        required
                                                        class="h-10 w-full rounded-xl border border-[#dbe5cd] bg-white px-3 text-sm text-[#173c2a] focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                                                    >
                                                </div>

                                                <div>
                                                    <label class="mb-1.5 block text-xs font-bold text-[#35573f]">
                                                        Nama Penerima
                                                    </label>

                                                    <input
                                                        name="recipient_name"
                                                        type="text"
                                                        value="{{ $address->recipient_name }}"
                                                        maxlength="255"
                                                        required
                                                        class="h-10 w-full rounded-xl border border-[#dbe5cd] bg-white px-3 text-sm text-[#173c2a] focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                                                    >
                                                </div>
                                            </div>

                                            <div>
                                                <label class="mb-1.5 block text-xs font-bold text-[#35573f]">
                                                    Nomor Telepon
                                                </label>

                                                <input
                                                    name="phone"
                                                    type="text"
                                                    value="{{ $address->phone }}"
                                                    maxlength="30"
                                                    required
                                                    class="h-10 w-full rounded-xl border border-[#dbe5cd] bg-white px-3 text-sm text-[#173c2a] focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                                                >
                                            </div>

                                            <div>
                                                <label class="mb-1.5 block text-xs font-bold text-[#35573f]">
                                                    Alamat Lengkap
                                                </label>

                                                <textarea
                                                    name="address"
                                                    rows="4"
                                                    maxlength="2000"
                                                    required
                                                    class="w-full resize-none rounded-xl border border-[#dbe5cd] bg-white px-3 py-2.5 text-sm leading-6 text-[#173c2a] focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                                                >{{ $address->address }}</textarea>
                                            </div>

                                            @if ($address->is_default)
                                                <input
                                                    type="hidden"
                                                    name="is_default"
                                                    value="1"
                                                >
                                            @endif

                                            <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                                                <button
                                                    type="submit"
                                                    class="inline-flex h-10 items-center justify-center rounded-xl bg-[#173c2a] px-5 text-sm font-bold text-white transition hover:bg-[#254832]"
                                                >
                                                    Simpan Perubahan
                                                </button>
                                            </div>
                                        </form>
                                    </details>

                                    <form
                                        method="POST"
                                        action="{{ route('pelanggan.addresses.destroy', $address) }}"
                                        class="mt-3"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus alamat ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="text-sm font-bold text-[#b9483f] transition hover:text-[#8e342e]"
                                        >
                                            Hapus Alamat
                                        </button>
                                    </form>
                                </div>
                            </article>
                        @empty
                            <div class="rounded-[1.5rem] border border-dashed border-[#cddcb4] bg-white px-6 py-12 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#eef4e6] text-[#8fb339]">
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
                                            d="M12 21s6-5.25 6-11a6 6 0 1 0-12 0c0 5.75 6 11 6 11Z"
                                        />
                                        <circle cx="12" cy="10" r="2" />
                                    </svg>
                                </div>

                                <h3 class="mt-4 text-base font-extrabold text-[#173c2a]">
                                    Belum ada alamat tersimpan
                                </h3>

                                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-[#7b8c61]">
                                    Tambahkan alamat pertama Anda melalui formulir di halaman ini.
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection