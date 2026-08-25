@extends('layouts.admin.app')

@section('title', 'Pesanan - Admin Panel')
@section('page_title', 'Pesanan')

@section('content')
    @php
        $orderStatuses = [
            'menunggu_pembayaran' => 'Menunggu Pembayaran',
            'diproses' => 'Diproses',
            'dikirim' => 'Dikirim',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];

        $statusClass = [
            'menunggu_pembayaran' => 'bg-[#fff8e6] text-[#9a6b13]',
            'diproses' => 'bg-[#e8f1ff] text-[#2f5f9f]',
            'dikirim' => 'bg-[#edf0ff] text-[#4d5aa8]',
            'selesai' => 'bg-[#eaf1dc] text-[#6f8f2a]',
            'dibatalkan' => 'bg-[#fff4f2] text-[#b9483f]',
        ];

        $paymentClass = [
            'pending' => 'bg-[#fff8e6] text-[#9a6b13]',
            'paid' => 'bg-[#eaf1dc] text-[#6f8f2a]',
            'failed' => 'bg-[#fff4f2] text-[#b9483f]',
            'expired' => 'bg-[#f1f1f1] text-[#6b7280]',
        ];
    @endphp

    <x-admin.page-header
        title="Kelola Pesanan"
        :subtitle="'Total: ' . $orders->total() . ' pesanan'"
    />

    @if (session('success'))
        <x-admin.alert>
            {{ session('success') }}
        </x-admin.alert>
    @endif

    @if ($errors->any())
        <x-admin.alert type="error">
            {{ $errors->first() }}
        </x-admin.alert>
    @endif

    <x-admin.card class="mb-4 bg-[#eaf1dc] p-4 sm:p-4">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="grid grid-cols-1 gap-3 lg:grid-cols-[1fr_220px_auto]">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nomor, nama, atau email pelanggan..."
                class="h-10 rounded-full border border-[#cddcb4] bg-white px-4 text-sm font-medium text-[#173c2a] outline-none transition placeholder:text-[#7b8c61] focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
            >

            <select
                name="status"
                class="h-10 rounded-full border border-[#cddcb4] bg-white px-4 text-sm font-semibold text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
            >
                <option value="">Semua Status</option>

                @foreach ($orderStatuses as $value => $label)
                    <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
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
                        href="{{ route('admin.orders.index') }}"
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
            <table class="min-w-[980px] w-full divide-y divide-[#dfe9c7]">
                <thead class="bg-[#173c2a]">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-white/80">Pesanan</th>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-white/80">Pelanggan</th>
                        <th class="px-4 py-3 text-center text-xs font-bold uppercase tracking-wider text-white/80">Item</th>
                        <th class="px-4 py-3 text-right text-xs font-bold uppercase tracking-wider text-white/80">Total</th>
                        <th class="px-4 py-3 text-center text-xs font-bold uppercase tracking-wider text-white/80">Pembayaran</th>
                        <th class="px-4 py-3 text-center text-xs font-bold uppercase tracking-wider text-white/80">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-bold uppercase tracking-wider text-white/80">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#e4ead7] bg-white">
                    @forelse ($orders as $order)
                        @php
                            $paymentStatus = $order->payment?->status ?? 'pending';
                        @endphp

                        <tr class="transition hover:bg-[#f7f9f2]">
                            <td class="px-4 py-3 align-middle">
                                <p class="whitespace-nowrap text-sm font-bold text-[#173c2a]">
                                    {{ $order->order_number }}
                                </p>

                                <p class="mt-0.5 whitespace-nowrap text-xs font-medium text-[#7b8c61]">
                                    {{ $order->order_date ? \Carbon\Carbon::parse($order->order_date)->format('d M Y H:i') : '-' }}
                                </p>
                            </td>

                            <td class="px-4 py-3 align-middle">
                                <p class="max-w-[220px] truncate text-sm font-bold text-[#173c2a]">
                                    {{ $order->user?->name ?? 'Pelanggan' }}
                                </p>

                                <p class="mt-0.5 max-w-[220px] truncate text-xs font-medium text-[#7b8c61]">
                                    {{ $order->user?->email ?? '-' }}
                                </p>
                            </td>

                            <td class="px-4 py-3 text-center align-middle">
                                <span class="inline-flex rounded-full bg-[#f7f9f2] px-3 py-1 text-xs font-bold text-[#173c2a] ring-1 ring-[#dfe9c7]">
                                    {{ $order->items_count }} item
                                </span>
                            </td>

                            <td class="px-4 py-3 text-right align-middle text-sm font-bold text-[#173c2a]">
                                <span class="whitespace-nowrap">
                                    Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}
                                </span>
                            </td>

                            <td class="px-4 py-3 text-center align-middle">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $paymentClass[$paymentStatus] ?? 'bg-[#f1f1f1] text-[#6b7280]' }}">
                                    {{ ucfirst($paymentStatus) }}
                                </span>
                            </td>

                            <td class="px-4 py-3 text-center align-middle">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $statusClass[$order->status] ?? 'bg-[#f1f1f1] text-[#6b7280]' }}">
                                    {{ $orderStatuses[$order->status] ?? $order->status }}
                                </span>
                            </td>

                            <td class="px-4 py-3 text-right align-middle">
                                <a
                                    href="{{ route('admin.orders.show', $order) }}"
                                    class="inline-flex h-9 items-center justify-center gap-2 rounded-full border border-[#cddcb4] bg-white px-4 text-xs font-bold text-[#173c2a] transition hover:bg-[#eaf1dc]"
                                    title="Detail Pesanan"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-6.5 9.5-6.5S21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>

                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-9 text-center text-sm font-medium text-[#7b8c61]">
                                Pesanan belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-[#e4ead7] px-5 py-4">
            {{ $orders->links() }}
        </div>
    </div>
@endsection