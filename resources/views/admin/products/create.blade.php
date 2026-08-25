@extends('layouts.admin.app')

@section('title', 'Tambah Produk - Admin Panel')
@section('page_title', 'Tambah Produk')

@section('content')
    <x-admin.page-header
        title="Tambah Produk"
        subtitle="Input produk baru untuk etalase website."
        :back-href="route('admin.products.index')"
    />

    @if ($errors->any())
        <x-admin.alert type="error">
            Data belum valid. Periksa kembali form produk.
        </x-admin.alert>
    @endif

    <form
        method="POST"
        action="{{ route('admin.products.store') }}"
        enctype="multipart/form-data"
        class="grid grid-cols-1 gap-6 xl:grid-cols-[1fr_360px]"
    >
        @csrf

        <x-admin.card title="Informasi Produk">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-admin.form.input
                    label="Nama Produk"
                    name="name"
                    placeholder="Contoh: Citronella Oil 25 ml"
                    required
                />

                <x-admin.form.input
                    label="Kode Produk"
                    name="code"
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
                            {{ old('category_id') == $category->id ? 'selected' : '' }}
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
                        {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}
                    >
                        Aktif
                    </option>

                    <option
                        value="nonaktif"
                        {{ old('status') === 'nonaktif' ? 'selected' : '' }}
                    >
                        Nonaktif
                    </option>
                </x-admin.form.select>

                <x-admin.form.input
                    label="Ukuran"
                    name="size"
                    placeholder="Contoh: 25 ml"
                    required
                />

                <x-admin.form.input
                    label="Satuan"
                    name="unit"
                    placeholder="Contoh: botol / drum / pcs"
                    required
                />

                <x-admin.form.input
                    label="Harga"
                    name="price"
                    type="number"
                    placeholder="Contoh: 25000"
                    min="0"
                    required
                />

                <div>
                    <x-admin.form.input
                        label="Stok Awal"
                        name="stock_quantity"
                        type="number"
                        :value="old('stock_quantity', 0)"
                        min="0"
                        step="1"
                    />

                    <p class="mt-1.5 text-xs font-semibold leading-5 text-[#7b8c61]">
                        Stok awal hanya ditentukan saat produk dibuat.
                    </p>
                </div>

                <div>
                    <x-admin.form.input
                        label="Stok Minimum"
                        name="minimum_stock"
                        type="number"
                        :value="old('minimum_stock', 0)"
                        min="0"
                        step="1"
                    />

                    <p class="mt-1.5 text-xs font-semibold leading-5 text-[#7b8c61]">
                        Setelah produk dibuat, perubahan stok dilakukan melalui menu Stok.
                    </p>
                </div>
            </div>

            <div class="mt-4">
                <x-admin.form.textarea
                    label="Deskripsi"
                    name="description"
                    rows="4"
                    placeholder="Tulis deskripsi singkat produk"
                    required
                />
            </div>

            <div class="mt-4">
                <x-admin.form.textarea
                    label="Spesifikasi"
                    name="specification"
                    rows="3"
                    placeholder="Opsional"
                />
            </div>

            <div class="mt-5 rounded-2xl border border-[#dfe9c7] bg-[#f7f9f2] px-4 py-3">
                <p class="text-xs font-bold uppercase tracking-wide text-[#5d6f50]">
                    Pengelolaan Stok
                </p>

                <p class="mt-1.5 text-xs font-semibold leading-5 text-[#7b8c61]">
                    Stok awal akan tercatat ketika produk dibuat. Setelah itu,
                    setiap stok masuk, stok keluar, atau penyesuaian harus dilakukan
                    melalui menu Stok agar riwayat perubahan dapat ditelusuri.
                </p>
            </div>
        </x-admin.card>

        <div class="space-y-5">
            <x-admin.card title="Gambar Produk">
                <x-admin.form.file
                    label="Upload Gambar"
                    name="main_image"
                />
            </x-admin.card>

            <x-admin.card>
                <x-admin.button.primary
                    type="submit"
                    class="w-full"
                >
                    Simpan Produk
                </x-admin.button.primary>

                <x-admin.button.secondary
                    :href="route('admin.products.index')"
                    class="mt-3 w-full"
                >
                    Batal
                </x-admin.button.secondary>
            </x-admin.card>
        </div>
    </form>
@endsection