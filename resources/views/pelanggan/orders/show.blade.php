@extends('layouts.public.app')

@section('title', 'Detail Pesanan - PT Primer Agro Lestari')

@section('content')
    @php
        $statusLabels = [
            'menunggu_pembayaran' => 'Menunggu Pembayaran',
            'diproses' => 'Diproses',
            'dikirim' => 'Dikirim',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];

        $paymentLabels = [
            'pending' => 'Menunggu Pembayaran',
            'paid' => 'Lunas',
            'failed' => 'Gagal',
            'expired' => 'Kedaluwarsa',
            'cancelled' => 'Dibatalkan',
        ];

        $steps = [
            'menunggu_pembayaran',
            'diproses',
            'dikirim',
            'selesai',
        ];

        $currentStep = array_search(
            $order->status,
            $steps,
            true
        );

        $canPay = $order->payment
            && $order->payment->status === 'pending'
            && $order->status === 'menunggu_pembayaran'
            && ! $order->transaction;

        $canCancel = $order->payment
            && $order->payment->status === 'pending'
            && $order->status === 'menunggu_pembayaran'
            && ! $order->transaction;

        $midtransConfigured = filled(
            config('services.midtrans.client_key')
        );
    @endphp

    <section class="min-h-[70vh] bg-[#f7f9f2] py-6 sm:py-8 lg:py-10">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <a
                href="{{ route('pelanggan.orders.index') }}"
                class="inline-flex items-center gap-2 text-sm font-bold text-[#6f8f2a] transition hover:text-[#173c2a]"
            >
                ← Pesanan Saya
            </a>

            @if (session('success'))
                <div class="mt-4 rounded-xl border border-[#d7e5bd] bg-[#f2f7e9] px-4 py-3 text-sm font-semibold text-[#5f7b28]">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mt-4 rounded-xl border border-[#efd2ce] bg-[#fff5f3] px-4 py-3 text-sm font-semibold text-[#b9483f]">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-4 rounded-xl border border-[#efd2ce] bg-[#fff5f3] px-4 py-3 text-sm font-semibold text-[#b9483f]">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.15em] text-[#8a9680]">
                        Detail Pesanan
                    </p>

                    <h1 class="mt-1 break-all text-xl font-extrabold text-[#173c2a] sm:text-2xl">
                        {{ $order->order_number }}
                    </h1>

                    <p class="mt-1 text-xs font-medium text-[#7b8c61]">
                        {{ $order->order_date?->format('d M Y, H:i') }}
                    </p>
                </div>

                <span class="w-fit rounded-full bg-[#eef4e6] px-3 py-1.5 text-xs font-bold text-[#5f7929]">
                    {{ $statusLabels[$order->status] ?? $order->status }}
                </span>
            </div>

            @if ($order->status !== 'dibatalkan')
                <div class="mt-5 overflow-x-auto rounded-2xl border border-[#dfe8d2] bg-white p-5 shadow-sm">
                    <div class="flex min-w-[560px] items-start">
                        @foreach ($steps as $index => $step)
                            @php
                                $active = $currentStep !== false
                                    && $index <= $currentStep;
                            @endphp

                            <div class="flex flex-1 items-start">
                                <div class="flex flex-col items-center text-center">
                                    <div
                                        class="flex h-8 w-8 items-center justify-center rounded-full text-xs font-extrabold {{ $active ? 'bg-[#8fb339] text-white' : 'bg-[#edf0e8] text-[#8a9680]' }}"
                                    >
                                        {{ $index + 1 }}
                                    </div>

                                    <p
                                        class="mt-2 text-[11px] font-bold {{ $active ? 'text-[#173c2a]' : 'text-[#8a9680]' }}"
                                    >
                                        {{ $statusLabels[$step] }}
                                    </p>
                                </div>

                                @if (! $loop->last)
                                    <div
                                        class="mt-4 h-0.5 flex-1 {{ $currentStep !== false && $index < $currentStep ? 'bg-[#8fb339]' : 'bg-[#e4e8df]' }}"
                                    ></div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="mt-5 rounded-2xl border border-[#efd2ce] bg-[#fff5f3] p-4">
                    <p class="text-sm font-bold text-[#b9483f]">
                        Pesanan Dibatalkan
                    </p>

                    @if ($order->note)
                        <p class="mt-2 text-sm leading-6 text-[#7b554f]">
                            {{ $order->note }}
                        </p>
                    @endif
                </div>
            @endif

            <div class="mt-5 grid grid-cols-1 items-start gap-5 lg:grid-cols-[minmax(0,1fr)_340px]">
                <div class="space-y-5">
                    <div class="overflow-hidden rounded-2xl border border-[#dfe8d2] bg-white shadow-sm">
                        <div class="border-b border-[#edf0e8] px-5 py-4">
                            <h2 class="text-sm font-extrabold text-[#173c2a]">
                                Produk
                            </h2>
                        </div>

                        <div class="divide-y divide-[#edf0e8]">
                            @foreach ($order->items as $item)
                                <div class="flex items-center justify-between gap-4 p-4 sm:p-5">
                                    <div class="min-w-0">
                                        <p class="text-sm font-extrabold text-[#173c2a]">
                                            {{ $item->product?->name ?? 'Produk' }}
                                        </p>

                                        <p class="mt-1 text-xs font-medium text-[#7b8c61]">
                                            {{ $item->quantity }}
                                            ×
                                            Rp {{ number_format(
                                                (float) $item->price,
                                                0,
                                                ',',
                                                '.'
                                            ) }}
                                        </p>
                                    </div>

                                    <p class="shrink-0 text-sm font-extrabold text-[#173c2a]">
                                        Rp {{ number_format(
                                            (float) $item->subtotal,
                                            0,
                                            ',',
                                            '.'
                                        ) }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="rounded-2xl border border-[#dfe8d2] bg-white p-5 shadow-sm">
                        <h2 class="text-sm font-extrabold text-[#173c2a]">
                            Informasi Penerima
                        </h2>

                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wide text-[#8a9680]">
                                    Penerima
                                </p>

                                <p class="mt-1 text-sm font-semibold text-[#173c2a]">
                                    {{ $order->recipient_name }}
                                </p>
                            </div>

                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wide text-[#8a9680]">
                                    Telepon
                                </p>

                                <p class="mt-1 text-sm font-semibold text-[#173c2a]">
                                    {{ $order->recipient_phone }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-4">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-[#8a9680]">
                                Alamat Pengiriman
                            </p>

                            <p class="mt-1 text-sm leading-6 text-[#5d6f50]">
                                {{ $order->shipping_address }}
                            </p>
                        </div>
                    </div>
                </div>

                <aside class="space-y-4">
                    <div class="rounded-2xl border border-[#dfe8d2] bg-white p-5 shadow-sm">
                        <h2 class="text-sm font-extrabold text-[#173c2a]">
                            Ringkasan
                        </h2>

                        <div class="mt-4 flex items-center justify-between gap-4">
                            <span class="text-sm text-[#748264]">
                                Total Pesanan
                            </span>

                            <span class="text-lg font-extrabold text-[#173c2a]">
                                Rp {{ number_format(
                                    (float) $order->total_amount,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </span>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-[#dfe8d2] bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-sm font-extrabold text-[#173c2a]">
                                Pembayaran
                            </h2>

                            @if ($order->payment)
                                <span
                                    class="rounded-full px-2.5 py-1 text-[10px] font-bold
                                        {{ $order->payment->status === 'paid'
                                            ? 'bg-[#eaf1dc] text-[#5f7929]'
                                            : ($order->payment->status === 'pending'
                                                ? 'bg-[#fff7df] text-[#9a6b16]'
                                                : 'bg-[#fff1ef] text-[#b9483f]') }}"
                                >
                                    {{ $paymentLabels[$order->payment->status]
                                        ?? $order->payment->status }}
                                </span>
                            @endif
                        </div>

                        @if ($order->payment)
                            <div class="mt-4 space-y-3">
                                <div class="flex justify-between gap-4 text-sm">
                                    <span class="text-[#748264]">
                                        Status
                                    </span>

                                    <span class="text-right font-bold text-[#173c2a]">
                                        {{ $paymentLabels[$order->payment->status]
                                            ?? $order->payment->status }}
                                    </span>
                                </div>

                                <div class="flex justify-between gap-4 text-sm">
                                    <span class="text-[#748264]">
                                        Kode
                                    </span>

                                    <span class="break-all text-right text-xs font-bold text-[#173c2a]">
                                        {{ $order->payment->payment_code }}
                                    </span>
                                </div>

                                @if ($order->payment->payment_method)
                                    <div class="flex justify-between gap-4 text-sm">
                                        <span class="text-[#748264]">
                                            Metode
                                        </span>

                                        <span class="text-right font-bold text-[#173c2a]">
                                            {{ $order->payment->payment_method }}
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <div
                                id="payment-feedback"
                                class="mt-4 hidden rounded-xl border px-3.5 py-3 text-xs font-semibold leading-5"
                            ></div>

                            @if ($canPay)
                                @if ($midtransConfigured)
                                    <button
                                        id="pay-button"
                                        type="button"
                                        data-payment-url="{{ route('pelanggan.payments.store', $order) }}"
                                        data-csrf-token="{{ csrf_token() }}"
                                        class="mt-5 inline-flex h-11 w-full items-center justify-center rounded-xl bg-[#173c2a] px-4 text-sm font-bold text-white transition hover:bg-[#244f39] disabled:cursor-not-allowed disabled:bg-[#9ba89a]"
                                    >
                                        Lanjut Pembayaran
                                    </button>

                                    <p class="mt-2 text-center text-[11px] font-medium leading-5 text-[#7b8c61]">
                                        Pembayaran diproses melalui Midtrans.
                                    </p>
                                @else
                                    <button
                                        type="button"
                                        disabled
                                        class="mt-5 inline-flex h-11 w-full cursor-not-allowed items-center justify-center rounded-xl bg-[#dfe5d5] px-4 text-sm font-bold text-[#87917c]"
                                    >
                                        Pembayaran Belum Tersedia
                                    </button>
                                @endif
                            @elseif ($order->payment->status === 'paid')
                                <div class="mt-5 rounded-xl border border-[#d7e5bd] bg-[#f2f7e9] px-4 py-3 text-center">
                                    <p class="text-xs font-bold text-[#5f7b28]">
                                        Pembayaran telah diterima.
                                    </p>
                                </div>
                            @elseif ($order->payment->status === 'failed')
                                <div class="mt-5 rounded-xl border border-[#efd2ce] bg-[#fff5f3] px-4 py-3 text-center">
                                    <p class="text-xs font-bold text-[#b9483f]">
                                        Pembayaran gagal.
                                    </p>
                                </div>
                            @elseif ($order->payment->status === 'expired')
                                <div class="mt-5 rounded-xl border border-[#eadfc4] bg-[#fff9ed] px-4 py-3 text-center">
                                    <p class="text-xs font-bold text-[#956d24]">
                                        Pembayaran telah kedaluwarsa.
                                    </p>
                                </div>
                            @elseif ($order->payment->status === 'cancelled')
                                <div class="mt-5 rounded-xl border border-[#efd2ce] bg-[#fff5f3] px-4 py-3 text-center">
                                    <p class="text-xs font-bold text-[#b9483f]">
                                        Pembayaran telah dibatalkan.
                                    </p>
                                </div>
                            @endif

                            @if ($canCancel)
                                <button
                                    id="open-cancel-modal"
                                    type="button"
                                    class="mt-3 inline-flex h-11 w-full items-center justify-center rounded-xl border border-[#d8b8b3] bg-white px-4 text-sm font-bold text-[#b9483f] transition hover:bg-[#fff5f3]"
                                >
                                    Batalkan Pesanan
                                </button>
                            @endif
                        @else
                            <p class="mt-3 text-xs font-medium text-[#7b8c61]">
                                Data pembayaran belum tersedia.
                            </p>
                        @endif
                    </div>
                </aside>
            </div>
        </div>
    </section>

    @if ($canCancel)
        <div
            id="cancel-order-modal"
            class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/40 px-4 py-6"
            aria-hidden="true"
        >
            <div
                class="w-full max-w-md rounded-2xl bg-white p-5 shadow-xl sm:p-6"
                role="dialog"
                aria-modal="true"
                aria-labelledby="cancel-order-title"
            >
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.15em] text-[#9b716b]">
                            Pembatalan
                        </p>

                        <h2
                            id="cancel-order-title"
                            class="mt-1 text-lg font-extrabold text-[#173c2a]"
                        >
                            Batalkan Pesanan?
                        </h2>
                    </div>

                    <button
                        id="close-cancel-modal"
                        type="button"
                        class="flex h-9 w-9 items-center justify-center rounded-full text-xl font-medium text-[#7d8876] transition hover:bg-[#f2f4ef]"
                        aria-label="Tutup"
                    >
                        ×
                    </button>
                </div>

                <p class="mt-4 text-sm leading-6 text-[#66745d]">
                    Pesanan yang dibatalkan tidak dapat dilanjutkan kembali. Jika transaksi pembayaran masih aktif di Midtrans, sistem akan mencoba membatalkannya terlebih dahulu.
                </p>

                <form
                    method="POST"
                    action="{{ route('pelanggan.orders.cancel', $order) }}"
                    class="mt-5"
                    id="cancel-order-form"
                >
                    @csrf
                    @method('PATCH')

                    <label
                        for="reason"
                        class="text-xs font-bold text-[#173c2a]"
                    >
                        Alasan Pembatalan
                        <span class="font-medium text-[#8a9680]">
                            (Opsional)
                        </span>
                    </label>

                    <textarea
                        id="reason"
                        name="reason"
                        rows="4"
                        maxlength="1000"
                        placeholder="Tuliskan alasan pembatalan jika diperlukan."
                        class="mt-2 w-full resize-none rounded-xl border border-[#dce4d5] bg-white px-3.5 py-3 text-sm text-[#173c2a] outline-none transition placeholder:text-[#9ba696] focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                    >{{ old('reason') }}</textarea>

                    <div class="mt-5 grid grid-cols-2 gap-3">
                        <button
                            id="cancel-modal-back"
                            type="button"
                            class="inline-flex h-11 items-center justify-center rounded-xl border border-[#dce4d5] bg-white px-4 text-sm font-bold text-[#52634b] transition hover:bg-[#f6f8f3]"
                        >
                            Kembali
                        </button>

                        <button
                            id="confirm-cancel-order"
                            type="submit"
                            class="inline-flex h-11 items-center justify-center rounded-xl bg-[#b9483f] px-4 text-sm font-bold text-white transition hover:bg-[#9f3c35] disabled:cursor-not-allowed disabled:bg-[#c99a95]"
                        >
                            Batalkan Pesanan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if ($canPay && $midtransConfigured)
        <script
            type="text/javascript"
            src="{{ config('services.midtrans.snap_url') }}"
            data-client-key="{{ config('services.midtrans.client_key') }}"
        ></script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const payButton = document.getElementById('pay-button');
                const feedback = document.getElementById('payment-feedback');

                if (!payButton) {
                    return;
                }

                const paymentUrl = payButton.dataset.paymentUrl;
                const csrfToken = payButton.dataset.csrfToken;
                const originalButtonText = 'Lanjut Pembayaran';

                const setButtonLoading = function (loading) {
                    payButton.disabled = loading;

                    payButton.textContent = loading
                        ? 'Menyiapkan Pembayaran...'
                        : originalButtonText;
                };

                const showFeedback = function (
                    message,
                    type = 'info'
                ) {
                    feedback.classList.remove(
                        'hidden',
                        'border-[#d7e5bd]',
                        'bg-[#f2f7e9]',
                        'text-[#5f7b28]',
                        'border-[#efd2ce]',
                        'bg-[#fff5f3]',
                        'text-[#b9483f]',
                        'border-[#eadfc4]',
                        'bg-[#fff9ed]',
                        'text-[#956d24]'
                    );

                    if (type === 'success') {
                        feedback.classList.add(
                            'border-[#d7e5bd]',
                            'bg-[#f2f7e9]',
                            'text-[#5f7b28]'
                        );
                    } else if (type === 'error') {
                        feedback.classList.add(
                            'border-[#efd2ce]',
                            'bg-[#fff5f3]',
                            'text-[#b9483f]'
                        );
                    } else {
                        feedback.classList.add(
                            'border-[#eadfc4]',
                            'bg-[#fff9ed]',
                            'text-[#956d24]'
                        );
                    }

                    feedback.textContent = message;
                };

                payButton.addEventListener('click', async function () {
                    setButtonLoading(true);

                    try {
                        const response = await fetch(paymentUrl, {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': csrfToken,
                            },
                            body: JSON.stringify({}),
                        });

                        const data = await response.json();

                        if (!response.ok) {
                            throw new Error(
                                data.message
                                    ?? 'Pembayaran belum dapat diproses.'
                            );
                        }

                        if (
                            !data.snap_token
                            || typeof data.snap_token !== 'string'
                        ) {
                            throw new Error(
                                'Snap Token pembayaran tidak tersedia.'
                            );
                        }

                        if (
                            !window.snap
                            || typeof window.snap.pay !== 'function'
                        ) {
                            throw new Error(
                                'Layanan pembayaran Midtrans belum siap.'
                            );
                        }

                        setButtonLoading(false);

                        window.snap.pay(data.snap_token, {
                            language: 'id',

                            onSuccess: function () {
                                showFeedback(
                                    'Pembayaran telah dikirim. Status akan diverifikasi oleh sistem.',
                                    'success'
                                );

                                payButton.disabled = true;
                                payButton.textContent =
                                    'Menunggu Verifikasi Pembayaran';
                            },

                            onPending: function () {
                                showFeedback(
                                    'Instruksi pembayaran telah dibuat. Selesaikan pembayaran sesuai metode yang dipilih.',
                                    'info'
                                );

                                setButtonLoading(false);
                            },

                            onError: function () {
                                showFeedback(
                                    'Pembayaran tidak berhasil diproses. Silakan coba kembali.',
                                    'error'
                                );

                                setButtonLoading(false);
                            },

                            onClose: function () {
                                showFeedback(
                                    'Jendela pembayaran ditutup. Pembayaran belum dinyatakan selesai.',
                                    'info'
                                );

                                setButtonLoading(false);
                            },
                        });
                    } catch (error) {
                        showFeedback(
                            error.message
                                ?? 'Terjadi kesalahan saat menyiapkan pembayaran.',
                            'error'
                        );

                        setButtonLoading(false);
                    }
                });
            });
        </script>
    @endif

    @if ($canCancel)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modal = document.getElementById(
                    'cancel-order-modal'
                );

                const openButton = document.getElementById(
                    'open-cancel-modal'
                );

                const closeButton = document.getElementById(
                    'close-cancel-modal'
                );

                const backButton = document.getElementById(
                    'cancel-modal-back'
                );

                const form = document.getElementById(
                    'cancel-order-form'
                );

                const submitButton = document.getElementById(
                    'confirm-cancel-order'
                );

                if (
                    !modal
                    || !openButton
                    || !form
                    || !submitButton
                ) {
                    return;
                }

                const openModal = function () {
                    modal.classList.remove(
                        'hidden'
                    );

                    modal.classList.add(
                        'flex'
                    );

                    modal.setAttribute(
                        'aria-hidden',
                        'false'
                    );

                    document.body.classList.add(
                        'overflow-hidden'
                    );
                };

                const closeModal = function () {
                    modal.classList.add(
                        'hidden'
                    );

                    modal.classList.remove(
                        'flex'
                    );

                    modal.setAttribute(
                        'aria-hidden',
                        'true'
                    );

                    document.body.classList.remove(
                        'overflow-hidden'
                    );
                };

                openButton.addEventListener(
                    'click',
                    openModal
                );

                if (closeButton) {
                    closeButton.addEventListener(
                        'click',
                        closeModal
                    );
                }

                if (backButton) {
                    backButton.addEventListener(
                        'click',
                        closeModal
                    );
                }

                modal.addEventListener(
                    'click',
                    function (event) {
                        if (event.target === modal) {
                            closeModal();
                        }
                    }
                );

                document.addEventListener(
                    'keydown',
                    function (event) {
                        if (
                            event.key === 'Escape'
                            && !modal.classList.contains(
                                'hidden'
                            )
                        ) {
                            closeModal();
                        }
                    }
                );

                form.addEventListener(
                    'submit',
                    function () {
                        submitButton.disabled = true;

                        submitButton.textContent =
                            'Membatalkan...';
                    }
                );
            });
        </script>
    @endif
@endsection