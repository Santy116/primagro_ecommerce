@extends('layouts.pemilik.app')

@section('title', 'Dashboard Pemilik - PT Primer Agro Lestari')
@section('page_title', 'Dashboard Pemilik')

@section('content')
    @php
        $statusLabels = [
            'berhasil' => 'Berhasil',
            'gagal' => 'Gagal',
            'dibatalkan' => 'Dibatalkan',
        ];

        $statusClasses = [
            'berhasil' => 'bg-[#eaf1dc] text-[#6f8f2a]',
            'gagal' => 'bg-[#fff4f2] text-[#b9483f]',
            'dibatalkan' => 'bg-[#f3f0eb] text-[#80664d]',
        ];
    @endphp

    <x-admin.page-header
        title="Dashboard Pemilik"
        subtitle="Ringkasan aktivitas penjualan PT Primer Agro Lestari."
    >
        <x-slot name="actions">
            <x-admin.button.primary
                :href="route('pemilik.reports.index')"
                size="sm"
            >
                Lihat Laporan
            </x-admin.button.primary>
        </x-slot>
    </x-admin.page-header>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-[1.5rem] border border-[#dbe5cd] bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-[#7b8c61]">
                        Total Pesanan
                    </p>

                    <p class="mt-2 text-2xl font-extrabold text-[#173c2a]">
                        {{ number_format($summary['total_orders']) }}
                    </p>

                    <p class="mt-1 text-xs font-semibold text-[#7b8c61]">
                        Seluruh pesanan tercatat
                    </p>
                </div>

                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#eaf1dc] text-[#6f8f2a]">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M6 4h12v16l-2-1.2-2 1.2-2-1.2-2 1.2-2-1.2L6 20V4Zm3 5h6m-6 4h6m-6 4h3"
                        />
                    </svg>
                </span>
            </div>
        </div>

        <div class="rounded-[1.5rem] border border-[#dbe5cd] bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-[#7b8c61]">
                        Total Transaksi
                    </p>

                    <p class="mt-2 text-2xl font-extrabold text-[#173c2a]">
                        {{ number_format($summary['total_transactions']) }}
                    </p>

                    <p class="mt-1 text-xs font-semibold text-[#7b8c61]">
                        Transaksi tercatat sistem
                    </p>
                </div>

                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#eaf1dc] text-[#6f8f2a]">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M5 20V10m7 10V4m7 16v-7"
                        />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M3.5 20.5h17"
                        />
                    </svg>
                </span>
            </div>
        </div>

        <div class="rounded-[1.5rem] border border-[#dbe5cd] bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-[#7b8c61]">
                        Transaksi Berhasil
                    </p>

                    <p class="mt-2 text-2xl font-extrabold text-[#6f8f2a]">
                        {{ number_format($summary['successful_transactions']) }}
                    </p>

                    <p class="mt-1 text-xs font-semibold text-[#7b8c61]">
                        Pembayaran berhasil
                    </p>
                </div>

                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#eaf1dc] text-[#6f8f2a]">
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
                            d="m5 12 4 4L19 6"
                        />
                    </svg>
                </span>
            </div>
        </div>

        <div class="rounded-[1.5rem] bg-[#173c2a] p-5 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-white/65">
                        Total Pendapatan
                    </p>

                    <p class="mt-2 whitespace-nowrap text-xl font-extrabold text-white">
                        Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}
                    </p>

                    <p class="mt-1 text-xs font-semibold text-[#cddcb4]">
                        Dari transaksi berhasil
                    </p>
                </div>

                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10 text-white">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M4 17V7m0 10 4-4 4 2 7-8"
                        />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M15 7h4v4"
                        />
                    </svg>
                </span>
            </div>
        </div>
    </div>

    <div class="mt-5 overflow-hidden rounded-[1.6rem] border border-[#cddcb4] bg-white shadow-sm">
        <div class="flex items-center justify-between gap-4 border-b border-[#e4ead7] px-5 py-4">
            <div>
                <h2 class="text-base font-extrabold text-[#173c2a]">
                    Transaksi Terbaru
                </h2>

                <p class="mt-0.5 text-xs font-medium text-[#7b8c61]">
                    Lima transaksi terakhir yang tercatat pada sistem.
                </p>
            </div>

            <a
                href="{{ route('pemilik.reports.index') }}"
                class="text-sm font-bold text-[#6f8f2a] transition hover:text-[#173c2a]"
            >
                Lihat Semua
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] divide-y divide-[#dfe9c7]">
                <thead class="bg-[#f4f8ee]">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-[#5d6f50]">
                            Transaksi
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-[#5d6f50]">
                            Pelanggan
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-[#5d6f50]">
                            Pembayaran
                        </th>

                        <th class="px-5 py-3 text-right text-xs font-bold uppercase tracking-wide text-[#5d6f50]">
                            Total
                        </th>

                        <th class="px-5 py-3 text-center text-xs font-bold uppercase tracking-wide text-[#5d6f50]">
                            Status
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#e4ead7] bg-white">
                    @forelse ($latestTransactions as $transaction)
                        <tr class="transition hover:bg-[#f7f9f2]">
                            <td class="px-5 py-3 align-middle">
                                <p class="text-sm font-bold text-[#173c2a]">
                                    {{ $transaction->transaction_number }}
                                </p>

                                <p class="mt-0.5 text-xs font-semibold text-[#7b8c61]">
                                    {{ \Illuminate\Support\Carbon::parse($transaction->transaction_date)->format('d/m/Y H:i') }}
                                </p>
                            </td>

                            <td class="px-5 py-3 align-middle">
                                <p class="max-w-[220px] truncate text-sm font-bold text-[#173c2a]">
                                    {{ $transaction->order?->user?->name ?? '-' }}
                                </p>

                                <p class="mt-0.5 max-w-[220px] truncate text-xs font-semibold text-[#7b8c61]">
                                    {{ $transaction->order?->order_number ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-3 align-middle">
                                <p class="text-sm font-semibold text-[#173c2a]">
                                    {{ $transaction->payment?->payment_method ?: '-' }}
                                </p>

                                <p class="mt-0.5 text-xs font-semibold text-[#7b8c61]">
                                    {{ $transaction->payment?->payment_gateway ?: '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-3 text-right align-middle">
                                <span class="whitespace-nowrap text-sm font-extrabold text-[#173c2a]">
                                    Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                                </span>
                            </td>

                            <td class="px-5 py-3 text-center align-middle">
                                <span
                                    class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $statusClasses[$transaction->status] ?? 'bg-[#f1f1f1] text-[#6b7280]' }}"
                                >
                                    {{ $statusLabels[$transaction->status] ?? ucfirst($transaction->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="5"
                                class="px-5 py-10 text-center"
                            >
                                <p class="text-sm font-bold text-[#173c2a]">
                                    Transaksi belum tersedia.
                                </p>

                                <p class="mt-1 text-xs font-medium text-[#7b8c61]">
                                    Data akan tampil setelah transaksi tercatat pada sistem.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection