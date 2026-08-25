@extends('layouts.admin.app')

@section('title', 'Tambah Galeri - Admin Panel')
@section('page_title', 'Tambah Galeri')

@section('content')
    <x-admin.page-header
        title="Tambah Galeri"
        subtitle="Upload dokumentasi untuk halaman galeri website."
        :back-href="route('admin.galleries.index')"
    />

    @if ($errors->any())
        <x-admin.alert type="error">
            Data belum valid. Periksa kembali form galeri.
        </x-admin.alert>
    @endif

    <form
        method="POST"
        action="{{ route('admin.galleries.store') }}"
        enctype="multipart/form-data"
        class="grid w-full grid-cols-1 gap-6 lg:grid-cols-5"
    >
        @csrf

        <div class="lg:col-span-3">
            <x-admin.card title="Informasi Galeri" class="h-full">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <x-admin.form.input
                        label="Judul Galeri"
                        name="title"
                        placeholder="Contoh: Proses Penyulingan Minyak Sereh Wangi"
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
                        rows="5"
                        placeholder="Tulis deskripsi singkat dokumentasi galeri"
                    />
                </div>
            </x-admin.card>
        </div>

        <div class="lg:col-span-2">
            <div class="space-y-5">
                <x-admin.card title="Gambar Galeri">
                    <x-admin.form.file
                        label="Upload Gambar"
                        name="image"
                        note="JPG, PNG, atau WEBP. Maksimal 2 MB."
                        required
                    />
                </x-admin.card>

                <x-admin.card>
                    <x-admin.button.primary type="submit" class="w-full">
                        Simpan Galeri
                    </x-admin.button.primary>

                    <x-admin.button.secondary :href="route('admin.galleries.index')" class="mt-3 w-full">
                        Batal
                    </x-admin.button.secondary>
                </x-admin.card>
            </div>
        </div>
    </form>
@endsection