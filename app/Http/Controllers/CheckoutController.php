<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Stock;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Notifications\OrderCreatedNotification;
use Illuminate\Support\Facades\Notification;
use App\Models\CustomerAddress;

class CheckoutController extends Controller
{
    private const CHECKOUT_SESSION_KEY = 'checkout_reference';

    public function index(
        Request $request,
        CartService $cartService
    ): View|RedirectResponse {
        $user = $request->user();

        if (
            ! $user instanceof User
            || $user->role !== 'pelanggan'
            || $user->status !== 'aktif'
        ) {
            abort(403);
        }

        $cart = $cartService->detailedCart();

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->withErrors([
                    'cart' => 'Keranjang masih kosong.',
                ]);
        }

        $issues = [];

        foreach ($cart->items as $item) {
            $product = $item->product;

            if (! $product || $product->status !== 'aktif') {
                $issues[] = [
                    'product_id' => $item->product_id,
                    'message' => ($product?->name ?? 'Produk')
                        .' sudah tidak tersedia.',
                ];

                continue;
            }

            $availableStock = (int) (
                $product->stock?->quantity ?? 0
            );

            if ($availableStock <= 0) {
                $issues[] = [
                    'product_id' => $product->id,
                    'message' => $product->name
                        .' sedang kehabisan stok.',
                ];

                continue;
            }

            if ((int) $item->quantity > $availableStock) {
                $issues[] = [
                    'product_id' => $product->id,
                    'message' => $product->name
                        .' hanya memiliki '
                        .$availableStock
                        .' stok tersedia.',
                ];
            }
        }

        $subtotal = (float) $cart->items->sum(
            function (CartItem $item): float {
                return (float) ($item->product?->price ?? 0)
                    * (int) $item->quantity;
            }
        );

        $checkoutReference = $request->session()->get(
            self::CHECKOUT_SESSION_KEY
        );

        if (
                ! is_string($checkoutReference)
                || $checkoutReference === ''
            ) {
                $checkoutReference = Str::uuid()->toString();

                $request->session()->put(
                    self::CHECKOUT_SESSION_KEY,
                    $checkoutReference
                );
            }

            $addresses = CustomerAddress::query()
        ->where('user_id', $user->id)
        ->orderByDesc('is_default')
        ->latest('id')
        ->get();

    $defaultAddress = $addresses->firstWhere(
        'is_default',
        true
);

        return view('checkout.index', [
            'user' => $user,
            'cart' => $cart,
            'issues' => $issues,
            'subtotal' => $subtotal,
            'total' => $subtotal,
            'checkoutReference' => $checkoutReference,
            'addresses' => $addresses,
            'defaultAddress' => $defaultAddress,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'checkout_reference' => [
                'required',
                'uuid',
            ],
            'customer_address_id' => [
                'required',
                'integer',
                'exists:customer_addresses,id',
            ],
        ]);

        $sessionReference = $request->session()->get(
            self::CHECKOUT_SESSION_KEY
        );

        if (
            ! is_string($sessionReference)
            || ! hash_equals(
                $sessionReference,
                $validated['checkout_reference']
            )
        ) {
            throw ValidationException::withMessages([
                'checkout' => 'Sesi checkout tidak valid. Silakan muat ulang halaman checkout.',
            ]);
        }

