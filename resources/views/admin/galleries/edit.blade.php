@extends('layouts.admin.app')

@section('title', 'Edit Galeri - Admin Panel')
@section('page_title', 'Edit Galeri')

@section('content')
    @php
        $imagePath = $gallery->image;
        $imageUrl = $imagePath && file_exists(public_path($imagePath))
            ? asset($imagePath)
            : null;
    @endphp

    <x-admin.page-header
        title="Edit Galeri"
        subtitle="Perbarui dokumentasi galeri."
        :back-href="route('admin.galleries.index')"
    />

    @if ($errors->any())
        <x-admin.alert type="error">
            Data belum valid. Periksa kembali form galeri.
        </x-admin.alert>
    @endif

    <form
        method="POST"
        action="{{ route('admin.galleries.update', $gallery) }}"
        enctype="multipart/form-data"
        class="grid w-full grid-cols-1 gap-6 lg:grid-cols-5"
    >
        @csrf
        @method('PUT')

        <div class="lg:col-span-3">
            <x-admin.card title="Informasi Galeri" class="h-full">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <x-admin.form.input
                        label="Judul Galeri"
                        name="title"
                        :value="$gallery->title"
                        placeholder="Contoh: Proses Penyulingan Minyak Sereh Wangi"
                        required
                    />

                    <x-admin.form.select label="Status" name="status" required>
                        <option value="aktif" {{ old('status', $gallery->status) === 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="nonaktif" {{ old('status', $gallery->status) === 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </x-admin.form.select>
                </div>

                <div class="mt-4">
                    <x-admin.form.textarea
                        label="Deskripsi"
                        name="description"
                        :value="$gallery->description"
                        rows="5"
                        placeholder="Tulis deskripsi singkat dokumentasi galeri"
                    />
                </div>
            </x-admin.card>
        </div>

        <div class="lg:col-span-2">
            <div class="space-y-5">
                <x-admin.card title="Gambar Galeri">
                    <div class="rounded-[1.5rem] border border-dashed border-[#cddcb4] bg-[#f7f9f2] p-4">
                        <div class="flex h-72 w-full items-center justify-center overflow-hidden rounded-[1.2rem] bg-white">
                            @if ($imageUrl)
                                <img
                                    src="{{ $imageUrl }}"
                                    alt="{{ $gallery->title }}"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                <div class="flex flex-col items-center justify-center px-5 text-center">
                                    <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#eaf1dc] text-[#8fb339]">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16.5V7.5A2.5 2.5 0 0 1 6.5 5h11A2.5 2.5 0 0 1 20 7.5v9A2.5 2.5 0 0 1 17.5 19h-11A2.5 2.5 0 0 1 4 16.5Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m4 15 4.2-4.2a1.5 1.5 0 0 1 2.1 0L14.5 15m-2-2 1.2-1.2a1.5 1.5 0 0 1 2.1 0L20 16" />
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

                    <x-admin.button.secondary :href="route('admin.galleries.index')" class="mt-3 w-full">
                        Batal
                    </x-admin.button.secondary>
                </x-admin.card>
            </div>
        </div>
    </form>
@endsection