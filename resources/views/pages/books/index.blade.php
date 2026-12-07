@php
    $publisher = $publisher ?? '';
@endphp
<x-layouts.app>
    <x-slot:title>
        @if ($isWelcome)
            Katalog Buku - UPA Perpustakaan Universitas Siliwangi
        @elseif ($publisher !== '')
            Penerbit "{{ $publisher }}" - UPA Perpustakaan Universitas Siliwangi
        @else
            Pencarian "{{ $q }}" - UPA Perpustakaan Universitas Siliwangi
        @endif
    </x-slot:title>

    <x-layouts.three-column>
        <div id="catalog-content-wrapper" class="flex flex-col gap-6">

            <!-- Compact Hero Search Gateway -->
            <div class="relative w-full rounded-2xl overflow-hidden shadow-md select-none bg-primary-950 p-6 md:p-8 text-white mb-2" 
                 style="background-image: url('{{ asset('assets/logos/hero-background.svg') }}'); background-size: cover; background-position: center;">
                <!-- Brand Tint Overlay -->
                <div class="absolute inset-0 bg-[#01483A]/80 backdrop-blur-[4px] z-0" aria-hidden="true"></div>
                
                <!-- Center Input Content -->
                <div class="relative z-10 max-w-xl mx-auto flex flex-col gap-4 text-center">
                    <div class="flex flex-col gap-1">
                        <h2 class="text-base md:text-xl font-extrabold text-white tracking-tight leading-tight">Pencarian Koleksi Perpustakaan</h2>
                        <p class="text-[10px] md:text-xs text-primary-100/90 font-medium">Cari koleksi buku cetak, referensi, e-jurnal, dan karya ilmiah.</p>
                    </div>
                    
                    <form action="{{ route('books.index') }}" method="GET" class="w-full">
                        <div class="flex items-center bg-white rounded-xl p-0.5 md:p-1 shadow-md border border-neutral-200/60 search-bar-wrapper">
                            <!-- Input -->
                            <input type="text" 
                                   name="q" 
                                   value="{{ $q }}"
                                   required
                                   autocomplete="off"
                                   aria-label="Cari buku, jurnal, dan karya ilmiah"
                                   placeholder="Cari judul, penulis, ISBN, atau kata kunci..." 
                                   class="flex-1 bg-transparent border-0 text-neutral-800 placeholder-neutral-400 text-xs md:text-sm font-semibold focus:outline-none focus:ring-0 py-1.5 md:py-2 px-3 md:px-4">
                            
                            <!-- Search CTA Button -->
                            <button type="submit" 
                                    class="px-3.5 md:px-5 py-2 bg-[#01483A] hover:bg-primary-700 active:bg-black text-white font-bold text-xs md:text-sm rounded-lg transition-all duration-150 flex items-center gap-1 shadow-sm cursor-pointer mr-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-primary-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                                <span>Cari</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Search Information & Filter Bar -->
            @if (!$isWelcome && !$isError)
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-neutral-200 pb-4">
                    <!-- Search Information -->
                    <div>
                        <h3 class="text-xs md:text-sm font-semibold text-neutral-500">
                            <span id="results-count" class="font-extrabold text-neutral-800">{{ $total }}</span> buku ditemukan
                        </h3>
                        <p class="text-[10px] md:text-xs text-neutral-400 mt-0.5">
                            @if ($publisher !== '')
                                Penerbit: <span class="font-bold text-[#147A63]">"{{ $publisher }}"</span>
                            @else
                                Kata kunci: <span class="font-bold text-[#147A63]">"{{ $q }}"</span>
                            @endif
                        </p>
                    </div>
                </div>
            @endif

            <!-- Main Content Container -->
            <div id="books-container">
                @if ($isWelcome)
                    <!-- Welcome State -->
                    <div class="flex flex-col items-center justify-center text-center py-16 px-4 bg-neutral-50/50 border border-dashed border-neutral-200 rounded-2xl w-full">
                        <div class="w-12 h-12 rounded-full bg-primary-50 text-[#01483A] flex items-center justify-center mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <h4 class="text-sm md:text-base font-extrabold text-neutral-800 tracking-tight">Jelajahi Koleksi Perpustakaan</h4>
                        <p class="text-xs md:text-sm text-neutral-500 mt-1 font-semibold max-w-md">Temukan buku cetak, karya ilmiah, skripsi, dan jurnal akademik. Silakan masukkan kata kunci pencarian Anda pada kotak input di atas.</p>
                    </div>
                @elseif ($isError)
                    <!-- Error State Component (Graceful Error Component) -->
                    <div class="flex flex-col items-center justify-center text-center py-16 px-4 bg-neutral-50/50 border border-dashed border-neutral-200 rounded-2xl w-full">
                        <div class="w-12 h-12 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <h4 class="text-sm md:text-base font-extrabold text-neutral-800 tracking-tight">Katalog sementara tidak dapat dimuat.</h4>
                        <p class="text-xs md:text-sm text-neutral-500 mt-1 font-semibold max-w-md">Koneksi ke sistem API SLiMS terganggu atau sedang dalam pemeliharaan. Silakan coba beberapa saat lagi.</p>
                        <button onclick="window.location.reload();" class="mt-4 px-4 py-2 bg-[#01483A] hover:bg-primary-700 text-white font-bold text-xs rounded-lg shadow-sm transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-primary-500 cursor-pointer">
                            Coba Lagi
                        </button>
                    </div>
                @elseif ($books->isEmpty())
                    <!-- Empty State -->
                    <div class="flex flex-col items-center justify-center text-center py-16 px-4 bg-neutral-50/50 border border-dashed border-neutral-200 rounded-2xl w-full">
                        <div class="w-12 h-12 rounded-full bg-neutral-100 text-neutral-400 flex items-center justify-center mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <h4 class="text-sm md:text-base font-extrabold text-neutral-800 tracking-tight">Buku Tidak Ditemukan</h4>
                        <p class="text-xs md:text-sm text-neutral-500 mt-1 font-semibold max-w-md">Kami tidak dapat menemukan buku dengan kata kunci "{{ $q }}". Silakan coba ejaan lain atau gunakan kata kunci umum.</p>
                        <a href="{{ route('home') }}" class="mt-4 px-4 py-2 bg-[#01483A] hover:bg-primary-700 text-white font-bold text-xs rounded-lg shadow-sm transition-colors duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-primary-500">Kembali ke Beranda</a>
                    </div>
                @else
                    <!-- SSR Grid Output -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 gap-4 w-full">
                        @foreach ($books as $book)
                            <x-ui.book-card 
                                :title="$book->title"
                                :author="$book->authorLine"
                                :category="$book->badgeLabel"
                                :badgeBg="$book->availabilityBadgeColor"
                                :coverImage="$book->localCoverUrl()"
                                :digilibUrl="$book->detailUrl"
                            />
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Pagination Section (SSR pagination) -->
            @if (!$isWelcome && !$isError && !$books->isEmpty())
                <div id="pagination-container">
                    @php
                        $totalPages = (int) ceil($total / $limit);
                        $range = 1; // numbers before/after current page
                    @endphp
                    @if ($totalPages > 1)
                        <nav class="flex items-center justify-center gap-1.5 mt-8 select-none" aria-label="Navigasi Halaman">
                            <!-- Previous Page -->
                            @if ($page > 1)
                                <a href="{{ route('books.index', ['q' => $q, 'publisher' => $publisher, 'page' => $page - 1]) }}" class="w-8 h-8 rounded-lg border border-neutral-200 bg-white flex items-center justify-center text-neutral-600 hover:border-primary-300 hover:text-primary-700 transition-all focus:outline-none" aria-label="Halaman Sebelumnya">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                                </a>
                            @else
                                <span class="w-8 h-8 rounded-lg border border-neutral-100 bg-neutral-50 flex items-center justify-center text-neutral-300 cursor-not-allowed" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                                </span>
                            @endif

                            <!-- First Page -->
                            @if ($page > $range + 1)
                                <a href="{{ route('books.index', ['q' => $q, 'publisher' => $publisher, 'page' => 1]) }}" class="w-8 h-8 rounded-lg border border-neutral-200 bg-white flex items-center justify-center text-neutral-600 hover:border-primary-300 hover:text-primary-700 text-xs font-bold transition-all focus:outline-none">1</a>
                                @if ($page > $range + 2)
                                    <span class="text-neutral-400 text-xs px-1" aria-hidden="true">...</span>
                                @endif
                            @endif

                            <!-- Surrounding Pages -->
                            @for ($i = max(1, $page - $range); $i <= min($totalPages, $page + $range); $i++)
                                @if ($i === $page)
                                    <span class="w-8 h-8 rounded-lg bg-[#01483A] text-white flex items-center justify-center text-xs font-bold shadow-sm" aria-current="page">{{ $i }}</span>
                                @else
                                    <a href="{{ route('books.index', ['q' => $q, 'publisher' => $publisher, 'page' => $i]) }}" class="w-8 h-8 rounded-lg border border-neutral-200 bg-white flex items-center justify-center text-neutral-600 hover:border-primary-300 hover:text-primary-700 text-xs font-bold transition-all focus:outline-none">{{ $i }}</a>
                                @endif
                            @endfor

                            <!-- Last Page -->
                            @if ($page < $totalPages - $range)
                                @if ($page < $totalPages - $range - 1)
                                    <span class="text-neutral-400 text-xs px-1" aria-hidden="true">...</span>
                                @endif
                                <a href="{{ route('books.index', ['q' => $q, 'publisher' => $publisher, 'page' => $totalPages]) }}" class="w-8 h-8 rounded-lg border border-neutral-200 bg-white flex items-center justify-center text-neutral-600 hover:border-primary-300 hover:text-primary-700 text-xs font-bold transition-all focus:outline-none">{{ $totalPages }}</a>
                            @endif

                            <!-- Next Page -->
                            @if ($page < $totalPages)
                                <a href="{{ route('books.index', ['q' => $q, 'publisher' => $publisher, 'page' => $page + 1]) }}" class="w-8 h-8 rounded-lg border border-neutral-200 bg-white flex items-center justify-center text-neutral-600 hover:border-primary-300 hover:text-primary-700 transition-all focus:outline-none" aria-label="Halaman Selanjutnya">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                                </a>
                            @else
                                <span class="w-8 h-8 rounded-lg border border-neutral-100 bg-neutral-50 flex items-center justify-center text-neutral-300 cursor-not-allowed" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                                </span>
                            @endif
                        </nav>
                    @endif
                </div>
            @endif
        </div>
    </x-layouts.three-column>
</x-layouts.app>
