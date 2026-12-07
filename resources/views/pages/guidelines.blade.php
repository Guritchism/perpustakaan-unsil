<x-layouts.app>
    <x-slot:title>
        Pedoman Perpustakaan | UPA Perpustakaan Universitas Siliwangi
    </x-slot:title>

    <x-layouts.three-column>
        <div id="guidelines-content-wrapper" class="flex flex-col gap-4 md:gap-5">
            
            <!-- Hero Banner -->
            <x-ui.hero 
                title="Pedoman Perpustakaan" 
                subtitle="Kumpulan pedoman, SOP, kebijakan, dan dokumen resmi UPA Perpustakaan Universitas Siliwangi yang dapat diakses dan diunduh oleh sivitas akademika."
                image="assets/tentang/hero.png"
                eyebrow="Profil Resmi"
            />

            <!-- Informasi Pedoman -->
            <section aria-labelledby="guidelines-info-heading" class="min-w-0">
                <div class="bg-[#E5F2EE]/30 border border-[#B8DDD3] border-l-4 border-l-[#01483A] rounded-r-lg rounded-l p-5 shadow-sm">
                    <h2 id="guidelines-info-heading" class="text-xs md:text-sm font-bold text-[#012F27] uppercase tracking-wider mb-1.5">Kebijakan &amp; Ketentuan Dokumen</h2>
                    <p class="text-xs md:text-sm text-[#01221D] leading-relaxed font-normal">
                        {{ $intro }}
                    </p>
                </div>
            </section>

            <!-- Kategori Pedoman -->
            <section aria-labelledby="kategori-heading" class="min-w-0">
                <x-ui.section-header title="Kategori Pedoman" />
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($kategori as $key => $name)
                        <a href="#kategori-{{ $key }}" class="bg-neutral-0 border border-neutral-200 rounded-lg p-4 shadow-sm hover:border-[#01483A]/40 hover:shadow-md hover:-translate-y-[2px] transition-all duration-300 flex items-center justify-between group cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-primary-500">
                            <span class="text-xs md:text-sm font-bold text-neutral-800 group-hover:text-primary-700 transition-colors">{{ $name }}</span>
                            <span class="text-neutral-400 group-hover:text-primary-600 transition-colors shrink-0 ml-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>

            <!-- Dokumen Penting -->
            <section aria-labelledby="featured-heading" class="min-w-0">
                <x-ui.section-header title="Dokumen Penting" />
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach($dokumen_penting as $doc)
                        <x-ui.pdf-card 
                            :title="$doc['title']"
                            :description="$doc['description']"
                            :file="$doc['file']"
                            :size="$doc['size']"
                            :date="$doc['date']"
                        />
                    @endforeach
                </div>
            </section>

            <!-- Daftar Dokumen per Kategori -->
            <section aria-labelledby="daftar-dokumen-heading" class="flex flex-col gap-6 min-w-0">
                <span id="daftar-dokumen-heading" class="sr-only">Daftar Dokumen Lengkap</span>
                
                @foreach($kategori as $key => $cat_name)
                    <div id="kategori-{{ $key }}" class="scroll-mt-24 min-w-0">
                        <x-ui.section-header :title="$cat_name" />
                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                            @foreach($dokumen_list[$key] as $doc)
                                <x-ui.pdf-card 
                                    :title="$doc['title']"
                                    :description="$doc['description']"
                                    :file="$doc['file']"
                                    :size="$doc['size']"
                                    :date="$doc['date']"
                                />
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </section>

            <!-- ⑥ Tanya Jawab (FAQ) Accordion Section (Optional render) -->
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
            @endif

        </div>

        @if(isset($faq) && count($faq) > 0)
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
    </x-layouts.three-column>
</x-layouts.app>
