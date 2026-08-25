@extends('layouts.admin.app')

@section('title', 'Edit Artikel - Admin Panel')
@section('page_title', 'Edit Artikel')

@section('content')
    @php
        $imagePath = $article->image;
        $imageUrl = $imagePath && file_exists(public_path($imagePath))
            ? asset($imagePath)
            : null;

        $publishedAtValue = old(
            'published_at',
            $article->published_at ? $article->published_at->format('Y-m-d\TH:i') : null
        );
    @endphp

    <x-admin.page-header
        title="Edit Artikel"
        subtitle="Perbarui artikel publik."
        :back-href="route('admin.articles.index')"
    />

    @if ($errors->any())
        <x-admin.alert type="error">
            Data belum valid. Periksa kembali form artikel.
        </x-admin.alert>
    @endif

    <form
        method="POST"
        action="{{ route('admin.articles.update', $article) }}"
        enctype="multipart/form-data"
        class="grid w-full grid-cols-1 gap-6 lg:grid-cols-5"
    >
        @csrf
        @method('PUT')

        <div class="lg:col-span-3">
            <x-admin.card title="Informasi Artikel" class="h-full">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <x-admin.form.input
                        label="Judul Artikel"
                        name="title"
                        :value="$article->title"
                        placeholder="Contoh: Mengenal Minyak Sereh Wangi"
                        required
                    />

                    <x-admin.form.select label="Status" name="status" required>
                        <option value="draft" {{ old('status', $article->status) === 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>

                        <option value="published" {{ old('status', $article->status) === 'published' ? 'selected' : '' }}>
                            Published
                        </option>
                    </x-admin.form.select>

                    <x-admin.form.input
                        label="Tanggal Terbit"
                        name="published_at"
                        type="datetime-local"
                        :value="$publishedAtValue"
                    />
                </div>

                <div class="mt-4">
                    <x-admin.form.textarea
                        label="Isi Artikel"
                        name="content"
                        :value="$article->content"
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
                    <div class="rounded-[1.5rem] border border-dashed border-[#cddcb4] bg-[#f7f9f2] p-4">
                        <div class="flex h-72 w-full items-center justify-center overflow-hidden rounded-[1.2rem] bg-white">
                            @if ($imageUrl)
                                <img
                                    src="{{ $imageUrl }}"
                                    alt="{{ $article->title }}"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                <div class="flex flex-col items-center justify-center px-5 text-center">
                                    <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#eaf1dc] text-[#8fb339]">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 5.75A2.75 2.75 0 0 1 7.75 3h8.5A2.75 2.75 0 0 1 19 5.75v12.5A2.75 2.75 0 0 1 16.25 21h-8.5A2.75 2.75 0 0 1 5 18.25V5.75Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 8h8M8 12h8M8 16h5" />
                                        </svg>
                                    </div>

                                    <p class="text-sm font-bold text-[#173c2a]">
                                        Belum ada gambar
                                    </p>
                                </div>
                            @endif
                        </div>

                        <div class="mt-4">
                            <label for="image" class="mb-2 block text-sm font-bold text-[#173c2a]">
                                Ganti Gambar
                            </label>

                            <input
                                type="file"
                                id="image"
                                name="image"
                                accept="image/png,image/jpeg,image/jpg,image/webp"
                                class="block w-full cursor-pointer rounded-full border border-[#cddcb4] bg-white text-sm text-[#5d6f50] file:mr-4 file:border-0 file:bg-[#8fb339] file:px-4 file:py-2.5 file:text-sm file:font-bold file:text-white"
                            >

                            <p class="mt-2 text-xs font-medium text-[#7b8c61]">
                                Kosongkan jika tidak ingin mengganti gambar.
                            </p>

                            @error('image')
                                <p class="mt-1.5 text-xs font-semibold text-[#b9483f]">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </x-admin.card>

                <x-admin.card>
                    <x-admin.button.primary type="submit" class="w-full">
                        Simpan Perubahan
                    </x-admin.button.primary>

                    <x-admin.button.secondary :href="route('admin.articles.index')" class="mt-3 w-full">
                        Batal
                    </x-admin.button.secondary>
                </x-admin.card>
            </div>
        </div>
    </form>
@endsection