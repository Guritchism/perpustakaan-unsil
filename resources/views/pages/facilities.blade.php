<x-layouts.app>
    <x-slot:title>
        Fasilitas UPA Perpustakaan | UPA Perpustakaan Universitas Siliwangi
    </x-slot:title>

    <x-layouts.three-column>
        <div id="facilities-content-wrapper" class="flex flex-col gap-4 md:gap-5">
            
            <!-- Hero Banner -->
            <x-ui.hero 
                title="Fasilitas UPA Perpustakaan" 
                subtitle="Berbagai fasilitas yang mendukung kenyamanan belajar, penelitian, literasi, dan aktivitas akademik sivitas Universitas Siliwangi."
                image="assets/tentang/hero.png"
                eyebrow="Profil Resmi"
            />

            <!-- Informasi Umum -->
            <section aria-labelledby="facilities-info-heading" class="min-w-0">
                <div class="bg-[#E5F2EE]/30 border border-[#B8DDD3] border-l-4 border-l-[#01483A] rounded-r-lg rounded-l p-5 shadow-sm">
                    <h2 id="facilities-info-heading" class="text-xs md:text-sm font-bold text-[#012F27] uppercase tracking-wider mb-1.5">Sarana &amp; Prasarana</h2>
                    <p class="text-xs md:text-sm text-[#01221D] leading-relaxed font-normal">
                        {{ $intro }}
                    </p>
                </div>
            </section>

            <!-- Daftar Fasilitas Utama -->
            <section aria-labelledby="daftar-fasilitas-heading" class="flex flex-col gap-4 min-w-0">
                <x-ui.section-header title="Daftar Fasilitas Utama" />
                @foreach($facilities as $key => $facility)
                    <div id="facility-{{ $facility->slug }}" class="scroll-mt-24 min-w-0">
                        <x-ui.facility-card 
                            :name="$facility->name"
                            :description="$facility->description"
                            :image="$facility->image_url"
                            :location="$facility->location"
                            :capacity="$facility->capacity"
                        />
                    </div>
                @endforeach
            </section>

            <!-- Galeri Fasilitas -->
            <section aria-labelledby="galeri-heading" class="min-w-0">
                <x-ui.section-header title="Galeri Foto Fasilitas" />
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
                    @foreach($gallery as $photo)
                        <button type="button" onclick="openLightbox('{{ $photo->image_url }}', '{{ $photo->caption }}')" class="group relative aspect-video bg-neutral-100 rounded-xl overflow-hidden shadow-xs border border-neutral-200 cursor-pointer text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-primary-500">
                            <img src="{{ $photo->image_url }}" alt="{{ $photo->caption }}" width="1600" height="1067" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300 aspect-video">
                            <!-- Overlay Hover -->
                            <div class="absolute inset-0 bg-[#01483A]/30 opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex items-center justify-center">
                                <span class="text-white text-xs font-bold bg-[#01483A]/80 px-2.5 py-1 rounded-full shadow-sm">Perbesar</span>
                            </div>
                        </button>
                    @endforeach
                </div>
            </section>
 
            <!-- ⑦ Tanya Jawab (FAQ) Accordion Section (Optional render) -->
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

    </x-layouts.three-column>

    <!-- Reusable Vanilla JS Lightbox Modal (Identical to About Page, Outside three-column grid) -->
    <div id="lightbox" class="fixed inset-0 z-50 bg-black/85 backdrop-blur-[2px] opacity-0 pointer-events-none transition-opacity duration-250 flex items-center justify-center p-4 sm:p-8">
        <!-- Close Button -->
        <button onclick="closeLightbox()" class="absolute top-4 right-4 sm:top-6 sm:right-6 text-white/80 hover:text-white bg-black/50 hover:bg-black/80 rounded-full p-2 transition-all cursor-pointer" aria-label="Tutup">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
        
        <div class="relative w-full max-w-5xl max-h-full flex flex-col items-center">
            <img id="lightbox-img" src="" alt="Zoomed image" class="max-w-full max-h-[85vh] object-contain rounded-md shadow-2xl scale-95 transition-transform duration-300">
            <p id="lightbox-caption" class="text-white/90 text-sm font-medium mt-4 text-center"></p>
        </div>
    </div>

    <script>
        function openLightbox(src, caption) {
            const lightbox = document.getElementById('lightbox');
            const img = document.getElementById('lightbox-img');
            const cap = document.getElementById('lightbox-caption');
            
            img.src = src;
            img.alt = caption;
            cap.textContent = caption;
            
            // Show modal
            lightbox.classList.remove('opacity-0', 'pointer-events-none');
            lightbox.classList.add('opacity-100');
            
            // Trigger animation
            setTimeout(() => {
                img.classList.remove('scale-95');
                img.classList.add('scale-100');
            }, 50);
            
            // Prevent body scroll
            document.body.style.overflow = 'hidden';
        }
        
        function closeLightbox() {
            const lightbox = document.getElementById('lightbox');
            const img = document.getElementById('lightbox-img');
            
            // Hide modal
            lightbox.classList.add('opacity-0', 'pointer-events-none');
            lightbox.classList.remove('opacity-100');
            img.classList.remove('scale-100');
            img.classList.add('scale-95');
            
            // Restore body scroll
            document.body.style.overflow = '';
        }

        // Close on click outside image
        document.getElementById('lightbox').addEventListener('click', function(e) {
            if (e.target === this) {
                closeLightbox();
            }
        });
        
        // Close on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeLightbox();
            }
        });
    </script>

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
</x-layouts.app>
