<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction as MidtransTransaction;
use RuntimeException;
use Throwable;

class MidtransService
{
    private const SNAP_PAGE_EXPIRY_HOURS = 24;

    /**
     * Backward-compatible method.
     *
     * Method ini tetap mengembalikan string token agar pemanggilan lama
     * tidak langsung rusak sebelum PaymentController diperbarui.
     */
    public function createSnapToken(
        Order $order,
        Payment $payment
    ): string {
        return $this->createSnapSession(
            $order,
            $payment
        )['token'];
    }

    /**
     * Membuat Snap session baru.
     *
     * @return array{
     *     token: string,
     *     expires_at: Carbon
     * }
     */
    public function createSnapSession(
        Order $order,
        Payment $payment
    ): array {
        $this->configure();

        if ((int) $payment->order_id !== (int) $order->id) {
            throw new RuntimeException(
                'Pembayaran tidak terhubung dengan pesanan yang sesuai.'
            );
        }

        $order->loadMissing([
            'items.product',
        ]);

        if ($order->items->isEmpty()) {
            throw new RuntimeException(
                'Pesanan tidak memiliki item pembayaran.'
            );
        }

        $grossAmount = $this->toRupiahInteger(
            $payment->amount
        );

        $orderAmount = $this->toRupiahInteger(
            $order->total_amount
        );

        if ($grossAmount <= 0) {
            throw new RuntimeException(
                'Nominal pembayaran harus lebih besar dari nol.'
            );
        }

        if ($grossAmount !== $orderAmount) {
            throw new RuntimeException(
                'Nominal pembayaran tidak sesuai dengan total pesanan.'
            );
        }

        $itemDetails = $order->items
            ->map(
                fn (OrderItem $item): array => $this->makeItemDetail(
                    $item
                )
            )
            ->values()
            ->all();

        $itemTotal = 0;

        foreach ($itemDetails as $itemDetail) {
            $itemTotal += (
                $itemDetail['price']
                * $itemDetail['quantity']
            );
        }

        if ($itemTotal !== $grossAmount) {
            throw new RuntimeException(
                'Total item pembayaran tidak sesuai dengan total pesanan.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Snap Page Expiry
        |--------------------------------------------------------------------------
        */

        $expiresAt = now()->addHours(
            self::SNAP_PAGE_EXPIRY_HOURS
        );

        /*
        |--------------------------------------------------------------------------
        | Finish / Error URL
        |--------------------------------------------------------------------------
        |
        | Selama pengujian ngrok, URL ini diarahkan langsung ke detail
        | pesanan pelanggan.
        |
        */

        $finishUrl =
            'https://entire-disprove-gender.ngrok-free.dev/pelanggan/orders/'
            .$order->id;

        $params = [
            'transaction_details' => [
                'order_id' => $payment->payment_code,
                'gross_amount' => $grossAmount,
            ],

            'item_details' => $itemDetails,

            'customer_details' => [
                'first_name' => Str::limit(
                    $order->recipient_name,
                    50,
                    ''
                ),

                'email' => $order->recipient_email,

                'phone' => $order->recipient_phone,

                'shipping_address' => [
                    'first_name' => Str::limit(
                        $order->recipient_name,
                        50,
                        ''
                    ),

                    'address' => $order->shipping_address,

                    'phone' => $order->recipient_phone,

                    'country_code' => 'IDN',
                ],
            ],

            /*
            |--------------------------------------------------------------------------
            | Midtrans Snap Page Expiry
            |--------------------------------------------------------------------------
            */

            'page_expiry' => [
                'duration' => self::SNAP_PAGE_EXPIRY_HOURS,
                'unit' => 'hour',
            ],

            /*
            |--------------------------------------------------------------------------
            | Redirect Callback
            |--------------------------------------------------------------------------
            */

            'callbacks' => [
                'finish' => $finishUrl,
                'error' => $finishUrl,
            ],

            'gopay' => [
                'enable_callback' => true,
                'callback_url' => $finishUrl,
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken(
                $params
            );
        } catch (Throwable $exception) {
            throw new RuntimeException(
                'Gagal membuat transaksi pembayaran Midtrans.',
                0,
                $exception
            );
        }

        if (
            ! is_string($snapToken)
            || trim($snapToken) === ''
        ) {
            throw new RuntimeException(
                'Midtrans tidak mengembalikan Snap Token yang valid.'
            );
        }

        return [
            'token' => $snapToken,
            'expires_at' => $expiresAt,
        ];
    }

    /**
     * Membatalkan transaksi Midtrans yang belum berhasil dibayar.
     *
     * Method ini hanya melakukan operasi pada Midtrans.
     * Tidak mengubah Order, Payment, Transaction, Stock,
     * maupun StockMovement lokal.
     *
     * @return array{
     *     type: string,
     *     identifier: string,
     *     remote_status: string|null,
     *     transaction_id: string|null,
     *     payment_type: string|null,
     *     cancel_status_code?: string
     * }
     */
    public function cancelPendingTransaction(
        Order $order,
        Payment $payment
    ): array {
        $this->configure();

        /*
        |--------------------------------------------------------------------------
        | Relation Integrity
        |--------------------------------------------------------------------------
        */

        if ((int) $payment->order_id !== (int) $order->id) {
            throw new RuntimeException(
                'Pembayaran tidak terhubung dengan pesanan yang sesuai.'
            );
        }

        if (blank($payment->payment_code)) {
            throw new RuntimeException(
                'Kode pembayaran Midtrans tidak tersedia.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Identifier
        |--------------------------------------------------------------------------
        |
        | Transaction ID lebih spesifik ketika sudah tersedia.
        | Jika belum tersedia, gunakan payment_code yang merupakan
        | transaction_details.order_id pada Midtrans.
        |
        */

        $identifier = filled($payment->gateway_reference)
            ? trim((string) $payment->gateway_reference)
            : trim((string) $payment->payment_code);

        if ($identifier === '') {
            throw new RuntimeException(
                'Identifier transaksi Midtrans tidak tersedia.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Read Current Remote Status
        |--------------------------------------------------------------------------
        |
        | Status remote diperiksa terlebih dahulu supaya kita tidak mencoba
        | membatalkan transaksi yang sebenarnya sudah settlement.
        |
        */

        $remoteTransaction = $this->getRemoteTransactionStatus(
            $identifier
        );

        /*
        |--------------------------------------------------------------------------
        | Transaction Does Not Exist Remotely
        |--------------------------------------------------------------------------
        |
        | Snap Token dapat sudah dibuat sementara customer belum memilih
        | metode pembayaran. Pada kondisi tersebut status transaction
        | Midtrans dapat belum tersedia.
        |
        */

        if ($remoteTransaction === null) {
            return [
                'type' => 'not_found',
                'identifier' => $identifier,
                'remote_status' => null,
                'transaction_id' => null,
                'payment_type' => null,
            ];
        }

        $this->assertRemoteTransactionIntegrity(
            $payment,
            $remoteTransaction
        );

        $remoteStatus = $this->remoteTransactionStatus(
            $remoteTransaction
        );

        $remoteTransactionId = $this->nullableString(
            $remoteTransaction->transaction_id ?? null
        );

        $remotePaymentType = $this->nullableString(
            $remoteTransaction->payment_type ?? null
        );

        /*
        |--------------------------------------------------------------------------
        | Already Cancelled
        |--------------------------------------------------------------------------
        */

        if ($remoteStatus === 'cancel') {
            return [
                'type' => 'already_cancelled',
                'identifier' => $identifier,
                'remote_status' => $remoteStatus,
                'transaction_id' => $remoteTransactionId,
                'payment_type' => $remotePaymentType,
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Already Successful
        |--------------------------------------------------------------------------
        |
        | capture diperlakukan sebagai pembayaran berhasil oleh aplikasi.
        | Walaupun beberapa transaksi kartu dapat di-void sebelum settlement,
        | pelanggan tidak boleh membatalkan Order setelah pembayaran telah
        | dianggap berhasil oleh business flow aplikasi.
        |
        */

        if (
            in_array(
                $remoteStatus,
                [
                    'capture',
                    'settlement',
                ],
                true
            )
        ) {
            return [
                'type' => 'paid',
                'identifier' => $identifier,
                'remote_status' => $remoteStatus,
                'transaction_id' => $remoteTransactionId,
                'payment_type' => $remotePaymentType,
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Already Expired
        |--------------------------------------------------------------------------
        */

        if ($remoteStatus === 'expire') {
            return [
                'type' => 'expired',
                'identifier' => $identifier,
                'remote_status' => $remoteStatus,
                'transaction_id' => $remoteTransactionId,
                'payment_type' => $remotePaymentType,
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Already Failed
        |--------------------------------------------------------------------------
        */

        if (
            in_array(
                $remoteStatus,
                [
                    'deny',
                    'failure',
                ],
                true
            )
        ) {
            return [
                'type' => 'failed',
                'identifier' => $identifier,
                'remote_status' => $remoteStatus,
                'transaction_id' => $remoteTransactionId,
                'payment_type' => $remotePaymentType,
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Only Pending / Authorize May Continue
        |--------------------------------------------------------------------------
        */

        if (
            ! in_array(
                $remoteStatus,
                [
                    'pending',
                    'authorize',
                ],
                true
            )
        ) {
            return [
                'type' => 'unsupported_status',
                'identifier' => $identifier,
                'remote_status' => $remoteStatus,
                'transaction_id' => $remoteTransactionId,
                'payment_type' => $remotePaymentType,
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Cancel Remote Transaction
        |--------------------------------------------------------------------------
        */

        try {
            $cancelStatusCode = (string) MidtransTransaction::cancel(
                $remoteTransactionId
                    ?: $identifier
            );
        } catch (Throwable $exception) {
            $errorCode = $this->midtransErrorCode(
                $exception
            );

            /*
             * 404:
             * transaksi sudah tidak ditemukan ketika request cancel dilakukan.
             */
            if ($errorCode === 404) {
                return [
                    'type' => 'not_found',
                    'identifier' => $identifier,
                    'remote_status' => null,
                    'transaction_id' => $remoteTransactionId,
                    'payment_type' => $remotePaymentType,
                ];
            }

            /*
             * 407:
             * transaksi sudah expired.
             */
            if ($errorCode === 407) {
                return [
                    'type' => 'expired',
                    'identifier' => $identifier,
                    'remote_status' => 'expire',
                    'transaction_id' => $remoteTransactionId,
                    'payment_type' => $remotePaymentType,
                ];
            }

            /*
             * 412:
             * status berubah sebelum Cancel API memperoleh kesempatan
             * memodifikasinya. Baca ulang remote status untuk mengetahui
             * siapa yang menang: settlement, cancel, expire, atau failure.
             */
            if ($errorCode === 412) {
                $latestRemoteTransaction =
                    $this->getRemoteTransactionStatus(
                        $identifier
                    );

                if ($latestRemoteTransaction === null) {
                    return [
                        'type' => 'cancel_rejected',
                        'identifier' => $identifier,
                        'remote_status' => null,
                        'transaction_id' => $remoteTransactionId,
                        'payment_type' => $remotePaymentType,
                    ];
                }

                $this->assertRemoteTransactionIntegrity(
                    $payment,
                    $latestRemoteTransaction
                );

                $latestStatus = $this->remoteTransactionStatus(
                    $latestRemoteTransaction
                );

                $latestTransactionId = $this->nullableString(
                    $latestRemoteTransaction->transaction_id
                        ?? null
                );

                $latestPaymentType = $this->nullableString(
                    $latestRemoteTransaction->payment_type
                        ?? null
                );

                if ($latestStatus === 'cancel') {
                    return [
                        'type' => 'already_cancelled',
                        'identifier' => $identifier,
                        'remote_status' => $latestStatus,
                        'transaction_id' => $latestTransactionId,
                        'payment_type' => $latestPaymentType,
                    ];
                }

                if (
                    in_array(
                        $latestStatus,
                        [
                            'capture',
                            'settlement',
                        ],
                        true
                    )
                ) {
                    return [
                        'type' => 'paid',
                        'identifier' => $identifier,
                        'remote_status' => $latestStatus,
                        'transaction_id' => $latestTransactionId,
                        'payment_type' => $latestPaymentType,
                    ];
                }

                if ($latestStatus === 'expire') {
                    return [
                        'type' => 'expired',
                        'identifier' => $identifier,
                        'remote_status' => $latestStatus,
                        'transaction_id' => $latestTransactionId,
                        'payment_type' => $latestPaymentType,
                    ];
                }

                if (
                    in_array(
                        $latestStatus,
                        [
                            'deny',
                            'failure',
                        ],
                        true
                    )
                ) {
                    return [
                        'type' => 'failed',
                        'identifier' => $identifier,
                        'remote_status' => $latestStatus,
                        'transaction_id' => $latestTransactionId,
                        'payment_type' => $latestPaymentType,
                    ];
                }

                return [
                    'type' => 'cancel_rejected',
                    'identifier' => $identifier,
                    'remote_status' => $latestStatus,
                    'transaction_id' => $latestTransactionId,
                    'payment_type' => $latestPaymentType,
                ];
            }

            throw new RuntimeException(
                'Gagal membatalkan transaksi Midtrans.',
                0,
                $exception
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Successful Cancellation
        |--------------------------------------------------------------------------
        |
        | Midtrans PHP SDK mengembalikan status_code dari Cancel API.
        | Status code 200 berarti request pembatalan berhasil diproses.
        |
        */

        if ($cancelStatusCode !== '200') {
            throw new RuntimeException(
                'Midtrans tidak mengonfirmasi pembatalan transaksi.'
            );
        }

        return [
            'type' => 'cancelled',
            'identifier' => $identifier,
            'remote_status' => 'cancel',
            'transaction_id' => $remoteTransactionId,
            'payment_type' => $remotePaymentType,
            'cancel_status_code' => $cancelStatusCode,
        ];
    }

    /**
     * Mengambil status transaksi Midtrans.
     *
     * Null hanya berarti transaksi remote belum ditemukan.
     */
    private function getRemoteTransactionStatus(
        string $identifier
    ): ?object {
        try {
            $status = MidtransTransaction::status(
                $identifier
            );
        } catch (Throwable $exception) {
            if (
                $this->midtransErrorCode(
                    $exception
                ) === 404
            ) {
                return null;
            }

            throw new RuntimeException(
                'Gagal memeriksa status transaksi Midtrans.',
                0,
                $exception
            );
        }

        if (! is_object($status)) {
            throw new RuntimeException(
                'Midtrans mengembalikan status transaksi yang tidak valid.'
            );
        }

        return $status;
    }

    /**
     * Memastikan transaksi remote memang milik Payment lokal yang sama.
     */
    private function assertRemoteTransactionIntegrity(
        Payment $payment,
        object $remoteTransaction
    ): void {
        $remoteOrderId = $this->nullableString(
            $remoteTransaction->order_id ?? null
        );

        if (
            $remoteOrderId !== null
            && $remoteOrderId
                !== (string) $payment->payment_code
        ) {
            throw new RuntimeException(
                'Order ID transaksi Midtrans tidak sesuai dengan pembayaran lokal.'
            );
        }

        $remoteTransactionId = $this->nullableString(
            $remoteTransaction->transaction_id ?? null
        );

        if (
            filled($payment->gateway_reference)
            && $remoteTransactionId !== null
            && $remoteTransactionId
                !== (string) $payment->gateway_reference
        ) {
            throw new RuntimeException(
                'Transaction ID Midtrans tidak sesuai dengan pembayaran lokal.'
            );
        }

        $remoteGrossAmount =
            $remoteTransaction->gross_amount
                ?? null;

        if ($remoteGrossAmount !== null) {
            $remoteAmount = $this->toRupiahInteger(
                $remoteGrossAmount
            );

            $localAmount = $this->toRupiahInteger(
                $payment->amount
            );

            if ($remoteAmount !== $localAmount) {
                throw new RuntimeException(
                    'Nominal transaksi Midtrans tidak sesuai dengan pembayaran lokal.'
                );
            }
        }
    }

    private function remoteTransactionStatus(
        object $remoteTransaction
    ): string {
        $status = $this->nullableString(
            $remoteTransaction->transaction_status
                ?? null
        );

        if ($status === null) {
            throw new RuntimeException(
                'Status transaksi Midtrans tidak tersedia.'
            );
        }

        return strtolower(
            $status
        );
    }

    /**
     * Mengambil status code yang diberikan SDK Midtrans.
     */
    private function midtransErrorCode(
        Throwable $exception
    ): ?int {
        $code = (int) $exception->getCode();

        if ($code > 0) {
            return $code;
        }

        if (
            preg_match(
                '/HTTP status code:\s*(\d{3})/i',
                $exception->getMessage(),
                $matches
            ) === 1
        ) {
            return (int) $matches[1];
        }

        return null;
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

    private function configure(): void
    {
        $serverKey = trim(
            (string) config(
                'services.midtrans.server_key'
            )
        );

        if (blank($serverKey)) {
            throw new RuntimeException(
                'MIDTRANS_SERVER_KEY belum dikonfigurasi.'
            );
        }

        Config::$serverKey = $serverKey;

        Config::$isProduction = (bool) config(
            'services.midtrans.is_production',
            false
        );

        Config::$isSanitized = (bool) config(
            'services.midtrans.is_sanitized',
            true
        );

        Config::$is3ds = (bool) config(
            'services.midtrans.is_3ds',
            true
        );
    }

    private function makeItemDetail(
        OrderItem $item
    ): array {
        $quantity = (int) $item->quantity;

        $price = $this->toRupiahInteger(
            $item->price
        );

        if ($quantity < 1) {
            throw new RuntimeException(
                'Jumlah item pembayaran tidak valid.'
            );
        }

        if ($price < 0) {
            throw new RuntimeException(
                'Harga item pembayaran tidak valid.'
            );
        }

        $productName = $item->product?->name
            ?? 'Produk #'.$item->product_id;

        return [
            'id' => 'OI-'.$item->id,

            'price' => $price,

            'quantity' => $quantity,

            'name' => Str::limit(
                $productName,
                50,
                ''
            ),
        ];
    }

    private function toRupiahInteger(
        mixed $amount
    ): int {
        if (! is_numeric($amount)) {
            throw new RuntimeException(
                'Nominal pembayaran tidak valid.'
            );
        }

        $numericAmount = (float) $amount;

        $roundedAmount = (int) round(
            $numericAmount
        );

        if (
            abs(
                $numericAmount - $roundedAmount
            ) > 0.00001
        ) {
            throw new RuntimeException(
                'Nominal pembayaran harus berupa Rupiah tanpa pecahan.'
            );
        }

        return $roundedAmount;
    }
}