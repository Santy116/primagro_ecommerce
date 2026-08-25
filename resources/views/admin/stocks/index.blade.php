@extends('layouts.admin.app')

@section('title', 'Stok - Admin Panel')
@section('page_title', 'Stok')

@section('content')
    <x-admin.page-header
        title="Kelola Stok"
        :subtitle="'Total: ' . $stocks->total() . ' data stok'"
    />

    @if (session('success'))
        <x-admin.alert>
            {{ session('success') }}
        </x-admin.alert>
    @endif

    <x-admin.card class="mb-4 bg-[#eaf1dc] p-4 sm:p-4">
        <form method="GET" action="{{ route('admin.stocks.index') }}" class="grid grid-cols-1 gap-3 lg:grid-cols-[1fr_180px_auto]">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama atau kode produk..."
                class="h-10 rounded-full border border-[#cddcb4] bg-white px-4 text-sm font-medium text-[#173c2a] outline-none transition placeholder:text-[#7b8c61] focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
            >

            <select
                name="status"
                class="h-10 rounded-full border border-[#cddcb4] bg-white px-4 text-sm font-semibold text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
            >
                <option value="">Semua Status</option>
                <option value="aman" {{ request('status') === 'aman' ? 'selected' : '' }}>Aman</option>
                <option value="menipis" {{ request('status') === 'menipis' ? 'selected' : '' }}>Menipis</option>
            </select>

            <div class="{{ request('search') || request('status') ? 'grid grid-cols-2 gap-3' : 'grid grid-cols-1' }}">
                <button
                    type="submit"
                    class="inline-flex h-10 items-center justify-center rounded-full bg-[#173c2a] px-5 text-sm font-bold text-white transition hover:bg-[#254832]"
                >
                    Filter
                </button>

                @if (request('search') || request('status'))
                    <a
                        href="{{ route('admin.stocks.index') }}"
                        class="inline-flex h-10 items-center justify-center rounded-full border border-[#d96b5f] bg-[#fff4f2] px-5 text-sm font-bold text-[#b9483f] transition hover:bg-[#d96b5f] hover:text-white"
                    >
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </x-admin.card>

    <div class="overflow-hidden rounded-[1.6rem] border border-[#cddcb4] bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#dfe9c7]">
                <thead class="bg-[#173c2a]">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-white/80">Produk</th>
                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-white/80">Kategori</th>
                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-white/80">Stok</th>
                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-white/80">Minimum</th>
                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-white/80">Status</th>
                        <th class="px-5 py-3 text-right text-xs font-bold uppercase tracking-wider text-white/80">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#e4ead7] bg-white">
                    @forelse ($stocks as $stock)
                        @php
                            $product = $stock->product;
                            $isLow = (int) $stock->quantity <= (int) $stock->minimum_stock;

                            $imagePath = $product?->main_image;
                            $imageUrl = $imagePath && file_exists(public_path($imagePath))
                                ? asset($imagePath)
                                : null;
                        @endphp

                        <tr class="transition hover:bg-[#f7f9f2]">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-[#eaf1dc] text-[#8fb339]">
                                        @if ($imageUrl)
                                            <img
                                                src="{{ $imageUrl }}"
                                                alt="{{ $product?->name }}"
                                                class="h-full w-full object-contain p-1.5"
                                            >
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7.5 12 3 4 7.5m16 0L12 12m8-4.5v9L12 21m0-9L4 7.5m8 4.5v9M4 7.5v9L12 21" />
                                            </svg>
                                        @endif
                                    </div>

                                    <div class="min-w-0">
                                        <p class="line-clamp-1 text-sm font-bold text-[#173c2a]">
                                            {{ $product?->name ?? 'Produk tidak ditemukan' }}
                                        </p>

                                        <p class="mt-0.5 text-xs font-medium text-[#7b8c61]">
                                            {{ $product?->code ?? '-' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-3 text-sm font-semibold text-[#5d6f50]">
                                {{ $product?->category?->name ?? '-' }}
                            </td>

                            <td class="px-5 py-3">
                                <span class="rounded-full bg-[#f7f9f2] px-3 py-1 text-xs font-bold text-[#173c2a] ring-1 ring-[#dfe9c7]">
                                    {{ $stock->quantity }}
                                </span>
                            </td>

                            <td class="px-5 py-3 text-sm font-semibold text-[#5d6f50]">
                                {{ $stock->minimum_stock }}
                            </td>

                            <td class="px-5 py-3">
                                @if ($isLow)
                                    <span class="rounded-full bg-[#fff8e6] px-3 py-1 text-xs font-bold text-[#9a6b13]">
                                        Menipis
                                    </span>
                                @else
                                    <span class="rounded-full bg-[#eaf1dc] px-3 py-1 text-xs font-bold text-[#6f8f2a]">
                                        Aman
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end">
                                    <x-admin.button.icon
                                        :href="route('admin.stocks.edit', $stock)"
                                        title="Kelola Stok"
                                        variant="success"
                                        class="h-9 w-9"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 8h9" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8h3" />
                                            <circle cx="15" cy="8" r="2" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16h3" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 16h9" />
                                            <circle cx="9" cy="16" r="2" />
                                        </svg>
                                    </x-admin.button.icon>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-9 text-center text-sm font-medium text-[#7b8c61]">
                                Data stok belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-[#e4ead7] px-5 py-4">
            {{ $stocks->links() }}
        </div>
    </div>
@endsection