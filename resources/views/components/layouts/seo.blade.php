@props([
    'title' => null,
    'description' => null,
    'keywords' => null,
    'canonical' => null,
    'image' => null,
    'type' => 'website',
    'robots' => 'index, follow',
])

@php
    // Cast Blade slot object to string and strip tags if present
    $slotTitle = isset($title) ? trim(strip_tags((string) $title)) : null;
    $rawTitle = seo()->title ?? $slotTitle;
    
    $suffix = ' | UPA Perpustakaan Universitas Siliwangi';
    
    if (request()->is('/')) {
        $metaTitle = $websiteSettings->default_meta_title ?? 'UPA Perpustakaan Universitas Siliwangi';
        if ($metaTitle === 'Home' || $metaTitle === 'Beranda') {
            $metaTitle = 'UPA Perpustakaan Universitas Siliwangi';
        }
    } else {
        if ($rawTitle) {
            if (str_contains($rawTitle, 'UPA Perpustakaan Universitas Siliwangi')) {
                $metaTitle = $rawTitle;
            } else {
                $metaTitle = $rawTitle . $suffix;
            }
        } else {
            $metaTitle = ($websiteSettings->default_meta_title ?? 'UPA Perpustakaan Universitas Siliwangi');
        }
    }

    // Prioritize seo() helper values over attributes/slots
    $metaDescription = seo()->description ?? (isset($description) ? trim(strip_tags((string) $description)) : null) ?? $websiteSettings->default_meta_description ?? 'Website Resmi UPA Perpustakaan Universitas Siliwangi';
    $metaKeywords = seo()->keywords ?? (isset($keywords) ? trim(strip_tags((string) $keywords)) : null) ?? $websiteSettings->default_keywords ?? 'perpustakaan, universitas siliwangi, unsil';
    
    // Canonical calculation (No query params for catalog/search page)
    $baseUrl = $websiteSettings->canonical_url ?? config('app.url') ?? url('/');
    $baseUrl = rtrim($baseUrl, '/');
    $path = request()->getPathInfo();
    
    $canonicalUrl = seo()->canonical ?? $canonical ?? ($websiteSettings->canonical_url ? $baseUrl . $path : url()->current());

    // OG Image fallback
    $ogImage = seo()->image ?? $image ?? $websiteSettings->og_image_url ?? asset('assets/logos/favicon-perpustakaan.svg');
    $ogType = seo()->type ?? $type ?? 'website';
    $robotsVal = seo()->robots ?? $robots ?? 'index, follow';

    // Structured Data Arrays
    $websiteJsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => 'UPA Perpustakaan Universitas Siliwangi',
        'url' => $baseUrl,
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => [
                '@type' => 'EntryPoint',
                'urlTemplate' => $baseUrl . '/books?q={search_term_string}'
            ],
            'query-input' => 'required name=search_term_string'
        ]
    ];

    $libraryJsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'Library',
        '@id' => $baseUrl . '/#library',
        'name' => 'UPA Perpustakaan Universitas Siliwangi',
        'url' => $baseUrl,
        'logo' => asset('assets/logos/favicon-perpustakaan.svg'),
        'image' => $ogImage,
        'description' => $websiteSettings->default_meta_description ?? '',
        'telephone' => $websiteSettings->phone ?? '',
        'email' => $websiteSettings->email ?? '',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $websiteSettings->address ?? 'Jalan Siliwangi No. 24',
            'addressLocality' => 'Tasikmalaya',
            'addressRegion' => 'Jawa Barat',
            'addressCountry' => 'ID'
        ],
        'openingHoursSpecification' => [
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => [
                    'Monday',
                    'Tuesday',
                    'Wednesday',
                    'Thursday',
                    'Friday'
                ],
                'opens' => '08:00',
                'closes' => '16:00'
            ]
        ]
    ];
@endphp

<title>{{ $metaTitle }}</title>

<!-- Meta SEO -->
<meta name="description" content="{{ $metaDescription }}">
<meta name="keywords" content="{{ $metaKeywords }}">
<meta name="author" content="{{ $websiteSettings->meta_author ?? 'UPA Perpustakaan Universitas Siliwangi' }}">
<meta name="robots" content="{{ $robotsVal }}">
<link rel="canonical" href="{{ $canonicalUrl }}">
<meta name="theme-color" content="#01483A">

<!-- Open Graph / Facebook -->
<meta property="og:site_name" content="UPA Perpustakaan Universitas Siliwangi">
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:title" content="{{ $metaTitle }}">
<meta property="og:description" content="{{ $metaDescription }}">
@if($ogImage)
<meta property="og:image" content="{{ $ogImage }}">
@endif

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:url" content="{{ $canonicalUrl }}">
<meta name="twitter:title" content="{{ $metaTitle }}">
<meta name="twitter:description" content="{{ $metaDescription }}">
@if($ogImage)
<meta name="twitter:image" content="{{ $ogImage }}">
@endif

<!-- Structured Data (JSON-LD) -->
<script type="application/ld+json">
@json($websiteJsonLd)
</script>

<script type="application/ld+json">
@json($libraryJsonLd)
</script>
