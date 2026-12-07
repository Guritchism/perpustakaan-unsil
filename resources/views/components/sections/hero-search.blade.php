@inject('heroService', 'App\Services\HeroService')

@php
    $activeHero = $heroService->getActiveHero();
    $backgroundImage = asset('assets/logos/hero-background.svg');
    $title = $activeHero ? $activeHero->title : 'Selamat datang di Perpustakaan Universitas Siliwangi!';
    $subtitle = $activeHero ? $activeHero->subtitle : 'Semua yang anda butuhkan terkait perpustakaan Universitas Siliwangi, untuk mendukung pemustaka semua!';
    $searchPlaceholder = $activeHero ? $activeHero->search_placeholder : 'Cari judul, pengarang, atau ISBN…';

    $defaultStats = [
        [
            'value' => '5.000 +',
            'title' => 'Koleksi Buku',
            'icon' => 'book-open'
        ],
        [
            'value' => '5.000 +',
            'title' => 'Skripsi - Thesis',
            'icon' => 'academic-cap'
        ],
        [
            'value' => '5.000 +',
            'title' => 'E-Book',
            'icon' => 'computer-desktop'
        ],
        [
            'value' => '5.000 +',
            'title' => 'E-Jurnal',
            'icon' => 'globe-alt'
        ]
    ];

    $stats = $activeHero && $activeHero->statistics->where('is_active', true)->isNotEmpty()
        ? $activeHero->statistics->where('is_active', true)->all()
        : $defaultStats;
@endphp

