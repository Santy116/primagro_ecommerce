<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $galleries = Gallery::query()
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->search;

                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request): void {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.galleries.index', compact('galleries'));
    }

    public function create(): View
    {
        return view('admin.galleries.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateGallery($request);

        $storedPath = null;

        try {
            $storedPath = $request->file('image')
                ->store('galleries', 'public');

            DB::transaction(function () use (
                $validated,
                $storedPath
            ): void {
                $gallery = Gallery::create([
                    'title' => $validated['title'],
                    'image' => 'storage/'.$storedPath,
                    'description' => $validated['description'] ?? null,
                    'status' => $validated['status'],
                    'translations' => $this->buildInitialTranslations(
                        $validated['title'],
                        $validated['description'] ?? null
                    ),
                ]);

                ActivityLogger::log(
                    activity: 'tambah_galeri',
                    description: 'Galeri '.$gallery->title.' ditambahkan.',
                    model: $gallery,
                    newValues: $this->galleryAuditSnapshot($gallery),
                );
            });
        } catch (Throwable $exception) {
            if ($storedPath) {
                Storage::disk('public')->delete($storedPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery): View
    {
        return view('admin.galleries.edit', compact('gallery'));
    }

    public function update(
        Request $request,
        Gallery $gallery
    ): RedirectResponse {
        $validated = $this->validateGallery(
            $request,
            false
        );

        $oldImagePath = $gallery->image;
        $newStoredPath = null;
        $imagePath = $oldImagePath;

        try {
            if ($request->hasFile('image')) {
                $newStoredPath = $request->file('image')
                    ->store('galleries', 'public');

                $imagePath = 'storage/'.$newStoredPath;
            }

            DB::transaction(function () use (
                $validated,
                $gallery,
                $imagePath
            ): void {
                $oldValues = $this->galleryAuditSnapshot($gallery);

                $gallery->update([
                    'title' => $validated['title'],
                    'image' => $imagePath,
                    'description' => $validated['description'] ?? null,
                    'status' => $validated['status'],
                    'translations' => $this->buildInitialTranslations(
                        $validated['title'],
                        $validated['description'] ?? null
                    ),
                ]);

                $gallery->refresh();

                $newValues = $this->galleryAuditSnapshot($gallery);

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
                        activity: 'ubah_galeri',
                        description: 'Galeri '.$gallery->title.' diperbarui.',
                        model: $gallery,
                        oldValues: $changedOldValues,
                        newValues: $changedNewValues,
                    );
                }
            });
        } catch (Throwable $exception) {
            if ($newStoredPath) {
                Storage::disk('public')->delete($newStoredPath);
            }

            throw $exception;
        }

        if (
            $newStoredPath
            && $oldImagePath
            && str_starts_with(
                $oldImagePath,
                'storage/galleries/'
            )
        ) {
            Storage::disk('public')->delete(
                str_replace('storage/', '', $oldImagePath)
            );
        }

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $imagePath = $gallery->image;

        DB::transaction(function () use ($gallery): void {
            $oldValues = $this->galleryAuditSnapshot($gallery);
            $galleryTitle = $gallery->title;

            ActivityLogger::log(
                activity: 'hapus_galeri',
                description: 'Galeri '.$galleryTitle.' dihapus.',
                model: $gallery,
                oldValues: $oldValues,
            );

            $gallery->delete();
        });

        if (
            $imagePath
            && str_starts_with(
                $imagePath,
                'storage/galleries/'
            )
        ) {
            Storage::disk('public')->delete(
                str_replace('storage/', '', $imagePath)
            );
        }

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Galeri berhasil dihapus.');
    }

    private function validateGallery(
        Request $request,
        bool $imageRequired = true
    ): array {
        return $request->validate([
            'title' => [
                'required',
                'string',
                'max:150',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'status' => [
                'required',
                'in:aktif,nonaktif',
            ],
            'image' => [
                $imageRequired ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);
    }

    private function buildInitialTranslations(
        string $title,
        ?string $description = null
    ): array {
        return [
            'id' => [
                'title' => $title,
                'description' => $description,
            ],
        ];
    }

    private function galleryAuditSnapshot(
        Gallery $gallery
    ): array {
        return [
            'title' => $gallery->title,
            'image' => $gallery->image,
            'description' => $gallery->description,
            'status' => $gallery->status,
        ];
    }

    /**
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