<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $allArticles = Blog::published()
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();

        $featuredArticle = $allArticles->firstWhere('is_featured', true) ?? $allArticles->first();
        $articles = $featuredArticle
            ? $allArticles->reject(fn (Blog $item) => $item->id === $featuredArticle->id)->values()
            : collect();

        $categories = collect(['All'])
            ->merge($allArticles->pluck('category')->filter()->unique()->values())
            ->all();

        return view('blog.index', [
            'featuredArticle' => $featuredArticle,
            'articles' => $articles,
            'categories' => $categories,
            'totalCount' => $allArticles->count(),
        ]);
    }

    public function show(string $slug): View
    {
        $article = Blog::published()->where('slug', $slug)->firstOrFail();

        $others = Blog::published()
            ->where('id', '!=', $article->id)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();

        return view('blog.show', [
            'article' => $article,
            'totalCount' => Blog::published()->count(),
            'sidebarArticles' => $others->take(4),
            'continueReading' => $others->take(3),
        ]);
    }
}
