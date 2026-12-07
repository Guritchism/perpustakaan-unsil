@props([
    'items' => []
])

@if (empty($items) || count($items) === 0)
    <!-- Empty State -->
    <div class="bg-neutral-50 border border-neutral-200/50 rounded-xl p-6 shadow-sm select-none min-h-[180px] flex items-center justify-center w-full">
        <div class="flex flex-col items-center text-center max-w-sm px-4">
            <div class="w-10 h-10 rounded-full bg-primary-50 text-[#01483A] flex items-center justify-center mb-2.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5.5 w-5.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <span class="text-xs font-extrabold text-neutral-700">SINIAR sementara belum tersedia.</span>
            <span class="text-[10px] text-neutral-400 mt-1 mb-3.5 leading-relaxed">Anda tetap dapat menyaksikan rekaman video podcast menarik kami secara langsung di YouTube resmi.</span>
            <a href="https://www.youtube.com/@PerpustakaanUnsil" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 bg-[#01483A] hover:bg-primary-700 text-white rounded-lg text-[9.5px] md:text-[10.5px] font-extrabold transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#01483A]">
                <span>Kunjungi YouTube Kami</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                </svg>
            </a>
        </div>
    </div>
@else
    <div class="relative w-full flex flex-col group/carousel select-none">
        <!-- Left/Right Fade Gradients (Mobile only, pointer-events-none) -->
        <div class="absolute left-0 top-0 bottom-0 w-8 bg-gradient-to-r from-white to-transparent pointer-events-none z-10 md:hidden"></div>
        <div class="absolute right-0 top-0 bottom-0 w-8 bg-gradient-to-l from-white to-transparent pointer-events-none z-10 md:hidden"></div>

        <!-- Navigation controls overlay (Desktop only, hidden on mobile) -->
        <button id="podcast-prev-btn" onclick="document.getElementById('podcast-carousel-scroll').scrollBy({ left: -320, behavior: 'smooth' })" class="hidden md:flex absolute -left-4 top-[38%] -translate-y-1/2 z-10 w-8 h-8 rounded-full border border-neutral-200 bg-white/95 text-neutral-600 hover:text-primary-700 hover:border-primary-300 items-center justify-center transition-all duration-150 cursor-pointer shadow-xs focus:outline-none" aria-label="Geser ke kiri">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
        </button>
        <button id="podcast-next-btn" onclick="document.getElementById('podcast-carousel-scroll').scrollBy({ left: 320, behavior: 'smooth' })" class="hidden md:flex absolute -right-4 top-[38%] -translate-y-1/2 z-10 w-8 h-8 rounded-full border border-neutral-200 bg-white/95 text-neutral-600 hover:text-primary-700 hover:border-primary-300 items-center justify-center transition-all duration-150 cursor-pointer shadow-xs focus:outline-none" aria-label="Geser ke kanan">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </button>

        <!-- Horizontal Scroll Grid Wrapper -->
        <div id="podcast-carousel-scroll" class="flex flex-row overflow-x-auto snap-x snap-mandatory scrollbar-hide gap-5 md:gap-6 mt-1 py-1 px-0.5 w-full scroll-smooth">
            @foreach ($items as $item)
                <x-home.podcast-card :item="$item" :loading="$loop->first ? 'eager' : 'lazy'" />
            @endforeach
        </div>
    </div>

    <script>
        document.addEventListener("turbo:load", function () {
            const scroller = document.getElementById('podcast-carousel-scroll');
            const prevBtn = document.getElementById('podcast-prev-btn');
            const nextBtn = document.getElementById('podcast-next-btn');

            if (!scroller || !prevBtn || !nextBtn) return;

            function checkButtons() {
                const scrollLeft = scroller.scrollLeft;
                const scrollWidth = scroller.scrollWidth;
                const clientWidth = scroller.clientWidth;

                // Check prev button: hide if scrolled to the very left
                if (scrollLeft <= 5) {
                    prevBtn.classList.remove('md:flex');
                    prevBtn.classList.add('hidden');
                } else {
                    prevBtn.classList.add('md:flex');
                    prevBtn.classList.remove('hidden');
                }

                // Check next button: hide if scrolled to the very right
                if (scrollLeft + clientWidth >= scrollWidth - 5) {
                    nextBtn.classList.remove('md:flex');
                    nextBtn.classList.add('hidden');
                } else {
                    nextBtn.classList.add('md:flex');
                    nextBtn.classList.remove('hidden');
                }
            }

            // Listen to scroll events
            scroller.addEventListener('scroll', checkButtons);
            
            // Check immediately on load/resize
            setTimeout(checkButtons, 200);
            window.addEventListener('resize', checkButtons);
        });
    </script>
@endif
