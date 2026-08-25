@extends(auth()->user()?->role === 'pemilik' ? 'layouts.pemilik.app' : 'layouts.admin.app')

@section('title', 'Laporan Penjualan - PT Primer Agro Lestari')
@section('page_title', 'Laporan Penjualan')

@section('content')
    @php
        $isPemilik = auth()->user()?->role === 'pemilik';

        $reportIndexRoute = $isPemilik
            ? 'pemilik.reports.index'
            : 'admin.reports.index';

        $reportPrintRoute = $isPemilik
            ? 'pemilik.reports.print'
            : 'admin.reports.print';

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

        $hasFilter = request('start_date')
            || request('end_date')
            || request('status');

        $printUrl = route($reportPrintRoute, array_filter([
            'start_date' => request('start_date'),
            'end_date' => request('end_date'),
            'status' => request('status'),
        ], fn ($value) => filled($value)));
    @endphp

    <x-admin.page-header
        title="Laporan Penjualan"
        subtitle="Pantau transaksi dan pendapatan berdasarkan periode tertentu."
    >
        <x-slot name="actions">
            <a
                href="{{ $printUrl }}"
                target="_blank"
                rel="noopener"
                class="inline-flex h-10 items-center justify-center gap-2 rounded-full bg-[#173c2a] px-5 text-sm font-bold text-white transition hover:bg-[#254832]"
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
                        d="M6 9V4h12v5M6 18H4.75A2.75 2.75 0 0 1 2 15.25v-3.5A2.75 2.75 0 0 1 4.75 9h14.5A2.75 2.75 0 0 1 22 11.75v3.5A2.75 2.75 0 0 1 19.25 18H18"
                    />

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M6 14h12v7H6v-7Z"
                    />
                </svg>

                Cetak Laporan
            </a>
        </x-slot>
    </x-admin.page-header>

    @if ($errors->any())
        <x-admin.alert type="error">
            {{ $errors->first() }}
        </x-admin.alert>
    @endif

    <div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">
        <div class="rounded-[1.5rem] border border-[#dbe5cd] bg-white p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-[#7b8c61]">
                Total Transaksi
            </p>

            <p class="mt-2 text-2xl font-extrabold text-[#173c2a]">
                {{ number_format($summary['total_transactions']) }}
            </p>
        </div>

        <div class="rounded-[1.5rem] border border-[#dbe5cd] bg-white p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-[#7b8c61]">
                Berhasil
            </p>

            <p class="mt-2 text-2xl font-extrabold text-[#6f8f2a]">
                {{ number_format($summary['successful_transactions']) }}
            </p>
        </div>

        <div class="rounded-[1.5rem] border border-[#dbe5cd] bg-white p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-[#7b8c61]">
                Gagal
            </p>

            <p class="mt-2 text-2xl font-extrabold text-[#b9483f]">
                {{ number_format($summary['failed_transactions']) }}
            </p>
        </div>

        <div class="rounded-[1.5rem] border border-[#dbe5cd] bg-white p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-[#7b8c61]">
                Dibatalkan
            </p>

            <p class="mt-2 text-2xl font-extrabold text-[#80664d]">
                {{ number_format($summary['cancelled_transactions']) }}
            </p>
        </div>

        <div class="rounded-[1.5rem] bg-[#173c2a] p-5 shadow-sm sm:col-span-2 xl:col-span-1">
            <p class="text-xs font-bold uppercase tracking-wider text-white/65">
                Total Pendapatan
            </p>

            <p class="mt-2 whitespace-nowrap text-xl font-extrabold text-white">
                Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}
            </p>

            <p class="mt-1 text-xs font-semibold text-[#cddcb4]">
                Dari transaksi berhasil
            </p>
        </div>
    </div>

    <div class="mb-5 rounded-[1.6rem] border border-[#cddcb4] bg-[#eaf1dc] p-4 shadow-sm">
        <form
            method="GET"
            action="{{ route($reportIndexRoute) }}"
            class="grid grid-cols-1 gap-3 lg:grid-cols-[1fr_1fr_190px_auto]"
        >
            <div>
                <label
                    for="start_date"
                    class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-[#5d6f50]"
                >
                    Tanggal Awal
                </label>

                <input
                    id="start_date"
                    type="date"
                    name="start_date"
                    value="{{ request('start_date') }}"
                    class="h-10 w-full rounded-full border border-[#cddcb4] bg-white px-4 text-sm font-semibold text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                >
            </div>

            <div>
                <label
                    for="end_date"
                    class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-[#5d6f50]"
                >
                    Tanggal Akhir
                </label>

                <input
                    id="end_date"
                    type="date"
                    name="end_date"
                    value="{{ request('end_date') }}"
                    class="h-10 w-full rounded-full border border-[#cddcb4] bg-white px-4 text-sm font-semibold text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                >
            </div>

            <div>
                <label
                    for="status"
                    class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-[#5d6f50]"
                >
                    Status
                </label>

                <select
                    id="status"
                    name="status"
                    class="h-10 w-full rounded-full border border-[#cddcb4] bg-white px-4 text-sm font-semibold text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                >
                    <option value="">Semua Status</option>

                    <option value="berhasil" {{ request('status') === 'berhasil' ? 'selected' : '' }}>
                        Berhasil
                    </option>

                    <option value="gagal" {{ request('status') === 'gagal' ? 'selected' : '' }}>
                        Gagal
                    </option>

                    <option value="dibatalkan" {{ request('status') === 'dibatalkan' ? 'selected' : '' }}>
                        Dibatalkan
                    </option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button
                    type="submit"
                    class="inline-flex h-10 flex-1 items-center justify-center rounded-full bg-[#173c2a] px-5 text-sm font-bold text-white transition hover:bg-[#254832]"
                >
                    Filter
                </button>

                @if ($hasFilter)
                    <a
                        href="{{ route($reportIndexRoute) }}"
                        class="inline-flex h-10 items-center justify-center rounded-full border border-[#d96b5f] bg-[#fff4f2] px-5 text-sm font-bold text-[#b9483f] transition hover:bg-[#d96b5f] hover:text-white"
                    >
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-[1.6rem] border border-[#cddcb4] bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] divide-y divide-[#dfe9c7]">
                <thead class="bg-[#173c2a]">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-white/80">
                            Transaksi
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-white/80">
                            Pesanan
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-white/80">
                            Pelanggan
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-white/80">
                            Pembayaran
                        </th>

                        <th class="px-5 py-3 text-right text-xs font-bold uppercase tracking-wider text-white/80">
                            Total
                        </th>

                        <th class="px-5 py-3 text-center text-xs font-bold uppercase tracking-wider text-white/80">
                            Status
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#e4ead7] bg-white">
                    @forelse ($transactions as $transaction)
                        <tr class="transition hover:bg-[#f7f9f2]">
                            <td class="px-5 py-3">
                                <p class="text-sm font-bold text-[#173c2a]">
                                    {{ $transaction->transaction_number }}
                                </p>

                                <p class="mt-0.5 text-xs font-semibold text-[#7b8c61]">
                                    {{ \Illuminate\Support\Carbon::parse($transaction->transaction_date)->format('d/m/Y H:i') }}
                                </p>
                            </td>

                            <td class="px-5 py-3">
                                <p class="text-sm font-bold text-[#173c2a]">
                                    {{ $transaction->order?->order_number ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-3">
                                <p class="max-w-[220px] truncate text-sm font-bold text-[#173c2a]">
                                    {{ $transaction->order?->user?->name ?? '-' }}
                                </p>

                                <p class="mt-0.5 max-w-[220px] truncate text-xs font-semibold text-[#7b8c61]">
                                    {{ $transaction->order?->user?->email ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-3">
                                <p class="text-sm font-semibold text-[#173c2a]">
                                    {{ $transaction->payment?->payment_method ?: '-' }}
                                </p>

                                <p class="mt-0.5 text-xs font-semibold text-[#7b8c61]">
                                    {{ $transaction->payment?->payment_gateway ?: '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-3 text-right">
                                <span class="whitespace-nowrap text-sm font-extrabold text-[#173c2a]">
                                    Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                                </span>
                            </td>

                            <td class="px-5 py-3 text-center">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $statusClasses[$transaction->status] ?? 'bg-[#f1f1f1] text-[#6b7280]' }}">
                                    {{ $statusLabels[$transaction->status] ?? ucfirst($transaction->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="6"
                                class="px-5 py-10 text-center text-sm font-medium text-[#7b8c61]"
                            >
                                Data transaksi belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($transactions->hasPages())
            <div class="border-t border-[#e4ead7] px-5 py-4">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
@endsection