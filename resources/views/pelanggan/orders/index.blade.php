@extends('layouts.public.app')

@section('title', 'Pesanan Saya - PT Primer Agro Lestari')

@section('content')
    @php
        $statusLabels = [
            'menunggu_pembayaran' => 'Menunggu Pembayaran',
            'diproses' => 'Diproses',
            'dikirim' => 'Dikirim',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];

        $statusClasses = [
            'menunggu_pembayaran' => 'bg-[#fff8e8] text-[#9b711c]',
            'diproses' => 'bg-[#eef4e6] text-[#6f8f2a]',
            'dikirim' => 'bg-[#edf5f8] text-[#397286]',
            'selesai' => 'bg-[#eaf5ee] text-[#38734b]',
            'dibatalkan' => 'bg-[#fff2ef] text-[#b9483f]',
        ];
    @endphp

    <section class="min-h-[70vh] bg-[#f7f9f2] py-6 sm:py-8 lg:py-10">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="mb-6">
                <h1 class="text-2xl font-extrabold text-[#173c2a] sm:text-3xl">
                    Pesanan Saya
                </h1>

                <p class="mt-1 text-sm font-medium text-[#748264]">
                    Lihat status dan riwayat pesanan Anda.
                </p>
            </div>

            <div class="mb-5 overflow-x-auto">
                <div class="flex min-w-max gap-2">
                    <a
                        href="{{ route('pelanggan.orders.index') }}"
                        class="rounded-full px-4 py-2 text-xs font-bold transition {{ ! request('status') ? 'bg-[#173c2a] text-white' : 'border border-[#d8e2ca] bg-white text-[#5d6f50]' }}"
                    >
                        Semua
                    </a>

                    @foreach ($statusLabels as $value => $label)
                        <a
                            href="{{ route('pelanggan.orders.index', ['status' => $value]) }}"
                            class="rounded-full px-4 py-2 text-xs font-bold transition {{ request('status') === $value ? 'bg-[#173c2a] text-white' : 'border border-[#d8e2ca] bg-white text-[#5d6f50]' }}"
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>

            <form
                method="GET"
                action="{{ route('pelanggan.orders.index') }}"
                class="mb-5 flex gap-2"
            >
                @if (request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nomor pesanan"
                    class="h-11 min-w-0 flex-1 rounded-xl border border-[#cedbbd] bg-white px-4 text-sm text-[#173c2a] outline-none focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                >

                <button
                    type="submit"
                    class="h-11 rounded-xl bg-[#173c2a] px-5 text-sm font-bold text-white"
                >
                    Cari
                </button>
            </form>

            @if ($orders->isEmpty())
                <div class="rounded-2xl border border-[#dfe8d2] bg-white px-5 py-14 text-center shadow-sm">
                    <h2 class="text-lg font-extrabold text-[#173c2a]">
                        Belum ada pesanan
                    </h2>

                    <p class="mt-1 text-sm text-[#748264]">
                        Pesanan yang Anda buat akan tampil di halaman ini.
                    </p>

                    <a
                        href="{{ route('products') }}"
                        class="mt-5 inline-flex h-11 items-center rounded-xl bg-[#173c2a] px-6 text-sm font-bold text-white"
                    >
                        Lihat Produk
                    </a>
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($orders as $order)
                        <article class="rounded-2xl border border-[#dfe8d2] bg-white p-4 shadow-sm sm:p-5">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="text-sm font-extrabold text-[#173c2a]">
                                            {{ $order->order_number }}
                                        </p>

                                        <span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $statusClasses[$order->status] ?? 'bg-gray-100 text-gray-600' }}">
                                            {{ $statusLabels[$order->status] ?? $order->status }}
                                        </span>
                                    </div>

                                    <p class="mt-1.5 text-xs font-medium text-[#7b8c61]">
                                        {{ $order->order_date?->format('d M Y, H:i') }}
                                        · {{ $order->items_count }} produk
                                    </p>
                                </div>

                                <div class="flex items-center justify-between gap-4 sm:justify-end">
                                    <div class="sm:text-right">
                                        <p class="text-[10px] font-semibold uppercase tracking-wide text-[#8a9680]">
                                            Total
                                        </p>

                                        <p class="mt-0.5 text-base font-extrabold text-[#173c2a]">
                                            Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <a
                                        href="{{ route('pelanggan.orders.show', $order) }}"
                                        class="inline-flex h-10 items-center rounded-xl border border-[#cddcb4] px-4 text-xs font-bold text-[#5f7929] transition hover:bg-[#eef4e6]"
                                    >
                                        Detail
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection