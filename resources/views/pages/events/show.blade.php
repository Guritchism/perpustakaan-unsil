<x-layouts.app>
    <x-slot:title>
        {{ $event->title }} - UPA Perpustakaan Universitas Siliwangi
    </x-slot:title>
    <x-slot:description>
        {{ $event->excerpt }}
    </x-slot:description>

    <x-layouts.three-column>
        <div class="flex flex-col select-none">

            <!-- Event Header Info -->
            <div class="mb-6 select-none">
                <span class="inline-flex px-2 py-0.5 text-[9px] md:text-[10px] font-extrabold uppercase tracking-wider bg-[#01483A] text-white rounded-md mb-2 shadow-xs">{{ $event->category->name ?? 'Event' }}</span>
                <h1 class="text-xl md:text-3xl font-extrabold text-[#01483A] tracking-tight leading-tight">
                    {{ $event->title }}
                </h1>
                <p class="text-xs md:text-sm text-neutral-500 font-semibold mt-1">
                    Penyelenggara: <span class="text-neutral-700">{{ $event->organizer }}</span>
                </p>
            </div>

            <!-- Centered Poster Image -->
            <div class="w-full max-w-xl mx-auto aspect-video rounded-xl overflow-hidden bg-neutral-100 shadow-sm border border-neutral-150 mb-6">
                <img src="{{ $event->featured_image_url }}" alt="{{ $event->title }}" width="600" height="400" fetchpriority="high" decoding="async" class="w-full h-full object-cover aspect-video">
            </div>

            <!-- Metadata Info Card -->
            <div class="p-4 md:p-5 bg-neutral-50 rounded-xl border border-neutral-200 select-none">
                <h3 class="text-xs md:text-sm font-extrabold text-[#01483A] uppercase tracking-wider mb-3">Informasi Pelaksanaan</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs md:text-sm font-semibold text-neutral-600">
                    <div class="flex items-start gap-2.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#01483A] mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                        </svg>
                        <div>
                            <span class="block text-[10px] md:text-xs font-bold text-neutral-450 uppercase">Tanggal</span>
                            <span class="text-neutral-700">{{ $event->formatted_date }}</span>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-2.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#01483A] mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>
                            <span class="block text-[10px] md:text-xs font-bold text-neutral-450 uppercase">Waktu</span>
                            <span class="text-neutral-700">{{ $event->formatted_time }}</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-2.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#01483A] mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25s-7.5-4.108-7.5-11.25a7.5 7.5 0 1115 0z" />
                        </svg>
                        <div>
                            <span class="block text-[10px] md:text-xs font-bold text-neutral-450 uppercase">Lokasi</span>
                            <span class="text-neutral-700 block">{{ $event->location }}</span>
                            @if($event->address)
                                <span class="text-[10px] md:text-xs text-neutral-500 font-medium block mt-0.5 leading-normal">{{ $event->address }}</span>
                            @endif
                        </div>
                    </div>

                    @if($event->speaker)
                        <div class="flex items-start gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#01483A] mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                            <div>
                                <span class="block text-[10px] md:text-xs font-bold text-neutral-450 uppercase">Narasumber</span>
                                <span class="text-neutral-700">{{ $event->speaker }}</span>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Registration CTA Button -->
                @if($event->registration_url)
                    <div class="mt-5 border-t border-neutral-200/60 pt-4 flex">
                        <a href="{{ $event->registration_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#01483A] text-white hover:bg-[#00382D] rounded-lg text-xs md:text-sm font-extrabold shadow-sm transition-all focus:outline-none focus:ring-2 focus:ring-[#01483A] focus:ring-offset-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                            </svg>
                            <span>Daftar / Registrasi Acara</span>
                        </a>
                    </div>
                @endif
            </div>

            <!-- Description Content -->
            <div class="mt-6 prose prose-neutral max-w-none text-neutral-600 text-xs md:text-sm leading-relaxed">
                {!! $event->content !!}
            </div>

            <!-- Document Attachment -->
            @if($event->attachment)
                <div class="mt-6 p-4 bg-neutral-50 rounded-xl border border-neutral-200 select-none">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-[#01483A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                            </svg>
                            <div>
                                <span class="block text-xs font-extrabold text-neutral-700">Lampiran Dokumen</span>
                                <span class="block text-[10px] text-neutral-500 font-medium mt-0.5">Format: {{ strtoupper(pathinfo($event->attachment, PATHINFO_EXTENSION)) }}</span>
                            </div>
                        </div>
                        <a href="{{ $event->attachment_url }}" download class="px-4 py-2 bg-white border border-neutral-200 text-neutral-700 hover:bg-neutral-50 rounded-lg text-xs font-extrabold transition-all">
                            Unduh Berkas
                        </a>
                    </div>
                </div>
            @endif

            <!-- Related Events ("Event Lainnya") -->
            @if ($relatedEvents->isNotEmpty())
                <div class="mt-10 border-t border-neutral-200/50 pt-8 select-none">
                    <h3 class="text-sm md:text-base font-extrabold text-[#01483A] mb-4">Event Lainnya</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        @foreach ($relatedEvents as $item)
                            <x-ui.event-card :event="$item" size="sm" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </x-layouts.three-column>
</x-layouts.app>
