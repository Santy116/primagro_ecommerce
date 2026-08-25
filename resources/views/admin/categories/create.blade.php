@extends('layouts.admin.app')

@section('title', 'Tambah Kategori - Admin Panel')
@section('page_title', 'Tambah Kategori')

@section('content')
    <x-admin.page-header
        title="Tambah Kategori"
        subtitle="Tambah kategori produk untuk etalase."
        :back-href="route('admin.categories.index')"
    />

    @if ($errors->any())
        <x-admin.alert type="error">
            Data belum valid. Periksa kembali form kategori.
        </x-admin.alert>
    @endif

    <form
        method="POST"
        action="{{ route('admin.categories.store') }}"
        class="grid grid-cols-1 gap-6 lg:grid-cols-3"
    >
        @csrf

        <div class="lg:col-span-2">
            <x-admin.card title="Informasi Kategori">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <x-admin.form.input
                        label="Nama Kategori"
                        name="name"
                        placeholder="Contoh: Minyak Atsiri"
                        required
                    />

                    <x-admin.form.select label="Status" name="status" required>
                        <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="nonaktif" {{ old('status') === 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </x-admin.form.select>
                </div>

                <div class="mt-4">
                    <x-admin.form.textarea
                        label="Deskripsi"
                        name="description"
                        rows="4"
                        placeholder="Tulis deskripsi singkat kategori"
                    />
                </div>
            </x-admin.card>
        </div>

        <div class="lg:col-span-1">
            <x-admin.card title="Aksi">
                <x-admin.button.primary type="submit" class="w-full">
                    Simpan Kategori
                </x-admin.button.primary>

                <x-admin.button.secondary :href="route('admin.categories.index')" class="mt-3 w-full">
                    Batal
                </x-admin.button.secondary>
            </x-admin.card>
        </div>
    </form>
@endsection