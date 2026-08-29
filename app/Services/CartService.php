<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function current(
        bool $create = true
    ): ?Cart {
        $user = Auth::user();

        if (
            ! $user instanceof User
            || $user->role !== 'pelanggan'
        ) {
            return null;
        }

        return $this->customerCart(
            $user,
            $create
        );
    }

    public function detailedCart(): ?Cart
    {
        $cart = $this->current(false);

        if (! $cart) {
            return null;
        }

        return $cart->load([
            'items.product.category',
            'items.product.stock',
        ]);
    }

    public function itemCount(): int
    {
        $cart = $this->current(false);

        if (! $cart) {
            return 0;
        }

        return (int) $cart
            ->items()
            ->sum('quantity');
    }

    public function subtotal(): float
    {
        $cart = $this->detailedCart();

        if (! $cart) {
            return 0;
        }

        return (float) $cart->items->sum(
            function (CartItem $item): float {
                return (float) (
                    $item->product?->price ?? 0
                ) * (int) $item->quantity;
            }
        );
    }

    public function add(
        Product $product,
        int $quantity = 1
    ): CartItem {
        $cart = $this->current(true);

        if (! $cart) {
            throw ValidationException::withMessages([
                'cart' =>
                    'Keranjang belanja hanya tersedia untuk pelanggan.',
            ]);
        }

        return DB::transaction(
            function () use (
                $cart,
                $product,
                $quantity
            ): CartItem {
                $lockedCart = Cart::query()
                    ->whereKey($cart->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $freshProduct = Product::query()
                    ->with('stock')
                    ->whereKey($product->id)
                    ->firstOrFail();

                $item = CartItem::query()
                    ->where(
                        'cart_id',
                        $lockedCart->id
                    )
                    ->where(
                        'product_id',
                        $freshProduct->id
                    )
                    ->lockForUpdate()
                    ->first();

                $newQuantity =
                    (int) ($item?->quantity ?? 0)
                    + $quantity;

                $this->validateProductQuantity(
                    $freshProduct,
                    $newQuantity
                );

                if ($item) {
                    $item->update([
                        'quantity' => $newQuantity,
                    ]);

                    return $item->fresh([
                        'product.stock',
                    ]);
                }

                return CartItem::create([
                    'cart_id' => $lockedCart->id,
                    'product_id' => $freshProduct->id,
                    'quantity' => $newQuantity,
                ]);
            },
            3
        );
    }

    public function update(
        CartItem $cartItem,
        int $quantity
    ): CartItem {
        $cart = $this->current(false);

        if (! $cart) {
            $this->throwCartItemNotFound(
                $cartItem->id
            );
        }

        return DB::transaction(
            function () use (
                $cart,
                $cartItem,
                $quantity
            ): CartItem {
                $lockedCart = Cart::query()
                    ->whereKey($cart->id)
                    ->lockForUpdate()
                    ->first();

                if (! $lockedCart) {
                    $this->throwCartItemNotFound(
                        $cartItem->id
                    );
                }

                $lockedItem = CartItem::query()
                    ->whereKey($cartItem->id)
                    ->where(
                        'cart_id',
                        $lockedCart->id
                    )
                    ->lockForUpdate()
                    ->first();

                if (! $lockedItem) {
                    $this->throwCartItemNotFound(
                        $cartItem->id
                    );
                }

                $product = Product::query()
                    ->with('stock')
                    ->whereKey(
                        $lockedItem->product_id
                    )
                    ->first();

                if (! $product) {
                    $this->throwCartItemNotFound(
                        $cartItem->id
                    );
                }

                $this->validateProductQuantity(
                    $product,
                    $quantity
                );

                $lockedItem->update([
                    'quantity' => $quantity,
                ]);

                return $lockedItem->fresh([
                    'product.stock',
                ]);
            },
            3
        );
    }

    public function remove(
        CartItem $cartItem
    ): void {
        $cart = $this->current(false);

        if (! $cart) {
            $this->throwCartItemNotFound(
                $cartItem->id
            );
        }

        DB::transaction(
            function () use (
                $cart,
                $cartItem
            ): void {
                $lockedCart = Cart::query()
                    ->whereKey($cart->id)
                    ->lockForUpdate()
                    ->first();

                if (! $lockedCart) {
                    $this->throwCartItemNotFound(
                        $cartItem->id
                    );
                }

                $lockedItem = CartItem::query()
                    ->whereKey($cartItem->id)
                    ->where(
                        'cart_id',
                        $lockedCart->id
                    )
                    ->lockForUpdate()
                    ->first();

                if (! $lockedItem) {
                    $this->throwCartItemNotFound(
                        $cartItem->id
                    );
                }

                $lockedItem->delete();
            },
            3
        );
    }

    public function clear(): void
    {
        $cart = $this->current(false);

        if (! $cart) {
            return;
        }

        DB::transaction(
            function () use ($cart): void {
                $lockedCart = Cart::query()
                    ->whereKey($cart->id)
                    ->lockForUpdate()
                    ->first();

                if (! $lockedCart) {
                    return;
                }

                $lockedCart
                    ->items()
                    ->delete();
            },
            3
        );
    }

    private function customerCart(
        User $user,
        bool $create
    ): ?Cart {
        $query = Cart::query()
            ->where(
                'user_id',
                $user->id
            );

        if (! $create) {
            return $query->first();
        }

        return Cart::query()->firstOrCreate(
            [
                'user_id' => $user->id,
            ],
            [
                'session_id' => null,
            ]
        );
    }

    private function validateProductQuantity(
        Product $product,
        int $quantity
    ): void {
        if ($product->status !== 'aktif') {
            throw ValidationException::withMessages([
                'cart' =>
                    'Produk sudah tidak tersedia.',
            ]);
        }

        $product->loadMissing('stock');

        $availableStock = (int) (
            $product->stock?->quantity ?? 0
        );

        if ($availableStock <= 0) {
            throw ValidationException::withMessages([
                'cart' =>
                    'Stok produk sedang habis.',
            ]);
        }

        if ($quantity < 1) {
            throw ValidationException::withMessages([
                'quantity' =>
                    'Jumlah minimal adalah 1.',
            ]);
        }

        if ($quantity > $availableStock) {
            throw ValidationException::withMessages([
                'quantity' =>
                    'Jumlah melebihi stok yang tersedia. Stok saat ini: '
                    .$availableStock.'.',
            ]);
        }
    }

    private function throwCartItemNotFound(
        int|string $id
    ): never {
        throw (new ModelNotFoundException())
            ->setModel(
                CartItem::class,
                [$id]
            );
    }
}