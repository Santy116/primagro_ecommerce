<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderCancellationService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class OrderController extends Controller
{
    private array $statuses = [
        'menunggu_pembayaran',
        'diproses',
        'dikirim',
        'selesai',
        'dibatalkan',
    ];

    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        $orders = Order::query()
            ->with('payment')
            ->withCount('items')
            ->where(
                'user_id',
                $request->user()->id
            )
            ->when(
                in_array(
                    $status,
                    $this->statuses,
                    true
                ),
                fn ($query) => $query->where(
                    'status',
                    $status
                )
            )
            ->when(
                $request->filled('search'),
                fn ($query) => $query->where(
                    'order_number',
                    'like',
                    '%'.$request->search.'%'
                )
            )
            ->latest('order_date')
            ->paginate(10)
            ->withQueryString();

        return view(
            'pelanggan.orders.index',
            compact('orders')
        );
    }

    public function show(
        Request $request,
        Order $order
    ): View {
        abort_unless(
            (int) $order->user_id
                === (int) $request->user()->id,
            404
        );

        $order->load([
            'items.product.category',
            'payment',
            'transaction',
        ]);

        return view(
            'pelanggan.orders.show',
            compact('order')
        );
    }

    public function cancel(
        Request $request,
        Order $order,
        OrderCancellationService $orderCancellationService
    ): RedirectResponse {
        $user = $request->user();

        abort_unless(
            (int) $order->user_id
                === (int) $user->id,
            404
        );

        $validated = $request->validate([
            'reason' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $reason = array_key_exists(
            'reason',
            $validated
        )
            ? trim(
                (string) $validated['reason']
            )
            : null;

        $reason = $reason !== ''
            ? $reason
            : null;

        try {
            $result =
                $orderCancellationService
                    ->cancelPendingOrder(
                        (int) $order->id,
                        (int) $user->id,
                        $reason
                    );
        } catch (ModelNotFoundException) {
            abort(404);
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route(
                    'pelanggan.orders.show',
                    $order
                )
                ->with(
                    'error',
                    'Pesanan belum dapat dibatalkan. Silakan coba kembali.'
                );
        }

        return match ($result['type']) {
            'cancelled' => redirect()
                ->route(
                    'pelanggan.orders.show',
                    $order
                )
                ->with(
                    'success',
                    'Pesanan berhasil dibatalkan.'
                ),

            'already_cancelled' => redirect()
                ->route(
                    'pelanggan.orders.show',
                    $order
                )
                ->with(
                    'success',
                    'Pesanan ini sudah dibatalkan.'
                ),

            'payment_paid',
            'remote_payment_paid' => redirect()
                ->route(
                    'pelanggan.orders.show',
                    $order
                )
                ->with(
                    'error',
                    'Pesanan tidak dapat dibatalkan karena pembayaran telah berhasil.'
                ),

            'order_not_cancellable',
            'order_state_changed' => redirect()
                ->route(
                    'pelanggan.orders.show',
                    $order
                )
                ->with(
                    'error',
                    'Pesanan tidak dapat dibatalkan pada status saat ini.'
                ),

            'payment_not_pending',
            'payment_state_changed' => redirect()
                ->route(
                    'pelanggan.orders.show',
                    $order
                )
                ->with(
                    'error',
                    'Pesanan tidak dapat dibatalkan karena status pembayaran telah berubah.'
                ),

            'transaction_exists',
            'transaction_state_changed' => redirect()
                ->route(
                    'pelanggan.orders.show',
                    $order
                )
                ->with(
                    'error',
                    'Pesanan tidak dapat dibatalkan karena transaksi pembayaran telah tercatat.'
                ),

            'remote_not_cancellable' => redirect()
                ->route(
                    'pelanggan.orders.show',
                    $order
                )
                ->with(
                    'error',
                    'Transaksi pembayaran tidak dapat dibatalkan pada status saat ini.'
                ),

            default => redirect()
                ->route(
                    'pelanggan.orders.show',
                    $order
                )
                ->with(
                    'error',
                    'Pembatalan pesanan belum dapat diselesaikan.'
                ),
        };
    }
}