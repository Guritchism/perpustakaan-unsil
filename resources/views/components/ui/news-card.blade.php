@props([
    'item',
    'loading' => 'lazy'
])

@php
    $title = is_array($item) ? $item['title'] : $item->title;
    $image = is_array($item) ? $item['image'] : $item->thumbnail_url;
    $date = is_array($item) ? $item['date'] : ($item->published_at?->translatedFormat('d F Y') ?? '');
    $summary = is_array($item) 
        ? $item['summary'] 
        : \Illuminate\Support\Str::limit(strip_tags($item->content), 180, '...');
    $url = is_array($item) ? $item['url'] : url('/berita/' . $item->slug);
@endphp

<div class="h-full flex-shrink-0 w-[260px] md:w-auto snap-start bg-white border border-primary-200/40 rounded-xl overflow-hidden flex flex-col justify-between shadow-xs hover:shadow-md group card-hover-lift">
    <!-- Image Thumbnail -->
    <div class="relative h-32 w-full overflow-hidden bg-neutral-100">
        <img src="{{ $image }}" alt="{{ $title }}" width="600" height="400" loading="{{ $loading }}" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 aspect-[3/2]">
    </div>
    
    <!-- Content Area -->
    <div class="p-3.5 flex flex-col flex-grow select-none">
        <!-- Date -->
        <div class="flex items-center gap-1.5 text-neutral-500 text-[9.5px] md:text-[10px] font-semibold mb-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-[#01483A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
            </svg>
            <span>{{ $date }}</span>
        </div>
        
        <!-- Title -->
        <h4 class="text-xs md:text-[13px] font-extrabold text-[#01483A] group-hover:text-primary-750 transition-colors duration-250 line-clamp-2 leading-snug">
            {{ $title }}
        </h4>
        
        <!-- Summary -->
        <p class="text-neutral-500 text-[10px] md:text-[11.5px] font-medium mt-1.5 mb-4 leading-normal flex-grow line-clamp-3">
            {{ $summary }}
        </p>
        
        <!-- Selengkapnya Action -->
        <a href="{{ $url }}" class="inline-flex items-center justify-center gap-1 px-2.5 py-1.5 border border-[#01483A] text-[#01483A] hover:bg-[#01483A] hover:text-white rounded-lg text-[9.5px] md:text-[10.5px] font-extrabold transition-all duration-200 w-full focus:outline-none focus-visible:ring-2 focus-visible:ring-[#01483A] focus-visible:ring-offset-2">
            <span>Selengkapnya</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 group-hover:translate-x-0.5 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </a>
    </div>
</div>
