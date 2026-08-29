@extends('layouts.public.app')

@section('title', translate_field($product, 'name', null, 'Detail Produk') . ' - PT Primer Agro Lestari')

@section('content')
    @php
        $imagePath = $product->main_image;

        $imageUrl = $imagePath && file_exists(public_path($imagePath))
            ? asset($imagePath)
            : null;

        $categoryName = $product->category
            ? translate_field($product->category, 'name', null, 'Kategori')
            : 'Kategori';

        $productName = translate_field($product, 'name', null, 'Nama Produk');

        $description = translate_field(
            $product,
            'description',
            null,
            'Deskripsi produk belum tersedia.'
        );

        $specification = translate_field(
            $product,
            'specification',
            null,
            null
        );

        $stockQuantity = (int) ($product->stock?->quantity ?? 0);

        $isAvailable = $product->status === 'aktif'
            && $stockQuantity > 0;

        $isGuest = ! auth()->check();

        $isPelanggan = auth()->check()
            && auth()->user()->role === 'pelanggan';
    @endphp

    <section class="bg-[#f7f9f2] py-8 sm:py-10 lg:py-12">
        <div class="mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
            <div class="mb-5">
                <a
                    href="{{ route('products') }}"
                    class="inline-flex items-center gap-2 text-sm font-semibold text-[#8fb339] transition hover:text-[#6f8f2a]"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4 rotate-180"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M5 12h14m-6-6 6 6-6 6"
                        />
                    </svg>

                    {{ ui_text('products.back_to_catalog', 'Kembali ke Katalog Produk') }}
                </a>
            </div>

            <div class="rounded-[2rem] border border-[#dfe9c7] bg-white p-4 shadow-sm sm:p-5 lg:p-6">
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-[0.95fr_1.25fr_0.9fr] lg:items-start">
                    <div class="rounded-[1.5rem] bg-[#eaf1dc] p-4">
                        <div class="flex h-[310px] items-center justify-center overflow-hidden rounded-[1.25rem] bg-[#f7f9f2] sm:h-[360px] lg:h-[390px]">
                            @if ($imageUrl)
                                <img
                                    src="{{ $imageUrl }}"
                                    alt="{{ $productName }}"
                                    class="h-full w-full object-contain p-6"
                                >
                            @else
                                <div class="flex h-full w-full flex-col items-center justify-center px-6 text-center">
                                    <div class="mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-white text-[#8fb339] shadow-sm">
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="h-10 w-10"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="1.7"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M20 7.5 12 3 4 7.5m16 0L12 12m8-4.5v9L12 21m0-9L4 7.5m8 4.5v9M4 7.5v9L12 21"
                                            />
                                        </svg>
                                    </div>

                                    <p class="text-sm font-bold text-[#254832]">
                                        {{ ui_text('fallback.product_title', 'Gambar Produk') }}
                                    </p>

                                    <p class="mt-2 max-w-xs text-xs leading-5 text-[#7b8c61]">
                                        {{ ui_text('fallback.product_text', 'Gambar produk akan tersedia setelah diunggah oleh Admin.') }}
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="lg:border-r lg:border-[#e4ead7] lg:pr-6">
                        <div class="mb-4 flex flex-wrap items-center gap-2">
                            <span class="inline-flex rounded-full bg-[#eaf1dc] px-4 py-1.5 text-xs font-semibold text-[#5d6f50]">
                                {{ $categoryName }}
                            </span>

                            <span class="inline-flex rounded-full bg-[#f7f9f2] px-4 py-1.5 text-xs font-semibold text-[#7b8c61] ring-1 ring-[#dfe9c7]">
                                {{ $product->size }} / {{ $product->unit }}
                            </span>
                        </div>

                        <h1 class="text-2xl font-bold leading-snug tracking-tight text-[#173c2a] sm:text-3xl lg:text-4xl">
                            {{ $productName }}
                        </h1>

                        <div class="mt-5 flex flex-wrap items-end gap-3">
                            <p class="text-3xl font-bold text-[#173c2a] sm:text-4xl">
                                Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                            </p>

                            @if ($isAvailable)
                                <span class="mb-1 inline-flex rounded-full bg-[#eaf1dc] px-3 py-1 text-xs font-semibold text-[#6f8f2a]">
                                    {{ ui_text('products.stock', 'Stok') }} {{ $stockQuantity }}
                                </span>
                            @else
                                <span class="mb-1 inline-flex rounded-full bg-[#fff4f2] px-3 py-1 text-xs font-semibold text-[#b9483f]">
                                    {{ ui_text('products.out_of_stock', 'Stok Habis') }}
                                </span>
                            @endif
                        </div>

                        <div class="mt-6">
                            <h2 class="text-base font-bold text-[#173c2a]">
                                {{ ui_text('products.description', 'Deskripsi Produk') }}
                            </h2>

                            <p class="mt-3 text-sm leading-7 text-[#5d6f50]">
                                {{ $description }}
                            </p>
                        </div>

                        @if (! empty($specification))
                            <div class="mt-6">
                                <h2 class="text-base font-bold text-[#173c2a]">
                                    {{ ui_text('products.specification', 'Spesifikasi Produk') }}
                                </h2>

                                <div class="mt-3 rounded-[1.5rem] border border-[#dfe9c7] bg-[#f7f9f2] p-4 text-sm leading-7 text-[#5d6f50]">
                                    {!! nl2br(e($specification)) !!}
                                </div>
                            </div>
                        @endif
                    </div>

                    <aside
                        class="rounded-[1.5rem] border border-[#dfe9c7] bg-[#f7f9f2] p-5 shadow-sm"
                        x-data="{
                            quantity: 1,
                            max: {{ max($stockQuantity, 1) }},
                            price: {{ (float) $product->price }}
                        }"
                    >
                        <h2 class="text-lg font-bold text-[#173c2a]">
                            {{ ui_text('products.purchase_title', 'Atur Pesanan') }}
                        </h2>

                        <div class="mt-5 flex items-center gap-3 rounded-[1.25rem] bg-white p-3">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-[#eaf1dc] text-[#8fb339]">
                                @if ($imageUrl)
                                    <img
                                        src="{{ $imageUrl }}"
                                        alt="{{ $productName }}"
                                        class="h-full w-full rounded-xl object-contain p-1"
                                    >
                                @else
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="h-7 w-7"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M20 7.5 12 3 4 7.5m16 0L12 12m8-4.5v9L12 21m0-9L4 7.5m8 4.5v9M4 7.5v9L12 21"
                                        />
                                    </svg>
                                @endif
                            </div>

                            <div class="min-w-0">
                                <p class="line-clamp-2 text-sm font-semibold leading-5 text-[#173c2a]">
                                    {{ $productName }}
                                </p>

                                <p class="mt-1 text-xs text-[#7b8c61]">
                                    {{ $product->size }} / {{ $product->unit }}
                                </p>
                            </div>
                        </div>

                        @if ($isPelanggan)
                            <form
                                method="POST"
                                action="{{ route('cart.items.store') }}"
                                class="mt-5"
                            >
                                @csrf

                                <input
                                    type="hidden"
                                    name="product_id"
                                    value="{{ $product->id }}"
                                >

                                <p class="mb-2 text-sm font-semibold text-[#173c2a]">
                                    {{ ui_text('products.quantity', 'Jumlah') }}
                                </p>

                                <div class="flex items-center justify-between gap-3">
                                    <div class="inline-flex h-11 items-center overflow-hidden rounded-full border border-[#cddcb4] bg-white">
                                        <button
                                            type="button"
                                            @click="quantity = Math.max(1, quantity - 1)"
                                            :disabled="quantity <= 1 || {{ $isAvailable ? 'false' : 'true' }}"
                                            class="flex h-11 w-11 items-center justify-center text-lg font-bold text-[#8fb339] transition disabled:cursor-not-allowed disabled:text-[#bcc5b4]"
                                        >
                                            −
                                        </button>

                                        <input
                                            type="number"
                                            name="quantity"
                                            x-model.number="quantity"
                                            min="1"
                                            max="{{ max($stockQuantity, 1) }}"
                                            {{ $isAvailable ? '' : 'disabled' }}
                                            class="h-11 w-14 border-x border-[#e4ead7] bg-white text-center text-sm font-bold text-[#173c2a] outline-none"
                                        >

                                        <button
                                            type="button"
                                            @click="quantity = Math.min(max, quantity + 1)"
                                            :disabled="quantity >= max || {{ $isAvailable ? 'false' : 'true' }}"
                                            class="flex h-11 w-11 items-center justify-center text-lg font-bold text-[#8fb339] transition disabled:cursor-not-allowed disabled:text-[#bcc5b4]"
                                        >
                                            +
                                        </button>
                                    </div>

                                    <p class="text-sm font-semibold text-[#5d6f50]">
                                        {{ ui_text('products.stock', 'Stok') }} {{ $stockQuantity }}
                                    </p>
                                </div>

                                <div class="mt-6 border-t border-[#dfe9c7] pt-5">
                                    <div class="flex items-center justify-between gap-4">
                                        <p class="text-sm font-medium text-[#5d6f50]">
                                            Subtotal
                                        </p>

                                        <p class="text-xl font-bold text-[#173c2a]">
                                            Rp
                                            <span
                                                x-text="new Intl.NumberFormat('id-ID').format(price * quantity)"
                                            ></span>
                                        </p>
                                    </div>
                                </div>

                                @if ($isAvailable)
                                    <button
                                        type="submit"
                                        class="mt-6 inline-flex h-12 w-full items-center justify-center gap-2 rounded-full bg-[#8fb339] text-sm font-bold text-white shadow-sm transition hover:bg-[#789b2f]"
                                    >
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="h-5 w-5"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="2"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M2.25 3h1.5l2.4 12.15a2.25 2.25 0 0 0 2.2 1.8h8.72a2.25 2.25 0 0 0 2.18-1.7L21 7.5H5.25"
                                            />

                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M12 9v6m3-3H9"
                                            />
                                        </svg>

                                        {{ ui_text('products.add_to_cart', 'Tambah Keranjang') }}
                                    </button>
                                @else
                                    <button
                                        type="button"
                                        disabled
                                        class="mt-6 inline-flex h-12 w-full cursor-not-allowed items-center justify-center rounded-full bg-[#e3e8dc] text-sm font-bold text-[#899480]"
                                    >
                                        {{ ui_text('products.out_of_stock', 'Stok Habis') }}
                                    </button>
                                @endif
                            </form>
                       @elseif ($isGuest)
    <div class="mt-5 rounded-[1.25rem] border border-[#dfe9c7] bg-white p-4">
        <p class="text-sm font-bold text-[#173c2a]">
            Masuk untuk Melanjutkan
        </p>

        <p class="mt-1 text-xs font-medium leading-5 text-[#7b8c61]">
            Silakan masuk atau daftar sebagai pelanggan untuk menambahkan produk ke keranjang.
        </p>

        @if ($isAvailable)
            <a
                href="{{ route('login') }}"
                class="mt-4 inline-flex h-12 w-full items-center justify-center gap-2 rounded-full bg-[#8fb339] px-5 text-sm font-bold text-white shadow-sm transition hover:bg-[#789b2f]"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-5 w-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M2.25 3h1.5l2.4 12.15a2.25 2.25 0 0 0 2.2 1.8h8.72a2.25 2.25 0 0 0 2.18-1.7L21 7.5H5.25"
                    />

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M12 9v6m3-3H9"
                    />
                </svg>

                Tambah Keranjang
            </a>

            <div class="mt-3 flex items-center justify-center gap-1 text-xs font-medium text-[#7b8c61]">
                <span>Belum memiliki akun?</span>

                <a
                    href="{{ route('register') }}"
                    class="font-bold text-[#6f8f2a] transition hover:text-[#8fb339]"
                >
                    Daftar
                </a>
            </div>
        @else
            <button
                type="button"
                disabled
                class="mt-4 inline-flex h-12 w-full cursor-not-allowed items-center justify-center rounded-full bg-[#e3e8dc] text-sm font-bold text-[#899480]"
            >
                {{ ui_text('products.out_of_stock', 'Stok Habis') }}
            </button>
        @endif

@else
    <div class="mt-5 rounded-xl border border-[#dfe9c7] bg-white px-4 py-4">
        <p class="text-sm font-bold text-[#173c2a]">
            Mode Informasi Produk
        </p>

        <p class="mt-1 text-xs font-medium leading-5 text-[#7b8c61]">
            Fitur keranjang belanja hanya tersedia untuk akun pelanggan.
        </p>
    </div>
@endif
                    </aside>
                </div>
            </div>
        </div>
    </section>
@endsection