@extends('layouts.admin.app')

@section('title', 'Artikel - Admin Panel')
@section('page_title', 'Artikel')

@section('content')
    <x-admin.page-header
        title="Kelola Artikel"
        :subtitle="'Total: ' . $articles->total() . ' artikel'"
    >
        <x-slot name="actions">
            <x-admin.button.primary :href="route('admin.articles.create')" size="sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                </svg>

                Tambah Artikel
            </x-admin.button.primary>
        </x-slot>
    </x-admin.page-header>

    @if (session('success'))
        <x-admin.alert>
            {{ session('success') }}
        </x-admin.alert>
    @endif

    <x-admin.card class="mb-5 bg-[#eaf1dc] p-4 sm:p-4">
        <form method="GET" action="{{ route('admin.articles.index') }}" class="grid grid-cols-1 gap-3 lg:grid-cols-[1fr_180px_auto]">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari judul, slug, atau isi artikel..."
                class="h-11 rounded-full border border-[#cddcb4] bg-white px-4 text-sm font-medium text-[#173c2a] outline-none transition placeholder:text-[#7b8c61] focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
            >

            <select
                name="status"
                class="h-11 rounded-full border border-[#cddcb4] bg-white px-4 text-sm font-semibold text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
            >
                <option value="">Semua Status</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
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
                        href="{{ route('admin.articles.index') }}"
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
                            Artikel
                        </th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-white/80">
                            Penulis
                        </th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-white/80">
                            Status
                        </th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-white/80">
                            Terbit
                        </th>
                        <th class="px-5 py-4 text-right text-xs font-bold uppercase tracking-wider text-white/80">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#e4ead7] bg-white">
                    @forelse ($articles as $article)
                        @php
                            $imagePath = $article->image;
                            $imageUrl = $imagePath && file_exists(public_path($imagePath))
                                ? asset($imagePath)
                                : null;

                            $contentPreview = \Illuminate\Support\Str::limit(strip_tags($article->content), 110);
                        @endphp

                        <tr class="transition hover:bg-[#f7f9f2]">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-16 w-20 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-[#eaf1dc] text-[#8fb339]">
                                        @if ($imageUrl)
                                            <img
                                                src="{{ $imageUrl }}"
                                                alt="{{ $article->title }}"
                                                class="h-full w-full object-cover"
                                            >
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 5.75A2.75 2.75 0 0 1 7.75 3h8.5A2.75 2.75 0 0 1 19 5.75v12.5A2.75 2.75 0 0 1 16.25 21h-8.5A2.75 2.75 0 0 1 5 18.25V5.75Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 8h8M8 12h8M8 16h5" />
                                            </svg>
                                        @endif
                                    </div>

                                    <div class="min-w-0">
                                        <p class="line-clamp-1 text-sm font-bold text-[#173c2a]">
                                            {{ $article->title }}
                                        </p>

                                        <p class="mt-1 text-xs font-medium text-[#7b8c61]">
                                            {{ $article->slug }}
                                        </p>

                                        <p class="mt-1 line-clamp-1 max-w-xl text-xs font-medium text-[#7b8c61]">
                                            {{ $contentPreview ?: 'Belum ada isi artikel.' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-4 text-sm font-semibold text-[#5d6f50]">
                                {{ $article->user?->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                @if ($article->status === 'published')
                                    <span class="rounded-full bg-[#eaf1dc] px-3 py-1 text-xs font-bold text-[#6f8f2a]">
                                        Published
                                    </span>
                                @else
                                    <span class="rounded-full bg-[#fff8e6] px-3 py-1 text-xs font-bold text-[#9a6b13]">
                                        Draft
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-sm font-semibold text-[#5d6f50]">
                                {{ $article->published_at ? $article->published_at->format('d M Y') : '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    @if ($article->status === 'published')
                                        <x-admin.button.icon
                                            :href="route('articles.detail', $article->slug)"
                                            title="Lihat Artikel"
                                            target="_blank"
                                            class="h-10 w-10"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-6.5 9.5-6.5S21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                        </x-admin.button.icon>
                                    @endif

                                    <x-admin.button.icon
                                        :href="route('admin.articles.edit', $article)"
                                        title="Edit Artikel"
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
                                        action="{{ route('admin.articles.destroy', $article) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus artikel ini? Gambar artikel yang tersimpan juga akan dihapus.')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <x-admin.button.icon
                                            type="submit"
                                            title="Hapus Artikel"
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
                                Artikel belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-[#e4ead7] px-5 py-4">
            {{ $articles->links() }}
        </div>
    </div>
@endsection