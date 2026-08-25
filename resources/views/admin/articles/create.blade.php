@extends('layouts.admin.app')

@section('title', 'Tambah Artikel - Admin Panel')
@section('page_title', 'Tambah Artikel')

@section('content')
    <x-admin.page-header
        title="Tambah Artikel"
        subtitle="Tulis artikel untuk halaman publik."
        :back-href="route('admin.articles.index')"
    />

    @if ($errors->any())
        <x-admin.alert type="error">
            Data belum valid. Periksa kembali form artikel.
        </x-admin.alert>
    @endif

    <form
        method="POST"
        action="{{ route('admin.articles.store') }}"
        enctype="multipart/form-data"
        class="grid w-full grid-cols-1 gap-6 lg:grid-cols-5"
    >
        @csrf

        <div class="lg:col-span-3">
            <x-admin.card title="Informasi Artikel" class="h-full">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <x-admin.form.input
                        label="Judul Artikel"
                        name="title"
                        placeholder="Contoh: Mengenal Minyak Sereh Wangi"
                        required
                    />

                    <x-admin.form.select label="Status" name="status" required>
                        <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>

                        <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>
                            Published
                        </option>
                    </x-admin.form.select>

                    <x-admin.form.input
                        label="Tanggal Terbit"
                        name="published_at"
                        type="datetime-local"
                        :value="old('published_at')"
                    />
                </div>

                <div class="mt-4">
                    <x-admin.form.textarea
                        label="Isi Artikel"
                        name="content"
                        rows="12"
                        placeholder="Tulis isi artikel di sini"
                        required
                    />
                </div>
            </x-admin.card>
        </div>

        <div class="lg:col-span-2">
            <div class="space-y-5">
                <x-admin.card title="Gambar Artikel">
                    <x-admin.form.file
                        label="Upload Gambar"
                        name="image"
                        note="Opsional. JPG, PNG, atau WEBP. Maksimal 2 MB."
                    />
                </x-admin.card>

                <x-admin.card>
                    <x-admin.button.primary type="submit" class="w-full">
                        Simpan Artikel
                    </x-admin.button.primary>

                    <x-admin.button.secondary :href="route('admin.articles.index')" class="mt-3 w-full">
                        Batal
                    </x-admin.button.secondary>
                </x-admin.card>
            </div>
        </div>
    </form>
@endsection