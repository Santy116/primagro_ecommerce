<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $articles = Article::query()
            ->with('user')
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->search;

                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request): void {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.articles.index', compact('articles'));
    }

    public function create(): View
    {
        return view('admin.articles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateArticle($request);

        $imagePath = null;
        $storedPath = null;

        try {
            if ($request->hasFile('image')) {
                $storedPath = $request->file('image')
                    ->store('articles', 'public');

                $imagePath = 'storage/'.$storedPath;
            }

            DB::transaction(function () use (
                $validated,
                $imagePath
            ): void {
                $article = Article::create([
                    'user_id' => Auth::id(),
                    'title' => $validated['title'],
                    'slug' => $this->generateUniqueSlug(
                        $validated['title']
                    ),
                    'content' => $validated['content'],
                    'image' => $imagePath,
                    'status' => $validated['status'],
                    'published_at' => $this->resolvePublishedAt(
                        $validated['status'],
                        $validated['published_at'] ?? null
                    ),
                    'translations' => $this->buildInitialTranslations(
                        $validated['title'],
                        $validated['content']
                    ),
                ]);

                ActivityLogger::log(
                    activity: 'tambah_artikel',
                    description: 'Artikel '.$article->title.' ditambahkan.',
                    model: $article,
                    newValues: $this->articleAuditSnapshot($article),
                );
            });
        } catch (Throwable $exception) {
            if ($storedPath) {
                Storage::disk('public')->delete($storedPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.edit', compact('article'));
    }

    public function update(
        Request $request,
        Article $article
    ): RedirectResponse {
        $validated = $this->validateArticle(
            $request,
            $article->id
        );

        $oldImagePath = $article->image;
        $newStoredPath = null;
        $imagePath = $oldImagePath;

        try {
            if ($request->hasFile('image')) {
                $newStoredPath = $request->file('image')
                    ->store('articles', 'public');

                $imagePath = 'storage/'.$newStoredPath;
            }

            DB::transaction(function () use (
                $validated,
                $article,
                $imagePath
            ): void {
                $oldValues = $this->articleAuditSnapshot($article);

                $article->update([
                    'title' => $validated['title'],
                    'slug' => $this->generateUniqueSlug(
                        $validated['title'],
                        $article->id
                    ),
                    'content' => $validated['content'],
                    'image' => $imagePath,
                    'status' => $validated['status'],
                    'published_at' => $this->resolvePublishedAt(
                        $validated['status'],
                        $validated['published_at'] ?? null,
                        $article->published_at
                    ),
                    'translations' => $this->buildInitialTranslations(
                        $validated['title'],
                        $validated['content']
                    ),
                ]);

                $article->refresh();

                $newValues = $this->articleAuditSnapshot($article);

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
                        activity: 'ubah_artikel',
                        description: 'Artikel '.$article->title.' diperbarui.',
                        model: $article,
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
                'storage/articles/'
            )
        ) {
            Storage::disk('public')->delete(
                str_replace('storage/', '', $oldImagePath)
            );
        }

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $imagePath = $article->image;

        DB::transaction(function () use ($article): void {
            $oldValues = $this->articleAuditSnapshot($article);
            $articleTitle = $article->title;

            ActivityLogger::log(
                activity: 'hapus_artikel',
                description: 'Artikel '.$articleTitle.' dihapus.',
                model: $article,
                oldValues: $oldValues,
            );

            $article->delete();
        });

        if (
            $imagePath
            && str_starts_with(
                $imagePath,
                'storage/articles/'
            )
        ) {
            Storage::disk('public')->delete(
                str_replace('storage/', '', $imagePath)
            );
        }

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    private function validateArticle(
        Request $request,
        ?int $articleId = null
    ): array {
        return $request->validate([
            'title' => [
                'required',
                'string',
                'max:150',
            ],
            'content' => [
                'required',
                'string',
            ],
            'status' => [
                'required',
                'in:draft,published',
            ],
            'published_at' => [
                'nullable',
                'date',
            ],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);
    }

    private function generateUniqueSlug(
        string $title,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Article::query()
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

    private function resolvePublishedAt(
        string $status,
        ?string $publishedAt = null,
        mixed $currentPublishedAt = null
    ): mixed {
        if ($status === 'draft') {
            return null;
        }

        if ($publishedAt) {
            return $publishedAt;
        }

        return $currentPublishedAt ?? now();
    }

    private function buildInitialTranslations(
        string $title,
        string $content
    ): array {
        return [
            'id' => [
                'title' => $title,
                'content' => $content,
            ],
        ];
    }

    private function articleAuditSnapshot(
        Article $article
    ): array {
        return [
            'title' => $article->title,
            'slug' => $article->slug,
            'content' => $article->content,
            'image' => $article->image,
            'status' => $article->status,
            'published_at' => $article->published_at
                ? Carbon::parse($article->published_at)
                    ->format('Y-m-d H:i:s')
                : null,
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