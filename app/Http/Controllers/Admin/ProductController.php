<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->with(['category', 'stock'])
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->search;

                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category'), function ($query) use ($request): void {
                $query->where('category_id', $request->category);
            })
            ->when($request->filled('status'), function ($query) use ($request): void {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $categories = Category::query()
            ->orderBy('name')
            ->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::query()
            ->orderBy('name')
            ->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct(
            request: $request,
            includeStockFields: true
        );

        DB::transaction(function () use ($request, $validated): void {
            $imagePath = null;

            if ($request->hasFile('main_image')) {
                $storedPath = $request
                    ->file('main_image')
                    ->store('products', 'public');

                $imagePath = 'storage/'.$storedPath;
            }

            $product = Product::create([
                'category_id' => $validated['category_id'],
                'code' => $validated['code'],
                'name' => $validated['name'],
                'slug' => $this->generateUniqueSlug($validated['name']),
                'description' => $validated['description'],
                'specification' => $validated['specification'] ?? null,
                'price' => $validated['price'],
                'size' => $validated['size'],
                'unit' => $validated['unit'],
                'main_image' => $imagePath,
                'status' => $validated['status'],
                'translations' => $this->buildInitialTranslations(
                    $validated['name'],
                    $validated['description'],
                    $validated['specification'] ?? null
                ),
            ]);

            $initialQuantity = (int) ($validated['stock_quantity'] ?? 0);
            $minimumStock = (int) ($validated['minimum_stock'] ?? 0);

            Stock::create([
                'product_id' => $product->id,
                'quantity' => $initialQuantity,
                'minimum_stock' => $minimumStock,
                'updated_by' => Auth::id(),
            ]);

            /*
             * Jika produk dibuat dengan stok awal, simpan sebagai
             * movement pertama agar asal stok dapat ditelusuri.
             */
            if ($initialQuantity > 0) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => Auth::id(),
                    'type' => 'masuk',
                    'quantity' => $initialQuantity,
                    'note' => 'Stok awal saat produk dibuat.',
                    'movement_date' => now()->toDateString(),
                ]);
            }

            $product->load([
                'category',
                'stock',
            ]);

            ActivityLogger::log(
                activity: 'tambah_produk',
                description: 'Produk '.$product->name.' ditambahkan.',
                model: $product,
                newValues: $this->productAuditSnapshot($product),
            );
        });

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        $product->load([
            'category',
            'stock',
        ]);

        $categories = Category::query()
            ->orderBy('name')
            ->get();

        return view('admin.products.edit', compact(
            'product',
            'categories'
        ));
    }

    public function update(
        Request $request,
        Product $product
    ): RedirectResponse {
        $validated = $this->validateProduct(
            request: $request,
            productId: $product->id,
            includeStockFields: false
        );

        DB::transaction(function () use (
            $request,
            $validated,
            $product
        ): void {
            $product->load([
                'category',
                'stock',
            ]);

            $oldValues = $this->productAuditSnapshot($product);

            $imagePath = $product->main_image;

            if ($request->hasFile('main_image')) {
                if (
                    $product->main_image
                    && str_starts_with(
                        $product->main_image,
                        'storage/products/'
                    )
                ) {
                    Storage::disk('public')->delete(
                        str_replace(
                            'storage/',
                            '',
                            $product->main_image
                        )
                    );
                }

                $storedPath = $request
                    ->file('main_image')
                    ->store('products', 'public');

                $imagePath = 'storage/'.$storedPath;
            }

            /*
             * Quantity dan minimum_stock sengaja tidak disentuh
             * pada modul Produk.
             */
            $product->update([
                'category_id' => $validated['category_id'],
                'code' => $validated['code'],
                'name' => $validated['name'],
                'slug' => $this->generateUniqueSlug(
                    $validated['name'],
                    $product->id
                ),
                'description' => $validated['description'],
                'specification' => $validated['specification'] ?? null,
                'price' => $validated['price'],
                'size' => $validated['size'],
                'unit' => $validated['unit'],
                'main_image' => $imagePath,
                'status' => $validated['status'],
                'translations' => $this->buildInitialTranslations(
                    $validated['name'],
                    $validated['description'],
                    $validated['specification'] ?? null
                ),
            ]);

            $product->refresh();

            $product->load([
                'category',
                'stock',
            ]);

            $newValues = $this->productAuditSnapshot($product);

            [
                $changedOldValues,
                $changedNewValues,
            ] = $this->changedAuditValues(
                $oldValues,
                $newValues
            );

            if (
                $changedOldValues !== []
                || $changedNewValues !== []
            ) {
                ActivityLogger::log(
                    activity: 'ubah_produk',
                    description: 'Produk '.$product->name.' diperbarui.',
                    model: $product,
                    oldValues: $changedOldValues,
                    newValues: $changedNewValues,
                );
            }
        });

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        DB::transaction(function () use ($product): void {
            $product->load([
                'category',
                'stock',
            ]);

            $product->loadCount([
                'orderItems',
                'stockMovements',
            ]);

            $oldValues = $this->productAuditSnapshot($product);

            $hasOrderHistory = $product->order_items_count > 0;
            $hasStockHistory = $product->stock_movements_count > 0;

            if ($hasOrderHistory || $hasStockHistory) {
                if ($product->status !== 'nonaktif') {
                    $product->update([
                        'status' => 'nonaktif',
                    ]);
                }

                $product->refresh();

                $product->load([
                    'category',
                    'stock',
                ]);

                $newValues = $this->productAuditSnapshot($product);

                [
                    $changedOldValues,
                    $changedNewValues,
                ] = $this->changedAuditValues(
                    $oldValues,
                    $newValues
                );

                $historyReasons = [];

                if ($hasOrderHistory) {
                    $historyReasons[] = 'riwayat pesanan';
                }

                if ($hasStockHistory) {
                    $historyReasons[] = 'riwayat pergerakan stok';
                }

                ActivityLogger::log(
                    activity: 'nonaktifkan_produk',
                    description: 'Produk '.$product->name
                        .' tidak dihapus karena memiliki '
                        .implode(' dan ', $historyReasons)
                        .'. Status produk dipertahankan sebagai nonaktif.',
                    model: $product,
                    oldValues: $changedOldValues,
                    newValues: $changedNewValues,
                );

                return;
            }

            if (
                $product->main_image
                && str_starts_with(
                    $product->main_image,
                    'storage/products/'
                )
            ) {
                Storage::disk('public')->delete(
                    str_replace(
                        'storage/',
                        '',
                        $product->main_image
                    )
                );
            }

            $product->stock()->delete();
            $product->images()->delete();

            ActivityLogger::log(
                activity: 'hapus_produk',
                description: 'Produk '.$product->name
                    .' dihapus karena tidak memiliki riwayat pesanan maupun pergerakan stok.',
                model: $product,
                oldValues: $oldValues,
            );

            $product->delete();
        });

        return redirect()
            ->route('admin.products.index')
            ->with(
                'success',
                'Produk tanpa riwayat berhasil dihapus. Produk yang memiliki riwayat pesanan atau pergerakan stok hanya dinonaktifkan.'
            );
    }

    private function validateProduct(
        Request $request,
        ?int $productId = null,
        bool $includeStockFields = true
    ): array {
        $rules = [
            'category_id' => [
                'required',
                'exists:categories,id',
            ],
            'code' => [
                'required',
                'string',
                'max:50',
                'unique:products,code,'.($productId ?? 'NULL').',id',
            ],
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'required',
                'string',
            ],
            'specification' => [
                'nullable',
                'string',
            ],
            'price' => [
                'required',
                'numeric',
                'min:0',
            ],
            'size' => [
                'required',
                'string',
                'max:50',
            ],
            'unit' => [
                'required',
                'string',
                'max:50',
            ],
            'status' => [
                'required',
                'in:aktif,nonaktif',
            ],
            'main_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ];

        if ($includeStockFields) {
            $rules['stock_quantity'] = [
                'nullable',
                'integer',
                'min:0',
            ];

            $rules['minimum_stock'] = [
                'nullable',
                'integer',
                'min:0',
            ];
        } else {
            /*
             * Pertahanan backend:
             * walaupun request dimanipulasi manual,
             * route update produk tidak menerima field stok.
             */
            $rules['stock_quantity'] = [
                'prohibited',
            ];

            $rules['minimum_stock'] = [
                'prohibited',
            ];
        }

        return $request->validate($rules);
    }

    private function generateUniqueSlug(
        string $name,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Product::query()
                ->where('slug', $slug)
                ->when(
                    $ignoreId,
                    fn ($query) => $query->where(
                        'id',
                        '!=',
                        $ignoreId
                    )
                )
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    private function buildInitialTranslations(
        string $name,
        string $description,
        ?string $specification = null
    ): array {
        return [
            'id' => [
                'name' => $name,
                'description' => $description,
                'specification' => $specification,
            ],
        ];
    }

    /**
     * Data produk yang relevan untuk audit.
     */
    private function productAuditSnapshot(
        Product $product
    ): array {
        return [
            'category_id' => $product->category_id,
            'category' => $product->category?->name,
            'code' => $product->code,
            'name' => $product->name,
            'slug' => $product->slug,
            'description' => $product->description,
            'specification' => $product->specification,
            'price' => $product->price,
            'size' => $product->size,
            'unit' => $product->unit,
            'main_image' => $product->main_image,
            'status' => $product->status,
            'stock_quantity' => $product->stock?->quantity,
            'minimum_stock' => $product->stock?->minimum_stock,
        ];
    }

    /**
     * Mengambil hanya atribut yang benar-benar berubah.
     *
     * @return array{0: array<string, mixed>, 1: array<string, mixed>}
     */
    private function changedAuditValues(
        array $oldValues,
        array $newValues
    ): array {
        $changedOldValues = [];
        $changedNewValues = [];

        foreach ($newValues as $key => $newValue) {
            $oldValue = $oldValues[$key] ?? null;

            if ($oldValue === $newValue) {
                continue;
            }

            $changedOldValues[$key] = $oldValue;
            $changedNewValues[$key] = $newValue;
        }

        return [
            $changedOldValues,
            $changedNewValues,
        ];
    }
}