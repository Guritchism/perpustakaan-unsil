@props([
    'event',
    'size' => 'md', // sm (Related Event), md (Homepage), lg (Arsip)
    'showExcerpt' => false,
    'loading' => 'lazy'
])

@php
    $imageHeight = 'h-32';
    $padding = 'p-3.5';
    
    if ($size === 'sm') {
        $imageHeight = 'h-28';
        $padding = 'p-3';
    } elseif ($size === 'lg') {
        $imageHeight = 'h-36';
        $padding = 'p-4';
    }
@endphp

<div class="bg-white border border-primary-200/40 rounded-xl overflow-hidden flex flex-col justify-between shadow-xs hover:shadow-md group h-full card-hover-lift">
    <!-- Poster Image & Floating Badges -->
    <div class="relative {{ $imageHeight }} w-full overflow-hidden bg-neutral-100 select-none flex-shrink-0">
        <img src="{{ $event->featured_image_url }}" alt="{{ $event->title }}" width="600" height="400" loading="{{ $loading }}" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 aspect-[3/2]">
        
        <!-- Floating Badges -->
        <div class="absolute top-2.5 left-2.5 flex flex-wrap gap-1.5 z-10">
            <span class="px-2 py-0.5 text-[8.5px] font-extrabold uppercase tracking-wider bg-[#01483A] text-white rounded-md shadow-xs">
                {{ $event->category->name ?? 'Event' }}
            </span>
            <span class="px-2 py-0.5 text-[8.5px] font-extrabold uppercase tracking-wider bg-white/95 text-neutral-800 rounded-md shadow-xs border border-neutral-100">
                {{ $event->status }}
            </span>
        </div>
    </div>
    
    <!-- Content Area -->
    <div class="{{ $padding }} flex flex-col flex-grow select-none justify-between">
        <div class="flex-grow flex flex-col">
            <!-- Date & Time (Heroicons v2 Outline) -->
            <div class="flex items-center gap-3 text-neutral-500 text-[9.5px] md:text-[10px] font-semibold mb-1.5 flex-shrink-0">
                <div class="flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-[#01483A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                    </svg>
                    <span>{{ $event->formatted_date }}</span>
                </div>
                <div class="flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-[#01483A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ $event->formatted_time }}</span>
                </div>
            </div>
            
            <!-- Event Title -->
            <h4 class="text-xs md:text-[13px] font-extrabold text-[#01483A] group-hover:text-primary-750 transition-colors duration-250 line-clamp-2 leading-snug">
                @if(isset($event->id))
                    <a href="{{ route('events.show', $event->slug) }}">{{ $event->title }}</a>
                @else
                    {{ $event->title }}
                @endif
            </h4>
            
            <!-- Optional Excerpt -->
            @if($showExcerpt && $event->excerpt)
                <p class="text-[10px] md:text-[11px] text-neutral-500 font-medium mt-1.5 line-clamp-3 leading-normal">
                    {{ $event->excerpt }}
                </p>
            @endif
            
            <!-- Event Location -->
            <div class="flex items-start gap-1.2 text-neutral-400 text-[9.5px] md:text-[10px] font-medium mt-1.5 mb-3 leading-normal flex-grow">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-neutral-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25s-7.5-4.108-7.5-11.25a7.5 7.5 0 1115 0z" />
                </svg>
                <span class="line-clamp-1">{{ $event->location }}</span>
            </div>
        </div>
        
        <!-- Action Link -->
        <a href="{{ isset($event->id) ? route('events.show', $event->slug) : '#' }}" class="inline-flex items-center justify-center gap-1 px-2.5 py-1.5 border border-[#01483A] text-[#01483A] hover:bg-[#01483A] hover:text-white rounded-lg text-[9.5px] md:text-[10.5px] font-extrabold transition-all duration-200 w-full focus:outline-none focus-visible:ring-2 focus-visible:ring-[#01483A] focus-visible:ring-offset-2 flex-shrink-0">
            <span>Lihat Detail Agenda</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </a>
    </div>
</div>
