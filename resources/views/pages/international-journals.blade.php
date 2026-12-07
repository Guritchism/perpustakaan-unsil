<x-layouts.app>
    <x-slot:title>
        Jurnal Internasional | UPA Perpustakaan Universitas Siliwangi
    </x-slot:title>

    <x-layouts.three-column>
        <div id="journals-content-wrapper" class="flex flex-col gap-4 md:gap-5">
            
            <!-- Hero Banner -->
            <x-ui.hero 
                title="Jurnal Internasional" 
                subtitle="Akses berbagai database jurnal internasional yang disediakan UPA Perpustakaan Universitas Siliwangi untuk mendukung kegiatan pembelajaran, penelitian, dan publikasi ilmiah."
                image="assets/tentang/hero.png"
                eyebrow="Koleksi Digital"
            />

            <!-- Informasi Layanan -->
            <section aria-labelledby="journals-info-heading" class="min-w-0">
                <div class="bg-[#E5F2EE]/30 border border-[#B8DDD3] border-l-4 border-l-[#01483A] rounded-r-lg rounded-l p-5 shadow-sm">
                    <h2 id="journals-info-heading" class="text-xs md:text-sm font-bold text-[#012F27] uppercase tracking-wider mb-1.5">Layanan Akses Database Jurnal</h2>
                    <p class="text-xs md:text-sm text-[#01221D] leading-relaxed font-normal">
                        {{ $intro }}
                    </p>
                </div>
            </section>

            <!-- Database yang Tersedia -->
            <section aria-labelledby="databases-heading" class="min-w-0">
                <x-ui.section-header title="Pangkalan Data Jurnal yang Tersedia" />
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($databases as $db)
                        <div class="bg-neutral-0 border border-neutral-200 rounded-lg p-5 shadow-sm hover:border-[#01483A]/40 hover:shadow-md flex flex-col justify-between gap-4 min-w-0 card-hover-lift">
                            <div>
                                <div class="flex items-center gap-3 mb-3 border-b border-neutral-100 pb-3">
                                    <span class="p-2 rounded bg-primary-50 text-[#01483A] shrink-0">
                                        @if($db['icon'] === 'academic-cap')
                                            <!-- Academic Cap Icon -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" /></svg>
                                        @else
                                            <!-- Document Text Icon -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                        @endif
                                    </span>
                                    <h3 class="text-xs md:text-sm font-bold text-neutral-800 leading-tight">{{ $db['name'] }}</h3>
                                </div>
                                <p class="text-[11px] md:text-xs text-neutral-700 font-normal leading-relaxed mb-4">
                                    {{ $db['description'] }}
                                </p>
                                
                                <div class="space-y-2 border-t border-neutral-100 pt-3">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="text-[10px] font-bold text-[#01483A] uppercase tracking-wider">Bidang Keilmuan</span>
                                        <span class="text-[11px] text-neutral-600 font-normal leading-relaxed">{{ $db['scope'] }}</span>
                                    </div>
                                    <div class="flex flex-col gap-0.5">
                                        <span class="text-[10px] font-bold text-[#01483A] uppercase tracking-wider">Manfaat Utama</span>
                                        <span class="text-[11px] text-neutral-600 font-normal leading-relaxed">{{ $db['benefit'] }}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="pt-2 flex">
                                <a href="{{ $db['url'] }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-[#01483A] hover:bg-[#013C31] text-white font-bold text-xs rounded shadow-sm cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-primary-500 external-link btn-interactive">
                                    <span>Kunjungi Website</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- Sebelum Mengakses -->
            <section aria-labelledby="before-access-heading" class="min-w-0">
                <div class="bg-amber-50/20 border border-amber-200 border-l-4 border-l-amber-500 rounded-r-lg rounded-l p-5 shadow-sm min-w-0">
                    <h3 id="before-access-heading" class="text-xs md:text-sm font-bold text-amber-700 uppercase tracking-wider mb-1">Sebelum Mengakses</h3>
                    <p class="text-xs md:text-sm text-neutral-700 font-normal leading-relaxed">
                        Sebelum menggunakan database jurnal internasional, silakan baca pedoman akses terlebih dahulu agar proses login dan penggunaan berjalan dengan benar.
                    </p>
                </div>
            </section>

            <!-- Panduan Akses -->
            <section aria-labelledby="guides-heading" class="flex flex-col gap-4 min-w-0">
                <x-ui.section-header title="Panduan &amp; Pedoman Akses" />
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

            <!-- ⑥ FAQ Accordion Section (Only rendered if faq is not empty) -->
            @if(isset($faq) && count($faq) > 0)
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
            @endif

        </div>
    </x-layouts.three-column>
</x-layouts.app>
