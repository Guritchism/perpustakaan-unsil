<x-layouts.app>
    <x-slot:title>
        SIGITA (Siliwangi Digital Pustaka) | UPA Perpustakaan Universitas Siliwangi
    </x-slot:title>

    <x-layouts.three-column>
        <div id="sigita-content-wrapper" class="flex flex-col gap-4 md:gap-5">
            
            <!-- Hero Banner -->
            <x-ui.hero 
                title="SIGITA (Siliwangi Digital Pustaka)" 
                subtitle="Layanan E-Book Perpustakaan Universitas Siliwangi yang menyediakan akses koleksi digital dan Silang Layan Koleksi antarlembaga untuk mendukung pembelajaran, penelitian, dan literasi digital."
                image="assets/tentang/hero.png"
                eyebrow="Koleksi Digital"
            />

            <!-- Tentang SIGITA -->
            <section aria-labelledby="about-sigita-heading" class="min-w-0">
                <x-ui.section-header title="Tentang SIGITA" />
                <div class="bg-primary-50 border border-primary-100 rounded-lg p-5 shadow-sm">
                    <p class="text-xs md:text-sm text-primary-900 leading-relaxed font-normal">
                        {{ $intro }}
                    </p>
                </div>
            </section>

            <!-- Unduh Aplikasi -->
            <section aria-labelledby="download-sigita-heading" class="min-w-0">
                <x-ui.section-header title="Unduh Aplikasi" />
                <div class="bg-neutral-0 border border-neutral-200 rounded-xl p-6 shadow-sm hover:border-primary-600/40 hover:shadow-md flex flex-col items-center text-center gap-4 min-w-0 card-hover-lift">
                    <div class="flex flex-col gap-1 items-center">
                        <!-- Smart Phone / Device Icon -->
                        <span class="p-3 rounded-full bg-primary-50 text-[#01483A] mb-2 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                        </span>
                        <h3 class="text-xs md:text-sm font-bold text-neutral-800 tracking-tight leading-tight">Download SIGITA</h3>
                        <p class="text-[11px] md:text-xs text-neutral-600 font-normal leading-relaxed">
                            Akses aplikasi resmi SIGITA melalui platform Kubuku.
                        </p>
                    </div>
                    <div class="pt-2 w-full max-w-xs">
                        <a href="{{ $download_url }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-[#01483A] hover:bg-[#013C31] text-white font-bold text-xs rounded shadow-sm cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-primary-500 external-link btn-interactive">
                            <span>Unduh Aplikasi</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                            </svg>
                        </a>
                    </div>
                </div>
            </section>

            <!-- Panduan Penggunaan -->
            <section aria-labelledby="guides-heading" class="flex flex-col gap-4 min-w-0">
                <x-ui.section-header title="Panduan Penggunaan" />
                <div class="flex flex-col gap-4 min-w-0">
                    @foreach($guides as $guide)
                        <x-ui.pdf-card 
                            :title="$guide['title']"
                            :description="$guide['description']"
                            :file="$guide['file']"
                            :size="$guide['size']"
                            :date="$guide['date']"
                        />
                    @endforeach
                </div>
            </section>

        </div>
    </x-layouts.three-column>
</x-layouts.app>
