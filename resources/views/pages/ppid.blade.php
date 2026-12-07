<x-layouts.app>
    <x-slot:title>
        PPID UPA Perpustakaan | UPA Perpustakaan Universitas Siliwangi
    </x-slot:title>

    <x-layouts.three-column>
        <div id="ppid-content-wrapper" class="flex flex-col gap-4 md:gap-5">
            
            <!-- Hero Banner -->
            <x-ui.hero 
                title="PPID Universitas Siliwangi" 
                subtitle="Layanan informasi publik yang transparan, akuntabel, dan mudah diakses sesuai Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik."
                image="assets/tentang/hero.png"
                eyebrow="Profil Resmi"
            />

            <!-- Tentang PPID -->
            <section aria-labelledby="ppid-info-heading" class="min-w-0">
                <div class="bg-[#E5F2EE]/30 border border-[#B8DDD3] border-l-4 border-l-[#01483A] rounded-r-lg rounded-l p-5 shadow-sm flex flex-col gap-2.5">
                    <h2 id="ppid-info-heading" class="text-xs md:text-sm font-bold text-[#012F27] uppercase tracking-wider">Komitmen Pelayanan Informasi Publik</h2>
                    <p class="text-xs md:text-sm text-[#01221D] leading-relaxed font-normal">
                        {{ $intro }}
                    </p>
                    <p class="text-xs md:text-sm text-[#01221D] leading-relaxed font-normal">
                        {{ $legal_basis }}
                    </p>
                </div>
            </section>

            <!-- Dasar Hukum & Regulasi -->
            <section aria-labelledby="legal-basis-heading" class="min-w-0">
                <x-ui.section-header title="Dasar Hukum & Regulasi" />
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($important_documents as $doc)
                        <div class="bg-neutral-0 border border-neutral-200 rounded-lg p-5 shadow-sm hover:border-[#01483A]/40 hover:shadow-md flex flex-col justify-between gap-4 min-w-0 card-hover-lift">
                            <div class="flex flex-col gap-2 min-w-0">
                                <div class="flex items-center gap-2 border-b border-neutral-100 pb-2">
                                    <span class="px-2 py-0.5 rounded text-[9px] font-bold bg-[#E5F2EE] text-[#01483A] uppercase tracking-wider">
                                        Regulasi
                                    </span>
                                </div>
                                <h3 class="text-xs md:text-sm font-bold text-neutral-800 leading-tight break-words">{{ $doc['title'] }}</h3>
                                <p class="text-[11px] md:text-xs text-neutral-600 font-normal leading-relaxed break-words">{{ $doc['description'] }}</p>
                            </div>
                            
                            <div class="flex pt-2 border-t border-neutral-100 items-center justify-end">
                                <a href="{{ $doc['url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-1.5 px-4 py-1.5 bg-[#01483A] hover:bg-[#013C31] text-white text-[10px] font-bold rounded shadow-xs cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-1 focus-visible:ring-primary-500 external-link btn-interactive">
                                    <span>Lihat Informasi</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- Layanan PPID -->
            <section aria-labelledby="layanan-ppid-heading" class="min-w-0">
                <x-ui.section-header title="Layanan Utama PPID" />
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($services as $service)
                        <div class="bg-neutral-0 border border-neutral-200 rounded-lg p-5 shadow-sm hover:border-[#01483A]/40 hover:shadow-md flex flex-col justify-between gap-3 min-w-0 card-hover-lift">
                            <div>
                                <div class="flex items-center gap-3 mb-2">
                                    <span class="p-2 rounded bg-primary-50 text-[#01483A] shrink-0">
                                        @if(str_contains($service['button_text'], 'Laporkan'))
                                            <!-- Shield Exclamation / Warning Icon -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                        @elseif(str_contains($service['button_text'], 'Ajukan'))
                                            <!-- Document Add / Edit Icon -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                        @else
                                            <!-- Document Search / Information Icon -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 21h7a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v11m0 5l4.879-4.879m0 0a3 3 0 104.243-4.242 3 3 0 00-4.243 4.242z" /></svg>
                                        @endif
                                    </span>
                                    <h3 class="text-xs md:text-sm font-bold text-neutral-800 leading-tight">{{ $service['title'] }}</h3>
                                </div>
                                <p class="text-[11px] md:text-xs text-neutral-600 font-normal leading-relaxed mb-4">
                                    {{ $service['description'] }}
                                </p>
                            </div>
                            <div class="pt-1 flex">
                                <a href="{{ $service['url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-1.5 px-4 py-1.5 bg-[#01483A] hover:bg-[#013C31] text-white font-bold text-xs rounded shadow-sm cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-primary-500 external-link btn-interactive">
                                    <span>{{ $service['button_text'] }}</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- Disclaimer -->
            <section aria-labelledby="disclaimer-heading" class="min-w-0">
                <div class="bg-amber-50/20 border border-amber-200 border-l-4 border-l-amber-500 rounded-r-lg rounded-l p-5 shadow-sm flex flex-col gap-2 min-w-0">
                    <h3 id="disclaimer-heading" class="text-xs md:text-sm font-bold text-amber-700 uppercase tracking-wider">Pemberitahuan / Disclaimer</h3>
                    <p class="text-xs md:text-sm text-neutral-700 font-normal leading-relaxed">
                        Seluruh layanan permohonan informasi publik, pengajuan keberatan, serta pengaduan diproses melalui website resmi PPID Universitas Siliwangi. Halaman ini berfungsi sebagai pusat informasi dan navigasi.
                    </p>
                </div>
            </section>

        </div>
    </x-layouts.three-column>
</x-layouts.app>
