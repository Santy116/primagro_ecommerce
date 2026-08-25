<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\Transaction;
use App\Notifications\OrderStatusUpdatedNotification;
use App\Notifications\PaymentStatusUpdatedNotification;
use App\Services\ActivityLogger;
use App\Services\OrderFulfillmentService;
use App\Services\StockAlertService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Services\PaymentTransactionService;

class OrderController extends Controller
{
    /**
     * @var array<string, array<int, string>>
     */
    private const ORDER_TRANSITIONS = [
        'menunggu_pembayaran' => [
            'dibatalkan',
        ],
        'diproses' => [
            'dikirim',
            'dibatalkan',
        ],
        'dikirim' => [
            'selesai',
        ],
        'selesai' => [],
        'dibatalkan' => [],
    ];

    /**
     * @var array<string, array<int, string>>
     */
    private const PAYMENT_TRANSITIONS = [
        'pending' => [
            'paid',
            'failed',
            'expired',
        ],
        'failed' => [
            'paid',
        ],
        'expired' => [
            'paid',
        ],
        'paid' => [],
    ];

    public function index(Request $request): View
    {
        $orders = Order::query()
            ->with([
                'user',
                'payment',
            ])
            ->withCount('items')
            ->when(
                $request->filled('search'),
                function ($query) use ($request): void {
                    $search = $request->search;

                    $query->where(
                        function ($subQuery) use ($search): void {
                            $subQuery
                                ->where(
                                    'order_number',
                                    'like',
                                    "%{$search}%"
                                )
                                ->orWhereHas(
                                    'user',
                                    function ($userQuery) use ($search): void {
                                        $userQuery
                                            ->where(
                                                'name',
                                                'like',
                                                "%{$search}%"
                                            )
                                            ->orWhere(
                                                'email',
                                                'like',
                                                "%{$search}%"
                                            );
                                    }
                                );
                        }
                    );
                }
            )
            ->when(
                $request->filled('status'),
                function ($query) use ($request): void {
                    $query->where(
                        'status',
                        $request->status
                    );
                }
            )
            ->latest('order_date')
            ->paginate(15)
            ->withQueryString();

        return view(
            'admin.orders.index',
            compact('orders')
        );
    }

    public function show(Order $order): View
    {
        $order->load([
            'user',
            'payment',
            'transaction',
            'items.product.stock',
            'items.product.category',
        ]);

        return view(
            'admin.orders.show',
            compact('order')
        );
    }

    public function update(
        Request $request,
        Order $order
    ): RedirectResponse {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:menunggu_pembayaran,diproses,dikirim,selesai,dibatalkan',
            ],
            'note' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $updateResult = DB::transaction(
            function () use (
                $order,
                $validated
            ): array {
                $lockedOrder = Order::query()
                    ->lockForUpdate()
                    ->findOrFail($order->id);

                $lockedOrder->load([
                    'payment',
                    'transaction',
                    'items.product',
                ]);

                $oldStatus = $lockedOrder->status;
                $newStatus = $validated['status'];

                $oldNote = $lockedOrder->note;

                $newNote = isset($validated['note'])
                    ? trim($validated['note'])
                    : null;

                $newNote = $newNote !== ''
                    ? $newNote
                    : null;

                $statusChanged =
                    $oldStatus !== $newStatus;

                $noteChanged =
                    $oldNote !== $newNote;

                if (
                    ! $statusChanged
                    && ! $noteChanged
                ) {
                    throw ValidationException::withMessages([
                        'status' => 'Tidak ada perubahan pesanan yang perlu disimpan.',
                    ]);
                }

                if ($statusChanged) {
                    $allowedTransitions =
                        self::ORDER_TRANSITIONS[
                            $oldStatus
                        ] ?? [];

                    if (
                        ! in_array(
                            $newStatus,
                            $allowedTransitions,
                            true
                        )
                    ) {
                        throw ValidationException::withMessages([
                            'status' => 'Perubahan status dari '
                                .$this->formatStatus($oldStatus)
                                .' menjadi '
                                .$this->formatStatus($newStatus)
                                .' tidak diperbolehkan.',
                        ]);
                    }
                }

                if (
                    $statusChanged
                    && $newStatus === 'dibatalkan'
                    && blank($newNote)
                ) {
                    throw ValidationException::withMessages([
                        'note' => 'Alasan wajib diisi ketika pesanan dibatalkan.',
                    ]);
                }

                if (
                    $oldStatus === 'diproses'
                    && $newStatus === 'dibatalkan'
                ) {
                    $this->restoreStockForOrder(
                        $lockedOrder
                    );
                }

                $lockedOrder->update([
                    'status' => $newStatus,
                    'note' => $newNote,
                ]);

                $oldValues = [];
                $newValues = [];

                if ($statusChanged) {
                    $oldValues['status'] = $oldStatus;
                    $newValues['status'] = $newStatus;
                }

                if ($noteChanged) {
                    $oldValues['note'] = $oldNote;
                    $newValues['note'] = $newNote;
                }

                ActivityLogger::log(
                    activity: $statusChanged
                        ? 'ubah_status_pesanan'
                        : 'ubah_catatan_pesanan',
                    description: $statusChanged
                        ? 'Pesanan '
                            .$lockedOrder->order_number
                            .' diubah dari '
                            .$this->formatStatus($oldStatus)
                            .' menjadi '
                            .$this->formatStatus($newStatus)
                            .'.'
                        : 'Catatan pesanan '
                            .$lockedOrder->order_number
                            .' diperbarui.',
                    model: $lockedOrder,
                    oldValues: $oldValues,
                    newValues: $newValues,
                );

                $lockedOrder->refresh();

                $this->syncTransactionAfterOrderUpdate(
                    $lockedOrder
                );

                return [
                    'order_id' => $lockedOrder->id,
                    'status_changed' => $statusChanged,
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                ];
            }
        );

