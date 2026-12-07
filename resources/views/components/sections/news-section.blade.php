@inject('newsService', 'App\Services\NewsService')

@php
    $newsList = $newsService->homepageNews();
@endphp

<!-- News Section -->
<div class="flex flex-col select-none">
    <x-ui.section-header 
        title="Berita" 
        subtitle="Informasi dan pengumuman terbaru seputar aktivitas UPA Perpustakaan Universitas Siliwangi." 
        linkText="Lihat semua berita" 
        linkUrl="{{ url('/berita') }}" 
    />
    
    @if ($newsList->isEmpty())
        <div class="flex flex-col items-center justify-center p-8 bg-neutral-50 rounded-xl border border-dashed border-neutral-200 mt-3 text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-[#01483A]/60 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z" />
            </svg>
            <h4 class="text-xs font-bold text-neutral-600">Belum Ada Berita</h4>
            <p class="text-[10px] text-neutral-500 mt-0.5">Silakan kembali lagi nanti untuk informasi terbaru.</p>
        </div>
    @else
        @php
            $showNavigation = $newsList->count() > 3;
        @endphp

        <!-- Relative Container for Carousel & Overlaid Navigation Chevrons -->
        <div class="relative w-full group/news-carousel" id="news-recommendation-container">
            
            @if ($showNavigation)
                <!-- Navigation Chevrons (Absolute, overlaying the edges, hidden on mobile) -->
                <button type="button" id="news-prev-btn" 
                        class="hidden md:flex absolute -left-4 top-[50%] -translate-y-1/2 z-20 w-8 h-8 rounded-full border border-neutral-200 bg-white/95 text-neutral-600 hover:text-[#01483A] hover:border-primary-300 items-center justify-center transition-all duration-150 cursor-pointer shadow-xs focus:outline-none" 
                        aria-label="Geser ke kiri">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                <button type="button" id="news-next-btn" 
                        class="hidden md:flex absolute -right-4 top-[50%] -translate-y-1/2 z-20 w-8 h-8 rounded-full border border-neutral-200 bg-white/95 text-neutral-600 hover:text-[#01483A] hover:border-primary-300 items-center justify-center transition-all duration-150 cursor-pointer shadow-xs focus:outline-none" 
                        aria-label="Geser ke kanan">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            @endif

            <!-- Outer Carousel Container (Clips overflow of sliding track) -->
            <div class="overflow-hidden py-2 px-0.5 w-full relative">

                <!-- Inner Sliding Track (CSS Transform) -->
                <div id="news-carousel-track" class="flex gap-4 md:gap-6 w-full select-none">
                    @for ($i = 0; $i < ($newsList->count() > 3 ? 2 : 1); $i++)
                        @foreach ($newsList as $item)
                            <div class="flex-shrink-0 w-[260px] sm:w-[290px] md:w-[calc((100%-1rem)/2)] lg:w-[calc((100%-3rem)/3)] news-slide flex flex-col">
                                <x-ui.news-card :item="$item" :loading="$loop->first ? 'eager' : 'lazy'" />
                            </div>
                        @endforeach
                    @endfor
                </div>
            </div>
        </div>

        @if ($showNavigation)
            <script>
                document.addEventListener("turbo:load", function () {
                    const track = document.getElementById('news-carousel-track');
                    const container = document.getElementById('news-recommendation-container');
                    const prevBtn = document.getElementById('news-prev-btn');
                    const nextBtn = document.getElementById('news-next-btn');
                    
                    if (!track || !container) return;

                    let autoScrollInterval;
                    const delay = 5000; // Duration between transitions (ms)
                    let isTransitioning = false;

                    // Calculate card step width dynamically
                    function getStep() {
                        const firstCard = track.querySelector('.news-slide');
                        if (!firstCard) return 300;
                        const cardWidth = firstCard.offsetWidth;
                        const gap = parseInt(window.getComputedStyle(track).gap) || 24;
                        return cardWidth + gap;
                    }

                    // Perform one forward step (infinite rotation)
                    function handleNext() {
                        if (isTransitioning) return;
                        isTransitioning = true;
                        const step = getStep();
                        
                        // Smoothly translate left
                        track.style.transition = 'transform 500ms ease-out';
                        track.style.transform = `translateX(-${step}px)`;

                        // Once animation completes, move first card to the end and reset transform
                        setTimeout(() => {
                            const firstChild = track.firstElementChild;
                            if (firstChild) {
                                track.style.transition = 'none';
                                track.appendChild(firstChild);
                                track.style.transform = 'translateX(0)';
                            }
                            isTransitioning = false;
                        }, 500);
                    }

                    // Perform one backward step (infinite rotation)
                    function handlePrev() {
                        if (isTransitioning) return;
                        isTransitioning = true;
                        const step = getStep();
                        const lastChild = track.lastElementChild;
                        
                        if (lastChild) {
                            // Instantly move last item to start and translate left by step
                            track.style.transition = 'none';
                            track.insertBefore(lastChild, track.firstElementChild);
                            track.style.transform = `translateX(-${step}px)`;
                            
                            // Force layout reflow
                            track.offsetHeight;
                            
                            // Smoothly slide back to 0
                            track.style.transition = 'transform 500ms ease-out';
                            track.style.transform = 'translateX(0)';
                        }
                        
                        setTimeout(() => {
                            isTransitioning = false;
                        }, 500);
                    }

                    // Click listeners
                    if (nextBtn) {
                        nextBtn.addEventListener('click', () => {
                            handleNext();
                            resetAutoScroll();
                        });
                    }
                    
                    if (prevBtn) {
                        prevBtn.addEventListener('click', () => {
                            handlePrev();
                            resetAutoScroll();
                        });
                    }

                    // Automatic slider rotation
                    function startAutoScroll() {
                        autoScrollInterval = setInterval(handleNext, delay);
                    }

                    function stopAutoScroll() {
                        clearInterval(autoScrollInterval);
                    }

                    function resetAutoScroll() {
                        stopAutoScroll();
                        startAutoScroll();
                    }

                    // Hover handling
                    container.addEventListener('mouseenter', stopAutoScroll);
                    container.addEventListener('mouseleave', startAutoScroll);

                    // Start scrolling on load
                    startAutoScroll();
                });
            </script>
        @endif
    @endif
</div>
