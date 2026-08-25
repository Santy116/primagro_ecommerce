<?php

namespace App\Services;

use App\Models\Stock;
use App\Models\User;
use App\Notifications\LowStockNotification;
use Illuminate\Support\Facades\Notification;

class StockAlertService
{
    public function notifyIfWorsened(
        int $stockId,
        int $beforeQuantity,
        int $beforeMinimumStock
    ): void {
        try {
            $stock = Stock::query()
                ->with('product')
                ->find($stockId);

            if (! $stock || ! $stock->product) {
                return;
            }

            $afterQuantity = (int) $stock->quantity;
            $afterMinimumStock = (int) $stock->minimum_stock;

            $beforeSeverity = $this->severity(
                $beforeQuantity,
                $beforeMinimumStock
            );

            $afterSeverity = $this->severity(
                $afterQuantity,
                $afterMinimumStock
            );

            /*
             * Tidak ada alert jika:
             * - stok kembali aman
             * - level tidak berubah
             * - kondisi justru membaik
             */
            if (
                $afterSeverity === 0
                || $afterSeverity <= $beforeSeverity
            ) {
                return;
            }

            $recipients = User::query()
                ->whereIn('role', [
                    'admin',
                    'pemilik',
                ])
                ->where('status', 'aktif')
                ->get();

            if ($recipients->isEmpty()) {
                return;
            }

            Notification::send(
                $recipients,
                new LowStockNotification(
                    $stock->product,
                    $afterQuantity,
                    $afterMinimumStock
                )
            );
        } catch (\Throwable $exception) {
            report($exception);
        }
    }

    private function severity(
        int $quantity,
        int $minimumStock
    ): int {
        if ($quantity <= 0) {
            return 2;
        }

        if ($quantity <= $minimumStock) {
            return 1;
        }

        return 0;
    }
}