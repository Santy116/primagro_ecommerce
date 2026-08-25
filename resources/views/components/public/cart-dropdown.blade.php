@php
    $cartService = app(\App\Services\CartService::class);
    $cart = $cartService->current(false);

    $cartItems = collect();
    $cartItemCount = 0;
    $cartSubtotal = 0;

    if ($cart) {
        $cart->load([
            'items.product',
        ]);

        $cartItems = $cart->items
            ->sortByDesc('updated_at')
            ->values();

        $cartItemCount = (int) $cartItems->sum('quantity');

        $cartSubtotal = (float) $cartItems->sum(function ($item) {
            return (float) ($item->product?->price ?? 0)
                * (int) $item->quantity;
        });
    }

    $previewItems = $cartItems->take(3);
    $remainingItems = max(0, $cartItems->count() - 3);
@endphp

<details class="group relative">
    <summary
        class="relative inline-flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-full border border-[#dfe9c7] text-[#254832] transition hover:bg-[#eaf1dc] sm:h-11 sm:w-11"
        title="Keranjang"
    >
        <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-5 w-5"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="1.9"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M2.25 3h1.5l2.4 12.15a2.25 2.25 0 0 0 2.2 1.8h8.72a2.25 2.25 0 0 0 2.18-1.7L21 7.5H5.25"
            />
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M9 21a.75.75 0 1 0 0-1.5A.75.75 0 0 0 9 21Zm8.25 0a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Z"
            />
        </svg>

        @if ($cartItemCount > 0)
            <span class="absolute -right-1.5 -top-1.5 flex min-h-5 min-w-5 items-center justify-center rounded-full bg-[#8fb339] px-1 text-[10px] font-extrabold leading-none text-white ring-2 ring-white">
                {{ $cartItemCount > 99 ? '99+' : $cartItemCount }}
            </span>
        @endif
    </summary>

    <div class="absolute right-0 z-50 mt-3 w-[350px] max-w-[calc(100vw-1.5rem)] overflow-hidden rounded-2xl border border-[#e4ead7] bg-white shadow-xl">
        <div class="flex items-center justify-between border-b border-[#edf0e8] px-4 py-3.5">
            <div>
                <h3 class="text-sm font-extrabold text-[#173c2a]">
                    Keranjang
                </h3>

                @if ($cartItemCount > 0)
                    <p class="mt-0.5 text-[11px] font-medium text-[#7b8c61]">
                        {{ $cartItems->count() }} produk
                    </p>
                @endif
            </div>

            <span class="rounded-full bg-[#eef4e6] px-2.5 py-1 text-xs font-bold text-[#6f8f2a]">
                {{ $cartItemCount }} item
            </span>
        </div>

        @if ($cartItems->isEmpty())
            <div class="px-5 py-8 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#eef4e6] text-[#7da22e]">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M2.25 3h1.5l2.4 12.15a2.25 2.25 0 0 0 2.2 1.8h8.72a2.25 2.25 0 0 0 2.18-1.7L21 7.5H5.25"
                        />
                    </svg>
                </div>

                <p class="mt-3 text-sm font-extrabold text-[#173c2a]">
                    Keranjang masih kosong
                </p>

                <p class="mt-1 text-xs font-medium text-[#7b8c61]">
                    Tambahkan produk yang ingin Anda beli.
                </p>

                <a
                    href="{{ route('products') }}"
                    class="mt-4 inline-flex h-10 items-center justify-center rounded-xl bg-[#173c2a] px-5 text-xs font-bold text-white transition hover:bg-[#244f39]"
                >
                    Mulai Belanja
                </a>
            </div>
        @else
            <div class="max-h-[330px] divide-y divide-[#edf0e8] overflow-y-auto">
                @foreach ($previewItems as $item)
                    @php
                        $cartProduct = $item->product;

                        $cartImagePath = $cartProduct?->main_image;

                        $cartImageUrl = $cartImagePath && file_exists(public_path($cartImagePath))
                            ? asset($cartImagePath)
                            : null;

                        $itemSubtotal = (float) ($cartProduct?->price ?? 0)
                            * (int) $item->quantity;
                    @endphp

                    <a
                        href="{{ $cartProduct ? route('products.detail', $cartProduct->slug) : route('cart.index') }}"
                        class="flex gap-3 px-4 py-3 transition hover:bg-[#f8faf5]"
                    >
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[#e4ead7] bg-[#f7f9f2]">
                            @if ($cartImageUrl)
                                <img
                                    src="{{ $cartImageUrl }}"
                                    alt="{{ $cartProduct?->name ?? 'Produk' }}"
                                    class="h-full w-full object-contain p-1.5"
                                >
                            @else
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-6 w-6 text-[#8fb339]"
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

                        <div class="min-w-0 flex-1">
                            <p class="line-clamp-1 text-xs font-extrabold text-[#173c2a]">
                                {{ $cartProduct?->name ?? 'Produk tidak tersedia' }}
                            </p>

                            <p class="mt-1 text-[11px] font-medium text-[#7b8c61]">
                                {{ $item->quantity }} ×
                                Rp {{ number_format((float) ($cartProduct?->price ?? 0), 0, ',', '.') }}
                            </p>

                            <p class="mt-1 text-xs font-bold text-[#6f8f2a]">
                                Rp {{ number_format($itemSubtotal, 0, ',', '.') }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>

            @if ($remainingItems > 0)
                <div class="border-t border-[#edf0e8] bg-[#fafbf8] px-4 py-2 text-center">
                    <p class="text-[11px] font-semibold text-[#7b8c61]">
                        + {{ $remainingItems }} produk lainnya
                    </p>
                </div>
            @endif

            <div class="border-t border-[#edf0e8] p-4">
                <div class="flex items-center justify-between gap-4">
                    <span class="text-xs font-semibold text-[#7b8c61]">
                        Subtotal
                    </span>

                    <span class="text-base font-extrabold text-[#173c2a]">
                        Rp {{ number_format($cartSubtotal, 0, ',', '.') }}
                    </span>
                </div>

                <a
                    href="{{ route('cart.index') }}"
                    class="mt-3 inline-flex h-10 w-full items-center justify-center rounded-xl bg-[#173c2a] px-4 text-xs font-bold text-white transition hover:bg-[#244f39]"
                >
                    Lihat Keranjang
                </a>
            </div>
        @endif
    </div>
</details>

@if (session('success') && ! request()->routeIs('cart.*'))
    <div
        x-data="{ show: true }"
        x-show="show"
        x-init="setTimeout(() => show = false, 2500)"
        x-transition
        class="fixed right-4 top-24 z-[100] max-w-sm rounded-2xl border border-[#d7e5bd] bg-white px-4 py-3 shadow-xl sm:right-6"
    >
        <div class="flex items-start gap-3">
            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#eaf1dc] text-[#6f8f2a]">
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-4 w-4"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2.2"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="m5 12 4 4L19 6"
                    />
                </svg>
            </div>

            <div>
                <p class="text-xs font-extrabold text-[#173c2a]">
                    Keranjang diperbarui
                </p>

                <p class="mt-0.5 text-xs font-medium leading-5 text-[#6d7a61]">
                    {{ session('success') }}
                </p>
            </div>
        </div>
    </div>
@endif

@if (($errors->has('cart') || $errors->has('quantity')) && ! request()->routeIs('cart.*'))
    <div
        x-data="{ show: true }"
        x-show="show"
        x-init="setTimeout(() => show = false, 3500)"
        x-transition
        class="fixed right-4 top-24 z-[100] max-w-sm rounded-2xl border border-[#efd2ce] bg-white px-4 py-3 shadow-xl sm:right-6"
    >
        <p class="text-xs font-extrabold text-[#b9483f]">
            Keranjang tidak dapat diperbarui
        </p>

        <p class="mt-1 text-xs font-medium leading-5 text-[#7b625f]">
            {{ $errors->first('cart') ?: $errors->first('quantity') }}
        </p>
    </div>
@endif