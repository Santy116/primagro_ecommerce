<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->withCount('products')
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->search;

                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request): void {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCategory($request);

        DB::transaction(function () use ($validated): void {
            $category = Category::create([
                'name' => $validated['name'],
                'slug' => $this->generateUniqueSlug($validated['name']),
                'description' => $validated['description'] ?? null,
                'status' => $validated['status'],
                'translations' => $this->buildInitialTranslations(
                    $validated['name'],
                    $validated['description'] ?? null
                ),
            ]);

            ActivityLogger::log(
                activity: 'tambah_kategori',
                description: 'Kategori '.$category->name.' ditambahkan.',
                model: $category,
                newValues: $this->categoryAuditSnapshot($category),
            );
        });

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(
        Request $request,
        Category $category
    ): RedirectResponse {
        $validated = $this->validateCategory(
            $request,
            $category->id
        );

        DB::transaction(function () use ($validated, $category): void {
            $oldValues = $this->categoryAuditSnapshot($category);

            $category->update([
                'name' => $validated['name'],
                'slug' => $this->generateUniqueSlug(
                    $validated['name'],
                    $category->id
                ),
                'description' => $validated['description'] ?? null,
                'status' => $validated['status'],
                'translations' => $this->buildInitialTranslations(
                    $validated['name'],
                    $validated['description'] ?? null
                ),
            ]);

            $category->refresh();

            $newValues = $this->categoryAuditSnapshot($category);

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
                    activity: 'ubah_kategori',
                    description: 'Kategori '.$category->name.' diperbarui.',
                    model: $category,
                    oldValues: $changedOldValues,
                    newValues: $changedNewValues,
                );
            }
        });

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        DB::transaction(function () use ($category): void {
            $category->loadCount('products');

            $oldValues = $this->categoryAuditSnapshot($category);

            if ($category->products_count > 0) {
                if ($category->status !== 'nonaktif') {
                    $category->update([
                        'status' => 'nonaktif',
                    ]);
                }

                $category->refresh();

                $newValues = $this->categoryAuditSnapshot($category);

                [
                    $changedOldValues,
                    $changedNewValues,
                ] = $this->changedAuditValues(
                    $oldValues,
                    $newValues
                );

                ActivityLogger::log(
                    activity: 'nonaktifkan_kategori',
                    description: 'Kategori '.$category->name.' tidak dihapus karena masih memiliki produk dan statusnya dipertahankan sebagai nonaktif.',
                    model: $category,
                    oldValues: $changedOldValues,
                    newValues: $changedNewValues,
                );

                return;
            }

            ActivityLogger::log(
                activity: 'hapus_kategori',
                description: 'Kategori '.$category->name.' dihapus.',
                model: $category,
                oldValues: $oldValues,
            );

            $category->delete();
        });

        return redirect()
            ->route('admin.categories.index')
            ->with(
                'success',
                'Kategori berhasil dihapus. Jika kategori memiliki produk, statusnya dinonaktifkan.'
            );
    }

    private function validateCategory(
        Request $request,
        ?int $categoryId = null
    ): array {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'status' => [
                'required',
                'in:aktif,nonaktif',
            ],
        ]);
    }

    private function generateUniqueSlug(
        string $name,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Category::query()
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
        ?string $description = null
    ): array {
        return [
            'id' => [
                'name' => $name,
                'description' => $description,
            ],
        ];
    }

    /**
     * Data kategori yang relevan untuk audit.
     */
    private function categoryAuditSnapshot(
        Category $category
    ): array {
        return [
            'name' => $category->name,
            'slug' => $category->slug,
            'description' => $category->description,
            'status' => $category->status,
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