        $checkoutResult = DB::transaction(function () use (
            $request,
            $validated
        ): array {
            $authenticatedUser = $request->user();

            $user = User::query()
                ->whereKey($authenticatedUser?->id)
                ->lockForUpdate()
                ->first();

            if (! $user) {
                throw ValidationException::withMessages([
                    'checkout' => 'Akun pelanggan tidak ditemukan.',
                ]);
            }

            if (
                $user->role !== 'pelanggan'
                || $user->status !== 'aktif'
            ) {
                throw ValidationException::withMessages([
                    'checkout' => 'Akun tidak dapat melakukan checkout.',
                ]);
            }

            if (! $user->hasVerifiedEmail()) {
                throw ValidationException::withMessages([
                    'checkout' => 'Email harus diverifikasi sebelum membuat pesanan.',
                ]);
            }

            $selectedAddress = CustomerAddress::query()
            ->whereKey($validated['customer_address_id'])
            ->where('user_id', $user->id)
            ->lockForUpdate()
            ->first();

        if (! $selectedAddress) {
            throw ValidationException::withMessages([
                'customer_address_id' => 'Alamat pengiriman tidak valid atau bukan milik akun Anda.',
            ]);
        }

            $existingOrder = Order::query()
                ->where(
                    'checkout_reference',
                    $validated['checkout_reference']
                )
                ->lockForUpdate()
                ->first();

            if ($existingOrder) {
                if ((int) $existingOrder->user_id !== (int) $user->id) {
                    throw ValidationException::withMessages([
                        'checkout' => 'Referensi checkout tidak valid.',
                    ]);
                }

                return [
                    'order' => $existingOrder,
                    'created' => false,
                ];
            }

            $cart = Cart::query()
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if (! $cart) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang tidak ditemukan.',
                ]);
            }

            $cartItems = CartItem::query()
                ->where('cart_id', $cart->id)
                ->orderBy('product_id')
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang masih kosong.',
                ]);
            }

            $orderItems = [];
            $totalCents = 0;

            foreach ($cartItems as $cartItem) {
                $product = Product::query()
                    ->whereKey($cartItem->product_id)
                    ->lockForUpdate()
                    ->first();

                if (! $product || $product->status !== 'aktif') {
                    throw ValidationException::withMessages([
                        'cart' => ($product?->name ?? 'Produk')
                            .' sudah tidak tersedia.',
                    ]);
                }

                $stock = Stock::query()
                    ->where('product_id', $product->id)
                    ->lockForUpdate()
                    ->first();

                if (! $stock) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stok produk '
                            .$product->name
                            .' tidak tersedia.',
                    ]);
                }

                $quantity = (int) $cartItem->quantity;
                $availableStock = (int) $stock->quantity;

                if ($quantity < 1) {
                    throw ValidationException::withMessages([
                        'cart' => 'Jumlah produk '
                            .$product->name
                            .' tidak valid.',
                    ]);
                }

                if ($availableStock <= 0) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stok produk '
                            .$product->name
                            .' sedang habis.',
                    ]);
                }

                if ($quantity > $availableStock) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stok produk '
                            .$product->name
                            .' hanya tersisa '
                            .$availableStock.'.',
                    ]);
                }

                $priceCents = $this->toCents(
                    $product->price
                );

                $subtotalCents = $priceCents
                    * $quantity;

                $totalCents += $subtotalCents;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $this->fromCents(
                        $priceCents
                    ),
                    'subtotal' => $this->fromCents(
                        $subtotalCents
                    ),
                ];
            }

            $order = Order::create([
                'user_id' => $user->id,

                'recipient_name' => $selectedAddress->recipient_name,

                'recipient_email' => $user->email,

                'recipient_phone' => $selectedAddress->phone,

                'shipping_address' => $selectedAddress->address,

                'checkout_reference' => $validated[
                    'checkout_reference'
                ],

                'order_number' => $this->generateOrderNumber(),

                'order_date' => now(),

                'total_amount' => $this->fromCents(
                    $totalCents
                ),

                'status' => 'menunggu_pembayaran',

                'note' => null,
            ]);

            foreach ($orderItems as $orderItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $orderItem['product_id'],
                    'quantity' => $orderItem['quantity'],
                    'price' => $orderItem['price'],
                    'subtotal' => $orderItem['subtotal'],
                ]);
            }

            $payment = Payment::create([
                'order_id' => $order->id,
                'payment_code' => $this->generatePaymentCode(),
                'payment_method' => null,
                'payment_gateway' => null,
                'amount' => $this->fromCents(
                    $totalCents
                ),
                'status' => 'pending',
                'gateway_reference' => null,
                'paid_at' => null,
            ]);

            ActivityLogger::log(
                activity: 'buat_pesanan',
                description: 'Pelanggan membuat pesanan '
                    .$order->order_number.'.',
                model: $order,
                newValues: [
                    'order_number' => $order->order_number,
                    'order_date' => $order->order_date,
                    'total_amount' => $order->total_amount,
                    'status' => $order->status,
                    'item_count' => count($orderItems),
                    'payment_code' => $payment->payment_code,
                ],
                actor: $user,
            );

            ActivityLogger::log(
                activity: 'buat_pembayaran',
                description: 'Pembayaran '
                    .$payment->payment_code
                    .' dibuat untuk pesanan '
                    .$order->order_number.'.',
                model: $payment,
                newValues: [
                    'order_id' => $order->id,
                    'payment_code' => $payment->payment_code,
                    'amount' => $payment->amount,
                    'status' => $payment->status,
                ],
                actor: $user,
            );

            $cart->items()->delete();

            return [
                'order' => $order,
                'created' => true,
            ];      
                }, 3);

        $order = $checkoutResult['order'];
        $orderWasCreated = $checkoutResult['created'];

        $request->session()->forget(
            self::CHECKOUT_SESSION_KEY
        );

        if ($orderWasCreated) {
            try {
                $customer = User::query()
                    ->whereKey($order->user_id)
                    ->where('role', 'pelanggan')
                    ->where('status', 'aktif')
                    ->first();

                if ($customer) {
                    $customer->notify(
                        new OrderCreatedNotification($order)
                    );
                }

                $admins = User::query()
                    ->where('role', 'admin')
                    ->where('status', 'aktif')
                    ->get();

                if ($admins->isNotEmpty()) {
                    Notification::send(
                        $admins,
                        new OrderCreatedNotification($order)
                    );
                }
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        return redirect()
            ->route('pelanggan.orders.show', $order)
            ->with(
                'success',
                'Pesanan berhasil dibuat dan menunggu pembayaran.'
            );
    }

    private function generateOrderNumber(): string
    {
        return 'ORD-'.Str::upper(
            (string) Str::ulid()
        );
    }

    private function generatePaymentCode(): string
    {
        return 'PAY-'.Str::upper(
            (string) Str::ulid()
        );
    }

    private function toCents(mixed $amount): int
    {
        return (int) round(
            ((float) $amount) * 100
        );
    }

    private function fromCents(int $amount): string
    {
        return number_format(
            $amount / 100,
            2,
            '.',
            ''
        );
    }
}