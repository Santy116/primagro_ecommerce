<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PaymentTransactionService
{
    public function syncUnsuccessfulPayment(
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
                    ! in_array(
                        $payment->status,
                        [
                            'failed',
                            'expired',
                        ],
                        true
                    )
                ) {
                    return [
                        'type' => 'not_unsuccessful',
                        'order_id' => $order->id,
                        'payment_id' => $payment->id,
                        'payment_status' => $payment->status,
                    ];
                }

                if (
                    ! $this->amountsMatch(
                        $payment->amount,
                        $order->total_amount
                    )
                ) {
                    throw new RuntimeException(
                        'Nominal pembayaran tidak sesuai dengan total pesanan.'
                    );
                }

                $transaction = Transaction::query()
                    ->where(
                        'order_id',
                        $order->id
                    )
                    ->lockForUpdate()
                    ->first();

                if (
                    $transaction
                    && (int) $transaction->payment_id
                        !== (int) $payment->id
                ) {
                    throw new RuntimeException(
                        'Transaksi pesanan terhubung dengan pembayaran yang berbeda.'
                    );
                }

                if (! $transaction) {
                    $transaction = Transaction::create([
                        'order_id' => $order->id,
                        'payment_id' => $payment->id,
                        'transaction_number' => $this->generateTransactionNumber(
                            $order,
                            $payment
                        ),
                        'transaction_date' => $payment->updated_at
                            ?? now(),
                        'total_amount' => $payment->amount,
                        'status' => 'gagal',
                    ]);

                    ActivityLogger::log(
                        activity: 'buat_transaksi',
                        description: 'Transaksi '
                            .$transaction->transaction_number
                            .' dibuat untuk pesanan '
                            .$order->order_number
                            .' dengan status gagal.',
                        model: $transaction,
                        newValues: $this->transactionAuditSnapshot(
                            $transaction
                        ),
                    );

                    return [
                        'type' => 'created',
                        'order_id' => $order->id,
                        'payment_id' => $payment->id,
                        'transaction_id' => $transaction->id,
                        'payment_status' => $payment->status,
                        'transaction_status' => $transaction->status,
                    ];
                }

                $oldValues = $this->transactionAuditSnapshot(
                    $transaction
                );

                $transaction->fill([
                    'payment_id' => $payment->id,
                    'total_amount' => $payment->amount,
                    'status' => 'gagal',
                ]);

                if (! $transaction->isDirty()) {
                    return [
                        'type' => 'duplicate',
                        'order_id' => $order->id,
                        'payment_id' => $payment->id,
                        'transaction_id' => $transaction->id,
                        'payment_status' => $payment->status,
                        'transaction_status' => $transaction->status,
                    ];
                }

                $transaction->save();
                $transaction->refresh();

                $newValues = $this->transactionAuditSnapshot(
                    $transaction
                );

                [
                    $changedOldValues,
                    $changedNewValues,
                ] = $this->changedAuditValues(
                    $oldValues,
                    $newValues
                );

                ActivityLogger::log(
                    activity: 'ubah_transaksi',
                    description: 'Transaksi '
                        .$transaction->transaction_number
                        .' untuk pesanan '
                        .$order->order_number
                        .' diperbarui menjadi gagal.',
                    model: $transaction,
                    oldValues: $changedOldValues,
                    newValues: $changedNewValues,
                );

                return [
                    'type' => 'updated',
                    'order_id' => $order->id,
                    'payment_id' => $payment->id,
                    'transaction_id' => $transaction->id,
                    'payment_status' => $payment->status,
                    'transaction_status' => $transaction->status,
                ];
            },
            3
        );
    }

    private function transactionAuditSnapshot(
        Transaction $transaction
    ): array {
        return [
            'order_id' => $transaction->order_id,
            'payment_id' => $transaction->payment_id,
            'transaction_number' => $transaction->transaction_number,
            'transaction_date' => $transaction->transaction_date,
            'total_amount' => $transaction->total_amount,
            'status' => $transaction->status,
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
            $oldValue = $oldValues[$key] ?? null;

            if ($oldValue == $newValue) {
                continue;
            }

            $changedOldValues[$key] = $oldValue;
            $changedNewValues[$key] = $newValue;
        }

        return [
            $changedOldValues,
            $changedNewValues,
        ];
    }

    private function generateTransactionNumber(
        Order $order,
        Payment $payment
    ): string {
        return 'TRX-'
            .$order->id
            .'-'
            .$payment->id;
    }

    private function amountsMatch(
        mixed $firstAmount,
        mixed $secondAmount
    ): bool {
        return $this->toCents(
            $firstAmount
        ) === $this->toCents(
            $secondAmount
        );
    }

    private function toCents(
        mixed $amount
    ): int {
        return (int) round(
            ((float) $amount) * 100
        );
    }
}