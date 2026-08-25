<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Transaction;
use App\Notifications\OrderStatusUpdatedNotification;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class OrderCancellationService
{
    public function __construct(
        private readonly MidtransService $midtransService
    ) {}

    public function cancelPendingOrder(
        int $orderId,
        int $customerId,
        ?string $reason = null
    ): array {
        $reason = $this->normalizeReason(
            $reason
        );

        $preflight = DB::transaction(
            function () use (
                $orderId,
                $customerId
            ): array {
                $order = Order::query()
                    ->whereKey($orderId)
                    ->where(
                        'user_id',
                        $customerId
                    )
                    ->lockForUpdate()
                    ->first();

                if (! $order) {
                    throw new ModelNotFoundException(
                        'Pesanan tidak ditemukan.'
                    );
                }

                $payment = Payment::query()
                    ->where(
                        'order_id',
                        $order->id
                    )
                    ->lockForUpdate()
                    ->first();

                if (! $payment) {
                    throw new RuntimeException(
                        'Data pembayaran untuk pesanan tidak tersedia.'
                    );
                }

                if (
                    $order->status === 'dibatalkan'
                    && $payment->status === 'cancelled'
                ) {
                    return [
                        'type' => 'already_cancelled',
                        'order_id' => $order->id,
                        'payment_id' => $payment->id,
                        'order_status' => $order->status,
                        'payment_status' => $payment->status,
                    ];
                }

                if (
                    $order->status
                    !== 'menunggu_pembayaran'
                ) {
                    return [
                        'type' => 'order_not_cancellable',
                        'order_id' => $order->id,
                        'payment_id' => $payment->id,
                        'order_status' => $order->status,
                        'payment_status' => $payment->status,
                    ];
                }

                if ($payment->status === 'paid') {
                    return [
                        'type' => 'payment_paid',
                        'order_id' => $order->id,
                        'payment_id' => $payment->id,
                        'order_status' => $order->status,
                        'payment_status' => $payment->status,
                    ];
                }

                if ($payment->status !== 'pending') {
                    return [
                        'type' => 'payment_not_pending',
                        'order_id' => $order->id,
                        'payment_id' => $payment->id,
                        'order_status' => $order->status,
                        'payment_status' => $payment->status,
                    ];
                }

                $transaction = Transaction::query()
                    ->where(
                        'order_id',
                        $order->id
                    )
                    ->lockForUpdate()
                    ->first();

                if ($transaction) {
                    return [
                        'type' => 'transaction_exists',
                        'order_id' => $order->id,
                        'payment_id' => $payment->id,
                        'transaction_id' => $transaction->id,
                        'transaction_status' => $transaction->status,
                    ];
                }

                return [
                    'type' => 'ready',
                    'order_id' => $order->id,
                    'payment_id' => $payment->id,
                ];
            },
            3
        );

        if ($preflight['type'] !== 'ready') {
            return $preflight;
        }

        $orderForRemote = Order::query()
            ->findOrFail(
                $preflight['order_id']
            );

        $paymentForRemote = Payment::query()
            ->whereKey(
                $preflight['payment_id']
            )
            ->where(
                'order_id',
                $orderForRemote->id
            )
            ->first();

        if (! $paymentForRemote) {
            throw new RuntimeException(
                'Data pembayaran berubah sebelum pembatalan dapat diproses.'
            );
        }

        $remoteResult = $this->midtransService
            ->cancelPendingTransaction(
                $orderForRemote,
                $paymentForRemote
            );

        if ($remoteResult['type'] === 'paid') {
            return [
                'type' => 'remote_payment_paid',
                'order_id' => $orderForRemote->id,
                'payment_id' => $paymentForRemote->id,
                'remote_status' => $remoteResult['remote_status']
                    ?? null,
            ];
        }

        if (
            in_array(
                $remoteResult['type'],
                [
                    'expired',
                    'failed',
                    'unsupported_status',
                    'cancel_rejected',
                ],
                true
            )
        ) {
            return [
                'type' => 'remote_not_cancellable',
                'order_id' => $orderForRemote->id,
                'payment_id' => $paymentForRemote->id,
                'remote_type' => $remoteResult['type'],
                'remote_status' => $remoteResult['remote_status']
                    ?? null,
            ];
        }

        if (
            ! in_array(
                $remoteResult['type'],
                [
                    'cancelled',
                    'already_cancelled',
                    'not_found',
                ],
                true
            )
        ) {
            throw new RuntimeException(
                'Status pembatalan Midtrans tidak dapat dipastikan.'
            );
        }

        return DB::transaction(
            function () use (
                $orderId,
                $customerId,
                $reason,
                $remoteResult
            ): array {
                $order = Order::query()
                    ->whereKey($orderId)
                    ->where(
                        'user_id',
                        $customerId
                    )
                    ->lockForUpdate()
                    ->first();

                if (! $order) {
                    throw new ModelNotFoundException(
                        'Pesanan tidak ditemukan.'
                    );
                }

                $payment = Payment::query()
                    ->where(
                        'order_id',
                        $order->id
                    )
                    ->lockForUpdate()
                    ->first();

                if (! $payment) {
                    throw new RuntimeException(
                        'Data pembayaran untuk pesanan tidak tersedia.'
                    );
                }

                if (
                    $order->status === 'dibatalkan'
                    && $payment->status === 'cancelled'
                ) {
                    if (
                        $reason !== null
                        && blank($order->note)
                    ) {
                        $oldNote = $order->note;

                        $order->update([
                            'note' => $reason,
                        ]);

                        $order->refresh();

                        ActivityLogger::log(
                            activity: 'ubah_catatan_pesanan',
                            description: 'Alasan pembatalan pesanan '
                                .$order->order_number
                                .' diperbarui.',
                            model: $order,
                            oldValues: [
                                'note' => $oldNote,
                            ],
                            newValues: [
                                'note' => $order->note,
                            ],
                        );
                    }

                    return [
                        'type' => 'already_cancelled',
                        'order_id' => $order->id,
                        'payment_id' => $payment->id,
                        'order_status' => $order->status,
                        'payment_status' => $payment->status,
                    ];
                }

                if ($payment->status === 'paid') {
                    return [
                        'type' => 'payment_paid',
                        'order_id' => $order->id,
                        'payment_id' => $payment->id,
                        'order_status' => $order->status,
                        'payment_status' => $payment->status,
                    ];
                }

                if (
                    $order->status
                    !== 'menunggu_pembayaran'
                ) {
                    return [
                        'type' => 'order_state_changed',
                        'order_id' => $order->id,
                        'payment_id' => $payment->id,
                        'order_status' => $order->status,
                        'payment_status' => $payment->status,
                    ];
                }

                if (
                    ! in_array(
                        $payment->status,
                        [
                            'pending',
                            'cancelled',
                        ],
                        true
                    )
                ) {
                    return [
                        'type' => 'payment_state_changed',
                        'order_id' => $order->id,
                        'payment_id' => $payment->id,
                        'order_status' => $order->status,
                        'payment_status' => $payment->status,
                    ];
                }

                $transaction = Transaction::query()
                    ->where(
                        'order_id',
                        $order->id
                    )
                    ->lockForUpdate()
                    ->first();

                if ($transaction) {
                    if ($transaction->status === 'berhasil') {
                        return [
                            'type' => 'payment_paid',
                            'order_id' => $order->id,
                            'payment_id' => $payment->id,
                            'transaction_id' => $transaction->id,
                            'transaction_status' => $transaction->status,
                        ];
                    }

                    return [
                        'type' => 'transaction_state_changed',
                        'order_id' => $order->id,
                        'payment_id' => $payment->id,
                        'transaction_id' => $transaction->id,
                        'transaction_status' => $transaction->status,
                    ];
                }

                $previousOrderStatus = (string) $order->status;
                $previousPaymentStatus = (string) $payment->status;

                $oldPaymentValues = $this->paymentAuditSnapshot(
                    $payment
                );

                $oldOrderValues = $this->orderAuditSnapshot(
                    $order
                );

                $remoteTransactionId = $this->nullableString(
                    $remoteResult['transaction_id']
                    ?? null
                );

                $remotePaymentType = $this->nullableString(
                    $remoteResult['payment_type']
                    ?? null
                );

                $paymentData = [
                    'status' => 'cancelled',
                    'paid_at' => null,
                    'snap_token' => null,
                    'snap_token_expires_at' => null,
                ];

                if (
                    blank($payment->payment_gateway)
                    && $remoteResult['type'] !== 'not_found'
                ) {
                    $paymentData['payment_gateway'] =
                        'midtrans';
                }

                if (
                    blank($payment->payment_method)
                    && $remotePaymentType !== null
                ) {
                    $paymentData['payment_method'] =
                        $remotePaymentType;
                }

                if (
                    blank($payment->gateway_reference)
                    && $remoteTransactionId !== null
                ) {
                    $paymentData['gateway_reference'] =
                        $remoteTransactionId;
                }

                $payment->fill(
                    $paymentData
                );

                $paymentChanged =
                    $payment->isDirty();

                if ($paymentChanged) {
                    $payment->save();
                }

                $order->fill([
                    'status' => 'dibatalkan',
                    'note' => $reason,
                ]);

                $orderChanged =
                    $order->isDirty();

                if ($orderChanged) {
                    $order->save();
                }

                $payment->refresh();
                $order->refresh();

                $newPaymentValues =
                    $this->paymentAuditSnapshot(
                        $payment
                    );

                $newOrderValues =
                    $this->orderAuditSnapshot(
                        $order
                    );

                [
                    $changedOldPaymentValues,
                    $changedNewPaymentValues,
                ] = $this->changedAuditValues(
                    $oldPaymentValues,
                    $newPaymentValues
                );

                if (
                    $previousPaymentStatus
                        !== 'cancelled'
                    && (
                        $changedOldPaymentValues !== []
                        || $changedNewPaymentValues !== []
                    )
                ) {
                    ActivityLogger::log(
                        activity: 'ubah_pembayaran',
                        description: 'Pembayaran '
                            .$payment->payment_code
                            .' dibatalkan saat pelanggan membatalkan pesanan '
                            .$order->order_number
                            .'.',
                        model: $payment,
                        oldValues: $changedOldPaymentValues,
                        newValues: $changedNewPaymentValues,
                    );
                }

                [
                    $changedOldOrderValues,
                    $changedNewOrderValues,
                ] = $this->changedAuditValues(
                    $oldOrderValues,
                    $newOrderValues
                );

                if (
                    $changedOldOrderValues !== []
                    || $changedNewOrderValues !== []
                ) {
                    ActivityLogger::log(
                        activity: 'ubah_status_pesanan',
                        description: 'Pesanan '
                            .$order->order_number
                            .' dibatalkan oleh pelanggan.',
                        model: $order,
                        oldValues: $changedOldOrderValues,
                        newValues: $changedNewOrderValues,
                    );
                }

                if (
                    $previousOrderStatus
                    !== 'dibatalkan'
                    && $order->status === 'dibatalkan'
                ) {
                    $this->notifyCancellationAfterCommit(
                        $order->id,
                        $previousOrderStatus
                    );
                }

                return [
                    'type' => 'cancelled',
                    'order_id' => $order->id,
                    'payment_id' => $payment->id,
                    'previous_order_status' =>
                        $previousOrderStatus,
                    'order_status' =>
                        $order->status,
                    'previous_payment_status' =>
                        $previousPaymentStatus,
                    'payment_status' =>
                        $payment->status,
                    'reason' =>
                        $order->note,
                    'remote_type' =>
                        $remoteResult['type'],
                    'remote_status' =>
                        $remoteResult['remote_status']
                        ?? null,
                    'remote_transaction_id' =>
                        $remoteTransactionId,
                    'payment_method' =>
                        $payment->payment_method,
                    'payment_gateway' =>
                        $payment->payment_gateway,
                    'stock_changed' => false,
                    'transaction_created' => false,
                ];
            },
            3
        );
    }

    public function syncCancelledPayment(
        int $orderId
    ): array {
        return DB::transaction(
            function () use ($orderId): array {
                $order = Order::query()
                    ->lockForUpdate()
                    ->findOrFail($orderId);

                $payment = Payment::query()
                    ->where(
                        'order_id',
                        $order->id
                    )
                    ->lockForUpdate()
                    ->first();

                if (! $payment) {
                    throw new RuntimeException(
                        'Data pembayaran untuk pesanan tidak tersedia.'
                    );
                }

                if (
                    $payment->status
                    !== 'cancelled'
                ) {
                    return [
                        'type' => 'payment_not_cancelled',
                        'order_id' => $order->id,
                        'payment_id' => $payment->id,
                        'order_status' => $order->status,
                        'payment_status' => $payment->status,
                    ];
                }

                if (
                    $order->status
                    === 'dibatalkan'
                ) {
                    $payment->fill([
                        'snap_token' => null,
                        'snap_token_expires_at' => null,
                        'paid_at' => null,
                    ]);

                    if ($payment->isDirty()) {
                        $payment->save();
                    }

                    return [
                        'type' => 'already_cancelled',
                        'order_id' => $order->id,
                        'payment_id' => $payment->id,
                        'order_status' => $order->status,
                        'payment_status' => $payment->status,
                    ];
                }

                if (
                    $order->status
                    !== 'menunggu_pembayaran'
                ) {
                    return [
                        'type' => 'order_state_changed',
                        'order_id' => $order->id,
                        'payment_id' => $payment->id,
                        'order_status' => $order->status,
                        'payment_status' => $payment->status,
                    ];
                }

                $transaction = Transaction::query()
                    ->where(
                        'order_id',
                        $order->id
                    )
                    ->lockForUpdate()
                    ->first();

                if ($transaction) {
                    return [
                        'type' => 'transaction_exists',
                        'order_id' => $order->id,
                        'payment_id' => $payment->id,
                        'transaction_id' => $transaction->id,
                        'transaction_status' => $transaction->status,
                    ];
                }

                $previousOrderStatus =
                    (string) $order->status;

                $oldOrderValues =
                    $this->orderAuditSnapshot(
                        $order
                    );

                $order->fill([
                    'status' => 'dibatalkan',
                ]);

                if ($order->isDirty()) {
                    $order->save();
                }

                $payment->fill([
                    'snap_token' => null,
                    'snap_token_expires_at' => null,
                    'paid_at' => null,
                ]);

                if ($payment->isDirty()) {
                    $payment->save();
                }

                $order->refresh();
                $payment->refresh();

                $newOrderValues =
                    $this->orderAuditSnapshot(
                        $order
                    );

                [
                    $changedOldOrderValues,
                    $changedNewOrderValues,
                ] = $this->changedAuditValues(
                    $oldOrderValues,
                    $newOrderValues
                );

                if (
                    $changedOldOrderValues !== []
                    || $changedNewOrderValues !== []
                ) {
                    ActivityLogger::log(
                        activity: 'ubah_status_pesanan',
                        description: 'Pesanan '
                            .$order->order_number
                            .' dibatalkan berdasarkan status pembayaran Midtrans.',
                        model: $order,
                        oldValues: $changedOldOrderValues,
                        newValues: $changedNewOrderValues,
                    );
                }

                if (
                    $previousOrderStatus
                    !== 'dibatalkan'
                    && $order->status
                        === 'dibatalkan'
                ) {
                    $this->notifyCancellationAfterCommit(
                        $order->id,
                        $previousOrderStatus
                    );
                }

                return [
                    'type' => 'cancelled',
                    'order_id' => $order->id,
                    'payment_id' => $payment->id,
                    'previous_order_status' =>
                        $previousOrderStatus,
                    'order_status' =>
                        $order->status,
                    'payment_status' =>
                        $payment->status,
                    'transaction_created' => false,
                    'stock_changed' => false,
                ];
            },
            3
        );
    }

    private function notifyCancellationAfterCommit(
        int $orderId,
        string $oldStatus
    ): void {
        DB::afterCommit(
            function () use (
                $orderId,
                $oldStatus
            ): void {
                try {
                    $order = Order::query()
                        ->with('user')
                        ->find($orderId);

                    $customer =
                        $order?->user;

                    if (
                        ! $order
                        || ! $customer
                        || $customer->role
                            !== 'pelanggan'
                        || $customer->status
                            !== 'aktif'
                    ) {
                        return;
                    }

                    $customer->notify(
                        new OrderStatusUpdatedNotification(
                            $order,
                            $oldStatus,
                            'dibatalkan'
                        )
                    );
                } catch (Throwable $exception) {
                    report($exception);
                }
            }
        );
    }

    private function paymentAuditSnapshot(
        Payment $payment
    ): array {
        return [
            'status' => $payment->status,
            'payment_method' =>
                $payment->payment_method,
            'payment_gateway' =>
                $payment->payment_gateway,
            'gateway_reference' =>
                $payment->gateway_reference,
            'paid_at' => $payment->paid_at
                ? $payment->paid_at->format(
                    'Y-m-d H:i:s'
                )
                : null,
        ];
    }

    private function orderAuditSnapshot(
        Order $order
    ): array {
        return [
            'status' => $order->status,
            'note' => $order->note,
        ];
    }

    private function changedAuditValues(
        array $oldValues,
        array $newValues
    ): array {
        $changedOldValues = [];
        $changedNewValues = [];

        foreach (
            $newValues
            as $key => $newValue
        ) {
            $oldValue =
                $oldValues[$key]
                ?? null;

            if ($oldValue === $newValue) {
                continue;
            }

            $changedOldValues[$key] =
                $oldValue;

            $changedNewValues[$key] =
                $newValue;
        }

        return [
            $changedOldValues,
            $changedNewValues,
        ];
    }

    private function normalizeReason(
        ?string $reason
    ): ?string {
        if ($reason === null) {
            return null;
        }

        $reason = trim(
            $reason
        );

        return $reason !== ''
            ? $reason
            : null;
    }

    private function nullableString(
        mixed $value
    ): ?string {
        if (
            ! is_string($value)
            && ! is_numeric($value)
        ) {
            return null;
        }

        $value = trim(
            (string) $value
        );

        return $value !== ''
            ? $value
            : null;
    }
}