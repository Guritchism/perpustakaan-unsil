<x-layouts.app>
    <x-slot:title>
        Unsil Library Publisher | UPA Perpustakaan Universitas Siliwangi
    </x-slot:title>

    <x-layouts.three-column>
        <!-- JSON-LD Organization/Publisher Schema -->
        <script type="application/ld+json">
        {
          "@@context": "https://schema.org",
          "@@type": "Organization",
          "name": "UNSIL LIBRARY PUBLISHER",
          "url": "{{ route('publisher.unsil') }}",
          "parentOrganization": {
            "@@type": "EducationalOrganization",
            "name": "Universitas Siliwangi",
            "url": "https://unsil.ac.id"
          }
        }
        </script>

        <div id="publisher-content-wrapper" class="flex flex-col gap-5 md:gap-6">
            
            <!-- Hero Banner -->
            <x-ui.hero 
                title="Unsil Library Publisher" 
                subtitle="Koleksi buku terbitan UNSIL LIBRARY PUBLISHER sebagai media publikasi karya dosen dan civitas akademika Universitas Siliwangi."
                image="assets/tentang/hero.png"
                eyebrow="Publikasi Ilmiah"
            />

            <!-- Tentang & Statistik -->
            <div class="bg-gradient-to-br from-[#F5FAF8] to-white border border-[#B8DDD3]/60 rounded-2xl p-6 md:p-8 shadow-sm">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8 items-center">
                    
                    <!-- Tentang Box (col-span-2) -->
                    <div class="lg:col-span-2 flex flex-col gap-3 pb-6 lg:pb-0 border-b border-[#B8DDD3]/40 lg:border-b-0 lg:border-r lg:pr-8">
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-4 bg-[#01483A] rounded-full"></span>
                            <span class="text-[10px] md:text-xs font-bold text-[#01483A] uppercase tracking-widest">Profil Penerbit</span>
                        </div>
                        <h2 class="text-base md:text-lg font-bold text-neutral-900 tracking-tight">
                            Tentang Unsil Library Publisher
                        </h2>
                        <p class="text-xs md:text-sm text-neutral-600 leading-relaxed font-normal">
                            {{ $intro }}
                        </p>
                    </div>

                    <!-- Statistik Showcase (col-span-1) -->
                    <div class="lg:col-span-1 pt-6 lg:pt-0 lg:pl-8 flex flex-col justify-center items-center text-center relative overflow-hidden group">
                        <!-- Subtle background watermark icon -->
                        <div class="absolute -right-4 -bottom-4 opacity-10 text-[#01483A] pointer-events-none transition-transform group-hover:scale-110 duration-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        
                        <div class="relative z-10 flex flex-col items-center">
                            <span class="text-4xl md:text-5xl font-black text-[#01483A] tracking-tight transition-transform group-hover:scale-105 duration-300">
                                {{ $totalBooks }}
                            </span>
                            <span class="text-xs font-bold text-neutral-800 uppercase tracking-wider mt-2">
                                Buku Telah Diterbitkan
                            </span>
                            <p class="text-[10px] text-neutral-400 font-medium tracking-wide mt-1">
                                KARYA CIVITAS ACADEMIKA UNSIL
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Koleksi Buku -->
            <section aria-labelledby="koleksi-buku-heading" class="min-w-0 flex flex-col gap-4">
                <x-ui.section-header title="Koleksi Buku" />
                
                @if (count($books) > 0)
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

                    <!-- Pagination Section -->
                    @if ($totalPages > 1)
                        @php
                            $range = 1; // numbers before/after current page
                        @endphp
                        <div id="pagination-container">
                            <nav class="flex items-center justify-center gap-1.5 mt-8 select-none" aria-label="Navigasi Halaman">
                                <!-- Previous Page -->
                                @if ($page > 1)
                                    <a href="{{ route('publisher.unsil', ['page' => $page - 1]) }}" class="w-8 h-8 rounded-lg border border-neutral-200 bg-white flex items-center justify-center text-neutral-600 hover:border-primary-300 hover:text-primary-700 transition-all focus:outline-none" aria-label="Halaman Sebelumnya">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                                    </a>
                                @else
                                    <span class="w-8 h-8 rounded-lg border border-neutral-100 bg-neutral-50 flex items-center justify-center text-neutral-300 cursor-not-allowed" aria-hidden="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                                    </span>
                                @endif

                                <!-- First Page -->
                                @if ($page > $range + 1)
                                    <a href="{{ route('publisher.unsil', ['page' => 1]) }}" class="w-8 h-8 rounded-lg border border-neutral-200 bg-white flex items-center justify-center text-neutral-600 hover:border-primary-300 hover:text-primary-700 text-xs font-bold transition-all focus:outline-none">1</a>
                                    @if ($page > $range + 2)
                                        <span class="text-neutral-400 text-xs px-1" aria-hidden="true">...</span>
                                    @endif
                                @endif

                                <!-- Surrounding Pages -->
                                @for ($i = max(1, $page - $range); $i <= min($totalPages, $page + $range); $i++)
                                    @if ($i === $page)
                                        <span class="w-8 h-8 rounded-lg bg-[#01483A] text-white flex items-center justify-center text-xs font-bold shadow-sm" aria-current="page">{{ $i }}</span>
                                    @else
                                        <a href="{{ route('publisher.unsil', ['page' => $i]) }}" class="w-8 h-8 rounded-lg border border-neutral-200 bg-white flex items-center justify-center text-neutral-600 hover:border-primary-300 hover:text-primary-700 text-xs font-bold transition-all focus:outline-none">{{ $i }}</a>
                                    @endif
                                @endfor

                                <!-- Last Page -->
                                @if ($page < $totalPages - $range)
                                    @if ($page < $totalPages - $range - 1)
                                        <span class="text-neutral-400 text-xs px-1" aria-hidden="true">...</span>
                                    @endif
                                    <a href="{{ route('publisher.unsil', ['page' => $totalPages]) }}" class="w-8 h-8 rounded-lg border border-neutral-200 bg-white flex items-center justify-center text-neutral-600 hover:border-primary-300 hover:text-primary-700 text-xs font-bold transition-all focus:outline-none">{{ $totalPages }}</a>
                                @endif

                                <!-- Next Page -->
                                @if ($page < $totalPages)
                                    <a href="{{ route('publisher.unsil', ['page' => $page + 1]) }}" class="w-8 h-8 rounded-lg border border-neutral-200 bg-white flex items-center justify-center text-neutral-600 hover:border-primary-300 hover:text-primary-700 transition-all focus:outline-none" aria-label="Halaman Selanjutnya">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                                    </a>
                                @else
                                    <span class="w-8 h-8 rounded-lg border border-neutral-100 bg-neutral-50 flex items-center justify-center text-neutral-300 cursor-not-allowed" aria-hidden="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                                    </span>
                                @endif
                            </nav>
                        </div>
                    @endif
                @else
                    <!-- Elegant Empty State (Card Putih Sederhana) -->
                    <div class="flex flex-col items-center justify-center py-12 px-4 text-center border border-dashed border-neutral-200 rounded-2xl bg-white shadow-xs">
                        <span class="text-3xl mb-2" role="img" aria-label="Book Icon">📚</span>
                        <p class="text-xs font-semibold text-neutral-500">Belum terdapat koleksi UNSIL LIBRARY PUBLISHER.</p>
                        <p class="text-[10px] text-neutral-400 mt-0.5">Silakan kembali lagi nanti.</p>
                    </div>
                @endif
            </section>
        </div>
    </x-layouts.three-column>
</x-layouts.app>
