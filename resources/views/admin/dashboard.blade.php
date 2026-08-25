@extends('layouts.admin.app')

@section('title', 'Dashboard Admin - PT Primer Agro Lestari')
@section('page_title', 'Dashboard')

@section('content')
    @php
        $totalProducts = \Illuminate\Support\Facades\DB::table('products')->count();
        $totalCategories = \Illuminate\Support\Facades\DB::table('categories')->count();
        $totalOrders = \Illuminate\Support\Facades\DB::table('orders')->count();
        $totalArticles = \Illuminate\Support\Facades\DB::table('articles')->count();

        $latestProducts = \Illuminate\Support\Facades\DB::table('products')
            ->latest()
            ->limit(5)
            ->get();

        $latestOrders = \Illuminate\Support\Facades\DB::table('orders')
            ->latest()
            ->limit(5)
            ->get();

        $orderStatusLabels = [
            'menunggu_pembayaran' => 'Menunggu Pembayaran',
            'diproses' => 'Diproses',
            'dikirim' => 'Dikirim',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];
    @endphp

    <div class="mb-6 grid grid-cols-1 gap-5 xl:grid-cols-[1.1fr_0.9fr]">
        <div class="overflow-hidden rounded-[2rem] border border-[#cddcb4] bg-[#173c2a] p-6 text-white shadow-sm">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#b8d57b]">
                        PT Primer Agro Lestari
                    </p>

                    <h2 class="mt-2 text-2xl font-bold">
                        Kelola Website & E-Commerce
                    </h2>
                </div>

                <a
                    href="{{ route('home') }}"
                    class="inline-flex items-center justify-center rounded-full bg-[#b8d57b] px-5 py-2.5 text-sm font-bold text-[#173c2a] transition hover:bg-[#d5ee9b]"
                >
                    Lihat Website
                </a>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
                <div class="rounded-2xl bg-white/10 p-4">
                    <p class="text-2xl font-bold">
                        {{ $totalProducts }}
                    </p>

                    <p class="mt-1 text-xs text-white/70">
                        Produk
                    </p>
                </div>

                <div class="rounded-2xl bg-white/10 p-4">
                    <p class="text-2xl font-bold">
                        {{ $totalCategories }}
                    </p>

                    <p class="mt-1 text-xs text-white/70">
                        Kategori
                    </p>
                </div>

                <div class="rounded-2xl bg-white/10 p-4">
                    <p class="text-2xl font-bold">
                        {{ $totalOrders }}
                    </p>

                    <p class="mt-1 text-xs text-white/70">
                        Pesanan
                    </p>
                </div>

                <div class="rounded-2xl bg-white/10 p-4">
                    <p class="text-2xl font-bold">
                        {{ $totalArticles }}
                    </p>

                    <p class="mt-1 text-xs text-white/70">
                        Artikel
                    </p>
                </div>
            </div>
        </div>

        <div class="rounded-[2rem] border border-[#cddcb4] bg-white p-6 shadow-sm">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#8fb339]">
                    Aksi Cepat
                </p>

                <h3 class="mt-2 text-xl font-bold text-[#173c2a]">
                    Kelola Data
                </h3>
            </div>

            <div class="mt-5 grid grid-cols-2 gap-3">
                <a
                    href="{{ route('admin.products.create') }}"
                    class="rounded-2xl border border-[#cddcb4] bg-[#f7f9f2] p-4 text-sm font-bold text-[#173c2a] transition hover:border-[#8fb339] hover:bg-[#eaf1dc]"
                >
                    + Produk
                </a>

                <a
                    href="{{ route('admin.articles.create') }}"
                    class="rounded-2xl border border-[#cddcb4] bg-[#f7f9f2] p-4 text-sm font-bold text-[#173c2a] transition hover:border-[#8fb339] hover:bg-[#eaf1dc]"
                >
                    + Artikel
                </a>

                <a
                    href="{{ route('admin.stocks.index') }}"
                    class="rounded-2xl border border-[#cddcb4] bg-[#f7f9f2] p-4 text-sm font-bold text-[#173c2a] transition hover:border-[#8fb339] hover:bg-[#eaf1dc]"
                >
                    Kelola Stok
                </a>

                <a
                    href="{{ route('admin.orders.index') }}"
                    class="rounded-2xl border border-[#cddcb4] bg-[#f7f9f2] p-4 text-sm font-bold text-[#173c2a] transition hover:border-[#8fb339] hover:bg-[#eaf1dc]"
                >
                    Pesanan
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <div class="rounded-[2rem] border border-[#cddcb4] bg-white p-6 shadow-sm">
            <div class="mb-5 flex items-center justify-between gap-4">
                <h3 class="text-xl font-bold text-[#173c2a]">
                    Produk Terbaru
                </h3>

                <a
                    href="{{ route('admin.products.index') }}"
                    class="text-sm font-bold text-[#8fb339] hover:text-[#789b2f]"
                >
                    Kelola
                </a>
            </div>

            <div class="overflow-hidden rounded-[1.5rem] border border-[#dfe9c7]">
                <table class="min-w-full divide-y divide-[#dfe9c7]">
                    <thead class="bg-[#eaf1dc]">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-[#5d6f50]">
                                Produk
                            </th>

                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-[#5d6f50]">
                                Harga
                            </th>

                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-[#5d6f50]">
                                Status
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#e4ead7] bg-white">
                        @forelse ($latestProducts as $product)
                            <tr class="hover:bg-[#f7f9f2]">
                                <td class="px-4 py-3 text-sm font-bold text-[#173c2a]">
                                    {{ $product->name }}
                                </td>

                                <td class="px-4 py-3 text-sm font-semibold text-[#5d6f50]">
                                    Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-3">
                                    <span class="rounded-full bg-[#eaf1dc] px-3 py-1 text-xs font-bold text-[#6f8f2a]">
                                        {{ ucfirst($product->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-6 text-center text-sm text-[#7b8c61]">
                                    Belum ada produk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-[2rem] border border-[#cddcb4] bg-white p-6 shadow-sm">
            <div class="mb-5 flex items-center justify-between gap-4">
                <h3 class="text-xl font-bold text-[#173c2a]">
                    Pesanan Terbaru
                </h3>

                <a
                    href="{{ route('admin.orders.index') }}"
                    class="text-sm font-bold text-[#8fb339] hover:text-[#789b2f]"
                >
                    Kelola
                </a>
            </div>

            <div class="space-y-3">
                @forelse ($latestOrders as $order)
                    <a
                        href="{{ route('admin.orders.show', $order->id) }}"
                        class="block rounded-2xl border border-[#dfe9c7] bg-[#f7f9f2] p-4 transition hover:border-[#8fb339] hover:bg-[#eef4e6]"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <p class="min-w-0 break-all text-sm font-bold text-[#173c2a]">
                                {{ $order->order_number }}
                            </p>

                            <span class="shrink-0 rounded-full bg-white px-3 py-1 text-xs font-bold text-[#8fb339]">
                                {{ $orderStatusLabels[$order->status] ?? ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </div>

                        <p class="mt-2 text-sm font-semibold text-[#5d6f50]">
                            Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}
                        </p>
                    </a>
                @empty
                    <div class="rounded-2xl border border-dashed border-[#cddcb4] bg-[#f7f9f2] p-6 text-center text-sm text-[#7b8c61]">
                        Belum ada pesanan.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection