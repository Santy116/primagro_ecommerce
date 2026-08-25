@extends('layouts.admin.app')

@section('title', 'Kategori - Admin Panel')
@section('page_title', 'Kategori')

@section('content')
    <x-admin.page-header
        title="Kelola Kategori"
        :subtitle="'Total: ' . $categories->total() . ' kategori'"
    >
        <x-slot name="actions">
            <x-admin.button.primary :href="route('admin.categories.create')" size="sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                </svg>

                Tambah Kategori
            </x-admin.button.primary>
        </x-slot>
    </x-admin.page-header>

    @if (session('success'))
        <x-admin.alert>
            {{ session('success') }}
        </x-admin.alert>
    @endif

    <x-admin.card class="mb-5 bg-[#eaf1dc] p-4 sm:p-4">
        <form method="GET" action="{{ route('admin.categories.index') }}" class="grid grid-cols-1 gap-3 lg:grid-cols-[1fr_180px_auto]">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama, slug, atau deskripsi kategori..."
                class="h-11 rounded-full border border-[#cddcb4] bg-white px-4 text-sm font-medium text-[#173c2a] outline-none transition placeholder:text-[#7b8c61] focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
            >

            <select
                name="status"
                class="h-11 rounded-full border border-[#cddcb4] bg-white px-4 text-sm font-semibold text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
            >
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>

            <div class="{{ request('search') || request('status') ? 'grid grid-cols-2 gap-3' : 'grid grid-cols-1' }}">
                <button
                    type="submit"
                    class="inline-flex h-11 items-center justify-center rounded-full bg-[#173c2a] px-5 text-sm font-bold text-white transition hover:bg-[#254832]"
                >
                    Filter
                </button>

                @if (request('search') || request('status'))
                    <a
                        href="{{ route('admin.categories.index') }}"
                        class="inline-flex h-11 items-center justify-center rounded-full border border-[#d96b5f] bg-[#fff4f2] px-5 text-sm font-bold text-[#b9483f] transition hover:bg-[#d96b5f] hover:text-white"
                    >
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </x-admin.card>

    <div class="overflow-hidden rounded-[2rem] border border-[#cddcb4] bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#dfe9c7]">
                <thead class="bg-[#173c2a]">
                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-white/80">
                            Kategori
                        </th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-white/80">
                            Slug
                        </th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-white/80">
                            Produk
                        </th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-white/80">
                            Status
                        </th>
                        <th class="px-5 py-4 text-right text-xs font-bold uppercase tracking-wider text-white/80">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#e4ead7] bg-white">
                    @forelse ($categories as $category)
                        <tr class="transition hover:bg-[#f7f9f2]">
                            <td class="px-5 py-4">
                                <div>
                                    <p class="text-sm font-bold text-[#173c2a]">
                                        {{ $category->name }}
                                    </p>

                                    <p class="mt-1 line-clamp-1 max-w-xl text-xs font-medium text-[#7b8c61]">
                                        {{ $category->description ?: 'Tidak ada deskripsi.' }}
                                    </p>
                                </div>
                            </td>

                            <td class="px-5 py-4 text-sm font-semibold text-[#5d6f50]">
                                {{ $category->slug }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="rounded-full bg-[#f7f9f2] px-3 py-1 text-xs font-bold text-[#5d6f50] ring-1 ring-[#dfe9c7]">
                                    {{ $category->products_count }} produk
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                @if ($category->status === 'aktif')
                                    <span class="rounded-full bg-[#eaf1dc] px-3 py-1 text-xs font-bold text-[#6f8f2a]">
                                        Aktif
                                    </span>
                                @else
                                    <span class="rounded-full bg-[#fff4f2] px-3 py-1 text-xs font-bold text-[#b9483f]">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <x-admin.button.icon
                                        :href="route('admin.categories.edit', $category)"
                                        title="Edit Kategori"
                                        variant="success"
                                        class="h-10 w-10"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.9 4.6a2.1 2.1 0 0 1 3 3L8.7 18.8 4.5 19.5l.7-4.2L16.9 4.6Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.5 6 18.5 9" />
                                        </svg>
                                    </x-admin.button.icon>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.categories.destroy', $category) }}"
                                        onsubmit="return confirm('Yakin ingin memproses kategori ini? Jika kategori masih memiliki produk, kategori akan dinonaktifkan agar data produk tetap aman.')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <x-admin.button.icon
                                            type="submit"
                                            title="Hapus / Nonaktifkan Kategori"
                                            variant="danger"
                                            class="h-10 w-10"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12M9 7V5.5A1.5 1.5 0 0 1 10.5 4h3A1.5 1.5 0 0 1 15 5.5V7m-7.5 0 .7 11A2 2 0 0 0 10.2 20h3.6a2 2 0 0 0 2-1.9l.7-11M10 11v5M14 11v5" />
                                            </svg>
                                        </x-admin.button.icon>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm font-medium text-[#7b8c61]">
                                Kategori belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-[#e4ead7] px-5 py-4">
            {{ $categories->links() }}
        </div>
    </div>
@endsection