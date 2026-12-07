<?php

namespace App\Http\Controllers;

use App\Contracts\SlimsApiContract;
use App\Services\YouTubePlaylistService;
use App\Services\EventService;

class HomeController extends Controller
{
    protected SlimsApiContract $slims;

    public function __construct(SlimsApiContract $slims)
    {
        $this->slims = $slims;
    }

    /**
     * Handle the homepage request.
     */
    public function index(YouTubePlaylistService $podcastService, EventService $eventService)
    {
        seo([
            'title' => 'Beranda - UPA Perpustakaan Universitas Siliwangi',
        ]);

        $events = $eventService->homepageEvents();
        $podcasts = $podcastService->getLatestPodcasts();

        $partners = [
            [
                'name' => 'IEEE Xplore',
                'logo' => 'assets/logos/partners/ieee-logo.jpg',
                'url' => 'https://ieeexplore.ieee.org/'
            ],
            [
                'name' => 'Emerald Publishing',
                'logo' => 'assets/logos/partners/emerald-publishing.jpg',
                'url' => 'https://www.emerald.com/insight/'
            ],
            [
                'name' => 'Oxford Academic',
                'logo' => 'assets/logos/partners/oxford-academic.jpg',
                'url' => 'https://academic.oup.com/'
            ],
            [
                'name' => 'SINTA',
                'logo' => 'assets/logos/partners/sinta-logo.jpg',
                'url' => 'https://sinta.kemdikbud.go.id/'
            ],
            [
                'name' => 'Indonesia OneSearch',
                'logo' => 'assets/logos/partners/one-search-logo.jpg',
                'url' => 'https://onesearch.id/'
            ]
        ];

        // Fetch Unsil Library Publisher books from generic service (cache handled inside service)
        $publisher = config('services.slims.publisher.unsil', 'UNSIL LIBRARY PUBLISHER');
        $unsilPublisherBooks = $this->slims->getBooksByPublisher($publisher, 1, 12, 'year', 'desc')->results;

        // Fetch latest 6 published Teras Unsil articles
        $terasUnsilArticles = \App\Models\TerasUnsil::published()
            ->orderBy('published_at', 'desc')
            ->take(6)
            ->get();

        return view('pages.home', compact('events', 'podcasts', 'partners', 'unsilPublisherBooks', 'terasUnsilArticles'));
    }
}