        if ($updateResult['status_changed']) {
            try {
                $updatedOrder = Order::query()
                    ->with('user')
                    ->find(
                        $updateResult['order_id']
                    );

                $customer =
                    $updatedOrder?->user;

                if (
                    $updatedOrder
                    && $customer
                    && $customer->role === 'pelanggan'
                    && $customer->status === 'aktif'
                ) {
                    $customer->notify(
                        new OrderStatusUpdatedNotification(
                            $updatedOrder,
                            $updateResult['old_status'],
                            $updateResult['new_status']
                        )
                    );
                }
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        return redirect()
            ->route(
                'admin.orders.show',
                $order
            )
            ->with(
                'success',
                'Pesanan berhasil diperbarui.'
            );
    }

    public function updatePayment(
        Request $request,
        Order $order,
        OrderFulfillmentService $orderFulfillmentService,
        PaymentTransactionService $paymentTransactionService,
        StockAlertService $stockAlertService
    ): RedirectResponse {
        $validated = $request->validate([
            'payment_method' => [
                'nullable',
                'string',
                'max:50',
            ],
            'payment_gateway' => [
                'nullable',
                'string',
                'max:50',
            ],
            'status' => [
                'required',
                'in:pending,paid,failed,expired',
            ],
            'gateway_reference' => [
                'nullable',
                'string',
                'max:100',
            ],
            'paid_at' => [
                'nullable',
                'date',
                'before_or_equal:now',
            ],
        ]);

        $updateResult = DB::transaction(
            function () use (
                $order,
                $validated
            ): array {
                $lockedOrder = Order::query()
                    ->lockForUpdate()
                    ->findOrFail($order->id);

                $payment = Payment::query()
                    ->where(
                        'order_id',
                        $lockedOrder->id
                    )
                    ->lockForUpdate()
                    ->first();

                if (! $payment) {
                    throw ValidationException::withMessages([
                        'payment' => 'Data pembayaran untuk pesanan ini belum tersedia.',
                    ]);
                }

                if (
                    $lockedOrder->status
                    === 'dibatalkan'
                ) {
                    throw ValidationException::withMessages([
                        'status' => 'Pembayaran tidak dapat diubah karena pesanan telah dibatalkan.',
                    ]);
                }

                if ($payment->status === 'paid') {
                    throw ValidationException::withMessages([
                        'status' => 'Pembayaran yang telah lunas tidak dapat diubah kembali.',
                    ]);
                }

                $oldValues =
                    $this->paymentAuditSnapshot(
                        $payment
                    );

                $oldStatus = $payment->status;
                $newStatus = $validated['status'];

                $statusChanged =
                    $oldStatus !== $newStatus;

                if ($statusChanged) {
                    $allowedTransitions =
                        self::PAYMENT_TRANSITIONS[
                            $oldStatus
                        ] ?? [];

                    if (
                        ! in_array(
                            $newStatus,
                            $allowedTransitions,
                            true
                        )
                    ) {
                        throw ValidationException::withMessages([
                            'status' => 'Perubahan status pembayaran dari '
                                .$this->formatStatus($oldStatus)
                                .' menjadi '
                                .$this->formatStatus($newStatus)
                                .' tidak diperbolehkan.',
                        ]);
                    }
                }

                $paymentMethod = array_key_exists(
                    'payment_method',
                    $validated
                )
                    ? $this->nullableTrim(
                        $validated['payment_method']
                    )
                    : $payment->payment_method;

                $paymentGateway = array_key_exists(
                    'payment_gateway',
                    $validated
                )
                    ? $this->nullableTrim(
                        $validated['payment_gateway']
                    )
                    : $payment->payment_gateway;

                $gatewayReference = array_key_exists(
                    'gateway_reference',
                    $validated
                )
                    ? $this->nullableTrim(
                        $validated['gateway_reference']
                    )
                    : $payment->gateway_reference;

                if ($newStatus === 'paid') {
                    if (
                        ! $this->amountsMatch(
                            $payment->amount,
                            $lockedOrder->total_amount
                        )
                    ) {
                        throw ValidationException::withMessages([
                            'status' => 'Nominal pembayaran tidak sesuai dengan total pesanan.',
                        ]);
                    }

                    if (blank($paymentMethod)) {
                        throw ValidationException::withMessages([
                            'payment_method' => 'Metode pembayaran wajib diisi ketika pembayaran dinyatakan lunas.',
                        ]);
                    }

                    $paymentGateway =
                        $paymentGateway ?: 'Manual';

                    $paidAt =
                        $validated['paid_at']
                        ?? now();
                } else {
                    $paidAt = null;
                }

                $payment->update([
                    'payment_method' => $paymentMethod,
                    'payment_gateway' => $paymentGateway,
                    'status' => $newStatus,
                    'gateway_reference' => $gatewayReference,
                    'paid_at' => $paidAt,
                ]);

                $payment->refresh();

                $newValues =
                    $this->paymentAuditSnapshot(
                        $payment
                    );

                [
                    $changedOldValues,
                    $changedNewValues,
                ] = $this->changedAuditValues(
                    $oldValues,
                    $newValues
                );

                if (
                    $changedOldValues === []
                    && $changedNewValues === []
                ) {
                    throw ValidationException::withMessages([
                        'status' => 'Tidak ada perubahan pembayaran yang perlu disimpan.',
                    ]);
                }

                ActivityLogger::log(
                    activity: 'ubah_pembayaran',
                    description: 'Pembayaran '
                        .$payment->payment_code
                        .' untuk pesanan '
                        .$lockedOrder->order_number
                        .' diperbarui.',
                    model: $payment,
                    oldValues: $changedOldValues,
                    newValues: $changedNewValues,
                );

                return [
                    'order_id' => $lockedOrder->id,
                    'payment_id' => $payment->id,
                    'status_changed' => $statusChanged,
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                ];
            }
        );

        $fulfillmentResult = null;

        if (
            $updateResult['new_status']
            === 'paid'
        ) {
            try {
                $fulfillmentResult =
                    $orderFulfillmentService
                        ->processPaidOrder(
                            (int) $updateResult[
                                'order_id'
                            ],
                            Auth::id()
                        );
            } catch (\Throwable $exception) {
                report($exception);

                throw ValidationException::withMessages([
                    'status' => 'Pembayaran telah tersimpan sebagai lunas, tetapi pesanan belum dapat diproses otomatis. Silakan periksa stok dan data pesanan.',
                ]);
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
                throw ValidationException::withMessages([
                    'status' => 'Pembayaran telah lunas, tetapi pesanan belum dapat diproses otomatis.',
                ]);
            }

            foreach (
                $fulfillmentResult[
                    'stock_alerts'
                ] ?? []
                as $stockAlert
            ) {
                $stockAlertService
                    ->notifyIfWorsened(
                        $stockAlert['stock_id'],
                        $stockAlert[
                            'before_quantity'
                        ],
                        $stockAlert[
                            'before_minimum_stock'
                        ]
                    );
            }
        }
$unsuccessfulTransactionResult = null;

if (
    in_array(
        $updateResult['new_status'],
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
                    (int) $updateResult['order_id']
                );
    } catch (\Throwable $exception) {
        report($exception);

        throw ValidationException::withMessages([
            'status' => 'Status pembayaran telah tersimpan, tetapi transaksi gagal belum dapat disinkronkan.',
        ]);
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
        throw ValidationException::withMessages([
            'status' => 'Status pembayaran telah tersimpan, tetapi sinkronisasi transaksi belum selesai.',
        ]);
    }
}
        if ($updateResult['status_changed']) {
            try {
                $updatedOrder = Order::query()
                    ->with([
                        'user',
                        'payment',
                    ])
                    ->find(
                        $updateResult['order_id']
                    );

                $customer =
                    $updatedOrder?->user;

                $updatedPayment =
                    $updatedOrder?->payment;

                if (
                    $updatedOrder
                    && $updatedPayment
                    && $customer
                    && $customer->role === 'pelanggan'
                    && $customer->status === 'aktif'
                ) {
                    $customer->notify(
                        new PaymentStatusUpdatedNotification(
                            $updatedOrder,
                            $updatedPayment,
                            $updateResult['old_status'],
                            $updateResult['new_status']
                        )
                    );
                }
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        return redirect()
            ->route(
                'admin.orders.show',
                $order
            )
            ->with(
                'success',
                'Pembayaran berhasil diperbarui.'
            );
    }

    private function restoreStockForOrder(
        Order $order
    ): void {
        $itemsByProduct = $order->items
            ->groupBy('product_id')
            ->sortKeys();

        foreach (
            $itemsByProduct
            as $productId => $items
        ) {
            $quantity = (int) $items->sum(
                'quantity'
            );

            $product =
                $items->first()?->product;

            $stock = Stock::query()
                ->where(
                    'product_id',
                    $productId
                )
                ->lockForUpdate()
                ->first();

            if (! $stock) {
                throw ValidationException::withMessages([
                    'status' => 'Stok produk '
                        .(
                            $product?->name
                            ?? '#'.$productId
                        )
                        .' tidak ditemukan sehingga pembatalan tidak dapat diselesaikan.',
                ]);
            }

            $beforeQuantity =
                (int) $stock->quantity;

            $afterQuantity =
                $beforeQuantity
                + $quantity;

            $stock->update([
                'quantity' => $afterQuantity,
                'updated_by' => Auth::id(),
            ]);

            $movement =
                StockMovement::create([
                    'product_id' => $productId,
                    'user_id' => Auth::id(),
                    'type' => 'masuk',
                    'quantity' => $quantity,
                    'note' => 'Stok dikembalikan dari pembatalan pesanan '
                        .$order->order_number,
                    'movement_date' => now()
                        ->toDateString(),
                ]);

            ActivityLogger::log(
                activity: 'stok_pesanan_dikembalikan',
                description: 'Stok produk '
                    .(
                        $product?->name
                        ?? '#'.$productId
                    )
                    .' dikembalikan karena pembatalan pesanan '
                    .$order->order_number
                    .'.',
                model: $stock,
                oldValues: [
                    'quantity' => $beforeQuantity,
                ],
                newValues: [
                    'quantity' => $afterQuantity,
                    'difference' => $quantity,
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'stock_movement_id' => $movement->id,
                ],
            );
        }
    }

    private function syncTransactionAfterOrderUpdate(
        Order $order
    ): void {
        if ($order->status !== 'dibatalkan') {
            return;
        }

        $transaction = Transaction::query()
            ->where(
                'order_id',
                $order->id
            )
            ->lockForUpdate()
            ->first();

        if (
            ! $transaction
            || $transaction->status === 'dibatalkan'
        ) {
            return;
        }

        $oldValues =
            $this->transactionAuditSnapshot(
                $transaction
            );

        $transaction->update([
            'status' => 'dibatalkan',
        ]);

        $transaction->refresh();

        $newValues =
            $this->transactionAuditSnapshot(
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
            $changedOldValues === []
            && $changedNewValues === []
        ) {
            return;
        }

        ActivityLogger::log(
            activity: 'ubah_transaksi',
            description: 'Transaksi '
                .$transaction->transaction_number
                .' untuk pesanan '
                .$order->order_number
                .' diperbarui menjadi dibatalkan.',
            model: $transaction,
            oldValues: $changedOldValues,
            newValues: $changedNewValues,
        );
    }

    private function paymentAuditSnapshot(
        Payment $payment
    ): array {
        return [
            'order_id' => $payment->order_id,
            'payment_code' => $payment->payment_code,
            'payment_method' => $payment->payment_method,
            'payment_gateway' => $payment->payment_gateway,
            'amount' => $payment->amount,
            'status' => $payment->status,
            'gateway_reference' => $payment->gateway_reference,
            'paid_at' => $payment->paid_at
                ? Carbon::parse(
                    $payment->paid_at
                )->format('Y-m-d H:i:s')
                : null,
        ];
    }

    private function transactionAuditSnapshot(
        Transaction $transaction
    ): array {
        return [
            'order_id' => $transaction->order_id,
            'payment_id' => $transaction->payment_id,
            'transaction_number' => $transaction->transaction_number,
            'transaction_date' => $transaction->transaction_date
                ? Carbon::parse(
                    $transaction->transaction_date
                )->format('Y-m-d H:i:s')
                : null,
            'total_amount' => $transaction->total_amount,
            'status' => $transaction->status,
        ];
    }

    /**
     * @return array{
     *     0: array<string, mixed>,
     *     1: array<string, mixed>
     * }
     */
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

    private function nullableTrim(
        ?string $value
    ): ?string {
        if ($value === null) {
            return null;
        }

        $value = trim($value);

        return $value === ''
            ? null
            : $value;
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