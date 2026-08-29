@props([
    'product',
])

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

    $stockQuantity = (int) ($product->stock?->quantity ?? 0);

    $isAvailable = $product->status === 'aktif'
        && $stockQuantity > 0;

$isGuest = ! auth()->check();

$isPelanggan = auth()->check()
    && auth()->user()->role === 'pelanggan';

$showCartAction = $isGuest || $isPelanggan;
@endphp

<article {{ $attributes->merge([
    'class' => 'group flex h-full min-h-[390px] flex-col overflow-hidden rounded-[1.4rem] border border-[#dfe9c7] bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl sm:min-h-[520px] sm:rounded-[2rem]'
]) }}>
    <div class="relative m-4 mb-0 flex h-64 items-center justify-center overflow-hidden rounded-[1.6rem] bg-[#eaf1dc]">
        <div class="absolute left-4 top-4 z-10 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-[#5d6f50] shadow-sm">
            {{ $categoryName }}
        </div>

        @if (! $isAvailable)
            <div class="absolute right-4 top-4 z-10 rounded-full bg-[#fff4f2] px-3 py-1 text-[10px] font-bold text-[#b9483f] shadow-sm">
                Stok Habis
            </div>
        @endif

        @if ($imageUrl)
            <img
                src="{{ $imageUrl }}"
                alt="{{ $productName }}"
                class="h-full w-full object-contain p-6 transition duration-500 group-hover:scale-105"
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

                <p class="text-sm font-semibold text-[#254832]">
                    {{ ui_text('fallback.product_title', 'Gambar Produk') }}
                </p>

                <p class="mt-2 max-w-[12rem] text-xs leading-5 text-[#7b8c61]">
                    {{ ui_text('fallback.product_text', 'Gambar produk akan tersedia setelah diunggah oleh Admin.') }}
                </p>
            </div>
        @endif
    </div>

    <div class="flex flex-1 flex-col p-3 sm:p-6">
        <div class="mb-2 sm:mb-4">
            <h3 class="line-clamp-2 min-h-[2.5rem] text-sm font-bold leading-snug text-[#173c2a] sm:min-h-[3.25rem] sm:text-xl">
                {{ $productName }}
            </h3>

            <p class="mt-1 text-xs font-medium text-[#7b8c61] sm:mt-2 sm:text-sm">
                {{ $product->size }} / {{ $product->unit }}
            </p>
        </div>

        <p class="line-clamp-2 min-h-[2.25rem] text-xs leading-5 text-[#5d6f50] sm:line-clamp-3 sm:min-h-[4.5rem] sm:text-sm sm:leading-6">
            {{ $description }}
        </p>

        <div class="mt-3 pt-3 sm:mt-auto sm:pt-6">
            <div class="mb-3 flex items-end justify-between gap-2 sm:mb-5 sm:gap-4">
                <div class="min-w-0">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.15em] text-[#7b8c61] sm:text-xs">
                        Harga
                    </p>

                    <p class="mt-1 truncate text-sm font-bold text-[#8fb339] sm:text-xl">
                        Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                    </p>
                </div>

                <div class="shrink-0 rounded-full bg-[#f7f9f2] px-2.5 py-1 text-[10px] font-semibold text-[#5d6f50] sm:px-3 sm:text-xs">
                    Stok {{ $stockQuantity }}
                </div>
            </div>

            <div class="{{ $showCartAction ? 'grid grid-cols-[minmax(0,1fr)_42px] gap-2 sm:grid-cols-2' : '' }}">
                <a
                    href="{{ route('products.detail', $product->slug) }}"
                    class="inline-flex h-10 w-full items-center justify-center gap-1.5 rounded-full border border-[#8fb339] bg-white px-3 text-xs font-bold text-[#6f8f2a] transition hover:bg-[#eaf1dc] sm:h-11 sm:text-sm"
                >
                    <span class="sm:hidden">
                        Detail
                    </span>

                    <span class="hidden sm:inline">
                        {{ ui_text('button.view_detail', 'Lihat Detail') }}
                    </span>
                </a>

                @if ($showCartAction)
    @if ($isAvailable)
        @if ($isPelanggan)
            <form
                method="POST"
                action="{{ route('cart.items.store') }}"
            >
                @csrf

                <input
                    type="hidden"
                    name="product_id"
                    value="{{ $product->id }}"
                >

                <input
                    type="hidden"
                    name="quantity"
                    value="1"
                >

                <button
                    type="submit"
                    class="inline-flex h-10 w-full items-center justify-center gap-2 rounded-full bg-[#8fb339] px-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#789b2f] sm:h-11 sm:px-4 sm:text-sm"
                    title="Tambah ke Keranjang"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4 shrink-0"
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

                    <span class="hidden sm:inline">
                        Keranjang
                    </span>
                </button>
            </form>
        @else
            <a
                href="{{ route('login') }}"
                class="inline-flex h-10 w-full items-center justify-center gap-2 rounded-full bg-[#8fb339] px-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#789b2f] sm:h-11 sm:px-4 sm:text-sm"
                title="Masuk untuk menambahkan ke keranjang"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-4 w-4 shrink-0"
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

                <span class="hidden sm:inline">
                    Keranjang
                </span>
            </a>
        @endif
    @else
        <button
            type="button"
            disabled
            class="inline-flex h-10 w-full cursor-not-allowed items-center justify-center rounded-full bg-[#e3e8dc] text-xs font-bold text-[#8b9582] sm:h-11"
            title="Stok Habis"
        >
            <svg
                xmlns="http://www.w3.org/2000/svg"
                class="h-4 w-4"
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
            </svg>
        </button>
    @endif
@endif
            </div>
        </div>
    </div>
</article>