<x-layouts.app>
    <x-slot:title>
        Repositori Universitas Siliwangi | UPA Perpustakaan Universitas Siliwangi
    </x-slot:title>

    <x-layouts.three-column>
        <div id="repository-content-wrapper" class="flex flex-col gap-4 md:gap-5">
            
            <!-- Hero Banner -->
            <x-ui.hero 
                title="Repositori Universitas Siliwangi" 
                subtitle="Layanan repositori institusi untuk publikasi dan penyimpanan karya ilmiah sivitas akademika Universitas Siliwangi."
                image="assets/tentang/hero.png"
                eyebrow="Koleksi Digital"
            />

            <!-- Tentang Repositori -->
            <section aria-labelledby="about-repository-heading" class="min-w-0">
                <x-ui.section-header title="Tentang Repositori" />
                <div class="bg-primary-50 border border-primary-100 rounded-lg p-5 shadow-sm">
                    <p class="text-xs md:text-sm text-primary-900 leading-relaxed font-normal">
                        {{ $intro }}
                    </p>
                </div>
            </section>

            <!-- Portal Repositori -->
            <section aria-labelledby="portal-repository-heading" class="min-w-0">
                <x-ui.section-header title="Portal Repositori" />
                <div class="bg-neutral-0 border border-neutral-200 rounded-xl p-5 shadow-sm hover:border-primary-600/40 hover:shadow-md flex flex-col md:flex-row gap-5 min-w-0 card-hover-lift">
                    <!-- Icon Column -->
                    <div class="p-3 rounded-lg bg-primary-50 text-[#01483A] shrink-0 w-12 h-12 flex items-center justify-center shadow-xs">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" /></svg>
                    </div>
                    
                    <!-- Info Column -->
                    <div class="flex-1 flex flex-col justify-between min-w-0 gap-4">
                        <div class="flex flex-col gap-1 min-w-0">
                            <h3 class="text-xs md:text-sm font-bold text-neutral-800 tracking-tight leading-tight">Portal Repositori Universitas Siliwangi</h3>
                            <ul class="space-y-1.5 mt-2">
                                <li class="flex items-start gap-2 text-[11px] md:text-xs text-neutral-600 font-normal leading-relaxed">
                                    <span class="text-success font-bold">&#10003;</span>
                                    <span>Menyimpan karya ilmiah mahasiswa secara terstruktur dan terindeks</span>
                                </li>
                                <li class="flex items-start gap-2 text-[11px] md:text-xs text-neutral-600 font-normal leading-relaxed">
                                    <span class="text-success font-bold">&#10003;</span>
                                    <span>Mendukung diseminasi hasil penelitian akademik sivitas akademika UNSIL</span>
                                </li>
                                <li class="flex items-start gap-2 text-[11px] md:text-xs text-neutral-600 font-normal leading-relaxed">
                                    <span class="text-success font-bold">&#10003;</span>
                                    <span>Akses dokumen penuh secara online secara luas bagi masyarakat</span>
                                </li>
                            </ul>
                        </div>
                        <div class="flex">
                            <a href="{{ $repository_url }}" @if(isset($external) && $external) target="_blank" rel="noopener noreferrer" @endif class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-[#01483A] hover:bg-[#013C31] text-white font-bold text-xs rounded shadow-sm cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-primary-500 external-link btn-interactive">
                                <span>Kunjungi Repositori</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Pedoman Unggah Tugas Akhir -->
            <section aria-labelledby="guides-heading" class="flex flex-col gap-4 min-w-0">
                <x-ui.section-header title="Pedoman Unggah Tugas Akhir" />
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
