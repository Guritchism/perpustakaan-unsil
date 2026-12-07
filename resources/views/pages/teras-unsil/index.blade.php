<x-layouts.app>
    <x-slot:title>
        Teras Unsil | UPA Perpustakaan Universitas Siliwangi
    </x-slot:title>

    <x-layouts.three-column>
        <div id="teras-unsil-content-wrapper" class="flex flex-col gap-5 md:gap-6">
            
            <!-- Hero Banner -->
            <x-ui.hero 
                title="Teras Unsil" 
                subtitle="Rubrik publikasi tulisan, esai, dan karya tulis ilmiah populer civitas akademika Universitas Siliwangi yang diterbitkan melalui kerja sama dengan Radar Tasikmalaya."
                image="assets/tentang/hero.png"
                eyebrow="Media Publikasi"
            />

            <!-- Tentang Teras Unsil -->
            <div class="bg-gradient-to-br from-[#F5FAF8] to-white border border-[#B8DDD3]/60 rounded-2xl p-6 md:p-8 shadow-sm">
                <div class="flex flex-col gap-3">
                    <div class="flex items-center gap-2">
                        <span class="w-1.5 h-4 bg-[#01483A] rounded-full"></span>
                        <span class="text-[10px] md:text-xs font-bold text-[#01483A] uppercase tracking-widest">Tentang Teras Unsil</span>
                    </div>
                    <h2 class="text-base md:text-lg font-bold text-neutral-900 tracking-tight">
                        Kolaborasi UPA Perpustakaan UNSIL & Radar Tasikmalaya
                    </h2>
                    <p class="text-xs md:text-sm text-neutral-600 leading-relaxed font-normal">
                        Teras Unsil merupakan rubrik khusus hasil kerja sama UPA Perpustakaan Universitas Siliwangi dengan Radar Tasikmalaya sebagai wadah bagi civitas akademika (dosen, tenaga kependidikan, mahasiswa, dan alumni) untuk mempublikasikan tulisan, esai, dan karya tulis ilmiah populer di media massa nasional/regional.
                    </p>
                </div>
            </div>

            <!-- Cara Mengirim Tulisan ke Teras Unsil -->
            <div class="bg-gradient-to-br from-[#F5FAF8] to-white border border-[#B8DDD3]/60 rounded-2xl p-5 md:p-6 shadow-sm flex flex-col gap-5 select-none">
                <!-- Header & Description -->
                <div class="flex flex-col gap-2">
                    <div class="flex items-center gap-2">
                        <span class="w-1.5 h-3.5 bg-[#01483A] rounded-full"></span>
                        <span class="text-[10px] md:text-xs font-bold text-[#01483A] uppercase tracking-widest">Cara Mengirim Tulisan</span>
                    </div>
                    <h2 class="text-sm md:text-base font-bold text-neutral-900 tracking-tight">
                        Panduan & Ketentuan Pengiriman Naskah
                    </h2>
                    <p class="text-xs text-neutral-600 leading-relaxed font-normal">
                        Teras Unsil menerima kontribusi tulisan, opini, esai, maupun wacana dari <strong>Dosen, Tenaga Kependidikan, Mahasiswa, dan Alumni Universitas Siliwangi</strong> untuk dipublikasikan pada media Radar Tasikmalaya.
                    </p>
                </div>

                <!-- 3-Column Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 border-t border-neutral-100 pt-5 text-xs">
                    <!-- Column 1: Persyaratan -->
                    <div class="flex flex-col gap-2.5">
                        <h3 class="font-bold text-[#01483A] uppercase tracking-wider text-[11px]">Persyaratan Penulisan</h3>
                        <ul class="text-neutral-600 space-y-2 leading-relaxed font-medium">
                            <li class="flex items-start gap-1.5">
                                <span class="text-[#01483A]">•</span>
                                <span>Panjang naskah 700 – 1000 kata.</span>
                            </li>
                            <li class="flex items-start gap-1.5">
                                <span class="text-[#01483A]">•</span>
                                <span>Times New Roman, 12 pt, 1.5 spasi.</span>
                            </li>
                            <li class="flex items-start gap-1.5">
                                <span class="text-[#01483A]">•</span>
                                <span>Format file Word (.doc / .docx).</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Column 2: Pengiriman -->
                    <div class="flex flex-col gap-2.5">
                        <h3 class="font-bold text-[#01483A] uppercase tracking-wider text-[11px]">Mekanisme Pengiriman</h3>
                        <ul class="text-neutral-600 space-y-2 leading-relaxed font-medium">
                            <li class="flex items-start gap-1.5">
                                <span class="text-[#01483A]">•</span>
                                <span>Maksimal hari Jumat pukul 15.30 WIB.</span>
                            </li>
                            <li class="flex items-start gap-1.5">
                                <span class="text-[#01483A]">•</span>
                                <span>Kirim naskah ke email: <a href="mailto:terasunsil.perpus@unsil.ac.id" class="text-[#01483A] font-bold hover:underline">terasunsil.perpus@unsil.ac.id</a></span>
                            </li>
                            <li class="flex items-start gap-1.5">
                                <span class="text-[#01483A]">•</span>
                                <span>Lampirkan foto close-up & biodata singkat.</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Column 3: Format File -->
                    <div class="flex flex-col gap-2.5">
                        <h3 class="font-bold text-[#01483A] uppercase tracking-wider text-[11px]">Format Penamaan File</h3>
                        <ul class="text-neutral-600 space-y-1.5 leading-relaxed font-medium">
                            <li class="flex items-center justify-between gap-2 border-b border-neutral-100/60 pb-1">
                                <span class="font-semibold text-neutral-800">Dosen</span>
                                <span class="text-[10px] text-[#01483A] bg-primary-50 px-1.5 py-0.5 rounded font-medium">dosen_terasunsil_judul_nama</span>
                            </li>
                            <li class="flex items-center justify-between gap-2 border-b border-neutral-100/60 pb-1">
                                <span class="font-semibold text-neutral-800">Tendik</span>
                                <span class="text-[10px] text-[#01483A] bg-primary-50 px-1.5 py-0.5 rounded font-medium">tendik_terasunsil_judul_nama</span>
                            </li>
                            <li class="flex items-center justify-between gap-2 border-b border-neutral-100/60 pb-1">
                                <span class="font-semibold text-neutral-800">Mahasiswa</span>
                                <span class="text-[10px] text-[#01483A] bg-primary-50 px-1.5 py-0.5 rounded font-medium">mahasiswa_terasunsil_judul_nama</span>
                            </li>
                            <li class="flex items-center justify-between gap-2">
                                <span class="font-semibold text-neutral-800">Alumni</span>
                                <span class="text-[10px] text-[#01483A] bg-primary-50 px-1.5 py-0.5 rounded font-medium">alumni_terasunsil_judul_nama</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Footer Catatan -->
                <div class="border-t border-neutral-100 pt-4">
                    <p class="text-[10px] md:text-[11px] text-neutral-500 w-full leading-relaxed">
                        <strong class="text-neutral-700">Catatan:</strong> Seluruh naskah melalui proses seleksi dan penyuntingan oleh tim redaksi sebelum diajukan ke media mitra. Pengiriman naskah tidak menjamin publikasi otomatis.
                    </p>
                </div>
            </div>


            <!-- Pencarian & Daftar Artikel -->
            <section aria-labelledby="koleksi-tulisan-heading" class="min-w-0 flex flex-col gap-5">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-neutral-100 pb-3">
                    <x-ui.section-header title="Daftar tulisan Teras Unsil" id="koleksi-tulisan-heading" />
                    
                    <!-- Search Input -->
                    <div class="w-full md:w-80">
                        <form action="{{ route('teras-unsil') }}" method="GET" class="relative">
                            <input type="text" 
                                   name="q" 
                                   value="{{ $q }}"
                                   placeholder="Cari judul, penulis..." 
                                   class="w-full bg-white border border-neutral-200 rounded-xl py-1.5 md:py-2 pl-3.5 pr-10 text-xs font-semibold focus:outline-none focus:border-primary-400 focus:ring-1 focus:ring-primary-400 transition-colors">
                            <button type="submit" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-[#01483A] transition-colors focus:outline-none" aria-label="Cari">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
                
                @if ($articles->count() > 0)
                    <!-- SSR Grid Output -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 w-full">
                        @foreach ($articles as $article)
                            <x-ui.teras-unsil-card :item="$article" />
                        @endforeach
                    </div>

                    <!-- Pagination Section -->
                    @if ($articles->hasPages())
                        <div id="pagination-container">
                            <nav class="flex items-center justify-center gap-1.5 mt-8 select-none" aria-label="Navigasi Halaman">
                                <!-- Previous Page -->
                                @if ($articles->onFirstPage())
                                    <span class="w-8 h-8 rounded-lg border border-neutral-100 bg-neutral-50 flex items-center justify-center text-neutral-300 cursor-not-allowed" aria-hidden="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                                    </span>
                                @else
                                    <a href="{{ $articles->previousPageUrl() }}" class="w-8 h-8 rounded-lg border border-neutral-200 bg-white flex items-center justify-center text-neutral-600 hover:border-primary-300 hover:text-primary-700 transition-all focus:outline-none" aria-label="Halaman Sebelumnya">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                                    </a>
                                @endif

                                <!-- Page Numbers -->
                                @foreach ($articles->getUrlRange(1, $articles->lastPage()) as $pageNumber => $url)
                                    @if ($pageNumber === $articles->currentPage())
                                        <span class="w-8 h-8 rounded-lg bg-[#01483A] text-white flex items-center justify-center text-xs font-bold shadow-sm" aria-current="page">{{ $pageNumber }}</span>
                                    @else
                                        <a href="{{ $url }}" class="w-8 h-8 rounded-lg border border-neutral-200 bg-white flex items-center justify-center text-neutral-600 hover:border-primary-300 hover:text-primary-700 text-xs font-bold transition-all focus:outline-none">{{ $pageNumber }}</a>
                                    @endif
                                @endforeach

                                <!-- Next Page -->
                                @if ($articles->hasMorePages())
                                    <a href="{{ $articles->nextPageUrl() }}" class="w-8 h-8 rounded-lg border border-neutral-200 bg-white flex items-center justify-center text-neutral-600 hover:border-primary-300 hover:text-primary-700 transition-all focus:outline-none" aria-label="Halaman Selanjutnya">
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
                    <!-- Elegant Empty State -->
                    <div class="flex flex-col items-center justify-center py-16 px-4 text-center border border-dashed border-neutral-200 rounded-2xl bg-white shadow-xs">
                        <span class="text-3xl mb-2" role="img" aria-label="Search Icon">🔍</span>
                        <p class="text-xs font-semibold text-neutral-500">Belum terdapat tulisan Teras Unsil yang sesuai.</p>
                        <p class="text-[10px] text-neutral-400 mt-0.5">Silakan gunakan kata kunci pencarian lain.</p>
                    </div>
                @endif
            </section>
        </div>
    </x-layouts.three-column>
</x-layouts.app>
