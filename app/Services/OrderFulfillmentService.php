<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class OrderFulfillmentService
{
    public function processPaidOrder(
        int $orderId,
        ?int $actorId = null
    ): array {
        return DB::transaction(function () use (
            $orderId,
            $actorId
        ): array {
            $order = Order::query()
                ->lockForUpdate()
                ->findOrFail($orderId);

            $payment = Payment::query()
                ->where('order_id', $order->id)
                ->lockForUpdate()
                ->first();

            if (! $payment) {
                throw new RuntimeException(
                    'Data pembayaran untuk pesanan tidak tersedia.'
                );
            }

            if ($payment->status !== 'paid') {
                return [
                    'type' => 'payment_not_paid',
                    'order_id' => $order->id,
                    'payment_id' => $payment->id,
                    'order_status' => $order->status,
                    'payment_status' => $payment->status,
                    'stock_alerts' => [],
                ];
            }

            if (! $this->amountsMatch(
                $payment->amount,
                $order->total_amount
            )) {
                throw new RuntimeException(
                    'Nominal pembayaran tidak sesuai dengan total pesanan.'
                );
            }

            if ($order->status === 'dibatalkan') {
                return [
                    'type' => 'order_cancelled',
                    'order_id' => $order->id,
                    'payment_id' => $payment->id,
                    'order_status' => $order->status,
                    'payment_status' => $payment->status,
                    'stock_alerts' => [],
                ];
            }

            $actor = $actorId !== null
                ? User::query()->find($actorId)
                : null;

            if (
                in_array(
                    $order->status,
                    [
                        'diproses',
                        'dikirim',
                        'selesai',
                    ],
                    true
                )
            ) {
                $transaction = $this->syncSuccessfulTransaction(
                    $order,
                    $payment,
                    $actor
                );

                return [
                    'type' => 'already_processed',
                    'order_id' => $order->id,
                    'payment_id' => $payment->id,
                    'transaction_id' => $transaction->id,
                    'order_status' => $order->status,
                    'payment_status' => $payment->status,
                    'stock_alerts' => [],
                ];
            }

            if (
                $order->status
                !== 'menunggu_pembayaran'
            ) {
                throw new RuntimeException(
                    'Status pesanan tidak dapat diproses otomatis.'
                );
            }

            $order->load([
                'items.product',
            ]);

            if ($order->items->isEmpty()) {
                throw new RuntimeException(
                    'Pesanan tidak memiliki item yang dapat diproses.'
                );
            }

            $requirements = $order->items
                ->groupBy('product_id')
                ->map(
                    fn ($items): int => (int) $items->sum(
                        'quantity'
                    )
                )
                ->sortKeys();

            $lockedStocks = [];

            foreach (
                $requirements
                as $productId => $quantity
            ) {
                if ($quantity < 1) {
                    throw new RuntimeException(
                        'Jumlah item pesanan tidak valid.'
                    );
                }

                $stock = Stock::query()
                    ->where(
                        'product_id',
                        $productId
                    )
                    ->lockForUpdate()
                    ->first();

                $product = $order->items
                    ->firstWhere(
                        'product_id',
                        $productId
                    )
                    ?->product;

                if (! $stock) {
                    throw new RuntimeException(
                        'Stok produk '
                        .($product?->name ?? '#'.$productId)
                        .' tidak tersedia.'
                    );
                }

                if (
                    (int) $stock->quantity
                    < $quantity
                ) {
                    throw new RuntimeException(
                        'Stok produk '
                        .($product?->name ?? '#'.$productId)
                        .' tidak mencukupi untuk pesanan.'
                    );
                }

                $lockedStocks[] = [
                    'stock' => $stock,
                    'quantity' => $quantity,
                    'product' => $product,
                ];
            }

            $stockAlerts = [];

            foreach ($lockedStocks as $item) {
                $stock = $item['stock'];
                $quantity = $item['quantity'];
                $product = $item['product'];

                $beforeQuantity = (int) $stock->quantity;
                $beforeMinimumStock = (int) $stock->minimum_stock;

                $afterQuantity = $beforeQuantity
                    - $quantity;

                $stock->update([
                    'quantity' => $afterQuantity,
                    'updated_by' => $actorId,
                ]);

                $movement = StockMovement::create([
                    'product_id' => $stock->product_id,
                    'user_id' => $actorId,
                    'type' => 'keluar',
                    'quantity' => $quantity,
                    'note' => 'Stok keluar dari pesanan '
                        .$order->order_number,
                    'movement_date' => now()->toDateString(),
                ]);

                ActivityLogger::log(
                    activity: 'stok_pesanan_keluar',
                    description: 'Stok produk '
                        .($product?->name ?? '#'.$stock->product_id)
                        .' berkurang karena pesanan '
                        .$order->order_number
                        .'.',
                    model: $stock,
                    oldValues: [
                        'quantity' => $beforeQuantity,
                    ],
                    newValues: [
                        'quantity' => $afterQuantity,
                        'difference' => -$quantity,
                        'order_id' => $order->id,
                        'order_number' => $order->order_number,
                        'stock_movement_id' => $movement->id,
                    ],
                    actor: $actor,
                );

                $stockAlerts[] = [
                    'stock_id' => $stock->id,
                    'product_id' => $stock->product_id,
                    'product_name' => $product?->name,
                    'before_quantity' => $beforeQuantity,
                    'after_quantity' => $afterQuantity,
                    'before_minimum_stock' => $beforeMinimumStock,
                    'stock_movement_id' => $movement->id,
                ];
            }

            $previousStatus = $order->status;

            $order->update([
                'status' => 'diproses',
            ]);

            ActivityLogger::log(
                activity: 'ubah_status_pesanan',
                description: 'Pesanan '
                    .$order->order_number
                    .' diubah dari '
                    .$this->formatStatus($previousStatus)
                    .' menjadi '
                    .$this->formatStatus('diproses')
                    .'.',
                model: $order,
                oldValues: [
                    'status' => $previousStatus,
                ],
                newValues: [
                    'status' => 'diproses',
                ],
                actor: $actor,
            );

            $transaction = $this->syncSuccessfulTransaction(
                $order,
                $payment,
                $actor
            );

            return [
                'type' => 'processed',
                'order_id' => $order->id,
                'payment_id' => $payment->id,
                'transaction_id' => $transaction->id,
                'previous_status' => $previousStatus,
                'order_status' => 'diproses',
                'payment_status' => 'paid',
                'stock_alerts' => $stockAlerts,
            ];
        }, 3);
    }

    private function syncSuccessfulTransaction(
        Order $order,
        Payment $payment,
        ?User $actor
    ): Transaction {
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

        $transactionData = [
            'payment_id' => $payment->id,
            'transaction_date' => $payment->paid_at
                ?? now(),
            'total_amount' => $payment->amount,
            'status' => 'berhasil',
        ];

        if (! $transaction) {
            $transaction = Transaction::create([
                'order_id' => $order->id,
                'transaction_number' => $this->generateTransactionNumber(
                    $order,
                    $payment
                ),
                ...$transactionData,
            ]);

            ActivityLogger::log(
                activity: 'buat_transaksi',
                description: 'Transaksi '
                    .$transaction->transaction_number
                    .' dibuat untuk pesanan '
                    .$order->order_number
                    .'.',
                model: $transaction,
                newValues: $this->transactionAuditSnapshot(
                    $transaction
                ),
                actor: $actor,
            );

            return $transaction;
        }

        $oldValues = $this->transactionAuditSnapshot(
            $transaction
        );

        $transaction->fill(
            $transactionData
        );

        if (! $transaction->isDirty()) {
            return $transaction;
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

        if (
            $changedOldValues !== []
            || $changedNewValues !== []
        ) {
            ActivityLogger::log(
                activity: 'ubah_transaksi',
                description: 'Transaksi '
                    .$transaction->transaction_number
                    .' untuk pesanan '
                    .$order->order_number
                    .' diperbarui.',
                model: $transaction,
                oldValues: $changedOldValues,
                newValues: $changedNewValues,
                actor: $actor,
            );
        }

        return $transaction;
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
        return $this->toCents($firstAmount)
            === $this->toCents($secondAmount);
    }

    private function toCents(
        mixed $amount
    ): int {
        return (int) round(
            ((float) $amount) * 100
        );
    }

    private function formatStatus(
        string $status
    ): string {
        return ucwords(
            str_replace(
                '_',
                ' ',
                $status
            )
        );
    }
}