@extends('layouts.admin.app')

@section('title', 'Detail Pesanan - Admin Panel')
@section('page_title', 'Detail Pesanan')

@section('content')
    @php
        $orderStatuses = [
            'menunggu_pembayaran' => 'Menunggu Pembayaran',
            'diproses' => 'Diproses',
            'dikirim' => 'Dikirim',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];

        $orderStatusClasses = [
            'menunggu_pembayaran' => 'bg-[#fff8e6] text-[#9a6b13]',
            'diproses' => 'bg-[#e8f1ff] text-[#315f98]',
            'dikirim' => 'bg-[#eef0ff] text-[#505da2]',
            'selesai' => 'bg-[#eaf1dc] text-[#66852b]',
            'dibatalkan' => 'bg-[#fff4f2] text-[#b9483f]',
        ];

        $paymentStatuses = [
            'pending' => 'Pending',
            'paid' => 'Lunas',
            'failed' => 'Gagal',
            'expired' => 'Kedaluwarsa',
        ];

        $paymentStatusClasses = [
            'pending' => 'bg-[#fff8e6] text-[#9a6b13]',
            'paid' => 'bg-[#eaf1dc] text-[#66852b]',
            'failed' => 'bg-[#fff4f2] text-[#b9483f]',
            'expired' => 'bg-[#f1f1f1] text-[#6b7280]',
        ];

        $transactionStatuses = [
            'berhasil' => 'Berhasil',
            'gagal' => 'Gagal',
            'dibatalkan' => 'Dibatalkan',
        ];

        $transactionStatusClasses = [
            'berhasil' => 'bg-[#eaf1dc] text-[#66852b]',
            'gagal' => 'bg-[#fff4f2] text-[#b9483f]',
            'dibatalkan' => 'bg-[#f3f0eb] text-[#80664d]',
        ];

        $orderTransitions = [
            'menunggu_pembayaran' => ['diproses', 'dibatalkan'],
            'diproses' => ['dikirim', 'dibatalkan'],
            'dikirim' => ['selesai'],
            'selesai' => [],
            'dibatalkan' => [],
        ];

        $paymentTransitions = [
            'pending' => ['paid', 'failed', 'expired'],
            'failed' => ['paid'],
            'expired' => ['paid'],
            'paid' => [],
        ];

        $payment = $order->payment;
        $transaction = $order->transaction;

        $paymentStatus = $payment?->status ?? 'pending';
        $isPaymentPaid = $paymentStatus === 'paid';

        $orderIsFinal = in_array(
            $order->status,
            ['selesai', 'dibatalkan'],
            true
        );

        $nextOrderStatuses = $orderTransitions[$order->status] ?? [];

        if (! $isPaymentPaid) {
            $nextOrderStatuses = array_values(
                array_filter(
                    $nextOrderStatuses,
                    fn ($status) => $status !== 'diproses'
                )
            );
        }

        $allowedOrderStatuses = array_values(
            array_unique(
                array_merge(
                    [$order->status],
                    $nextOrderStatuses
                )
            )
        );

        $orderFormStatus = old('form_context') === 'order'
            ? old('status', $order->status)
            : $order->status;

        $allowedPaymentStatuses = [];

        if ($payment) {
            $allowedPaymentStatuses = array_values(
                array_unique(
                    array_merge(
                        [$payment->status],
                        $paymentTransitions[$payment->status] ?? []
                    )
                )
            );
        }

        $paymentFormStatus = old('form_context') === 'payment'
            ? old('status', $paymentStatus)
            : $paymentStatus;
    @endphp

    <x-admin.page-header
        title="Detail Pesanan"
        subtitle="{{ $order->order_number }}"
        :back-href="route('admin.orders.index')"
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

    <div class="space-y-4">

        {{-- ===================================================== --}}
        {{-- ATAS — RINGKASAN PESANAN --}}
        {{-- ===================================================== --}}
        <section class="overflow-hidden rounded-[1.35rem] border border-[#dbe5cd] bg-white shadow-sm">
            <div class="grid grid-cols-1 divide-y divide-[#e5ebdc] sm:grid-cols-2 sm:divide-x sm:divide-y-0 xl:grid-cols-[1.15fr_1.15fr_0.85fr_1fr_1fr]">

                {{-- Nomor Pesanan --}}
                <div class="px-5 py-4">
                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7b8c61]">
                        Pesanan
                    </p>

                    <p class="mt-1 truncate text-sm font-extrabold text-[#173c2a]">
                        {{ $order->order_number }}
                    </p>

                    <p class="mt-0.5 text-xs font-semibold text-[#8a9976]">
                        {{ $order->items->count() }} produk ·
                        {{ $order->items->sum('quantity') }} unit
                    </p>
                </div>

                {{-- Pelanggan --}}
                <div class="px-5 py-4">
                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7b8c61]">
                        Pelanggan
                    </p>

                    <p class="mt-1 truncate text-sm font-extrabold text-[#173c2a]">
                        {{ $order->user?->name ?? '-' }}
                    </p>

                    <p class="mt-0.5 truncate text-xs font-semibold text-[#8a9976]">
                        {{ $order->user?->email ?? '-' }}
                    </p>
                </div>

                {{-- Tanggal --}}
                <div class="px-5 py-4">
                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7b8c61]">
                        Tanggal
                    </p>

                    <p class="mt-1 text-sm font-extrabold text-[#173c2a]">
                        {{ $order->order_date
                            ? \Carbon\Carbon::parse($order->order_date)->format('d M Y')
                            : '-' }}
                    </p>

                    <p class="mt-0.5 text-xs font-semibold text-[#8a9976]">
                        {{ $order->order_date
                            ? \Carbon\Carbon::parse($order->order_date)->format('H:i')
                            : '-' }}
                    </p>
                </div>

                {{-- Status --}}
                <div class="px-5 py-4">
                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7b8c61]">
                        Status
                    </p>

                    <div class="mt-2 flex flex-wrap gap-1.5">
                        <span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $orderStatusClasses[$order->status] ?? 'bg-[#f1f1f1] text-[#6b7280]' }}">
                            {{ $orderStatuses[$order->status] ?? $order->status }}
                        </span>

                        @if ($payment)
                            <span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $paymentStatusClasses[$paymentStatus] ?? 'bg-[#f1f1f1] text-[#6b7280]' }}">
                                {{ $paymentStatuses[$paymentStatus] ?? ucfirst($paymentStatus) }}
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Total --}}
                <div class="bg-[#f8faf5] px-5 py-4 xl:text-right">
                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7b8c61]">
                        Total Pesanan
                    </p>

                    <p class="mt-1 whitespace-nowrap text-lg font-extrabold text-[#173c2a]">
                        Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </section>

        {{-- ===================================================== --}}
        {{-- TENGAH — KIRI DAN KANAN --}}
        {{-- ===================================================== --}}
        <div class="grid grid-cols-1 items-start gap-4 xl:grid-cols-[minmax(0,1.65fr)_minmax(340px,0.75fr)]">

            {{-- ================================================= --}}
            {{-- KIRI — PRODUK + KELOLA PESANAN --}}
            {{-- ================================================= --}}
            <section class="overflow-hidden rounded-[1.35rem] border border-[#dbe5cd] bg-white shadow-sm">

                {{-- Header --}}
                <div class="flex items-center justify-between border-b border-[#e4ead7] px-5 py-3.5">
                    <h2 class="text-sm font-extrabold text-[#173c2a]">
                        Produk Dipesan
                    </h2>

                    <span class="text-xs font-bold text-[#7b8c61]">
                        {{ $order->items->count() }} item
                    </span>
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <div class="min-w-[650px]">
                        <div class="grid grid-cols-[minmax(260px,1fr)_135px_70px_145px] border-b border-[#e4ead7] bg-[#f5f8f0] px-5 py-2.5">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#6f8062]">
                                Produk
                            </span>

                            <span class="text-right text-[10px] font-bold uppercase tracking-wider text-[#6f8062]">
                                Harga
                            </span>

                            <span class="text-center text-[10px] font-bold uppercase tracking-wider text-[#6f8062]">
                                Qty
                            </span>

                            <span class="text-right text-[10px] font-bold uppercase tracking-wider text-[#6f8062]">
                                Subtotal
                            </span>
                        </div>

                        <div class="divide-y divide-[#e8ede1]">
                            @forelse ($order->items as $item)
                                @php
                                    $product = $item->product;

                                    $imagePath = $product?->main_image;

                                    $imageUrl = $imagePath && file_exists(public_path($imagePath))
                                        ? asset($imagePath)
                                        : null;
                                @endphp

                                <div class="grid grid-cols-[minmax(260px,1fr)_135px_70px_145px] items-center px-5 py-3 transition hover:bg-[#fbfcf9]">
                                    <div class="flex min-w-0 items-center gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[#e3ead9] bg-[#f7f9f2]">
                                            @if ($imageUrl)
                                                <img
                                                    src="{{ $imageUrl }}"
                                                    alt="{{ $product?->name }}"
                                                    class="h-full w-full object-contain p-1"
                                                >
                                            @else
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    class="h-5 w-5 text-[#8fb339]"
                                                    fill="none"
                                                    viewBox="0 0 24 24"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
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
                                            <p class="truncate text-sm font-bold text-[#173c2a]">
                                                {{ $product?->name ?? 'Produk tidak ditemukan' }}
                                            </p>

                                            <p class="mt-0.5 truncate text-[11px] font-semibold text-[#819071]">
                                                {{ $product?->code ?? '-' }}
                                            </p>
                                        </div>
                                    </div>

                                    <p class="text-right text-sm font-semibold text-[#35573f]">
                                        Rp {{ number_format((float) $item->price, 0, ',', '.') }}
                                    </p>

                                    <p class="text-center text-sm font-bold text-[#173c2a]">
                                        {{ $item->quantity }}
                                    </p>

                                    <p class="text-right text-sm font-extrabold text-[#173c2a]">
                                        Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}
                                    </p>
                                </div>
                            @empty
                                <div class="px-5 py-8 text-center text-sm font-medium text-[#7b8c61]">
                                    Item pesanan belum tersedia.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Kelola Pesanan --}}
                <div class="border-t border-[#e4ead7] bg-[#fafcf7] px-5 py-4">
                    <div class="mb-3 flex items-center justify-between gap-3">
                        <h2 class="text-sm font-extrabold text-[#173c2a]">
                            Kelola Pesanan
                        </h2>

                        @if (
                            $order->status === 'menunggu_pembayaran'
                            && ! $isPaymentPaid
                        )
                            <span class="text-xs font-bold text-[#9a6b13]">
                                Pembayaran belum lunas
                            </span>
                        @endif
                    </div>

                    @if ($orderIsFinal)
                        <div class="rounded-xl border border-[#dfe6d6] bg-white px-4 py-3 text-sm font-semibold text-[#657258]">
                            Status pesanan sudah final.
                        </div>
                    @else
                        <form
                            method="POST"
                            action="{{ route('admin.orders.update', $order) }}"
                            onsubmit="return confirm('Yakin ingin memperbarui pesanan ini?')"
                        >
                            @csrf
                            @method('PUT')

                            <input
                                type="hidden"
                                name="form_context"
                                value="order"
                            >

                            <div class="grid grid-cols-1 gap-3 md:grid-cols-[210px_minmax(0,1fr)_110px] md:items-end">
                                <x-admin.form.select
                                    label="Status"
                                    name="status"
                                    required
                                >
                                    @foreach ($allowedOrderStatuses as $value)
                                        <option
                                            value="{{ $value }}"
                                            {{ $orderFormStatus === $value ? 'selected' : '' }}
                                        >
                                            {{ $orderStatuses[$value] ?? $value }}
                                        </option>
                                    @endforeach
                                </x-admin.form.select>

                                <x-admin.form.input
                                    label="Catatan"
                                    name="note"
                                    :value="$order->note"
                                    placeholder="Catatan atau alasan pembatalan"
                                />

                                <x-admin.button.primary
                                    type="submit"
                                    class="w-full"
                                >
                                    Simpan
                                </x-admin.button.primary>
                            </div>
                        </form>
                    @endif
                </div>
            </section>

            {{-- ================================================= --}}
            {{-- KANAN — PEMBAYARAN --}}
            {{-- ================================================= --}}
            <section class="overflow-hidden rounded-[1.35rem] border border-[#dbe5cd] bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-[#e4ead7] px-5 py-3.5">
                    <h2 class="text-sm font-extrabold text-[#173c2a]">
                        Pembayaran
                    </h2>

                    @if ($payment)
                        <span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $paymentStatusClasses[$paymentStatus] ?? 'bg-[#f1f1f1] text-[#6b7280]' }}">
                            {{ $paymentStatuses[$paymentStatus] ?? ucfirst($paymentStatus) }}
                        </span>
                    @endif
                </div>

                @if ($payment)
                    {{-- Informasi pembayaran --}}
                    <div class="px-5 py-3">
                        <dl class="divide-y divide-[#edf0e8]">
                            <div class="grid grid-cols-[105px_minmax(0,1fr)] gap-3 py-2.5">
                                <dt class="text-xs font-semibold text-[#7b8c61]">
                                    Kode
                                </dt>

                                <dd class="break-all text-right text-sm font-bold text-[#173c2a]">
                                    {{ $payment->payment_code }}
                                </dd>
                            </div>

                            <div class="grid grid-cols-[105px_minmax(0,1fr)] gap-3 py-2.5">
                                <dt class="text-xs font-semibold text-[#7b8c61]">
                                    Metode
                                </dt>

                                <dd class="text-right text-sm font-bold text-[#173c2a]">
                                    {{ $payment->payment_method ?? '-' }}
                                </dd>
                            </div>

                            <div class="grid grid-cols-[105px_minmax(0,1fr)] gap-3 py-2.5">
                                <dt class="text-xs font-semibold text-[#7b8c61]">
                                    Gateway
                                </dt>

                                <dd class="text-right text-sm font-bold text-[#173c2a]">
                                    {{ $payment->payment_gateway ?? '-' }}
                                </dd>
                            </div>

                            <div class="grid grid-cols-[105px_minmax(0,1fr)] gap-3 py-2.5">
                                <dt class="text-xs font-semibold text-[#7b8c61]">
                                    Referensi
                                </dt>

                                <dd class="break-all text-right text-sm font-bold text-[#173c2a]">
                                    {{ $payment->gateway_reference ?? '-' }}
                                </dd>
                            </div>

                            <div class="grid grid-cols-[105px_minmax(0,1fr)] gap-3 py-2.5">
                                <dt class="text-xs font-semibold text-[#7b8c61]">
                                    Dibayar
                                </dt>

                                <dd class="text-right text-sm font-bold text-[#173c2a]">
                                    {{ $payment->paid_at
                                        ? \Carbon\Carbon::parse($payment->paid_at)->format('d M Y H:i')
                                        : '-' }}
                                </dd>
                            </div>

                            <div class="grid grid-cols-[105px_minmax(0,1fr)] gap-3 py-2.5">
                                <dt class="text-xs font-semibold text-[#7b8c61]">
                                    Nominal
                                </dt>

                                <dd class="text-right text-base font-extrabold text-[#173c2a]">
                                    Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}
                                </dd>
                            </div>
                        </dl>
                    </div>

                    {{-- Verifikasi --}}
                    <div class="border-t border-[#e4ead7] bg-[#fafcf7] px-5 py-4">
                        @if ($paymentStatus === 'paid')
                            <div class="flex items-center gap-2.5 rounded-xl bg-[#eaf1dc] px-3.5 py-3">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-white text-[#66852b]">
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
                                </span>

                                <p class="text-sm font-bold text-[#66852b]">
                                    Pembayaran terverifikasi
                                </p>
                            </div>
                        @elseif ($order->status === 'dibatalkan')
                            <div class="rounded-xl bg-[#fff4f2] px-3.5 py-3 text-sm font-bold text-[#b9483f]">
                                Pesanan dibatalkan
                            </div>
                        @else
                            <div class="mb-3">
                                <h3 class="text-sm font-extrabold text-[#173c2a]">
                                    Verifikasi Pembayaran
                                </h3>
                            </div>

                            <form
                                method="POST"
                                action="{{ route('admin.orders.payment.update', $order) }}"
                                onsubmit="return confirm('Yakin ingin memperbarui pembayaran ini?')"
                            >
                                @csrf
                                @method('PATCH')

                                <input
                                    type="hidden"
                                    name="form_context"
                                    value="payment"
                                >

                                <div class="grid grid-cols-1 gap-3">
                                    <x-admin.form.select
                                        label="Status Pembayaran"
                                        name="status"
                                        required
                                    >
                                        @foreach ($allowedPaymentStatuses as $value)
                                            <option
                                                value="{{ $value }}"
                                                {{ $paymentFormStatus === $value ? 'selected' : '' }}
                                            >
                                                {{ $paymentStatuses[$value] ?? ucfirst($value) }}
                                            </option>
                                        @endforeach
                                    </x-admin.form.select>

                                    <x-admin.form.input
                                        label="Tanggal Dibayar"
                                        name="paid_at"
                                        type="datetime-local"
                                        :value="$payment->paid_at
                                            ? \Carbon\Carbon::parse($payment->paid_at)->format('Y-m-d\TH:i')
                                            : null"
                                        :max="now()->format('Y-m-d\TH:i')"
                                    />

                                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-1">
                                        <x-admin.form.input
                                            label="Metode"
                                            name="payment_method"
                                            :value="$payment->payment_method"
                                            placeholder="Transfer Bank"
                                        />

                                        <x-admin.form.input
                                            label="Gateway"
                                            name="payment_gateway"
                                            :value="$payment->payment_gateway"
                                            placeholder="Manual"
                                        />
                                    </div>

                                    <x-admin.form.input
                                        label="Referensi"
                                        name="gateway_reference"
                                        :value="$payment->gateway_reference"
                                        placeholder="Opsional"
                                    />
                                </div>

                                <x-admin.button.primary
                                    type="submit"
                                    class="mt-3 w-full"
                                >
                                    Simpan Pembayaran
                                </x-admin.button.primary>
                            </form>
                        @endif
                    </div>
                @else
                    <div class="px-5 py-8 text-center text-sm font-medium text-[#7b8c61]">
                        Data pembayaran belum tersedia.
                    </div>
                @endif
            </section>
        </div>

        {{-- ===================================================== --}}
        {{-- BAWAH — TRANSAKSI --}}
        {{-- ===================================================== --}}
        <section class="overflow-hidden rounded-[1.35rem] border border-[#dbe5cd] bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-[#e4ead7] px-5 py-3">
                <h2 class="text-sm font-extrabold text-[#173c2a]">
                    Transaksi
                </h2>

                @if ($transaction)
                    <span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $transactionStatusClasses[$transaction->status] ?? 'bg-[#f1f1f1] text-[#6b7280]' }}">
                        {{ $transactionStatuses[$transaction->status] ?? ucfirst($transaction->status) }}
                    </span>
                @endif
            </div>

            @if ($transaction)
                <div class="grid grid-cols-1 divide-y divide-[#e5ebdc] sm:grid-cols-2 sm:divide-x sm:divide-y-0 lg:grid-cols-4">
                    <div class="px-5 py-3.5">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#7b8c61]">
                            Nomor Transaksi
                        </p>

                        <p class="mt-1 break-all text-sm font-bold text-[#173c2a]">
                            {{ $transaction->transaction_number }}
                        </p>
                    </div>

                    <div class="px-5 py-3.5">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#7b8c61]">
                            Tanggal
                        </p>

                        <p class="mt-1 text-sm font-bold text-[#173c2a]">
                            {{ $transaction->transaction_date
                                ? \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y H:i')
                                : '-' }}
                        </p>
                    </div>

                    <div class="px-5 py-3.5">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#7b8c61]">
                            Pembayaran
                        </p>

                        <p class="mt-1 break-all text-sm font-bold text-[#173c2a]">
                            {{ $payment?->payment_code ?? '-' }}
                        </p>
                    </div>

                    <div class="bg-[#f8faf5] px-5 py-3.5 lg:text-right">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#7b8c61]">
                            Total Transaksi
                        </p>

                        <p class="mt-1 whitespace-nowrap text-base font-extrabold text-[#173c2a]">
                            Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            @else
                <div class="px-5 py-4">
                    <p class="text-sm font-medium text-[#7b8c61]">
                        Transaksi belum tercatat.
                    </p>
                </div>
            @endif
        </section>
    </div>
@endsection