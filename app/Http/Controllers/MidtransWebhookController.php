<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\ActivityLogger;
use App\Services\MidtransStatusMapper;
use App\Services\OrderCancellationService;
use App\Services\OrderFulfillmentService;
use App\Services\PaymentTransactionService;
use App\Services\StockAlertService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class MidtransWebhookController extends Controller
{
public function handle(
    Request $request,
    MidtransStatusMapper $statusMapper,
    OrderFulfillmentService $orderFulfillmentService,
    OrderCancellationService $orderCancellationService,
    PaymentTransactionService $paymentTransactionService,
    StockAlertService $stockAlertService
): JsonResponse {
        $orderId = $this->inputString(
            $request,
            'order_id'
        );

        $statusCode = $this->inputString(
            $request,
            'status_code'
        );

        $grossAmount = $this->inputString(
            $request,
            'gross_amount'
        );

        $signatureKey = $this->inputString(
            $request,
            'signature_key'
        );

        $transactionId = $this->inputString(
            $request,
            'transaction_id'
        );

        $transactionStatus = $this->inputString(
            $request,
            'transaction_status'
        );

        $paymentType = $this->inputString(
            $request,
            'payment_type'
        );

        $fraudStatus = $this->nullableInputString(
            $request,
            'fraud_status'
        );

        if (
            $orderId === ''
            || $statusCode === ''
            || $grossAmount === ''
            || $signatureKey === ''
            || $transactionId === ''
            || $transactionStatus === ''
        ) {
            Log::warning(
                'Midtrans webhook rejected: incomplete payload.',
                [
                    'order_id' => $orderId ?: null,
                    'transaction_id' => $transactionId ?: null,
                ]
            );

            return response()->json([
                'message' => 'Invalid notification payload.',
            ], 422);
        }

        $serverKey = trim(
            (string) config(
                'services.midtrans.server_key'
            )
        );

        if ($serverKey === '') {
            Log::critical(
                'Midtrans webhook verification failed: server key is not configured.'
            );

            return response()->json([
                'message' => 'Payment configuration unavailable.',
            ], 500);
        }

        $expectedSignature = hash(
            'sha512',
            $orderId
                .$statusCode
                .$grossAmount
                .$serverKey
        );

        if (! hash_equals(
            $expectedSignature,
            $signatureKey
        )) {
            Log::warning(
                'Midtrans webhook rejected: invalid signature.',
                [
                    'order_id' => $orderId,
                    'transaction_id' => $transactionId,
                    'transaction_status' => $transactionStatus,
                ]
            );

            return response()->json([
                'message' => 'Invalid notification signature.',
            ], 403);
        }

        $mappedStatus = $statusMapper->toPaymentStatus(
            $transactionStatus,
            $fraudStatus
        );

        if ($mappedStatus === null) {
            Log::info(
                'Midtrans webhook ignored: unsupported transaction status.',
                [
                    'order_id' => $orderId,
                    'transaction_id' => $transactionId,
                    'transaction_status' => $transactionStatus,
                    'fraud_status' => $fraudStatus,
                ]
            );

            return response()->json([
                'message' => 'Notification ignored.',
            ]);
        }

        if (
            $mappedStatus === 'paid'
            && $statusCode !== '200'
        ) {
            Log::warning(
                'Midtrans webhook rejected: successful status has invalid status code.',
                [
                    'order_id' => $orderId,
                    'transaction_id' => $transactionId,
                    'transaction_status' => $transactionStatus,
                    'status_code' => $statusCode,
                ]
            );

            return response()->json([
                'message' => 'Invalid successful payment status.',
            ], 422);
        }

        $incomingAmount = $this->toRupiahInteger(
            $grossAmount
        );

        if (
            $incomingAmount === null
            || $incomingAmount <= 0
        ) {
            Log::warning(
                'Midtrans webhook rejected: invalid gross amount.',
                [
                    'order_id' => $orderId,
                    'gross_amount' => $grossAmount,
                ]
            );

            return response()->json([
                'message' => 'Invalid payment amount.',
            ], 422);
        }

        $result = DB::transaction(
            function () use (
                $orderId,
                $transactionId,
                $transactionStatus,
                $paymentType,
                $mappedStatus,
                $incomingAmount
            ): array {
                $payment = Payment::query()
                    ->where(
                        'payment_code',
                        $orderId
                    )
                    ->lockForUpdate()
                    ->first();

                if (! $payment) {
                    return [
                        'type' => 'payment_not_found',
                    ];
                }

                $localAmount = $this->toRupiahInteger(
                    $payment->amount
                );

                if (
                    $localAmount === null
                    || $localAmount !== $incomingAmount
                ) {
                    return [
                        'type' => 'amount_mismatch',
                        'payment_id' => $payment->id,
                        'order_id' => $payment->order_id,
                        'local_amount' => $localAmount,
                    ];
                }

                if (
                    filled($payment->gateway_reference)
                    && $payment->gateway_reference
                        !== $transactionId
                ) {
                    return [
                        'type' => 'gateway_reference_mismatch',
                        'payment_id' => $payment->id,
                        'order_id' => $payment->order_id,
                    ];
                }

   $currentStatus = (string) $payment->status;

$transitionAllowed =
    $currentStatus === $mappedStatus
    || (
        $currentStatus === 'pending'
        && in_array(
            $mappedStatus,
            [
                'pending',
                'paid',
                'failed',
                'expired',
                'cancelled',
            ],
            true
        )
    );

if (! $transitionAllowed) {
                    return [
                        'type' => 'stale_status',
                        'payment_id' => $payment->id,
                        'order_id' => $payment->order_id,
                        'current_status' => $currentStatus,
                        'incoming_status' => $mappedStatus,
                    ];
                }

                $paidAt = $payment->paid_at;

                if (
                    $mappedStatus === 'paid'
                    && $paidAt === null
                ) {
                    $paidAt = now();
                }

                if ($mappedStatus !== 'paid') {
                    $paidAt = null;
                }

                $oldPaymentValues = [
                    'status' => $payment->status,
                    'payment_method' => $payment->payment_method,
                    'payment_gateway' => $payment->payment_gateway,
                    'gateway_reference' => $payment->gateway_reference,
                    'paid_at' => $payment->paid_at,
                ];

                $payment->fill([
                    'status' => $mappedStatus,
                    'payment_method' => $paymentType !== ''
                        ? $paymentType
                        : $payment->payment_method,
                    'payment_gateway' => 'midtrans',
                    'gateway_reference' => $transactionId,
                    'paid_at' => $paidAt,
                ]);

                $changed = $payment->isDirty();

                if ($changed) {
                    $payment->save();
                    $payment->refresh();

                    ActivityLogger::log(
                        activity: 'ubah_pembayaran',
                        description: 'Pembayaran '
                            .$payment->payment_code
                            .' disinkronkan melalui Midtrans.',
                        model: $payment,
                        oldValues: $oldPaymentValues,
                        newValues: [
                            'status' => $payment->status,
                            'payment_method' => $payment->payment_method,
                            'payment_gateway' => $payment->payment_gateway,
                            'gateway_reference' => $payment->gateway_reference,
                            'paid_at' => $payment->paid_at,
                        ],
                    );
                }

                return [
                    'type' => $changed
                        ? 'updated'
                        : 'duplicate',
                    'payment_id' => $payment->id,
                    'order_id' => $payment->order_id,
                    'previous_status' => $currentStatus,
                    'current_status' => $mappedStatus,
                    'transaction_status' => $transactionStatus,
                ];
            },
            3
        );

        if ($result['type'] === 'payment_not_found') {
            Log::warning(
                'Midtrans webhook ignored: payment not found.',
                [
                    'order_id' => $orderId,
                    'transaction_id' => $transactionId,
                ]
            );

            return response()->json([
                'message' => 'Notification ignored.',
            ]);
        }

        if ($result['type'] === 'amount_mismatch') {
            Log::critical(
                'Midtrans webhook rejected: payment amount mismatch.',
                [
                    'order_id' => $orderId,
                    'payment_id' => $result['payment_id'],
                    'incoming_amount' => $incomingAmount,
                    'local_amount' => $result['local_amount'],
                ]
            );

            return response()->json([
                'message' => 'Payment amount mismatch.',
            ], 409);
        }

        if (
            $result['type']
            === 'gateway_reference_mismatch'
        ) {
            Log::critical(
                'Midtrans webhook rejected: gateway reference mismatch.',
                [
                    'order_id' => $orderId,
                    'payment_id' => $result['payment_id'],
                    'transaction_id' => $transactionId,
                ]
            );

            return response()->json([
                'message' => 'Payment reference mismatch.',
            ], 409);
        }

        if ($result['type'] === 'stale_status') {
            Log::info(
                'Midtrans webhook ignored: stale payment status.',
                [
                    'order_id' => $orderId,
                    'payment_id' => $result['payment_id'],
                    'current_status' => $result['current_status'],
                    'incoming_status' => $result['incoming_status'],
                ]
            );

            return response()->json([
                'message' => 'Notification ignored.',
            ]);
        }

        if ($mappedStatus === 'paid') {
            try {
                $fulfillmentResult =
                    $orderFulfillmentService->processPaidOrder(
                        (int) $result['order_id']
                    );
            } catch (Throwable $exception) {
                report($exception);

                Log::critical(
                    'Midtrans payment paid but order fulfillment failed.',
                    [
                        'order_id' => $orderId,
                        'local_order_id' => $result['order_id'],
                        'payment_id' => $result['payment_id'],
                        'transaction_id' => $transactionId,
                        'error' => $exception->getMessage(),
                    ]
                );

                return response()->json([
                    'message' => 'Payment received but order processing failed.',
                ], 503);
            }

            if (
                ! in_array(
                    $fulfillmentResult['type'],
                    [
                        'processed',
                        'already_processed',
                    ],
                    true
                )
            ) {
                Log::critical(
                    'Midtrans payment paid but order was not fulfilled.',
                    [
                        'order_id' => $orderId,
                        'local_order_id' => $result['order_id'],
                        'payment_id' => $result['payment_id'],
                        'transaction_id' => $transactionId,
                        'fulfillment_type' => $fulfillmentResult['type'],
                    ]
                );

                return response()->json([
                    'message' => 'Payment received but order processing is incomplete.',
                ], 503);
            }

            foreach (
                $fulfillmentResult['stock_alerts'] ?? []
                as $stockAlert
            ) {
                $stockAlertService->notifyIfWorsened(
                    $stockAlert['stock_id'],
                    $stockAlert['before_quantity'],
                    $stockAlert['before_minimum_stock']
                );
            }

            Log::info(
                'Midtrans paid order fulfilled.',
                [
                    'order_id' => $orderId,
                    'local_order_id' => $result['order_id'],
                    'payment_id' => $result['payment_id'],
                    'transaction_id' => $transactionId,
                    'fulfillment_type' => $fulfillmentResult['type'],
                    'order_status' => $fulfillmentResult['order_status'],
                    'transaction_record_id' => $fulfillmentResult[
                        'transaction_id'
                    ] ?? null,
                ]
            );
        }

        if (
            in_array(
                $mappedStatus,
                [
                    'failed',
                    'expired',
                ],
                true
            )
        ) {
            try {
                $unsuccessfulTransactionResult =
                    $paymentTransactionService
                        ->syncUnsuccessfulPayment(
                            (int) $result['order_id']
                        );
            } catch (\Throwable $exception) {
                report($exception);

                Log::critical(
                    'Midtrans unsuccessful payment transaction synchronization failed.',
                    [
                        'order_id' => $orderId,
                        'local_order_id' => $result['order_id'],
                        'payment_id' => $result['payment_id'],
                        'transaction_id' => $transactionId,
                        'payment_status' => $mappedStatus,
                        'error' => $exception->getMessage(),
                    ]
                );

                return response()->json([
                    'message' => 'Payment synchronized but transaction synchronization failed.',
                ], 503);
            }

            if (
                ! in_array(
                    $unsuccessfulTransactionResult['type'],
                    [
                        'created',
                        'updated',
                        'duplicate',
                        'not_unsuccessful',
                    ],
                    true
                )
            ) {
                Log::critical(
                    'Midtrans unsuccessful payment transaction synchronization incomplete.',
                    [
                        'order_id' => $orderId,
                        'local_order_id' => $result['order_id'],
                        'payment_id' => $result['payment_id'],
                        'transaction_id' => $transactionId,
                        'payment_status' => $mappedStatus,
                        'synchronization_type' =>
                            $unsuccessfulTransactionResult['type']
                            ?? null,
                    ]
                );

                return response()->json([
                    'message' => 'Payment synchronized but transaction synchronization is incomplete.',
                ], 503);
            }

            Log::info(
                'Midtrans unsuccessful payment transaction synchronized.',
                [
                    'order_id' => $orderId,
                    'local_order_id' => $result['order_id'],
                    'payment_id' => $result['payment_id'],
                    'transaction_id' => $transactionId,
                    'payment_status' => $mappedStatus,
                    'synchronization_type' =>
                        $unsuccessfulTransactionResult['type'],
                    'transaction_record_id' =>
                        $unsuccessfulTransactionResult[
                            'transaction_id'
                        ] ?? null,
                ]
            );
        }
if ($mappedStatus === 'cancelled') {
    try {
        $cancellationResult =
            $orderCancellationService
                ->syncCancelledPayment(
                    (int) $result['order_id']
                );
    } catch (Throwable $exception) {
        report($exception);

        Log::critical(
            'Midtrans cancelled payment order synchronization failed.',
            [
                'order_id' => $orderId,
                'local_order_id' => $result['order_id'],
                'payment_id' => $result['payment_id'],
                'transaction_id' => $transactionId,
                'error' => $exception->getMessage(),
            ]
        );

        return response()->json([
            'message' => 'Payment cancelled but order synchronization failed.',
        ], 503);
    }

    if (
        ! in_array(
            $cancellationResult['type'],
            [
                'cancelled',
                'already_cancelled',
            ],
            true
        )
    ) {
        Log::critical(
            'Midtrans cancelled payment order synchronization incomplete.',
            [
                'order_id' => $orderId,
                'local_order_id' => $result['order_id'],
                'payment_id' => $result['payment_id'],
                'transaction_id' => $transactionId,
                'synchronization_type' =>
                    $cancellationResult['type']
                    ?? null,
                'order_status' =>
                    $cancellationResult['order_status']
                    ?? null,
                'payment_status' =>
                    $cancellationResult['payment_status']
                    ?? null,
            ]
        );

        return response()->json([
            'message' => 'Payment cancelled but order synchronization is incomplete.',
        ], 503);
    }

    Log::info(
        'Midtrans cancelled payment synchronized.',
        [
            'order_id' => $orderId,
            'local_order_id' => $result['order_id'],
            'payment_id' => $result['payment_id'],
            'transaction_id' => $transactionId,
            'synchronization_type' =>
                $cancellationResult['type'],
            'order_status' =>
                $cancellationResult['order_status'],
            'payment_status' =>
                $cancellationResult['payment_status'],
        ]
    );
}
        if ($result['type'] === 'duplicate') {
            Log::info(
                'Midtrans payment notification already synchronized.',
                [
                    'order_id' => $orderId,
                    'payment_id' => $result['payment_id'],
                    'transaction_id' => $transactionId,
                    'status' => $result['current_status'],
                ]
            );

            return response()->json([
                'message' => 'Payment already synchronized.',
            ]);
        }

        Log::info(
            'Midtrans payment synchronized.',
            [
                'order_id' => $orderId,
                'payment_id' => $result['payment_id'],
                'transaction_id' => $transactionId,
                'transaction_status' => $transactionStatus,
                'previous_status' => $result['previous_status'],
                'current_status' => $result['current_status'],
                'payment_type' => $paymentType ?: null,
            ]
        );

return response()->json([
    'message' => match ($mappedStatus) {
        'paid' => 'Payment and order synchronized.',
        'cancelled' => 'Payment and order cancellation synchronized.',
        default => 'Payment synchronized.',
    },
]);
    }

    private function inputString(
        Request $request,
        string $key
    ): string {
        $value = $request->input($key);

        if (
            ! is_string($value)
            && ! is_numeric($value)
        ) {
            return '';
        }

        return trim((string) $value);
    }

    private function nullableInputString(
        Request $request,
        string $key
    ): ?string {
        $value = $this->inputString(
            $request,
            $key
        );

        return $value !== ''
            ? $value
            : null;
    }

    private function toRupiahInteger(
        mixed $amount
    ): ?int {
        if (! is_numeric($amount)) {
            return null;
        }

        $numericAmount = (float) $amount;

        $roundedAmount = (int) round(
            $numericAmount
        );

        if (
            $roundedAmount < 0
            || abs(
                $numericAmount
                - $roundedAmount
            ) > 0.00001
        ) {
            return null;
        }

        return $roundedAmount;
    }
}