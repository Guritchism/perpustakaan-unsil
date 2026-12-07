<?php

namespace App\Http\Controllers;

use App\Models\TerasUnsil;
use Illuminate\Http\Request;

class TerasUnsilController extends Controller
{
    /**
     * Display a listing of Teras Unsil articles.
     */
    public function index(Request $request)
    {
        $q = trim($request->query('q', ''));
        $page = (int) $request->query('page', 1);
        if ($page < 1) {
            $page = 1;
        }

        $query = TerasUnsil::published();

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('author', 'like', "%{$q}%");
            });
        }

        // 12 articles per page
        $articles = $query->orderBy('published_at', 'desc')->paginate(12);

        seo([
            'title' => 'Teras Unsil',
            'description' => 'Rubrik publikasi wacana, esai, dan tulisan ilmiah populer civitas akademika Universitas Siliwangi yang diterbitkan bekerja sama dengan Radar Tasikmalaya.',
            'type' => 'website',
            'canonical' => route('teras-unsil'),
        ]);

        return view('pages.teras-unsil.index', [
            'articles' => $articles,
            'q' => $q,
        ]);
    }

    /**
     * Display a single Teras Unsil article.
     */
    public function show(string $slug)
    {
        $article = TerasUnsil::published()->where('slug', $slug)->firstOrFail();

        // 3 related articles (newest, excluding current)
        $relatedArticles = TerasUnsil::published()
            ->where('id', '!=', $article->id)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        seo([
            'title' => $article->title . ' | Teras Unsil',
            'description' => 'Kliping publikasi Teras Unsil: ' . $article->title . ' oleh ' . $article->author,
            'type' => 'article',
            'canonical' => route('teras-unsil.show', ['slug' => $article->slug]),
            'image' => $article->newspaper_image_url,
        ]);

        return view('pages.teras-unsil.show', [
            'article' => $article,
            'relatedArticles' => $relatedArticles,
        ]);
    }

    /**
     * Preview a single Teras Unsil article (admin-only).
     */
    public function preview(int $id)
    {
        if (!auth()->check()) {
            abort(403, 'Unauthorized. Silakan login terlebih dahulu sebagai admin.');
        }

        $article = TerasUnsil::findOrFail($id);

        $relatedArticles = TerasUnsil::published()
            ->where('id', '!=', $article->id)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        seo([
            'title' => '[PREVIEW] ' . $article->title . ' | Teras Unsil',
            'description' => 'Kliping publikasi Teras Unsil: ' . $article->title . ' oleh ' . $article->author,
            'type' => 'article',
            'canonical' => route('teras-unsil.show', ['slug' => $article->slug]),
            'image' => $article->newspaper_image_url,
        ]);

        return view('pages.teras-unsil.show', [
            'article' => $article,
            'relatedArticles' => $relatedArticles,
            'isPreview' => true,
        ]);
    }
}
