<?php

namespace App\Services;

class MidtransStatusMapper
{
    public function toPaymentStatus(
        string $transactionStatus,
        ?string $fraudStatus = null
    ): ?string {
        $transactionStatus = strtolower(
            trim($transactionStatus)
        );

        $fraudStatus = $fraudStatus !== null
            ? strtolower(trim($fraudStatus))
            : null;

        return match ($transactionStatus) {
            'pending',
            'authorize' => 'pending',

            'capture',
            'settlement' => $this->isSuccessfulFraudStatus(
                $fraudStatus
            )
                ? 'paid'
                : null,

            'deny',
            'failure' => 'failed',

            'expire' => 'expired',

            'cancel' => 'cancelled',

            default => null,
        };
    }

    public function isSuccessfulPayment(
        string $transactionStatus,
        ?string $fraudStatus = null
    ): bool {
        return $this->toPaymentStatus(
            $transactionStatus,
            $fraudStatus
        ) === 'paid';
    }

    private function isSuccessfulFraudStatus(
        ?string $fraudStatus
    ): bool {
        return $fraudStatus === null
            || $fraudStatus === ''
            || $fraudStatus === 'accept';
    }
}