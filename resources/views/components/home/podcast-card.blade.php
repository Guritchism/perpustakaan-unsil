@props([
    'item',
    'loading' => 'lazy'
])

<div class="flex-shrink-0 w-[260px] md:w-[310px] snap-start bg-white border border-primary-200/40 rounded-xl overflow-hidden flex flex-col justify-between shadow-xs hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
    <!-- Thumbnail & Play Overlay -->
    <div class="relative aspect-video w-full overflow-hidden bg-neutral-100">
        <img src="{{ $item['thumbnail'] }}" alt="{{ $item['title'] }}" width="480" height="270" loading="{{ $loading }}" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 aspect-video">
        
        <!-- Play Button Overlay -->
        <div class="absolute inset-0 bg-black/25 flex items-center justify-center opacity-85 group-hover:opacity-100 transition-opacity duration-200">
            <div class="w-9 h-9 rounded-full bg-white text-[#01483A] flex items-center justify-center shadow-md transform group-hover:scale-110 transition-transform duration-250">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5 fill-current ml-0.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M8 5v14l11-7z" />
                </svg>
            </div>
        </div>

        <!-- Duration Floating Overlay -->
        <span class="absolute bottom-2.5 right-2.5 px-2 py-0.5 text-[8.5px] font-extrabold bg-black/75 text-white rounded-md shadow-xs">
            {{ $item['duration'] }}
        </span>
    </div>
    
    <!-- Content Area -->
    <div class="p-3.5 flex flex-col flex-grow select-none">
        <!-- Date & Views -->
        <div class="flex items-center gap-3 text-neutral-500 text-[9.5px] md:text-[10px] font-semibold mb-1.5">
            <div class="flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-[#01483A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                </svg>
                <span>{{ $item['publishedAt'] }}</span>
            </div>
            <div class="flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-[#01483A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <span>{{ $item['viewCount'] }}</span>
            </div>
        </div>
        
        <!-- Title (max 2 lines) -->
        <h4 class="text-xs md:text-[13px] font-extrabold text-[#01483A] group-hover:text-primary-750 transition-colors duration-250 line-clamp-2 leading-snug mb-4 flex-grow">
            {{ $item['title'] }}
        </h4>
        
        <!-- Watch Action -->
        <a href="{{ $item['youtubeUrl'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-1 px-2.5 py-1.5 border border-[#01483A] text-[#01483A] hover:bg-[#01483A] hover:text-white rounded-lg text-[9.5px] md:text-[10.5px] font-extrabold transition-all duration-200 w-full focus:outline-none focus-visible:ring-2 focus-visible:ring-[#01483A] focus-visible:ring-offset-2">
            <span>Tonton di YouTube</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
            </svg>
        </a>
    </div>
</div>
