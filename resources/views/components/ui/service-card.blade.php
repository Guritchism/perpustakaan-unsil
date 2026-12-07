@props([
    'title',
    'description',
    'icon' => 'book-open',
    'url' => '#',
    'isExternal' => false
])

<a href="{{ $url }}" 
   @if($isExternal) target="_blank" rel="noopener noreferrer" @endif
   class="flex items-center gap-2 md:gap-3.5 select-none group py-1 card-hover-lift focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-primary-500 rounded-lg">
    <!-- Icon Container: Solid dark green box matching mockup (scaled down on mobile) -->
    <div class="w-9 h-9 md:w-11 md:h-11 rounded-lg bg-[#01483A] text-white flex items-center justify-center flex-shrink-0 transition-transform duration-200 group-hover:scale-105 shadow-xs">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5 md:h-5.5 md:w-5.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            {!! \App\Enums\IconLibrary::tryFrom($icon ?? '')?->getSvgPath() ?? \App\Enums\IconLibrary::BOOK_OPEN->getSvgPath() !!}
        </svg>
    </div>
    
    <!-- Title & Description (font-normal for description) -->
    <div class="flex flex-col leading-tight select-none">
        <h3 class="text-xs md:text-sm font-extrabold text-[#01483A] transition-colors duration-250 group-hover:text-primary-750">
            {{ $title }}
        </h3>
        <p class="text-[10px] md:text-[11px] text-neutral-400 font-normal mt-0.5 leading-tight">
            {{ $description }}
        </p>
    </div>
</a>
