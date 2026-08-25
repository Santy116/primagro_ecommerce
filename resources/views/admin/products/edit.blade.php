@extends('layouts.admin.app')

@section('title', 'Edit Produk - Admin Panel')
@section('page_title', 'Edit Produk')

@section('content')
    @php
        $imagePath = $product->main_image;

        $imageUrl = $imagePath && file_exists(public_path($imagePath))
            ? asset($imagePath)
            : null;

        $stock = $product->stock;

        $isLow = $stock
            ? (int) $stock->quantity <= (int) $stock->minimum_stock
            : true;
    @endphp

    <x-admin.page-header
        title="Edit Produk"
        subtitle="Perbarui informasi produk."
        :back-href="route('admin.products.index')"
    />

    @if ($errors->any())
        <x-admin.alert type="error">
            Data belum valid. Periksa kembali form produk.
        </x-admin.alert>
    @endif

    <form
        method="POST"
        action="{{ route('admin.products.update', $product) }}"
        enctype="multipart/form-data"
        class="grid w-full grid-cols-1 gap-6 lg:grid-cols-5"
    >
        @csrf
        @method('PUT')

        <div class="lg:col-span-3">
            <x-admin.card
                title="Informasi Produk"
                class="h-full"
            >
                <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">
                    <x-admin.form.input
                        label="Nama Produk"
                        name="name"
                        :value="$product->name"
                        placeholder="Contoh: Citronella Oil 25 ml"
                        required
                    />

                    <x-admin.form.input
                        label="Kode Produk"
                        name="code"
                        :value="$product->code"
                        placeholder="Contoh: PAL-CO-025"
                        required
                    />

                    <x-admin.form.select
                        label="Kategori"
                        name="category_id"
                        required
                    >
                        <option value="">
                            Pilih Kategori
                        </option>

                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </x-admin.form.select>

                    <x-admin.form.select
                        label="Status"
                        name="status"
                        required
                    >
                        <option
                            value="aktif"
                            {{ old('status', $product->status) === 'aktif' ? 'selected' : '' }}
                        >
                            Aktif
                        </option>

                        <option
                            value="nonaktif"
                            {{ old('status', $product->status) === 'nonaktif' ? 'selected' : '' }}
                        >
                            Nonaktif
                        </option>
                    </x-admin.form.select>

                    <x-admin.form.input
                        label="Ukuran"
                        name="size"
                        :value="$product->size"
                        placeholder="Contoh: 25 ml"
                        required
                    />

                    <x-admin.form.input
                        label="Satuan"
                        name="unit"
                        :value="$product->unit"
                        placeholder="Contoh: botol / drum / pcs"
                        required
                    />

                    <x-admin.form.input
                        label="Harga"
                        name="price"
                        type="number"
                        :value="(int) $product->price"
                        placeholder="Contoh: 25000"
                        min="0"
                        step="1"
                        required
                    />
                </div>

                <div class="mt-4">
                    <x-admin.form.textarea
                        label="Deskripsi"
                        name="description"
                        :value="$product->description"
                        rows="4"
                        placeholder="Tulis deskripsi singkat produk"
                        required
                    />
                </div>

                <div class="mt-4">
                    <x-admin.form.textarea
                        label="Spesifikasi"
                        name="specification"
                        :value="$product->specification"
                        rows="3"
                        placeholder="Opsional"
                    />
                </div>
            </x-admin.card>
        </div>

        <div class="lg:col-span-2">
            <div class="space-y-5">
                <x-admin.card title="Status Stok">
                    @if ($stock)
                        <div class="grid grid-cols-2 gap-3">
                            <div class="rounded-2xl border border-[#dfe9c7] bg-[#f7f9f2] p-4">
                                <p class="text-xs font-bold uppercase tracking-wider text-[#7b8c61]">
                                    Stok Saat Ini
                                </p>

                                <p class="mt-1 text-2xl font-extrabold text-[#173c2a]">
                                    {{ $stock->quantity }}
                                </p>
                            </div>

                            <div class="rounded-2xl border border-[#dfe9c7] bg-[#f7f9f2] p-4">
                                <p class="text-xs font-bold uppercase tracking-wider text-[#7b8c61]">
                                    Stok Minimum
                                </p>

                                <p class="mt-1 text-2xl font-extrabold text-[#173c2a]">
                                    {{ $stock->minimum_stock }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-3">
                            @if ($isLow)
                                <span class="inline-flex rounded-full bg-[#fff8e6] px-3 py-1 text-xs font-bold text-[#9a6b13]">
                                    Stok Menipis
                                </span>
                            @else
                                <span class="inline-flex rounded-full bg-[#eaf1dc] px-3 py-1 text-xs font-bold text-[#6f8f2a]">
                                    Stok Aman
                                </span>
                            @endif
                        </div>

                        <div class="mt-4 rounded-2xl border border-[#dfe9c7] bg-[#f7f9f2] px-4 py-3">
                            <p class="text-xs font-semibold leading-5 text-[#5d6f50]">
                                Perubahan jumlah dan stok minimum hanya dapat dilakukan
                                melalui menu Kelola Stok agar setiap perubahan memiliki
                                riwayat, pelaku, tanggal, dan alasan.
                            </p>
                        </div>

                        <x-admin.button.secondary
                            :href="route('admin.stocks.edit', $stock)"
                            class="mt-4 w-full"
                        >
                            Kelola Stok
                        </x-admin.button.secondary>
                    @else
                        <div class="rounded-2xl border border-dashed border-[#dbe5cd] bg-[#f7f9f2] p-4 text-center">
                            <p class="text-sm font-bold text-[#173c2a]">
                                Data stok belum tersedia.
                            </p>

                            <p class="mt-1 text-xs font-medium text-[#7b8c61]">
                                Stok produk tidak ditemukan.
                            </p>
                        </div>
                    @endif
                </x-admin.card>

                <x-admin.card title="Gambar Produk">
                    <div class="rounded-[1.5rem] border border-dashed border-[#cddcb4] bg-[#f7f9f2] p-4">
                        <div class="flex h-72 w-full items-center justify-center rounded-[1.2rem] bg-white">
                            @if ($imageUrl)
                                <img
                                    src="{{ $imageUrl }}"
                                    alt="{{ $product->name }}"
                                    class="max-h-64 max-w-full object-contain p-4"
                                >
                            @else
                                <div class="flex flex-col items-center justify-center px-5 text-center">
                                    <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#eaf1dc] text-[#8fb339]">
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
                                                d="M4 16.5V7.5A2.5 2.5 0 0 1 6.5 5h11A2.5 2.5 0 0 1 20 7.5v9A2.5 2.5 0 0 1 17.5 19h-11A2.5 2.5 0 0 1 4 16.5Z"
                                            />

                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="m4 15 4.2-4.2a1.5 1.5 0 0 1 2.1 0L14.5 15m-2-2 1.2-1.2a1.5 1.5 0 0 1 2.1 0L20 16"
                                            />
                                        </svg>
                                    </div>

                                    <p class="text-sm font-bold text-[#173c2a]">
                                        Belum ada gambar
                                    </p>
                                </div>
                            @endif
                        </div>

                        <div class="mt-4">
                            <label
                                for="main_image"
                                class="mb-2 block text-sm font-bold text-[#173c2a]"
                            >
                                Ganti Gambar
                            </label>

                            <input
                                type="file"
                                id="main_image"
                                name="main_image"
                                accept="image/png,image/jpeg,image/jpg,image/webp"
                                class="block w-full cursor-pointer rounded-full border border-[#cddcb4] bg-white text-sm text-[#5d6f50] file:mr-4 file:border-0 file:bg-[#8fb339] file:px-4 file:py-2.5 file:text-sm file:font-bold file:text-white"
                            >

                            <p class="mt-2 text-xs font-medium text-[#7b8c61]">
                                Kosongkan jika tidak ingin mengganti gambar.
                            </p>

                            @error('main_image')
                                <p class="mt-1.5 text-xs font-semibold text-[#b9483f]">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </x-admin.card>

                <x-admin.card>
                    <x-admin.button.primary
                        type="submit"
                        class="w-full"
                    >
                        Simpan Perubahan
                    </x-admin.button.primary>

                    <x-admin.button.secondary
                        :href="route('admin.products.index')"
                        class="mt-3 w-full"
                    >
                        Batal
                    </x-admin.button.secondary>
                </x-admin.card>
            </div>
        </div>
    </form>
@endsection