@extends('layouts.admin.app')

@section('title', 'Kelola Stok - Admin Panel')
@section('page_title', 'Kelola Stok')

@section('content')
    @php
        $product = $stock->product;

        $isLow = (int) $stock->quantity
            <= (int) $stock->minimum_stock;

        $imagePath = $product?->main_image;

        $imageUrl = $imagePath && file_exists(public_path($imagePath))
            ? asset($imagePath)
            : null;
    @endphp

    <x-admin.page-header
        title="Kelola Stok"
        subtitle="Kelola perubahan stok dengan riwayat yang dapat ditelusuri."
        :back-href="route('admin.stocks.index')"
    />

    @if ($errors->any())
        <x-admin.alert type="error">
            Data belum valid. Periksa kembali perubahan stok.
        </x-admin.alert>
    @endif

    <form
        method="POST"
        action="{{ route('admin.stocks.update', $stock) }}"
        class="grid w-full grid-cols-1 gap-6 lg:grid-cols-5"
    >
        @csrf
        @method('PUT')

        <div class="lg:col-span-3">
            <x-admin.card title="Perubahan Stok" class="h-full">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <x-admin.form.select
                        label="Tipe Perubahan"
                        name="type"
                        required
                    >
                        <option
                            value="masuk"
                            {{ old('type', 'masuk') === 'masuk' ? 'selected' : '' }}
                        >
                            Stok Masuk
                        </option>

                        <option
                            value="keluar"
                            {{ old('type') === 'keluar' ? 'selected' : '' }}
                        >
                            Stok Keluar
                        </option>

                        <option
                            value="penyesuaian"
                            {{ old('type') === 'penyesuaian' ? 'selected' : '' }}
                        >
                            Penyesuaian Total
                        </option>
                    </x-admin.form.select>

                    <div>
                        <x-admin.form.input
                            label="Jumlah"
                            name="quantity"
                            type="number"
                            :value="old('quantity', 0)"
                            min="0"
                            step="1"
                            required
                        />

                        <p class="mt-1.5 text-xs font-semibold leading-5 text-[#7b8c61]">
                            Masuk/keluar menggunakan jumlah perubahan.
                            Penyesuaian menggunakan jumlah stok akhir.
                        </p>
                    </div>

                    <x-admin.form.input
                        label="Stok Minimum"
                        name="minimum_stock"
                        type="number"
                        :value="old('minimum_stock', $stock->minimum_stock)"
                        min="0"
                        step="1"
                        required
                    />

                    <div>
                        <x-admin.form.input
                            label="Tanggal"
                            name="movement_date"
                            type="date"
                            :value="old('movement_date', now()->toDateString())"
                            :max="now()->toDateString()"
                            required
                        />

                        <p class="mt-1.5 text-xs font-semibold text-[#7b8c61]">
                            Tanggal tidak boleh melebihi hari ini.
                        </p>
                    </div>
                </div>

                <div class="mt-4">
                    <x-admin.form.textarea
                        label="Catatan / Alasan"
                        name="note"
                        rows="4"
                        placeholder="Contoh: Penambahan stok dari hasil produksi tanggal 16 Agustus 2026"
                    />

                    <p class="mt-1.5 text-xs font-semibold leading-5 text-[#7b8c61]">
                        Wajib diisi apabila jumlah stok berubah.
                        Gunakan alasan yang jelas dan dapat dipertanggungjawabkan.
                    </p>
                </div>

                <div class="mt-5 rounded-2xl border border-[#dfe9c7] bg-[#f7f9f2] p-4">
                    <p class="text-xs font-bold uppercase tracking-wide text-[#5d6f50]">
                        Aturan Perubahan
                    </p>

                    <div class="mt-3 grid gap-2 text-xs font-semibold leading-5 text-[#5d6f50]">
                        <p>
                            <span class="font-bold text-[#173c2a]">
                                Stok Masuk
                            </span>
                            — jumlah akan ditambahkan ke stok saat ini.
                        </p>

                        <p>
                            <span class="font-bold text-[#173c2a]">
                                Stok Keluar
                            </span>
                            — jumlah akan dikurangi dan tidak boleh melebihi stok tersedia.
                        </p>

                        <p>
                            <span class="font-bold text-[#173c2a]">
                                Penyesuaian Total
                            </span>
                            — jumlah yang dimasukkan menjadi nilai stok akhir.
                        </p>

                        <p>
                            Setiap perubahan jumlah stok akan menghasilkan
                            riwayat pergerakan dan audit aktivitas.
                        </p>
                    </div>
                </div>
            </x-admin.card>
        </div>

        <div class="lg:col-span-2">
            <div class="space-y-5">
                <x-admin.card title="Ringkasan Produk">
                    <div class="rounded-[1.5rem] border border-[#dfe9c7] bg-[#f7f9f2] p-4">
                        <div class="flex h-52 w-full items-center justify-center rounded-[1.2rem] bg-white">
                            @if ($imageUrl)
                                <img
                                    src="{{ $imageUrl }}"
                                    alt="{{ $product?->name }}"
                                    class="max-h-44 max-w-full object-contain p-4"
                                >
                            @else
                                <div class="flex flex-col items-center justify-center text-center">
                                    <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-[#eaf1dc] text-[#8fb339]">
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="h-6 w-6"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M20 7.5 12 3 4 7.5m16 0L12 12m8-4.5v9L12 21m0-9L4 7.5m8 4.5v9M4 7.5v9L12 21"
                                            />
                                        </svg>
                                    </div>

                                    <p class="text-sm font-bold text-[#173c2a]">
                                        Tidak ada gambar
                                    </p>
                                </div>
                            @endif
                        </div>

                        <div class="mt-4">
                            <p class="line-clamp-2 text-base font-bold text-[#173c2a]">
                                {{ $product?->name ?? 'Produk tidak ditemukan' }}
                            </p>

                            <p class="mt-1 text-sm font-semibold text-[#7b8c61]">
                                {{ $product?->code ?? '-' }}
                                ·
                                {{ $product?->category?->name ?? '-' }}
                            </p>

                            <div class="mt-4 grid grid-cols-2 gap-3">
                                <div class="rounded-2xl bg-white p-4">
                                    <p class="text-xs font-bold uppercase tracking-wider text-[#7b8c61]">
                                        Stok Saat Ini
                                    </p>

                                    <p class="mt-1 text-2xl font-bold text-[#173c2a]">
                                        {{ $stock->quantity }}
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-white p-4">
                                    <p class="text-xs font-bold uppercase tracking-wider text-[#7b8c61]">
                                        Minimum
                                    </p>

                                    <p class="mt-1 text-2xl font-bold text-[#173c2a]">
                                        {{ $stock->minimum_stock }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-3">
                                @if ($isLow)
                                    <span class="rounded-full bg-[#fff8e6] px-3 py-1 text-xs font-bold text-[#9a6b13]">
                                        Stok Menipis
                                    </span>
                                @else
                                    <span class="rounded-full bg-[#eaf1dc] px-3 py-1 text-xs font-bold text-[#6f8f2a]">
                                        Stok Aman
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </x-admin.card>

                <x-admin.card>
                    <x-admin.button.primary
                        type="submit"
                        class="w-full"
                    >
                        Simpan Perubahan Stok
                    </x-admin.button.primary>

                    <x-admin.button.secondary
                        :href="route('admin.stocks.index')"
                        class="mt-3 w-full"
                    >
                        Batal
                    </x-admin.button.secondary>
                </x-admin.card>

                <x-admin.card title="Riwayat Terakhir">
                    <div class="space-y-3">
                        @forelse ($movements as $movement)
                            <div class="rounded-2xl border border-[#e4ead7] bg-[#f7f9f2] p-3">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="rounded-full bg-white px-3 py-1 text-xs font-bold text-[#173c2a]">
                                        {{ ucfirst($movement->type) }}
                                    </span>

                                    <span class="text-xs font-semibold text-[#7b8c61]">
                                        {{ \Carbon\Carbon::parse($movement->movement_date)->format('d M Y') }}
                                    </span>
                                </div>

                                <p class="mt-2 text-sm font-bold text-[#173c2a]">
                                    Jumlah: {{ $movement->quantity }}
                                </p>

                                <p class="mt-1 text-xs font-semibold text-[#5d6f50]">
                                    Oleh:
                                    {{ $movement->user?->name ?? 'Sistem' }}
                                </p>

                                @if ($movement->note)
                                    <p class="mt-1 text-xs font-medium leading-5 text-[#7b8c61]">
                                        {{ $movement->note }}
                                    </p>
                                @endif
                            </div>
                        @empty
                            <div class="rounded-2xl border border-dashed border-[#dbe5cd] p-4 text-center">
                                <p class="text-sm font-medium text-[#7b8c61]">
                                    Belum ada riwayat stok.
                                </p>
                            </div>
                        @endforelse
                    </div>
                </x-admin.card>
            </div>
        </div>
    </form>
@endsection