<!-- Hero Section with Background and Tinted Overlay -->
<div class="relative w-full rounded-2xl overflow-hidden shadow-lg select-none min-h-[260px] md:min-h-[300px] flex items-center p-4.5 md:p-8 lg:p-10 text-white bg-primary-950" 
     style="background-image: url('{{ $backgroundImage }}'); background-size: cover; background-position: center;">
    
    <!-- Glassmorphic tinted overlay -->
    <div class="absolute inset-0 bg-[#01483A]/75 backdrop-blur-[5px] z-0" aria-hidden="true"></div>

    <!-- NPP Info Badge at top right (Desktop only) -->
    <div class="absolute hidden lg:flex z-20 items-center px-3 py-1 bg-white/10 hover:bg-white/15 backdrop-blur-[3px] rounded-full border border-white/15 select-none shadow-xs transition-colors duration-150"
         style="top: 16px; right: 16px;">
        <span class="text-[9px] md:text-xs font-bold text-white tracking-wide uppercase">NPP: 3278032D2014762</span>
    </div>

    <!-- Content (grid of 12 columns on desktop) -->
    <div class="relative z-10 w-full grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
        
        <!-- Left Side: Welcome Text & Search Gateway (col-span-7) -->
        <div class="lg:col-span-7 flex flex-col gap-4 md:gap-5 justify-center">
            <div class="flex flex-col gap-1.5">
                <!-- Mobile NPP Badge -->
                <div class="lg:hidden inline-flex self-start items-center px-2.5 py-0.5 mb-1 bg-white/15 backdrop-blur-[3px] rounded-full border border-white/15 select-none shadow-xs">
                    <span class="text-[9px] font-bold text-white tracking-wide uppercase">NPP: 3278032D2014762</span>
                </div>

                <h2 class="text-lg md:text-3xl font-extrabold text-white tracking-tight leading-tight drop-shadow-sm [text-wrap:balance]">
                    {{ $title }}
                </h2>
                <p class="text-[11px] md:text-sm text-primary-50/90 leading-relaxed font-medium max-w-xl">
                    {{ $subtitle }}
                </p>
            </div>

            <!-- Search Gateway Form -->
            <form action="{{ route('books.index') }}" method="GET" class="w-full">
                <!-- Search bar wrapper -->
                <div class="flex items-center bg-white rounded-xl p-0.5 md:p-1 shadow-md border border-neutral-200/60 search-bar-wrapper">
                    <!-- Search Input Box -->
                    <input type="text" 
                           name="q" 
                           required
                           autocomplete="off"
                           aria-label="Cari buku, jurnal, dan karya ilmiah"
                           placeholder="{{ $searchPlaceholder }}" 
                           class="flex-1 bg-transparent border-0 text-neutral-800 placeholder-neutral-400 text-xs md:text-sm font-semibold focus:outline-none focus:ring-0 py-1.5 md:py-2.5 px-3 md:px-4">
                    
                    <!-- Submit Button -->
                    <button type="submit" 
                            class="px-3.5 md:px-5 py-2 md:py-2.5 bg-[#01483A] hover:bg-primary-700 active:bg-black text-white font-bold text-xs md:text-sm rounded-lg transition-[background-color,transform] duration-150 flex items-center gap-1 shadow-sm cursor-pointer mr-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-primary-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 md:h-4 md:w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <span>Cari</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Right Side: 4 Stats Cards (Autoplay Marquee on Mobile, 2x2 Grid on Desktop) -->
        <div class="lg:col-span-5 w-full flex justify-center lg:justify-end overflow-hidden group/stats">
            
            <!-- Mobile Auto-scrolling Stats (visible only on mobile) -->
            <div class="flex lg:hidden overflow-hidden relative w-full">
                <!-- Left and Right Gradient Fades -->
                <div class="absolute left-0 top-0 bottom-0 w-8 bg-gradient-to-r from-[#01483A] to-transparent z-10 pointer-events-none"></div>
                <div class="absolute right-0 top-0 bottom-0 w-8 bg-gradient-to-l from-[#01483A] to-transparent z-10 pointer-events-none"></div>

                <div class="flex w-max pr-3 animate-stats-marquee gap-3 py-1 group-hover/stats:[animation-play-state:paused] group-active/stats:[animation-play-state:paused]">
                    @foreach($stats as $stat)
                        <div class="flex-shrink-0 w-[140px] snap-start bg-white rounded-xl p-2.5 flex items-center gap-2.5 shadow-md border border-white/10 select-none">
                            <div class="w-9 h-9 rounded-lg bg-[#01483A] text-white flex items-center justify-center flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    {!! \App\Enums\IconLibrary::tryFrom($stat['icon'] ?? '')?->getSvgPath() ?? \App\Enums\IconLibrary::BOOK_OPEN->getSvgPath() !!}
                                </svg>
                            </div>
                            <div class="flex flex-col leading-tight text-neutral-800">
                                <span class="text-xs font-extrabold">{{ $stat['value'] }}</span>
                                <span class="text-[8px] text-neutral-500 font-bold uppercase tracking-wider mt-0.5">{{ $stat['title'] }}</span>
                            </div>
                        </div>
                    @endforeach

                    <!-- Duplicated Items for Loop -->
                    @foreach($stats as $stat)
                        <div class="flex-shrink-0 w-[140px] snap-start bg-white rounded-xl p-2.5 flex items-center gap-2.5 shadow-md border border-white/10 select-none">
                            <div class="w-9 h-9 rounded-lg bg-[#01483A] text-white flex items-center justify-center flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    {!! \App\Enums\IconLibrary::tryFrom($stat['icon'] ?? '')?->getSvgPath() ?? \App\Enums\IconLibrary::BOOK_OPEN->getSvgPath() !!}
                                </svg>
                            </div>
                            <div class="flex flex-col leading-tight text-neutral-800">
                                <span class="text-xs font-extrabold">{{ $stat['value'] }}</span>
                                <span class="text-[8px] text-neutral-500 font-bold uppercase tracking-wider mt-0.5">{{ $stat['title'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Desktop/Tablet Standard Grid (hidden on mobile) -->
            <div class="hidden lg:grid lg:grid-cols-2 gap-3 w-full">
                @foreach($stats as $stat)
                    <div class="bg-white rounded-xl p-2.5 md:p-3 flex items-center gap-2.5 md:gap-3.5 shadow-md border border-white/10 select-none">
                        <div class="w-9 h-9 md:w-11 md:h-11 rounded-lg bg-[#01483A] text-white flex items-center justify-center flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5 md:h-5 md:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                {!! \App\Enums\IconLibrary::tryFrom($stat['icon'] ?? '')?->getSvgPath() ?? \App\Enums\IconLibrary::BOOK_OPEN->getSvgPath() !!}
                            </svg>
                        </div>
                        <div class="flex flex-col leading-tight text-neutral-800">
                            <span class="text-xs md:text-sm font-extrabold">{{ $stat['value'] }}</span>
                            <span class="text-[8px] md:text-[9px] text-neutral-500 font-bold uppercase tracking-wider mt-0.5">{{ $stat['title'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
