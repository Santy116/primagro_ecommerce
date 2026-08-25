@extends('layouts.public.app')

@section('title', 'Checkout - PT Primer Agro Lestari')

@section('content')
    @php
        $hasIssues = count($issues) > 0;

        $selectedAddressId = $addresses->isNotEmpty()
            ? (int) old(
                'customer_address_id',
                $defaultAddress?->id ?? $addresses->first()?->id
            )
            : null;
    @endphp

    <section class="min-h-[70vh] bg-[#f7f9f2] py-6 sm:py-8 lg:py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-6">
                <a
                    href="{{ route('cart.index') }}"
                    class="inline-flex items-center gap-2 text-xs font-bold text-[#6f8f2a] transition hover:text-[#173c2a]"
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
                            d="m15 18-6-6 6-6"
                        />
                    </svg>

                    Kembali ke Keranjang
                </a>

                <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-[#173c2a] sm:text-3xl">
                    Checkout
                </h1>

                <p class="mt-1 text-sm font-medium text-[#748264]">
                    Periksa data penerima dan produk sebelum membuat pesanan.
                </p>
            </div>

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="mb-5 rounded-2xl border border-[#efd2ce] bg-[#fff5f3] p-4">
                    @foreach ($errors->all() as $error)
                        <p class="text-sm font-semibold leading-6 text-[#b9483f]">
                            {{ $error }}
                        </p>
                    @endforeach
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('checkout.store') }}"
                class="grid grid-cols-1 items-start gap-5 lg:grid-cols-[minmax(0,1fr)_380px]"
            >
                @csrf

                <input
                    type="hidden"
                    name="checkout_reference"
                    value="{{ $checkoutReference }}"
                >

                {{-- =========================================================
                    KOLOM KIRI
                ========================================================== --}}
                <div class="min-w-0 space-y-5">

                    {{-- Data Penerima --}}
                    <div class="w-full rounded-[2rem] border border-[#dfe9c7] bg-white p-5 shadow-sm sm:p-6">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0">
                                <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#8fb339]">
                                    Data Penerima
                                </p>

                                <h2 class="mt-1 text-xl font-extrabold text-[#173c2a]">
                                    Pilih Alamat Pengiriman
                                </h2>

                                <p class="mt-1 text-sm font-medium leading-6 text-[#748264]">
                                    Pilih alamat yang akan digunakan untuk pesanan ini.
                                </p>
                            </div>

                            <a
                                href="{{ route('pelanggan.addresses.index') }}"
                                class="inline-flex shrink-0 items-center text-sm font-bold text-[#6f8f2a] transition hover:text-[#173c2a]"
                            >
                                Kelola Alamat
                            </a>
                        </div>

                        <div class="mt-5">
                            @if ($addresses->isNotEmpty())
                                <div class="space-y-3">
                                    @foreach ($addresses as $address)
                                        <label
                                            for="customer_address_{{ $address->id }}"
                                            class="block cursor-pointer"
                                        >
                                            <div class="flex items-start gap-3 rounded-2xl border border-[#dfe9c7] bg-[#f9fbf6] p-4 transition hover:border-[#a9c66d] hover:bg-[#f5f9ee]">
                                                <input
                                                    id="customer_address_{{ $address->id }}"
                                                    type="radio"
                                                    name="customer_address_id"
                                                    value="{{ $address->id }}"
                                                    class="mt-1 h-4 w-4 shrink-0 cursor-pointer accent-[#7da22e]"
                                                    {{ $selectedAddressId === (int) $address->id ? 'checked' : '' }}
                                                    required
                                                >

                                                <div class="min-w-0 flex-1">
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <p class="font-extrabold text-[#173c2a]">
                                                            {{ $address->label }}
                                                        </p>

                                                        @if ($address->is_default)
                                                            <span class="rounded-full bg-[#dfecc1] px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider text-[#5d7d1f]">
                                                                Utama
                                                            </span>
                                                        @endif
                                                    </div>

                                                    <div class="mt-3 space-y-1">
                                                        <p class="text-sm font-bold text-[#35573f]">
                                                            {{ $address->recipient_name }}
                                                        </p>

                                                        <p class="text-sm font-medium text-[#65745a]">
                                                            {{ $address->phone }}
                                                        </p>

                                                        <p class="pt-1 text-sm font-medium leading-6 text-[#65745a]">
                                                            {{ $address->address }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>

                                @error('customer_address_id')
                                    <p class="mt-3 text-sm font-semibold text-[#b9483f]">
                                        {{ $message }}
                                    </p>
                                @enderror
                            @else
                                <div class="rounded-2xl border border-dashed border-[#cddcb4] bg-[#f7f9f2] p-5">
                                    <p class="font-bold text-[#173c2a]">
                                        Belum ada alamat pengiriman
                                    </p>

                                    <p class="mt-1 text-sm font-medium leading-6 text-[#748264]">
                                        Tambahkan alamat terlebih dahulu sebelum membuat pesanan.
                                    </p>

                                    <a
                                        href="{{ route('pelanggan.addresses.index') }}"
                                        class="mt-4 inline-flex items-center rounded-full border border-[#8fb339] px-4 py-2 text-sm font-bold text-[#6f8f2a] transition hover:bg-[#eef4e6]"
                                    >
                                        Tambah Alamat
                                    </a>
                                </div>
                            @endif
                        </div>

                        {{-- Email --}}
                        <div class="mt-5 rounded-2xl border border-[#e2ead6] bg-[#f7f9f2] p-4">
                            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0">
                                    <p class="text-xs font-bold uppercase tracking-wider text-[#7b8c61]">
                                        Email
                                    </p>

                                    <p class="mt-1 break-all text-sm font-bold text-[#173c2a]">
                                        {{ $user->email }}
                                    </p>
                                </div>

                                @if ($user->hasVerifiedEmail())
                                    <span class="inline-flex w-fit shrink-0 rounded-full bg-[#eaf1dc] px-3 py-1.5 text-xs font-bold text-[#6f8f2a]">
                                        Email Terverifikasi
                                    </span>
                                @endif
                            </div>

                            <p class="mt-2 text-xs font-medium leading-5 text-[#7b8c61]">
                                Menggunakan email akun yang telah diverifikasi.
                            </p>
                        </div>
                    </div>

                    {{-- Produk Dipesan --}}
                    <div class="w-full overflow-hidden rounded-[2rem] border border-[#dfe9c7] bg-white shadow-sm">
                        <div class="border-b border-[#edf0e8] px-5 py-5 sm:px-6">
                            <h2 class="text-base font-extrabold text-[#173c2a]">
                                Produk Dipesan
                            </h2>

                            <p class="mt-1 text-xs font-medium text-[#7b8c61]">
                                {{ $cart->items->count() }} produk dalam keranjang.
                            </p>
                        </div>

                        <div class="divide-y divide-[#edf0e8]">
                            @foreach ($cart->items as $item)
                                @php
                                    $product = $item->product;

                                    $stockQuantity = (int) (
                                        $product?->stock?->quantity ?? 0
                                    );

                                    $invalid = ! $product
                                        || $product->status !== 'aktif'
                                        || $stockQuantity <= 0
                                        || (int) $item->quantity > $stockQuantity;

                                    $imagePath = $product?->main_image;

                                    $imageUrl = $imagePath
                                        && file_exists(public_path($imagePath))
                                            ? asset($imagePath)
                                            : null;

                                    $itemSubtotal = (float) (
                                        $product?->price ?? 0
                                    ) * (int) $item->quantity;
                                @endphp

                                <div class="flex items-start gap-4 p-5 sm:p-6">
                                    {{-- Product Image --}}
                                    <div class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[#e5eadc] bg-[#f8faf5]">
                                        @if ($imageUrl)
                                            <img
                                                src="{{ $imageUrl }}"
                                                alt="{{ $product?->name ?? 'Produk' }}"
                                                class="h-full w-full object-contain p-2"
                                            >
                                        @else
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="h-8 w-8 text-[#8fb339]"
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

                                    {{-- Product Information --}}
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-start justify-between gap-4">
                                            <div class="min-w-0">
                                                <p class="line-clamp-2 text-sm font-extrabold leading-5 text-[#173c2a]">
                                                    {{ $product?->name ?? 'Produk tidak tersedia' }}
                                                </p>

                                                <p class="mt-1 text-xs font-medium text-[#7b8c61]">
                                                    {{ $product?->code ?? '-' }}

                                                    @if ($product?->size)
                                                        · {{ $product->size }}
                                                    @endif
                                                </p>
                                            </div>

                                            @if ($invalid)
                                                <span class="shrink-0 rounded-full bg-[#fff4f2] px-2.5 py-1 text-[10px] font-bold text-[#b9483f]">
                                                    Periksa
                                                </span>
                                            @endif
                                        </div>

                                        <div class="mt-4 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                                            <div>
                                                <p class="text-xs font-medium text-[#7b8c61]">
                                                    {{ $item->quantity }} ×
                                                    Rp {{ number_format(
                                                        (float) ($product?->price ?? 0),
                                                        0,
                                                        ',',
                                                        '.'
                                                    ) }}
                                                </p>

                                                <p class="mt-1 text-[11px] font-semibold text-[#8a9680]">
                                                    Stok tersedia: {{ $stockQuantity }}
                                                </p>
                                            </div>

                                            <p class="text-sm font-extrabold text-[#173c2a]">
                                                Rp {{ number_format(
                                                    $itemSubtotal,
                                                    0,
                                                    ',',
                                                    '.'
                                                ) }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- =========================================================
                    KOLOM KANAN — RINGKASAN
                ========================================================== --}}
                <aside class="w-full rounded-[2rem] border border-[#dfe9c7] bg-white p-5 shadow-sm sm:p-6 lg:sticky lg:top-24">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#8fb339]">
                            Ringkasan
                        </p>

                        <h2 class="mt-1 text-xl font-extrabold text-[#173c2a]">
                            Ringkasan Pesanan
                        </h2>
                    </div>

                    <div class="mt-5 space-y-3">
                        <div class="flex items-center justify-between gap-4">
                            <span class="text-sm font-medium text-[#748264]">
                                Total Item
                            </span>

                            <span class="text-sm font-bold text-[#173c2a]">
                                {{ $cart->items->sum('quantity') }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between gap-4">
                            <span class="text-sm font-medium text-[#748264]">
                                Subtotal Produk
                            </span>

                            <span class="text-sm font-bold text-[#173c2a]">
                                Rp {{ number_format(
                                    $subtotal,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between gap-4">
                            <span class="text-sm font-medium text-[#748264]">
                                Pengiriman
                            </span>

                            <span class="text-xs font-semibold text-[#7b8c61]">
                                Belum dihitung
                            </span>
                        </div>
                    </div>

                    <div class="mt-5 border-t border-[#edf0e8] pt-5">
                        <div class="flex items-end justify-between gap-4">
                            <span class="text-sm font-extrabold text-[#173c2a]">
                                Total Produk
                            </span>

                            <span class="text-xl font-extrabold tracking-tight text-[#173c2a]">
                                Rp {{ number_format(
                                    $total,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </span>
                        </div>
                    </div>

                    {{-- Checkout Button --}}
                    @if ($addresses->isEmpty())
                        <button
                            type="button"
                            disabled
                            class="mt-6 inline-flex h-11 w-full cursor-not-allowed items-center justify-center rounded-xl bg-[#dfe5d5] px-5 text-sm font-bold text-[#87917c]"
                        >
                            Tambahkan Alamat Terlebih Dahulu
                        </button>

                        <p class="mt-2 text-center text-xs font-medium leading-5 text-[#a36e27]">
                            Tambahkan alamat pengiriman sebelum melanjutkan.
                        </p>
                    @elseif ($hasIssues)
                        <button
                            type="button"
                            disabled
                            class="mt-6 inline-flex h-11 w-full cursor-not-allowed items-center justify-center rounded-xl bg-[#dfe5d5] px-5 text-sm font-bold text-[#87917c]"
                        >
                            Buat Pesanan
                        </button>

                        <p class="mt-2 text-center text-xs font-medium leading-5 text-[#a36e27]">
                            Perbaiki keranjang sebelum melanjutkan.
                        </p>
                    @else
                        <button
                            type="submit"
                            class="mt-6 inline-flex h-11 w-full items-center justify-center rounded-xl bg-[#173c2a] px-5 text-sm font-bold text-white transition hover:bg-[#244f39] focus:outline-none focus:ring-2 focus:ring-[#173c2a]/20"
                        >
                            Buat Pesanan
                        </button>

                        <p class="mt-2 text-center text-xs font-medium leading-5 text-[#7b8c61]">
                            Pesanan dibuat dengan status menunggu pembayaran.
                        </p>
                    @endif

                    <div class="mt-5 rounded-xl bg-[#f5f8ef] px-4 py-3">
                        <p class="text-[11px] font-medium leading-5 text-[#718064]">
                            Harga dan stok diverifikasi kembali oleh sistem saat pesanan dibuat.
                        </p>
                    </div>
                </aside>
            </form>
        </div>
    </section>
@endsection