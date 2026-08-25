<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(
        CartService $cartService
    ): View {
        return view('cart.index', [
            'cart' => $cartService->detailedCart(),
            'itemCount' => $cartService->itemCount(),
            'subtotal' => $cartService->subtotal(),
        ]);
    }

    public function store(
        Request $request,
        CartService $cartService
    ): RedirectResponse {
        $validated = $request->validate([
            'product_id' => [
                'required',
                'integer',
                Rule::exists('products', 'id')
                    ->where(
                        fn ($query) => $query
                            ->where('status', 'aktif')
                    ),
            ],
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $product = Product::query()
            ->with('stock')
            ->findOrFail(
                $validated['product_id']
            );

        $cartService->add(
            $product,
            (int) $validated['quantity']
        );

        return back()->with(
            'success',
            'Produk berhasil ditambahkan ke keranjang.'
        );
    }

    public function update(
        Request $request,
        CartItem $cartItem,
        CartService $cartService
    ): RedirectResponse {
        $validated = $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $cartService->update(
            $cartItem,
            (int) $validated['quantity']
        );

        return redirect()
            ->route('cart.index')
            ->with(
                'success',
                'Jumlah produk berhasil diperbarui.'
            );
    }

    public function destroy(
        CartItem $cartItem,
        CartService $cartService
    ): RedirectResponse {
        $cartService->remove($cartItem);

        return redirect()
            ->route('cart.index')
            ->with(
                'success',
                'Produk berhasil dihapus dari keranjang.'
            );
    }

    public function clear(
        CartService $cartService
    ): RedirectResponse {
        $cartService->clear();

        return redirect()
            ->route('cart.index')
            ->with(
                'success',
                'Keranjang berhasil dikosongkan.'
            );
    }
}