<x-layouts.app>
    <x-slot:title>
        Beranda - UPA Perpustakaan Universitas Siliwangi
    </x-slot:title>

    <x-layouts.three-column>
        <!-- Section 1: Hero & Search Gateway (includes integrated stats) -->
        <x-sections.hero-search />

        <!-- Section 3: Service Grid -->
        <div class="reveal">
            <x-sections.service-grid />
        </div>

        <!-- Section 4: Book Recommendation Carousel -->
        <div class="reveal">
            <x-sections.book-recommendation />
        </div>

        <!-- Section 4.5: Unsil Library Publisher Carousel -->
        <div class="reveal">
            <x-home.book-carousel 
                :books="$unsilPublisherBooks" 
                carouselId="unsil-publisher" 
                title="Unsil Library Publisher" 
                subtitle="Buku-buku yang diterbitkan langsung oleh UPA Perpustakaan UNSIL"
                :viewAllUrl="route('publisher.unsil')"
                emptyMessage="Belum terdapat koleksi UNSIL LIBRARY PUBLISHER. Silakan kembali lagi nanti."
            />
        </div>

        <!-- Section 4.7: Teras Unsil Media Publication Carousel -->
        <div class="reveal">
            <x-home.teras-unsil-carousel 
                :articles="$terasUnsilArticles" 
                carouselId="teras-unsil" 
                title="Teras Unsil" 
                subtitle="Publikasi wacana, esai, dan tulisan ilmiah populer civitas akademika Universitas Siliwangi yang diterbitkan oleh Radar Tasikmalaya."
                :viewAllUrl="route('teras-unsil')"
                emptyMessage="Belum terdapat tulisan Teras Unsil. Silakan kembali lagi nanti."
            />
        </div>

        <!-- Section 7: Podcast Carousel -->
        <div class="reveal">
            <x-sections.podcast-section :podcasts="$podcasts" />
        </div>

        <!-- Section 5: Event & Agenda Section -->
        <div class="reveal">
            <x-sections.event-agenda :events="$events" />
        </div>

        <!-- Section 6: News & Events -->
        <div class="reveal">
            <x-sections.news-section />
        </div>

        <!-- Section 8: Partner Logos Slider -->
        <div class="reveal">
            <x-sections.partner-logos :partners="$partners" />
        </div>
    </x-layouts.three-column>
</x-layouts.app>
