<x-layouts.app>
    <x-slot:title>
        Agenda & Kegiatan - UPA Perpustakaan Universitas Siliwangi
    </x-slot:title>

    <x-layouts.three-column>
        <div class="flex flex-col select-none">

            <!-- Page Title -->
            <div class="mb-6">
                <h1 class="text-xl md:text-3xl font-extrabold text-[#01483A] tracking-tight leading-tight">
                    Event & Agenda Kegiatan
                </h1>
                <p class="text-xs md:text-sm text-neutral-500 font-medium mt-1">
                    Ikuti berbagai seminar, bedah buku, pameran, dan program literasi edukatif UPA Perpustakaan Universitas Siliwangi.
                </p>
            </div>

            <!-- Search and Filter Form -->
            <form action="{{ route('events.index') }}" method="GET" class="flex flex-col md:flex-row gap-3 mb-6">
                <div class="relative flex-grow">
                    <input type="text" name="cari" value="{{ $search }}" placeholder="Cari judul, penyelenggara, atau lokasi event..." class="w-full pl-10 pr-4 py-2 text-xs md:text-sm bg-white border border-neutral-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#01483A] focus:border-transparent font-medium">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-4 w-4 text-neutral-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
                
                @if($activeCategory !== 'Semua')
                    <input type="hidden" name="kategori" value="{{ $activeCategory }}">
                @endif
                
                <div class="flex gap-2">
                    <button type="submit" class="px-5 py-2 bg-[#01483A] text-white rounded-lg text-xs md:text-sm font-extrabold hover:bg-[#00382D] transition-colors focus:outline-none focus:ring-2 focus:ring-[#01483A]">
                        Cari
                    </button>
                    @if($search || $activeCategory !== 'Semua')
                        <a href="{{ route('events.index') }}" class="px-5 py-2 bg-neutral-100 hover:bg-neutral-200 text-neutral-600 rounded-lg text-xs md:text-sm font-bold text-center transition-colors flex items-center justify-center">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <!-- Category Filters -->
            <div class="flex flex-wrap gap-1.5 md:gap-2 mb-6">
                @foreach ($categories as $category)
                    @php
                        $isActive = $activeCategory === $category;
                        $catUrl = route('events.index', array_merge(request()->except('page'), ['kategori' => $category]));
                    @endphp
                    <a href="{{ $catUrl }}" 
                       class="px-3.5 py-2 text-[10px] md:text-xs font-bold rounded-lg transition-all duration-200 border focus:outline-none focus-visible:ring-2 focus-visible:ring-[#01483A] {{ $isActive ? 'bg-[#01483A] text-white border-[#01483A] shadow-xs' : 'bg-white text-neutral-600 border-neutral-200 hover:bg-neutral-50 hover:text-neutral-800' }}">
                        {{ $category }}
                    </a>
                @endforeach
            </div>

            <!-- Events Grid -->
            @if ($events->isEmpty())
                <div class="flex flex-col items-center justify-center text-center py-16 px-4 bg-neutral-50/50 border border-dashed border-neutral-200 rounded-2xl w-full">
                    <div class="w-12 h-12 rounded-full bg-neutral-100 text-neutral-400 flex items-center justify-center mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                        </svg>
                    </div>
                    <h4 class="text-sm md:text-base font-extrabold text-neutral-800 tracking-tight">Belum Ada Agenda</h4>
                    <p class="text-xs md:text-sm text-neutral-500 mt-1 font-semibold max-w-md">Tidak ada agenda kegiatan yang ditemukan saat ini.</p>
                    @if ($activeCategory !== 'Semua' || $search)
                        <a href="{{ route('events.index') }}" class="mt-4 px-4 py-2 bg-[#01483A] hover:bg-primary-700 text-white font-bold text-xs rounded-lg shadow-sm transition-colors duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-primary-500">Lihat Semua Agenda</a>
                    @endif
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-6 py-1">
                    @foreach ($events as $event)
                        <x-ui.event-card :event="$event" size="lg" :showExcerpt="true" />
                    @endforeach
                </div>

                <!-- Pagination Section -->
                <div class="mt-8">
                    {{ $events->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </x-layouts.three-column>
</x-layouts.app>
