@props([
    'articles',
    'carouselId' => 'teras-unsil',
    'title' => 'Teras Unsil',
    'subtitle' => 'Rubrik khusus hasil kerja sama UPA Perpustakaan Universitas Siliwangi dengan Radar Tasikmalaya.',
    'viewAllUrl' => null,
    'emptyMessage' => 'Belum terdapat tulisan terpublikasi.'
])

@php
    $hasArticles = !empty($articles) && (is_array($articles) ? count($articles) > 0 : $articles->isNotEmpty());
@endphp

<div class="flex flex-col relative select-none" id="{{ $carouselId }}-container">
    
    <!-- Standardized Section Header -->
    <x-ui.section-header 
        :title="$title" 
        :subtitle="$subtitle"
        :linkText="$viewAllUrl ? 'Lihat Semua' : null"
        :linkUrl="$viewAllUrl"
    />
    
    <!-- Relative Container for Carousel & Overlaid Navigation Chevrons -->
    <div class="relative w-full group/carousel">
        
        @if ($hasArticles)
            <!-- Navigation Chevrons -->
            @if (count($articles) > 3)
                <button type="button" id="{{ $carouselId }}-prev-btn" 
                        class="hidden md:flex absolute -left-4 top-[50%] -translate-y-1/2 z-20 w-8 h-8 rounded-full border border-neutral-200 bg-white/95 text-neutral-600 hover:text-primary-700 hover:border-primary-300 items-center justify-center transition-all duration-150 cursor-pointer shadow-xs focus:outline-none" 
                        aria-label="Geser ke kiri">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                <button type="button" id="{{ $carouselId }}-next-btn" 
                        class="hidden md:flex absolute -right-4 top-[50%] -translate-y-1/2 z-20 w-8 h-8 rounded-full border border-neutral-200 bg-white/95 text-neutral-600 hover:text-primary-700 hover:border-primary-300 items-center justify-center transition-all duration-150 cursor-pointer shadow-xs focus:outline-none" 
                        aria-label="Geser ke kanan">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            @endif

            <!-- Outer Carousel Container -->
            <div class="overflow-hidden py-2 px-0.5 w-full relative">
                <!-- Inner Sliding Track -->
                <div id="{{ $carouselId }}-carousel-track" class="flex gap-4 md:gap-6 w-full select-none">
                    @for ($i = 0; $i < (count($articles) > 3 ? 2 : 1); $i++)
                        @foreach ($articles as $article)
                            <div class="flex-shrink-0 w-[260px] sm:w-[290px] md:w-[calc((100%-1rem)/2)] lg:w-[calc((100%-3rem)/3)] flex flex-col">
                                <x-ui.teras-unsil-card :item="$article" />
                            </div>
                        @endforeach
                    @endfor
                </div>
            </div>

            <!-- Carousel Sliding JavaScript -->
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const container = document.getElementById('{{ $carouselId }}-container');
                    const track = document.getElementById('{{ $carouselId }}-carousel-track');
                    const prevBtn = document.getElementById('{{ $carouselId }}-prev-btn');
                    const nextBtn = document.getElementById('{{ $carouselId }}-next-btn');
                    
                    if (!track) return;

                    let isTransitioning = false;
                    let autoScrollInterval;
                    const delay = 4500; // milliseconds

                    function getStep() {
                        const firstChild = track.firstElementChild;
                        if (!firstChild) return 0;
                        const cardWidth = firstChild.getBoundingClientRect().width;
                        const computedGap = parseFloat(window.getComputedStyle(track).gap) || 16;
                        return cardWidth + computedGap;
                    }

                    function handleNext() {
                        if (isTransitioning) return;
                        isTransitioning = true;
                        const step = getStep();
                        
                        track.style.transition = 'transform 500ms ease-out';
                        track.style.transform = `translateX(-${step}px)`;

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

                    function handlePrev() {
                        if (isTransitioning) return;
                        isTransitioning = true;
                        const step = getStep();
                        const lastChild = track.lastElementChild;
                        
                        if (lastChild) {
                            track.style.transition = 'none';
                            track.insertBefore(lastChild, track.firstElementChild);
                            track.style.transform = `translateX(-${step}px)`;
                            
                            track.offsetHeight; // force reflow
                            
                            track.style.transition = 'transform 500ms ease-out';
                            track.style.transform = 'translateX(0)';
                        }
                        
                        setTimeout(() => {
                            isTransitioning = false;
                        }, 500);
                    }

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

                    container.addEventListener('mouseenter', stopAutoScroll);
                    container.addEventListener('mouseleave', startAutoScroll);

                    startAutoScroll();
                });
            </script>
        @else
            <!-- Elegant Empty State -->
            <div class="flex flex-col items-center justify-center py-12 px-4 text-center border border-dashed border-neutral-200 rounded-2xl bg-white shadow-xs">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-[#01483A]/60 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z" />
                </svg>
                <p class="text-xs font-semibold text-neutral-500">{{ $emptyMessage }}</p>
                <p class="text-[10px] text-neutral-400 mt-0.5">Silakan kembali lagi nanti.</p>
            </div>
        @endif
    </div>
</div>
