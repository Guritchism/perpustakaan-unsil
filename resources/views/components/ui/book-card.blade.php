@props([
    'title',
    'author',
    'category' => 'Buku',
    'badgeBg' => 'bg-[#01483A]/90', // solid brand green backdrop badge
    'coverImage' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?q=80&w=400', // default premium cover photo
    'digilibUrl' => null,
    'target' => '_self',
    'layout' => 'grid', // 'grid' or 'list'
    'availability' => null, // 'Tersedia' or 'Dipinjam'
    'availabilityColor' => 'bg-emerald-600/90',
    'loading' => 'lazy',
])

@php
    $wrapperElement = $digilibUrl ? 'a' : 'div';
    $wrapperAttributes = $digilibUrl 
        ? 'href="' . e($digilibUrl) . '" target="' . e($target) . '"' . ($target === '_blank' ? ' rel="noopener noreferrer"' : '')
        : '';
@endphp

@if ($layout === 'list')
<{!! $wrapperElement !!} {!! $wrapperAttributes !!} class="flex items-start gap-4 p-4 bg-white rounded-2xl border border-neutral-200/50 shadow-sm hover:shadow-md select-none group w-full focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-primary-500 card-hover-lift">
    <!-- Left: Cover image -->
    <div class="w-20 sm:w-24 aspect-[3/4] rounded-xl overflow-hidden flex-shrink-0 relative bg-neutral-100">
        <img src="{{ $coverImage }}" alt="Sampul buku {{ $title }}" width="300" height="400" loading="{{ $loading }}" decoding="async" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105 aspect-[3/4]">
    </div>
    <!-- Right: Content -->
    <div class="flex-1 flex flex-col justify-between self-stretch py-1">
        <div>
            <!-- Badges -->
            <div class="flex gap-2 flex-wrap items-center">
                <span class="px-2.5 py-0.5 bg-[#01483A]/10 text-[#01483A] rounded-full text-[9px] md:text-[10px] font-extrabold uppercase tracking-wider">
                    {{ $category }}
                </span>
                @if($availability)
                <span class="px-2.5 py-0.5 {{ $availabilityColor }} text-white rounded-full text-[9px] md:text-[10px] font-extrabold uppercase tracking-wider">
                    {{ $availability }}
                </span>
                @endif
            </div>
            <!-- Title -->
            <h4 class="text-sm md:text-base font-extrabold text-neutral-800 tracking-tight mt-2 line-clamp-2 leading-snug group-hover:text-primary-600 transition-colors">
                {{ $title }}
            </h4>
            <!-- Author -->
            <p class="text-xs md:text-sm text-neutral-500 mt-1 font-semibold">
                {{ $author }}
            </p>
        </div>
        <!-- Detail button action -->
        <div class="flex justify-end mt-2 md:mt-0">
            <span class="inline-flex items-center gap-1 text-xs font-bold text-primary-600 group-hover:text-primary-700 transition-colors">
                <span>Lihat Detail</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </span>
        </div>
    </div>
</{!! $wrapperElement !!}>
@else
<{!! $wrapperElement !!} {!! $wrapperAttributes !!} class="block relative w-full aspect-[3/4] rounded-2xl overflow-hidden shadow-md border border-neutral-200/50 select-none group focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-primary-500 card-hover-lift hover:shadow-xl">
    
    <!-- Full-Bleed Book Cover Image -->
    <img src="{{ $coverImage }}" 
         alt="Sampul buku {{ $title }}" 
         width="300" 
         height="400" 
         loading="{{ $loading }}" 
         decoding="async" 
         class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105 aspect-[3/4]">

    <!-- Dark Gradient Overlay for High Text Readability (Brand green gradient) -->
    <div class="absolute z-10" style="left: 0; right: 0; bottom: 0; top: 15%; background: linear-gradient(to top, rgba(1, 72, 58, 0.98) 0%, rgba(1, 72, 58, 0.85) 35%, rgba(1, 72, 58, 0.3) 70%, transparent 100%);" aria-hidden="true"></div>

    <!-- Bottom Text Content Overlaid on Image -->
    <div class="absolute inset-x-0 bottom-0 p-3.5 flex flex-col justify-end items-center text-center z-20 leading-tight">
        <!-- Category Badge (Glassmorphism Pill) -->
        <span class="mb-2 px-2.5 py-0.5 max-w-[90%] truncate whitespace-nowrap bg-white/15 backdrop-blur-md rounded-full text-[8px] md:text-[9px] font-extrabold uppercase tracking-wider text-white border border-white/10 shadow-xs" title="{{ $category }}">
            {{ $category }}
        </span>

        <h4 class="text-xs md:text-sm font-extrabold text-white tracking-tight drop-shadow-sm line-clamp-2 uppercase [text-wrap:balance]">
            {{ $title }}
        </h4>
        <span class="text-[9px] md:text-[10px] text-neutral-300 mt-1 font-semibold drop-shadow-xs line-clamp-1">
            {{ $author }}
        </span>
    </div>

</{!! $wrapperElement !!}>
@endif
