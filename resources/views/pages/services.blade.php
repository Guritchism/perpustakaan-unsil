<x-layouts.app>
    <x-slot:title>
        Layanan UPA Perpustakaan | UPA Perpustakaan Universitas Siliwangi
    </x-slot:title>

    <x-layouts.three-column>
        <div id="services-content-wrapper" class="flex flex-col gap-4 md:gap-5">
            
            <!-- Hero Banner -->
            <x-ui.hero 
                title="Layanan UPA Perpustakaan" 
                subtitle="Berbagai layanan informasi, koleksi, referensi, serta pendampingan akademik untuk mendukung kegiatan belajar, penelitian, dan pengabdian di Universitas Siliwangi."
                image="assets/tentang/hero.png"
                eyebrow="Profil Resmi"
            />

            <!-- Sistem Layanan Terbuka (Open Access) -->
            <section aria-labelledby="open-access-heading" class="min-w-0">
                <div class="bg-[#E5F2EE]/30 border border-[#B8DDD3] border-l-4 border-l-[#01483A] rounded-r-lg rounded-l p-5 shadow-sm">
                    <h2 id="open-access-heading" class="text-xs md:text-sm font-bold text-[#012F27] uppercase tracking-wider mb-1.5">Sistem Layanan Terbuka (Open Access)</h2>
                    <p class="text-xs md:text-sm text-[#01221D] leading-relaxed font-normal">
                        {{ $intro }}
                    </p>
                </div>
            </section>

            <!-- Layanan Utama -->
            <section aria-labelledby="layanan-utama-heading" class="min-w-0">
                <x-ui.section-header title="Layanan Perpustakaan" />
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                    @foreach($layanan_utama as $layanan)
                        <div class="bg-neutral-0 border border-neutral-200 rounded-lg p-5 shadow-sm hover:border-[#01483A]/40 hover:shadow-md hover:-translate-y-[2px] transition-all duration-300 flex flex-col justify-between gap-3">
                            <div>
                                <h3 class="text-xs md:text-sm font-bold text-neutral-800 mb-1 leading-tight">{{ $layanan['name'] }}</h3>
                                <p class="text-[11px] md:text-xs text-neutral-600 font-normal leading-relaxed mb-3">{{ $layanan['description'] }}</p>
                            </div>
                            <div class="flex pt-1">
                                <a href="#{{ $layanan['id'] }}" class="text-[10px] md:text-xs font-semibold text-primary-600 hover:text-primary-700 transition-colors flex items-center gap-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 rounded p-0.5">
                                    Lihat Detail
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- Detail Rincian Layanan -->
            <section aria-labelledby="rincian-layanan-heading" class="flex flex-col gap-4 min-w-0">
                <x-ui.section-header title="Rincian Detail Layanan" />
                
                @foreach($layanan_utama as $layanan)
                    <div id="{{ $layanan['id'] }}" class="bg-neutral-0 border border-neutral-200 rounded-lg p-5 shadow-sm scroll-mt-24 flex flex-col gap-4 min-w-0">
                        <!-- Header with Left Accent Line -->
                        <div class="border-l-4 border-[#01483A] pl-3 py-0.5">
                            <h3 class="text-xs md:text-sm font-bold text-neutral-800 uppercase tracking-wide">{{ $layanan['name'] }}</h3>
                        </div>

                        <p class="text-xs md:text-sm text-neutral-600 font-normal leading-relaxed">
                            {{ $layanan['long_description'] }}
                        </p>

                        <!-- Special Rincian: Layanan Referensi (Tujuan & Bentuk) -->
                        @if(isset($layanan['tujuan']))
                            <div class="mt-2 grid grid-cols-1 md:grid-cols-2 gap-5 border-t border-neutral-100 pt-4">
                                <div class="flex flex-col gap-2.5">
                                    <h4 class="text-xs font-bold text-[#01483A] tracking-tight uppercase">Tujuan Layanan</h4>
                                    <ul class="space-y-2">
                                        @foreach($layanan['tujuan'] as $tj)
                                            <li class="flex items-start gap-2 text-xs text-neutral-600 font-normal leading-relaxed">
                                                <span class="text-success shrink-0 font-bold">&#10003;</span>
                                                <span>{{ $tj }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="flex flex-col gap-2.5">
                                    <h4 class="text-xs font-bold text-[#01483A] tracking-tight uppercase">Bentuk Pelayanan</h4>
                                    <ul class="space-y-2">
                                        @foreach($layanan['bentuk_pelayanan'] as $bp)
                                            <li class="flex items-start gap-2 text-xs text-neutral-600 font-normal leading-relaxed">
                                                <span class="text-success shrink-0 font-bold">&#10003;</span>
                                                <span>{{ $bp }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        <!-- Special Rincian: Layanan Bebas Pustaka (Dua Card Kolom) -->
                        @if(isset($layanan['syarat']))
                            <div class="mt-2 flex flex-col md:flex-row gap-5 border-t border-neutral-100 pt-4">
                                <!-- Card 1: Persyaratan -->
                                <div class="flex-1 bg-neutral-50 rounded-lg p-4 border border-neutral-200 shadow-inner flex flex-col gap-3">
                                    <h4 class="text-xs font-bold text-[#01483A] tracking-tight uppercase">
                                        Syarat &amp; Ketentuan
                                    </h4>
                                    <ul class="space-y-2.5">
                                        @foreach($layanan['syarat'] as $sr)
                                            <li class="flex items-start gap-2 text-xs text-neutral-600 font-normal leading-relaxed">
                                                <span class="text-success shrink-0 font-bold">&#10003;</span>
                                                <span>{{ $sr }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <!-- Card 2: CD Files -->
                                <div class="flex-1 bg-neutral-50 rounded-lg p-4 border border-neutral-200 shadow-inner flex flex-col gap-3">
                                    <h4 class="text-xs font-bold text-[#01483A] tracking-tight uppercase">
                                        Berkas PDF Terpisah di CD
                                    </h4>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-3 gap-y-1.5">
                                        @foreach($layanan['dokumen_cd'] as $doc)
                                            <div class="flex items-center gap-2 text-xs text-neutral-600 font-normal leading-normal">
                                                <span class="text-success shrink-0 font-bold">&#10003;</span>
                                                <span>{{ $doc }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </section>

            <!-- Koleksi Digital -->
            <section aria-labelledby="koleksi-digital-heading" class="min-w-0">
                <x-ui.section-header title="Koleksi Digital" />
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                    @foreach($koleksi_digital as $kd)
                        <div class="bg-neutral-0 border border-neutral-200 rounded-lg p-5 shadow-sm hover:border-[#01483A]/40 hover:shadow-md hover:-translate-y-[2px] transition-all duration-300 flex flex-col justify-between gap-3">
                            <div>
                                <h3 class="text-xs md:text-sm font-bold text-neutral-800 mb-1 leading-tight">{{ $kd['name'] }}</h3>
                                <p class="text-[11px] md:text-xs text-neutral-600 font-normal leading-relaxed mb-4">{{ $kd['description'] }}</p>
                            </div>
                            <div class="pt-1 flex">
                                @if($kd['url'] !== '#')
                                    <a href="{{ $kd['url'] }}" @if(isset($kd['external']) && $kd['external']) target="_blank" rel="noopener noreferrer" @endif class="inline-flex items-center justify-center px-4 py-1.5 bg-[#01483A] hover:bg-[#013C31] text-white font-bold text-xs rounded hover:-translate-y-[1px] active:translate-y-0 transition-all duration-200 shadow-sm cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-primary-500">
                                        {{ (isset($kd['external']) && $kd['external']) ? 'Buka Portal' : 'Lihat Informasi' }}
                                    </a>
                                @else
                                    <a href="#layanan-bebas-pustaka" class="inline-flex items-center justify-center px-4 py-1.5 bg-[#01483A] hover:bg-[#013C31] text-white font-bold text-xs rounded hover:-translate-y-[1px] active:translate-y-0 transition-all duration-200 shadow-sm cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-primary-500">
                                        Informasi SIGITA
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- ⑥ Unduh Pedoman Layanan (Refactored to PDF Card) -->
            <section aria-labelledby="pedoman-heading" class="min-w-0">
                <x-ui.section-header title="Unduh Pedoman Layanan" />
                <x-ui.pdf-card 
                    title="Buku Pedoman Layanan UPA Perpustakaan"
                    description="Buka pratinjau atau unduh buku pedoman resmi penyelenggaraan layanan UPA Perpustakaan Universitas Siliwangi untuk memahami tata tertib, hak, kewajiban, dan rincian prosedur operasional standar pelayanan perpustakaan."
                    file="files/pedoman/PEDOMAN-LAYANAN-PERPUS-UNSIL-2023.pdf"
                    size="2.0 MB"
                    date="2023"
                />
            </section>

            <!-- ⑦ Tanya Jawab (FAQ) Accordion Section (Clean Trigger) -->
            <section aria-labelledby="faq-heading" class="min-w-0">
                <x-ui.section-header title="Tanya Jawab (FAQ)" />
                <div class="flex flex-col gap-3 min-w-0">
                    @foreach($faq as $index => $item)
                        <div class="faq-item bg-neutral-0 border border-neutral-200 rounded-lg overflow-hidden transition-all duration-200">
                            <!-- Trigger Button -->
                            <button type="button" class="w-full p-4 flex justify-between items-center text-left focus:outline-none group cursor-pointer focus-visible:ring-2 focus-visible:ring-[#01483A] focus-visible:ring-inset" onclick="toggleFaq({{ $index }})">
                                <span class="text-xs md:text-sm font-semibold text-neutral-800 group-hover:text-primary-700 transition-colors">
                                    {{ $item['question'] }}
                                </span>
                                <span class="faq-icon text-neutral-400 group-hover:text-primary-600 transition-transform duration-300 shrink-0 ml-4">
                                    <!-- Chevron SVG -->
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5 transform transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                                </span>
                            </button>
                            <!-- Panel Content -->
                            <div class="faq-panel max-h-0 overflow-hidden transition-all duration-300 ease-in-out bg-neutral-50/50">
                                <div class="p-4 border-t border-neutral-100 text-xs md:text-sm text-neutral-600 font-normal leading-relaxed">
                                    {{ $item['answer'] }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

        </div>

        <script>
            function toggleFaq(index) {
                const items = document.querySelectorAll('.faq-item');
                items.forEach((item, idx) => {
                    const panel = item.querySelector('.faq-panel');
                    const icon = item.querySelector('.faq-icon svg');
                    
                    if (idx === index) {
                        // Toggle this panel
                        if (panel.style.maxHeight) {
                            panel.style.maxHeight = null;
                            icon.classList.remove('rotate-180');
                            item.classList.remove('border-[#01483A]', 'ring-1', 'ring-[#01483A]/20');
                        } else {
                            panel.style.maxHeight = panel.scrollHeight + "px";
                            icon.classList.add('rotate-180');
                            item.classList.add('border-[#01483A]', 'ring-1', 'ring-[#01483A]/20');
                        }
                    } else {
                        // Close other panels
                        panel.style.maxHeight = null;
                        icon.classList.remove('rotate-180');
                        item.classList.remove('border-[#01483A]', 'ring-1', 'ring-[#01483A]/20');
                    }
                });
            }
        </script>
    </x-layouts.three-column>
</x-layouts.app>
