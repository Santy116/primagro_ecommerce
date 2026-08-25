<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;
use Illuminate\View\View;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home(): View
    {
        $companyProfile = CompanyProfile::first();

        $products = Product::with(['category', 'stock'])
            ->where('status', 'aktif')
            ->latest()
            ->take(6)
            ->get();

        $galleries = Gallery::where('status', 'aktif')
            ->latest()
            ->take(6)
            ->get();

        $articles = Article::with('user')
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.home', compact(
            'companyProfile',
            'products',
            'galleries',
            'articles'
        ));
    }

    public function about(): View
    {
        $companyProfile = CompanyProfile::first();

        return view('public.about', compact('companyProfile'));
    }

    public function products(Request $request)
    {
        $categories = Category::query()
            ->orderBy('name')
            ->get();

        $products = Product::query()
            ->with(['category', 'stock'])
            ->where('status', 'aktif')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->whereHas('category', function ($categoryQuery) use ($request) {
                    $categoryQuery->where('slug', $request->category);
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('public.products', compact('products', 'categories'));
    }

    public function productDetail(string $slug): View
    {
        $product = Product::with(['category', 'stock', 'images'])
            ->where('slug', $slug)
            ->where('status', 'aktif')
            ->firstOrFail();

        return view('public.product-detail', compact('product'));
    }

    public function gallery()
    {
        $galleries = Gallery::query()
            ->where('status', 'aktif')
            ->latest()
            ->paginate(12);

        return view('public.gallery', compact('galleries'));
    }

    public function articles(Request $request)
    {
        $articles = Article::query()
            ->with('user')
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('published_at')
            ->paginate(6)
            ->withQueryString();

        return view('public.articles', compact('articles'));
    }

    public function articleDetail(string $slug)
    {
        $article = Article::query()
            ->with('user')
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedArticles = Article::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('public.article-detail', compact('article', 'relatedArticles'));
    }

    public function contact(): View
        {
            $companyProfile = CompanyProfile::first();

            return view('public.contact', compact('companyProfile'));
        }
        public function help(): View
    {
        $companyProfile = CompanyProfile::first();

        return view('public.help', compact('companyProfile'));
    }
}