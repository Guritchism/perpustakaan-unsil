<x-layouts.app>
    <x-slot:title>
        Keanggotaan Perpustakaan | UPA Perpustakaan Universitas Siliwangi
    </x-slot:title>

    <x-layouts.three-column>
        <div id="membership-content-wrapper" class="flex flex-col gap-4 md:gap-5">
            
            <!-- Hero Banner -->
            <x-ui.hero 
                title="Keanggotaan Perpustakaan" 
                subtitle="Informasi mengenai persyaratan, hak, kewajiban, tata tertib, dan layanan keanggotaan UPA Perpustakaan Universitas Siliwangi."
                image="assets/tentang/hero.png"
                eyebrow="Profil Resmi"
            />

            <!-- Informasi Keanggotaan -->
            <section aria-labelledby="membership-info-heading" class="min-w-0">
                <div class="bg-[#E5F2EE]/30 border border-[#B8DDD3] border-l-4 border-l-[#01483A] rounded-r-lg rounded-l p-5 shadow-sm">
                    <h2 id="membership-info-heading" class="text-xs md:text-sm font-bold text-[#012F27] uppercase tracking-wider mb-1.5">Informasi Umum Keanggotaan</h2>
                    <p class="text-xs md:text-sm text-[#01221D] leading-relaxed font-normal">
                        {{ $intro }}
                    </p>
                </div>
            </section>



            <!-- Persyaratan & Alur Aktivasi -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-5 min-w-0">
                
                <!-- Persyaratan Card -->
                <section aria-labelledby="persyaratan-heading" class="min-w-0">
                    <x-ui.section-header title="Persyaratan Anggota" />
                    <div class="bg-neutral-0 border border-neutral-200 rounded-lg p-5 shadow-sm flex flex-col gap-3 min-w-0 h-[calc(100%-2rem)]">
                        <h3 id="persyaratan-heading" class="sr-only">Daftar Persyaratan</h3>
                        <ul class="space-y-3">
                            @foreach($requirements as $req)
                                <li class="flex items-start gap-2 text-xs md:text-sm text-neutral-600 font-normal leading-relaxed">
                                    <span class="text-success shrink-0 font-bold">&#10003;</span>
                                    <span>{{ $req }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </section>

                <!-- Alur Aktivasi Timeline -->
                <section aria-labelledby="alur-heading" class="min-w-0">
                    <x-ui.section-header title="Alur Aktivasi Keanggotaan" />
                    <div class="bg-neutral-0 border border-neutral-200 rounded-lg p-5 shadow-sm min-w-0 h-[calc(100%-2rem)]">
                        <h3 id="alur-heading" class="sr-only">Tahapan Alur Aktivasi</h3>
                        <div class="relative border-l-2 border-primary-100 ml-3 md:ml-4 space-y-5 min-w-0">
                            @foreach($activation_flow as $step)
                                <div class="relative pl-6 md:pl-8 min-w-0">
                                    <!-- Marker -->
                                    <div class="absolute -left-[9px] top-1 h-3.5 w-3.5 rounded-full bg-primary-300 border-4 border-white"></div>
                                    
                                    <div class="flex items-center gap-2 mb-0.5 min-w-0">
                                        <!-- Step Badge -->
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-primary-50 text-primary-700 shrink-0">
                                            {{ $step['step'] }}
                                        </span>
                                        <!-- Title -->
                                        <h4 class="text-xs md:text-sm font-semibold text-neutral-800 break-words whitespace-normal leading-tight">{{ $step['title'] }}</h4>
                                    </div>
                                    <!-- Description -->
                                    <p class="text-[11px] md:text-xs text-neutral-600 font-normal leading-relaxed break-words whitespace-normal">
                                        {{ $step['description'] }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>

            </div>

            <!-- Hak & Kewajiban -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-5 min-w-0">
                
                <!-- Hak Card -->
                <section aria-labelledby="hak-heading" class="min-w-0">
                    <x-ui.section-header title="Hak Anggota" />
                    <div class="bg-neutral-0 border border-neutral-200 border-l-4 border-l-[#01483A] rounded-r-lg rounded-l p-5 shadow-sm min-w-0 h-[calc(100%-2rem)]">
                        <h3 id="hak-heading" class="sr-only">Daftar Hak Anggota</h3>
                        <ul class="space-y-3">
                            @foreach($rights as $right)
                                <li class="flex items-start gap-2.5 text-xs md:text-sm text-neutral-600 font-normal leading-relaxed">
                                    <span class="text-success shrink-0 font-bold">&#10003;</span>
                                    <span>{{ $right }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </section>

                <!-- Kewajiban Card -->
                <section aria-labelledby="kewajiban-heading" class="min-w-0">
                    <x-ui.section-header title="Kewajiban Anggota" />
                    <div class="bg-neutral-0 border border-neutral-200 border-l-4 border-l-[#01483A] rounded-r-lg rounded-l p-5 shadow-sm min-w-0 h-[calc(100%-2rem)]">
                        <h3 id="kewajiban-heading" class="sr-only">Daftar Kewajiban Anggota</h3>
                        <ul class="space-y-3">
                            @foreach($obligations as $obligation)
                                <li class="flex items-start gap-2.5 text-xs md:text-sm text-neutral-600 font-normal leading-relaxed">
                                    <span class="text-success shrink-0 font-bold">&#10003;</span>
                                    <span>{{ $obligation }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </section>

            </div>

            <!-- ⑥ Tata Tertib (Two Columns: Larangan vs Sanksi) -->
            <section aria-labelledby="tata-tertib-heading" class="min-w-0">
                <x-ui.section-header title="Tata Tertib Perpustakaan" />
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-5 min-w-0">
                    
                    <!-- Larangan Card (Warning Tint) -->
                    <div class="bg-red-50/20 border border-red-200 border-l-4 border-l-danger rounded-r-lg rounded-l p-5 shadow-sm flex flex-col gap-3 min-w-0">
                        <h3 class="text-xs md:text-sm font-bold text-danger uppercase tracking-wider">Larangan Utama</h3>
                        <ul class="space-y-3">
                            @foreach($regulations['larangan'] as $item)
                                <li class="flex items-start gap-2 text-xs md:text-sm text-neutral-600 font-normal leading-relaxed">
                                    <span class="text-danger shrink-0 font-bold">&times;</span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Sanksi Card (Danger Tint) -->
                    <div class="bg-amber-50/20 border border-amber-200 border-l-4 border-l-amber-500 rounded-r-lg rounded-l p-5 shadow-sm flex flex-col gap-3 min-w-0">
                        <h3 class="text-xs md:text-sm font-bold text-amber-700 uppercase tracking-wider">Sanksi Pelanggaran</h3>
                        <ul class="space-y-3">
                            @foreach($regulations['sanksi'] as $item)
                                <li class="flex items-start gap-2 text-xs md:text-sm text-neutral-600 font-normal leading-relaxed">
                                    <span class="text-amber-500 shrink-0 font-bold">&#9888;</span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                </div>
            </section>

            <!-- ⑦ Dokumen Pendukung -->
            @if(count($documents) > 0)
                <section aria-labelledby="documents-heading" class="min-w-0">
                    <x-ui.section-header title="Dokumen Pendukung" />
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($documents as $doc)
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
            @endif

            <!-- ⑧ Tanya Jawab (FAQ) Accordion Section (Optional render) -->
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
