@props([
    'books',
    'carouselId',
    'title',
    'subtitle',
    'viewAllUrl' => null,
    'emptyMessage' => 'Belum terdapat koleksi buku.'
])

@php
    $hasBooks = !empty($books) && (is_array($books) ? count($books) > 0 : $books->isNotEmpty());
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
        
        @if ($hasBooks)
            <!-- Navigation Chevrons -->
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

            <!-- Outer Carousel Container -->
            <div class="overflow-hidden py-2 px-0.5 w-full relative">
                <!-- Inner Sliding Track -->
                <div id="{{ $carouselId }}-carousel-track" class="flex gap-4 md:gap-6 w-full select-none">
                    @for ($i = 0; $i < 2; $i++)
                        @foreach ($books as $book)
                            <!-- Book Card -->
                            <div class="flex-shrink-0 w-[115px] sm:w-[145px] md:w-[170px] {{ $carouselId }}-slide">
                                <x-ui.book-card 
                                    :title="$book->title" 
                                    :author="$book->authorLine" 
                                    :category="$book->badgeLabel"
                                    :badgeBg="$book->availabilityBadgeColor"
                                    :coverImage="$book->localCoverUrl()" 
                                    :digilibUrl="$book->detailUrl"
                                    :loading="($i === 0 && $loop->index < 4) ? 'eager' : 'lazy'"
                                />
                            </div>
                        @endforeach
                    @endfor
                </div>
            </div>

            <script>
                document.addEventListener("turbo:load", function () {
                    const track = document.getElementById('{{ $carouselId }}-carousel-track');
                    const container = document.getElementById('{{ $carouselId }}-container');
                    const prevBtn = document.getElementById('{{ $carouselId }}-prev-btn');
                    const nextBtn = document.getElementById('{{ $carouselId }}-next-btn');
                    
                    if (!track || !container) return;

                    let autoScrollInterval;
                    const delay = 4000;
                    let isTransitioning = false;

                    function getStep() {
                        const firstCard = track.querySelector('.{{ $carouselId }}-slide');
                        if (!firstCard) return 194;
                        const cardWidth = firstCard.offsetWidth;
                        const gap = parseInt(window.getComputedStyle(track).gap) || 16;
                        return cardWidth + gap;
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
                <span class="text-3xl mb-2" role="img" aria-label="Book Icon">📚</span>
                <p class="text-xs font-semibold text-neutral-500">{{ $emptyMessage }}</p>
                <p class="text-[10px] text-neutral-400 mt-0.5">Silakan kembali lagi nanti.</p>
            </div>
        @endif
    </div>
</div>
