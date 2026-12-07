@inject('bookService', 'App\Services\BookRecommendationService')
@php
    $books = $bookService->homepageBooks();
@endphp

<x-home.book-carousel 
    :books="$books" 
    carouselId="book-recommendation" 
    title="Rekomendasi Buku" 
    subtitle="Bacaan menarik yang kami rekomendasikan!"
    emptyMessage="Rekomendasi buku saat ini sedang tidak tersedia."
/>
