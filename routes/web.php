<?php

use Illuminate\Support\Facades\Route;
use App\Services\YouTubePlaylistService;

use App\Http\Controllers\NewsController;
use App\Http\Controllers\EventController;
use App\Services\EventService;

use App\Http\Controllers\HomeController;
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');

use App\Http\Controllers\UnsilLibraryPublisherController;
Route::get('/publisher/unsil-library-publisher', UnsilLibraryPublisherController::class)->name('publisher.unsil');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{slug}', [EventController::class, 'show'])->name('events.show');

use App\Http\Controllers\AboutController;
Route::get('/about', AboutController::class)->name('about');

use App\Http\Controllers\BookCoverController;
Route::get('/books/cover', BookCoverController::class)->name('books.cover');

use App\Http\Controllers\StorageController;
Route::get('/storage/{path}', [StorageController::class, 'show'])->where('path', '.*')->name('storage.show');

use App\Http\Controllers\BookCatalogController;
Route::get('/books', BookCatalogController::class)->name('books.index');

use App\Http\Controllers\BookDetailController;
Route::get('/books/{book}', BookDetailController::class)->name('books.show')->whereNumber('book');
Route::get('/books/{book}/json', [BookDetailController::class, 'json'])->name('books.json')->whereNumber('book');

use App\Http\Controllers\ServicesController;
Route::get('/services', ServicesController::class)->name('services');

use App\Http\Controllers\GuidelinesController;
Route::get('/guidelines', GuidelinesController::class)->name('guidelines');

use App\Http\Controllers\MembershipController;
Route::get('/membership', MembershipController::class)->name('membership');

use App\Http\Controllers\FacilitiesController;
Route::get('/facilities', FacilitiesController::class)->name('facilities');

use App\Http\Controllers\PpidController;
Route::get('/ppid', PpidController::class)->name('ppid');

use App\Http\Controllers\InternationalJournalController;
Route::get('/international-journals', InternationalJournalController::class)->name('international-journals');

use App\Http\Controllers\SigitaController;
Route::get('/sigita', SigitaController::class)->name('sigita');

use App\Http\Controllers\RepositoryController;
Route::get('/repository', RepositoryController::class)->name('repository');

use App\Http\Controllers\TerasUnsilController;
Route::get('/teras-unsil', [TerasUnsilController::class, 'index'])->name('teras-unsil');
Route::get('/teras-unsil/preview/{id}', [TerasUnsilController::class, 'preview'])->name('teras-unsil.preview')->middleware('auth');
Route::get('/teras-unsil/{slug}', [TerasUnsilController::class, 'show'])->name('teras-unsil.show');

Route::view('/kebijakan-privasi', 'pages.privacy')->name('privacy');

Route::get('/robots.txt', function () {
    $sitemapUrl = rtrim(config('app.url') ?? url('/'), '/') . '/sitemap.xml';
    $content = "User-agent: *\nAllow: /\n\nSitemap: $sitemapUrl";
    return response($content)->header('Content-Type', 'text/plain');
});

Route::get('/sitemap.xml', function () {
    $baseUrl = rtrim(config('app.url') ?? url('/'), '/');
    $lastmod = now()->toDateString();

    $urls = [
        ['loc' => $baseUrl . '/', 'lastmod' => $lastmod, 'changefreq' => 'daily', 'priority' => '1.0'],
        ['loc' => $baseUrl . '/about', 'lastmod' => $lastmod, 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['loc' => $baseUrl . '/services', 'lastmod' => $lastmod, 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['loc' => $baseUrl . '/guidelines', 'lastmod' => $lastmod, 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['loc' => $baseUrl . '/membership', 'lastmod' => $lastmod, 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['loc' => $baseUrl . '/facilities', 'lastmod' => $lastmod, 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['loc' => $baseUrl . '/ppid', 'lastmod' => $lastmod, 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['loc' => $baseUrl . '/repository', 'lastmod' => $lastmod, 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['loc' => $baseUrl . '/sigita', 'lastmod' => $lastmod, 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['loc' => $baseUrl . '/international-journals', 'lastmod' => $lastmod, 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['loc' => $baseUrl . '/books', 'lastmod' => $lastmod, 'changefreq' => 'daily', 'priority' => '0.9'],
        ['loc' => $baseUrl . '/berita', 'lastmod' => $lastmod, 'changefreq' => 'daily', 'priority' => '0.8'],
        ['loc' => $baseUrl . '/events', 'lastmod' => $lastmod, 'changefreq' => 'daily', 'priority' => '0.8'],
        ['loc' => $baseUrl . '/kebijakan-privasi', 'lastmod' => $lastmod, 'changefreq' => 'monthly', 'priority' => '0.5'],
    ];

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

    foreach ($urls as $url) {
        $xml .= '    <url>' . "\n";
        $xml .= '        <loc>' . htmlspecialchars($url['loc']) . '</loc>' . "\n";
        $xml .= '        <lastmod>' . $url['lastmod'] . '</lastmod>' . "\n";
        $xml .= '        <changefreq>' . $url['changefreq'] . '</changefreq>' . "\n";
        $xml .= '        <priority>' . $url['priority'] . '</priority>' . "\n";
        $xml .= '    </url>' . "\n";
    }

    $xml .= '</urlset>';

    return response($xml)->header('Content-Type', 'application/xml');
})->name('sitemap');
