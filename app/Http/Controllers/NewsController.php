<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Services\NewsService;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    protected NewsService $newsService;

    public function __construct(NewsService $newsService)
    {
        $this->newsService = $newsService;
    }

    /**
     * Display a listing of published news (Archive Page).
     */
    public function index(Request $request)
    {
        // Fetch paginated news (12 items per page)
        $newsList = $this->newsService->allPublished();

        seo([
            'title' => 'Berita & Pengumuman',
            'description' => 'Informasi resmi, info kegiatan, dan tulisan literasi terbaru dari UPA Perpustakaan Universitas Siliwangi.',
        ]);

        return view('pages.news.index', compact('newsList'));
    }

    /**
     * Display the specified news article (Detail Page).
     */
    public function show(string $slug)
    {
        $news = News::query()
            ->published()
            ->where('slug', $slug)
            ->with(['attachments'])
            ->first();

        if (!$news) {
            abort(404);
        }

        // Unique view counter via session key using dot-notation: news.viewed.{id}
        $sessionKey = 'news.viewed.' . $news->id;
        if (!session()->has($sessionKey)) {
            $news->increment('view_count');
            session()->put($sessionKey, true);
        }

        // Calculate reading time
        $readingTime = $this->newsService->estimateReadingTime($news->content);

        seo([
            'title' => $news->title,
            'description' => strip_tags(substr($news->content, 0, 160)) . '...',
            'image' => $news->thumbnail_url ? asset($news->thumbnail_url) : null,
            'type' => 'article',
        ]);

        return view('pages.news.show', compact('news', 'readingTime'));
    }
}
