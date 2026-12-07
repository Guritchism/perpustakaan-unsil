<x-layouts.app>
    <x-slot:title>
        Tentang Perpustakaan | UPA Perpustakaan Universitas Siliwangi
    </x-slot:title>

    <x-layouts.three-column>
        <div id="about-content-wrapper" class="flex flex-col gap-6 md:gap-8">
            
            <!-- Hero Banner -->
            <x-ui.hero 
                title="Tentang UPA Perpustakaan" 
                subtitle="Pusat pemenuhan kebutuhan informasi, sains, dan literasi bagi seluruh civitas akademika Universitas Siliwangi dan masyarakat luas. Berlokasi strategis di Jalan Siliwangi No. 24, Tasikmalaya."
                image="assets/tentang/hero.png"
                eyebrow="Profil Resmi"
            />

            <!-- Profil Perpustakaan -->
            <section aria-labelledby="profil-heading">
                <x-ui.section-header title="Profil Perpustakaan" />
                <div class="bg-neutral-0 border border-neutral-200 rounded-lg p-5 shadow-sm flex flex-col lg:flex-row gap-6">
                    <div class="flex-1">
                        <p class="text-neutral-700 text-sm md:text-base font-normal leading-relaxed">
                            {{ $profile }}
                        </p>
                    </div>
                    <!-- Google Maps Box -->
                    <div class="w-full lg:w-[320px] xl:w-[360px] shrink-0 rounded-lg overflow-hidden border border-neutral-200 h-56 lg:h-auto shadow-sm">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.2818987114674!2d108.22152867586202!3d-7.322784572017329!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f571342672e81%3A0xd64f16a6939103de!2sPerpustakaan%20Universitas%20Siliwangi!5e0!3m2!1sid!2sid!4v1719710000000!5m2!1sid!2sid" 
                            class="w-full h-full border-0" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Peta Lokasi Perpustakaan Universitas Siliwangi">
                        </iframe>
                    </div>
                </div>
            </section>

            <!-- Sejarah & Rekam Jejak -->
            <section aria-labelledby="sejarah-heading" class="min-w-0">
                <x-ui.section-header title="Sejarah & Rekam Jejak" />
                <div class="bg-neutral-0 border border-neutral-200 rounded-lg p-5 shadow-sm min-w-0">
                    <div class="relative border-l-2 border-primary-100 ml-3 md:ml-4 space-y-6 min-w-0">
                        @foreach($timeline as $node)
                            <div class="relative pl-6 md:pl-8 min-w-0">
                                <!-- Marker -->
                                <div class="absolute -left-[9px] top-1.5 h-4 w-4 rounded-full bg-primary-300 border-4 border-white"></div>
                                
                                <div class="flex items-center gap-3 mb-1.5 min-w-0">
                                    <!-- Year Badge -->
                                    <span class="px-2 py-0.5 rounded text-xs font-semibold bg-primary-50 text-primary-700 shrink-0">
                                        {{ $node['year'] }}
                                    </span>
                                    <!-- Title -->
                                    <h3 class="text-sm md:text-base font-semibold text-neutral-800 break-words whitespace-normal leading-tight">{{ $node['title'] }}</h3>
                                </div>
                                <!-- Description -->
                                <p class="mt-1.5 text-xs md:text-sm text-neutral-600 font-normal leading-relaxed break-words whitespace-normal">
                                    {{ $node['description'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- Akreditasi Nasional -->
            <section aria-labelledby="akreditasi-heading">
                <x-ui.section-header title="Akreditasi Nasional" />
                <div class="bg-neutral-0 border border-neutral-200 rounded-lg p-5 shadow-sm flex flex-col md:flex-row gap-6 md:items-center">
                    <div class="flex-1 flex flex-col gap-3">
                        <div class="flex items-center gap-3">
                            <span class="flex items-center justify-center w-10 h-10 bg-success/10 text-success rounded-full shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                            <div>
                                <h3 class="text-base md:text-lg font-semibold text-neutral-800 leading-tight">Akreditasi A (Baik Sekali)</h3>
                                <p class="text-xs text-neutral-500 font-medium mt-0.5">Lembaga Akreditasi Perpustakaan Nasional</p>
                            </div>
                        </div>
                        <p class="text-xs md:text-sm text-neutral-700 font-normal leading-relaxed">
                            Berdasarkan hasil evaluasi penyelenggaraan perpustakaan, UPA Perpustakaan Universitas Siliwangi telah berhasil meraih Akreditasi A yang menunjukkan komitmen kami terhadap standar nasional kualitas pelayanan, koleksi, dan fasilitas perpustakaan.
                        </p>
                    </div>
                    
                    <button type="button" onclick="openLightbox('{{ asset('assets/tentang/sertifikat-akreditasi.jpeg') }}', 'Sertifikat Akreditasi A')" class="w-full md:w-56 shrink-0 rounded-lg border border-neutral-200 overflow-hidden bg-neutral-50 p-2 shadow-sm hover:shadow-md cursor-pointer group transition-all duration-200 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-primary-500">
                        <img src="{{ asset('assets/tentang/sertifikat-akreditasi.jpeg') }}" alt="Sertifikat Akreditasi A" width="1802" height="1241" loading="lazy" decoding="async" class="w-full h-auto object-cover rounded shadow-sm aspect-[1802/1241]">
                        <p class="text-[9px] text-center text-primary-600 font-semibold mt-1.5 group-hover:text-primary-700">Lihat Sertifikat</p>
                    </button>
                </div>
            </section>

            <!-- Visi, Misi & Tujuan -->
            <section aria-labelledby="visi-misi-heading">
                <x-ui.section-header title="Visi, Misi & Tujuan" />
                <div class="flex flex-col gap-6">
                    
                    <!-- Visi -->
                    <div class="bg-primary-50/40 border border-primary-100 rounded-lg p-5 shadow-sm text-center">
                        <h3 class="text-xs font-semibold text-primary-700 mb-2 uppercase tracking-wider">Visi</h3>
                        <p class="text-sm md:text-base font-medium text-primary-900 leading-relaxed max-w-2xl mx-auto">
                            "{{ $visi }}"
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Misi -->
                        <div class="bg-neutral-0 border border-neutral-200 rounded-lg p-5 shadow-sm">
                            <h3 class="text-sm md:text-base font-semibold text-neutral-800 mb-3">Misi</h3>
                            <ul class="list-disc pl-5 space-y-2">
                                @foreach($misi as $m)
                                    <li class="text-xs md:text-sm text-neutral-700 font-normal leading-relaxed">
                                        {{ $m }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <!-- Tujuan -->
                        <div class="bg-neutral-0 border border-neutral-200 rounded-lg p-5 shadow-sm">
                            <h3 class="text-sm md:text-base font-semibold text-neutral-800 mb-3">Tujuan</h3>
                            <ol class="list-decimal pl-5 space-y-2">
                                @foreach($tujuan as $t)
                                    <li class="text-xs md:text-sm text-neutral-700 font-normal leading-relaxed">
                                        {{ $t }}
                                    </li>
                                @endforeach
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ⑥ Keunggulan Layanan -->
            <section aria-labelledby="keunggulan-heading">
                <x-ui.section-header title="Keunggulan Layanan" />
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                    @foreach($keunggulan as $item)
                        <div class="bg-neutral-0 border border-neutral-200 rounded-lg p-4 shadow-sm hover:shadow-md hover:-translate-y-[2px] transition-all duration-250 flex flex-col gap-3">
                            <div class="w-9 h-9 rounded-lg bg-primary-50 flex items-center justify-center text-primary-600 shrink-0">
                                @switch($item['icon'])
                                    @case('award')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                                        </svg>
                                        @break
                                    @case('computer-desktop')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                        @break
                                    @case('book-open')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                        @break
                                    @case('users')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                        @break
                                    @case('building-library')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z" />
                                        </svg>
                                        @break
                                    @case('user-group')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        @break
                                @endswitch
                            </div>
                            <div>
                                <h3 class="text-xs md:text-sm font-semibold text-neutral-800 mb-1">{{ $item['title'] }}</h3>
                                <p class="text-[11px] md:text-xs text-neutral-600 font-normal leading-relaxed">{{ $item['description'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- ⑥ Struktur Organisasi -->
            <section aria-labelledby="struktur-heading">
                <x-ui.section-header title="Struktur Organisasi" />
                <div class="bg-neutral-0 border border-neutral-200 rounded-lg p-5 shadow-sm flex flex-col lg:flex-row gap-6 items-center lg:items-start">
                    <div class="flex-1">
                        <p class="text-neutral-700 text-sm md:text-base font-normal leading-relaxed">
                            {{ $struktur }}
                        </p>
                    </div>
                    
                    <!-- Bagan Struktur Organisasi (Perkecil dan simpan di sebelah kanan) -->
                    <button type="button" onclick="openLightbox('{{ asset('assets/tentang/struktur organisasi/Struktur-Organisasi-perpus-2.png') }}', 'Struktur Organisasi UPA Perpustakaan')" class="w-full lg:w-[350px] xl:w-[400px] shrink-0 rounded-lg border border-neutral-200 overflow-hidden bg-neutral-50 p-3 shadow-sm hover:shadow-md cursor-pointer group transition-all duration-200 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-primary-500">
                        <img src="{{ asset('assets/tentang/struktur organisasi/Struktur-Organisasi-perpus-2.png') }}" alt="Bagan Struktur Organisasi" width="1024" height="496" loading="lazy" decoding="async" class="w-full h-auto object-contain max-h-[250px] mx-auto rounded aspect-[1024/496]">
                        <p class="text-[9px] text-center text-primary-600 font-semibold mt-1.5 group-hover:text-primary-700">Lihat Bagan Penuh</p>
                    </button>
                </div>
            </section>

            <!-- ⑦ Profil SDM (Staff Gallery) -->
            <section aria-labelledby="staff-heading">
                <h3 class="text-base md:text-lg font-semibold text-neutral-800 tracking-tight leading-tight mb-4">Profil SDM Perpustakaan</h3>
                <div class="flex flex-col gap-6">
                    
                    <!-- Kepala UPA Highlight -->
                    <div class="flex justify-center">
                        <div class="bg-neutral-0 border border-neutral-200 rounded-xl p-2 shadow-sm w-full max-w-[280px]">
                            <!-- Photo with text overlaid at the bottom -->
                            <div class="relative w-full h-72 rounded-lg overflow-hidden bg-neutral-50 shadow-inner">
                                <img src="{{ asset($staff['kepala']['foto']) }}" alt="Foto {{ $staff['kepala']['nama'] }}" width="1023" height="1537" loading="lazy" decoding="async" class="w-full h-full object-cover aspect-[2/3]">
                                <!-- Gradient from bottom to top (brand color at bottom, fades to transparent at top to keep face original) -->
                                <div class="absolute inset-0 bg-gradient-to-t from-primary-950/90 via-primary-950/45 to-transparent z-10 pointer-events-none"></div>
                                <!-- Text Overlay (Name and Job at the bottom) -->
                                <div class="absolute bottom-0 inset-x-0 p-4 z-20 flex flex-col gap-1 text-center">
                                    <div class="px-2.5 py-0.5 bg-primary-600 text-[10px] font-bold rounded uppercase tracking-wider mx-auto mb-1" style="color: #ffffff !important; width: fit-content !important; display: block !important;">
                                        {{ $staff['kepala']['jabatan'] }}
                                    </div>
                                    <h4 class="text-xs sm:text-sm font-bold text-white leading-tight">{{ $staff['kepala']['nama'] }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Staff Flex Layout (Centered, symmetrical rows, tighter gaps, larger photos) -->
                    <div class="flex flex-wrap justify-center gap-3">
                        @foreach($staff['anggota'] as $anggota)
                            <div class="bg-neutral-0 border border-neutral-200 rounded-lg p-1.5 shadow-sm w-[150px] sm:w-[185px] md:w-[210px] shrink-0">
                                <!-- Photo Container with Text Overlay inside -->
                                <div class="relative w-full h-52 sm:h-64 rounded-md overflow-hidden bg-neutral-50 shadow-inner">
                                    <img src="{{ asset($anggota['foto']) }}" alt="Foto {{ $anggota['nama'] }}" width="1023" height="1537" loading="lazy" decoding="async" class="w-full h-full object-cover aspect-[2/3]">
                                    <!-- Gradient overlay from bottom to top -->
                                    <div class="absolute inset-0 bg-gradient-to-t from-primary-950/90 via-primary-950/40 to-transparent z-10 pointer-events-none"></div>
                                    <!-- Text Overlay inside Photo -->
                                    <div class="absolute bottom-0 inset-x-0 p-2.5 z-20 flex flex-col gap-0.5 text-center">
                                        <h4 class="text-[11px] sm:text-xs font-bold text-white leading-tight line-clamp-2">{{ $anggota['nama'] }}</h4>
                                        <span class="text-[9px] sm:text-[10px] text-primary-200 font-medium leading-none mt-0.5">
                                            {{ $anggota['jabatan'] }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

        </div>

        <!-- Vanilla JS Lightbox Modal -->
        <div id="lightbox" class="fixed inset-0 z-50 bg-black/85 backdrop-blur-[2px] opacity-0 pointer-events-none transition-opacity duration-250 flex items-center justify-center p-4 sm:p-8">
            <!-- Close Button -->
            <button onclick="closeLightbox()" class="absolute top-4 right-4 sm:top-6 sm:right-6 text-white/80 hover:text-white bg-black/50 hover:bg-black/80 rounded-full p-2 transition-all" aria-label="Tutup">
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
    </x-layouts.three-column>
</x-layouts.app>
