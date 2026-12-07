<?php

return [
    'api_key' => env('YOUTUBE_API_KEY'),
    'playlist_id' => env('YOUTUBE_PLAYLIST_ID', 'PLOyif33hP_dOJeOmFwJXTAQbxn4SwVs48'),
    'max_results' => (int) env('YOUTUBE_MAX_RESULTS', 6),
    'cache_minutes' => (int) env('YOUTUBE_CACHE_MINUTES', 30),
];
