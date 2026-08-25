@extends('layouts.public.app')

@section('title', 'Keranjang Belanja - PT Primer Agro Lestari')

@section('content')
    <section class="bg-[#f7f9f2] py-6 sm:py-8 lg:py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight text-[#173c2a] sm:text-3xl">
                        Keranjang Belanja
                    </h1>

                    <p class="mt-1 text-sm font-medium text-[#748264]">
                        {{ $itemCount }} item dalam keranjang.
                    </p>
                </div>

                <a
                    href="{{ route('products') }}"
                    class="inline-flex w-fit items-center gap-2 text-sm font-bold text-[#6f8f2a] transition hover:text-[#173c2a]"
                >
                    Lanjut Belanja

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                    </svg>
                </a>
            </div>

            @if (session('success'))
                <div class="mb-5 rounded-xl border border-[#d7e5bd] bg-[#f2f7e9] px-4 py-3 text-sm font-semibold text-[#5f7b28]">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-[#efd2ce] bg-[#fff5f3] px-4 py-3">
                    @foreach ($errors->all() as $error)
                        <p class="text-sm font-semibold text-[#b9483f]">
                            {{ $error }}
                        </p>
                    @endforeach
                </div>
            @endif

            @if (! $cart || $cart->items->isEmpty())
                <div class="rounded-2xl border border-[#dfe8d2] bg-white px-5 py-14 text-center shadow-sm sm:py-20">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#eef4e6] text-[#7da22e]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.5l2.4 12.15a2.25 2.25 0 0 0 2.2 1.8h8.72a2.25 2.25 0 0 0 2.18-1.7L21 7.5H5.25" />
                        </svg>
                    </div>

                    <h2 class="mt-4 text-lg font-extrabold text-[#173c2a]">
                        Keranjang masih kosong
                    </h2>

                    <p class="mx-auto mt-1 max-w-md text-sm font-medium leading-6 text-[#748264]">
                        Tambahkan produk yang ingin Anda beli ke dalam keranjang.
                    </p>

                    <a
                        href="{{ route('products') }}"
                        class="mt-5 inline-flex h-11 items-center justify-center rounded-xl bg-[#173c2a] px-6 text-sm font-bold text-white transition hover:bg-[#244f39]"
                    >
                        Lihat Produk
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 items-start gap-5 lg:grid-cols-[minmax(0,1fr)_340px]">
                    <div class="overflow-hidden rounded-2xl border border-[#dfe8d2] bg-white shadow-sm">
                        <div class="hidden grid-cols-[minmax(0,1fr)_150px_150px_44px] gap-4 border-b border-[#edf0e8] px-5 py-3 text-xs font-bold uppercase tracking-wider text-[#7b8c61] md:grid">
                            <span>Produk</span>
                            <span>Jumlah</span>
                            <span class="text-right">Subtotal</span>
                            <span></span>
                        </div>

                        <div class="divide-y divide-[#edf0e8]">
                            @foreach ($cart->items as $item)
                                @php
                                    $product = $item->product;

                                    $stockQuantity = (int) ($product?->stock?->quantity ?? 0);

                                    $isAvailable = $product
                                        && $product->status === 'aktif'
                                        && $stockQuantity > 0;

                                    $quantityInvalid = $isAvailable
                                        && (int) $item->quantity > $stockQuantity;

                                    $imagePath = $product?->main_image;

                                    $imageUrl = $imagePath && file_exists(public_path($imagePath))
                                        ? asset($imagePath)
                                        : null;

                                    $itemSubtotal = (float) ($product?->price ?? 0)
                                        * (int) $item->quantity;
                                @endphp

                                <div class="p-4 sm:p-5">
                                    <div class="grid grid-cols-[76px_minmax(0,1fr)] gap-3 md:grid-cols-[84px_minmax(0,1fr)_150px_150px_44px] md:items-center md:gap-4">
                                        <a
                                            href="{{ $product ? route('products.detail', $product->slug) : '#' }}"
                                            class="flex h-[76px] w-[76px] items-center justify-center overflow-hidden rounded-xl border border-[#e5eadc] bg-[#f8faf5] md:h-[84px] md:w-[84px]"
                                        >
                                            @if ($imageUrl)
                                                <img
                                                    src="{{ $imageUrl }}"
                                                    alt="{{ $product?->name ?? 'Produk' }}"
                                                    class="h-full w-full object-contain p-2"
                                                >
                                            @else
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-[#8fb339]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7.5 12 3 4 7.5m16 0L12 12m8-4.5v9L12 21m0-9L4 7.5m8 4.5v9M4 7.5v9L12 21" />
                                                </svg>
                                            @endif
                                        </a>

                                        <div class="min-w-0">
                                            <a
                                                href="{{ $product ? route('products.detail', $product->slug) : '#' }}"
                                                class="line-clamp-2 text-sm font-extrabold text-[#173c2a] transition hover:text-[#6f8f2a]"
                                            >
                                                {{ $product?->name ?? 'Produk tidak tersedia' }}
                                            </a>

                                            <p class="mt-1 text-xs font-semibold text-[#7b8c61]">
                                                {{ $product?->code ?? '-' }}

                                                @if ($product?->size)
                                                    · {{ $product->size }}
                                                @endif
                                            </p>

                                            <p class="mt-2 text-sm font-extrabold text-[#173c2a]">
                                                Rp {{ number_format((float) ($product?->price ?? 0), 0, ',', '.') }}
                                            </p>

                                            @if (! $isAvailable)
                                                <span class="mt-2 inline-flex rounded-full bg-[#fff2ef] px-2.5 py-1 text-[10px] font-bold text-[#b9483f]">
                                                    Tidak tersedia
                                                </span>
                                            @elseif ($quantityInvalid)
                                                <span class="mt-2 inline-flex rounded-full bg-[#fff8e8] px-2.5 py-1 text-[10px] font-bold text-[#9b711c]">
                                                    Stok tersisa {{ $stockQuantity }}
                                                </span>
                                            @endif
                                        </div>

                                        <div class="col-span-2 md:col-span-1">
                                            <form
                                                method="POST"
                                                action="{{ route('cart.items.update', $item) }}"
                                                class="flex items-center gap-2"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <input
                                                    type="number"
                                                    name="quantity"
                                                    value="{{ $item->quantity }}"
                                                    min="1"
                                                    max="{{ max(1, $stockQuantity) }}"
                                                    class="h-10 w-20 rounded-xl border border-[#cedbbd] px-3 text-center text-sm font-bold text-[#173c2a] outline-none focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                                                >

                                                <button
                                                    type="submit"
                                                    class="h-10 rounded-xl border border-[#d8e2ca] px-3 text-xs font-bold text-[#5d6f50] transition hover:bg-[#eef4e6]"
                                                >
                                                    Update
                                                </button>
                                            </form>
                                        </div>

                                        <div class="col-span-2 text-left md:col-span-1 md:text-right">
                                            <p class="text-xs font-semibold text-[#7b8c61] md:hidden">
                                                Subtotal
                                            </p>

                                            <p class="mt-0.5 text-sm font-extrabold text-[#173c2a]">
                                                Rp {{ number_format($itemSubtotal, 0, ',', '.') }}
                                            </p>
                                        </div>

                                        <form
                                            method="POST"
                                            action="{{ route('cart.items.destroy', $item) }}"
                                            class="col-span-2 md:col-span-1"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="inline-flex h-9 items-center justify-center rounded-xl px-2 text-xs font-bold text-[#b9483f] transition hover:bg-[#fff2ef] md:w-9"
                                                title="Hapus"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" class="hidden h-5 w-5 md:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12m-8 0V5h4v2m-7 0 .75 12h8.5L17 7M10 11v5m4-5v5" />
                                                </svg>

                                                <span class="md:hidden">
                                                    Hapus
                                                </span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <aside class="rounded-2xl border border-[#dfe8d2] bg-white p-5 shadow-sm lg:sticky lg:top-24">
                        <h2 class="text-base font-extrabold text-[#173c2a]">
                            Ringkasan Belanja
                        </h2>

                        <div class="mt-4 space-y-3 border-b border-[#edf0e8] pb-4">
                            <div class="flex items-center justify-between gap-4 text-sm">
                                <span class="font-medium text-[#748264]">
                                    Total Item
                                </span>

                                <span class="font-bold text-[#173c2a]">
                                    {{ $itemCount }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between gap-4">
                                <span class="text-sm font-bold text-[#173c2a]">
                                    Subtotal
                                </span>

                                <span class="text-lg font-extrabold text-[#173c2a]">
                                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        @guest
                            <a
                                href="{{ route('login') }}"
                                class="mt-4 inline-flex h-11 w-full items-center justify-center rounded-xl bg-[#173c2a] px-5 text-sm font-bold text-white transition hover:bg-[#244f39]"
                            >
                                Masuk untuk Checkout
                            </a>

                            <p class="mt-2 text-center text-xs font-medium leading-5 text-[#7b8c61]">
                                Keranjang tetap tersimpan setelah Anda masuk.
                            </p>
                        @else
                            @if (auth()->user()->role === 'pelanggan')
                                @if (Route::has('checkout.index'))
                                    <a
                                        href="{{ route('checkout.index') }}"
                                        class="mt-4 inline-flex h-11 w-full items-center justify-center rounded-xl bg-[#173c2a] px-5 text-sm font-bold text-white transition hover:bg-[#244f39]"
                                    >
                                        Checkout
                                    </a>

                                    <p class="mt-2 text-center text-xs font-medium leading-5 text-[#7b8c61]">
                                        Stok dan ketersediaan produk akan diperiksa kembali.
                                    </p>
                                @else
                                    <button
                                        type="button"
                                        disabled
                                        class="mt-4 inline-flex h-11 w-full cursor-not-allowed items-center justify-center rounded-xl bg-[#dfe5d5] px-5 text-sm font-bold text-[#87917c]"
                                    >
                                        Checkout
                                    </button>
                                @endif
                            @endif
                        @endguest

                        <form
                            method="POST"
                            action="{{ route('cart.clear') }}"
                            class="mt-4 border-t border-[#edf0e8] pt-4"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="w-full text-center text-xs font-bold text-[#a05a52] transition hover:text-[#b9483f]"
                            >
                                Kosongkan Keranjang
                            </button>
                        </form>
                    </aside>
                </div>
            @endif
        </div>
    </section>
@endsection