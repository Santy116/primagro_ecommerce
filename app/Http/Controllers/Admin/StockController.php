<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Services\StockAlertService;

class StockController extends Controller
{
    public function index(Request $request): View
    {
        $stocks = Stock::query()
            ->with(['product.category', 'updatedBy'])
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->search;

                $query->whereHas('product', function ($productQuery) use ($search): void {
                    $productQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request): void {
                if ($request->status === 'menipis') {
                    $query->whereColumn('quantity', '<=', 'minimum_stock');
                }

                if ($request->status === 'aman') {
                    $query->whereColumn('quantity', '>', 'minimum_stock');
                }
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.stocks.index', compact('stocks'));
    }

    public function edit(Stock $stock): View
    {
        $stock->load([
            'product.category',
            'updatedBy',
        ]);

        $movements = StockMovement::query()
            ->with('user')
            ->where('product_id', $stock->product_id)
            ->latest('movement_date')
            ->latest()
            ->limit(8)
            ->get();

        return view('admin.stocks.edit', compact(
            'stock',
            'movements'
        ));
    }

public function update(
    Request $request,
    Stock $stock,
    StockAlertService $stockAlertService
): RedirectResponse {
    $validated = $request->validate([
        'type' => [
            'required',
            'in:masuk,keluar,penyesuaian',
        ],
        'quantity' => [
            'required',
            'integer',
            'min:0',
        ],
        'minimum_stock' => [
            'required',
            'integer',
            'min:0',
        ],
        'movement_date' => [
            'required',
            'date',
            'before_or_equal:today',
        ],
        'note' => [
            'nullable',
            'string',
            'max:1000',
        ],
    ]);

    $stockResult = DB::transaction(function () use (
        $validated,
        $stock
    ): array {
        $lockedStock = Stock::query()
            ->with('product')
            ->lockForUpdate()
            ->findOrFail($stock->id);

        $currentQuantity = (int) $lockedStock->quantity;

        $currentMinimumStock = (int) (
            $lockedStock->minimum_stock
        );

        $inputQuantity = (int) $validated['quantity'];

        $newMinimumStock = (int) (
            $validated['minimum_stock']
        );

        if (
            $validated['type'] === 'keluar'
            && $inputQuantity > $currentQuantity
        ) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah stok keluar tidak boleh lebih besar dari stok saat ini.',
            ]);
        }

        $newQuantity = match ($validated['type']) {
            'masuk' => $currentQuantity + $inputQuantity,
            'keluar' => $currentQuantity - $inputQuantity,
            'penyesuaian' => $inputQuantity,
        };

        $stockChanged = $newQuantity
            !== $currentQuantity;

        $minimumStockChanged = $newMinimumStock
            !== $currentMinimumStock;

        if (
            ! $stockChanged
            && ! $minimumStockChanged
        ) {
            throw ValidationException::withMessages([
                'quantity' => 'Tidak ada perubahan stok yang perlu disimpan.',
            ]);
        }

        if (
            $stockChanged
            && blank($validated['note'] ?? null)
        ) {
            throw ValidationException::withMessages([
                'note' => 'Catatan/alasan wajib diisi jika jumlah stok berubah.',
            ]);
        }

        $difference = $newQuantity
            - $currentQuantity;

        $lockedStock->update([
            'quantity' => $newQuantity,
            'minimum_stock' => $newMinimumStock,
            'updated_by' => Auth::id(),
        ]);

        $movement = null;

        if ($stockChanged) {
            $movement = StockMovement::create([
                'product_id' => $lockedStock->product_id,
                'user_id' => Auth::id(),
                'type' => $validated['type'],
                'quantity' => $inputQuantity,
                'note' => $validated['note'],
                'movement_date' => $validated['movement_date'],
            ]);
        }

        $oldValues = [];
        $newValues = [];

        if ($stockChanged) {
            $oldValues['quantity'] = $currentQuantity;

            $newValues['quantity'] = $newQuantity;
            $newValues['difference'] = $difference;

            $newValues['movement_type'] = $validated[
                'type'
            ];

            $newValues['movement_quantity'] = $inputQuantity;

            $newValues['movement_date'] = $validated[
                'movement_date'
            ];

            $newValues['note'] = $validated['note'];

            if ($movement) {
                $newValues['stock_movement_id'] = $movement->id;
            }
        }

        if ($minimumStockChanged) {
            $oldValues['minimum_stock'] = $currentMinimumStock;
            $newValues['minimum_stock'] = $newMinimumStock;
        }

        $activity = $stockChanged
            ? 'ubah_stok'
            : 'ubah_stok_minimum';

        $description = $stockChanged
            ? 'Stok produk '
                .$lockedStock->product?->name
                .' berubah dari '
                .$currentQuantity
                .' menjadi '
                .$newQuantity
                .' (selisih '
                .($difference >= 0 ? '+' : '')
                .$difference.').'
            : 'Stok minimum produk '
                .$lockedStock->product?->name
                .' diubah dari '
                .$currentMinimumStock
                .' menjadi '
                .$newMinimumStock.'.';

        ActivityLogger::log(
            activity: $activity,
            description: $description,
            model: $lockedStock,
            oldValues: $oldValues,
            newValues: $newValues,
        );

        return [
            'stock_id' => $lockedStock->id,

            'before_quantity' => $currentQuantity,

            'before_minimum_stock' => $currentMinimumStock,
        ];
    });

    /*
     * Transaction stok sudah COMMIT di titik ini.
     */
    $stockAlertService->notifyIfWorsened(
        $stockResult['stock_id'],
        $stockResult['before_quantity'],
        $stockResult['before_minimum_stock']
    );

    return redirect()
        ->route('admin.stocks.index')
        ->with(
            'success',
            'Stok berhasil diperbarui.'
        );
    }
}