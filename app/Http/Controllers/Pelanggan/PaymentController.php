<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;
use Throwable;

class PaymentController extends Controller
{
    public function store(
        Request $request,
        Order $order,
        MidtransService $midtransService
    ): JsonResponse {
        $user = $request->user();

        /*
        |--------------------------------------------------------------------------
        | Ownership
        |--------------------------------------------------------------------------
        */

        abort_unless(
            (int) $order->user_id === (int) $user->id,
            404
        );

        /*
        |--------------------------------------------------------------------------
        | Email Verification
        |--------------------------------------------------------------------------
        */

        if (! $user->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'Email harus diverifikasi sebelum melakukan pembayaran.',
            ], 403);
        }

        /*
        |--------------------------------------------------------------------------
        | Load Required Relations
        |--------------------------------------------------------------------------
        */

        $order->load([
            'payment',
            'transaction',
            'items.product',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Order State
        |--------------------------------------------------------------------------
        */

        if ($order->status !== 'menunggu_pembayaran') {
            return response()->json([
                'message' => 'Pesanan ini sudah tidak berada pada tahap pembayaran.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Payment Existence
        |--------------------------------------------------------------------------
        */

        $payment = $order->payment;

        if (! $payment) {
            return response()->json([
                'message' => 'Data pembayaran untuk pesanan ini tidak tersedia.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Payment Relation Integrity
        |--------------------------------------------------------------------------
        */

        if ((int) $payment->order_id !== (int) $order->id) {
            return response()->json([
                'message' => 'Data pembayaran tidak sesuai dengan pesanan.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Payment State
        |--------------------------------------------------------------------------
        */

        if ($payment->status !== 'pending') {
            return response()->json([
                'message' => match ($payment->status) {
                    'paid' => 'Pesanan ini sudah dibayar.',
                    'failed' => 'Pembayaran sebelumnya gagal.',
                    'expired' => 'Pembayaran sebelumnya telah kedaluwarsa.',
                    default => 'Pembayaran tidak dapat dilanjutkan.',
                },
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Transaction Guard
        |--------------------------------------------------------------------------
        */

        if ($order->transaction) {
            return response()->json([
                'message' => 'Pesanan ini sudah memiliki transaksi pembayaran.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Amount Integrity
        |--------------------------------------------------------------------------
        */

        if (
            $this->toCents($payment->amount)
            !== $this->toCents($order->total_amount)
        ) {
            return response()->json([
                'message' => 'Nominal pembayaran tidak sesuai dengan total pesanan.',
            ], 422);
        }

        if ($this->toCents($payment->amount) <= 0) {
            return response()->json([
                'message' => 'Nominal pembayaran tidak valid.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Order Items
        |--------------------------------------------------------------------------
        */

        if ($order->items->isEmpty()) {
            return response()->json([
                'message' => 'Pesanan tidak memiliki produk yang dapat dibayar.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Reuse Existing Snap Session
        |--------------------------------------------------------------------------
        |
        | Jika token masih aktif, jangan meminta transaksi baru ke Midtrans.
        | Token yang sama langsung dikembalikan ke frontend.
        |
        */

        if ($this->hasReusableSnapToken($payment)) {
            return response()->json([
                'message' => 'Sesi pembayaran berhasil dibuka kembali.',
                'snap_token' => $payment->snap_token,
                'payment_code' => $payment->payment_code,
                'reused' => true,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Expired Stored Snap Session
        |--------------------------------------------------------------------------
        |
        | Jangan otomatis membuat transaksi baru menggunakan payment_code yang
        | sama. Satu payment_code saat ini digunakan sebagai order_id Midtrans.
        |
        */

        if (
            filled($payment->snap_token)
            && $payment->snap_token_expires_at
            && $payment->snap_token_expires_at->isPast()
        ) {
            return response()->json([
                'message' => 'Sesi pembayaran telah kedaluwarsa dan belum dapat digunakan kembali.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Create New Snap Session
        |--------------------------------------------------------------------------
        */

        try {
            $snapSession = $midtransService->createSnapSession(
                $order,
                $payment
            );

            $payment->update([
                'snap_token' => $snapSession['token'],
                'snap_token_expires_at' => $snapSession['expires_at'],
            ]);
        } catch (RuntimeException $exception) {
            report($exception);

            return response()->json([
                'message' => 'Pembayaran belum dapat dibuat. Silakan coba kembali.',
            ], 502);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'Terjadi kesalahan saat menghubungi layanan pembayaran.',
            ], 502);
        }

        return response()->json([
            'message' => 'Snap Token berhasil dibuat.',
            'snap_token' => $payment->snap_token,
            'payment_code' => $payment->payment_code,
            'reused' => false,
        ]);
    }

    private function hasReusableSnapToken(
        Payment $payment
    ): bool {
        return filled($payment->snap_token)
            && $payment->snap_token_expires_at !== null
            && $payment->snap_token_expires_at->isFuture();
    }

    private function toCents(mixed $amount): int
    {
        return (int) round(
            ((float) $amount) * 100
        );
    }
}