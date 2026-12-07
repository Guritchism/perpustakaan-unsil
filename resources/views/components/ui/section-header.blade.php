@props([
    'title',
    'subtitle' => null,
    'linkText' => null,
    'linkUrl' => '#'
])

<div class="flex flex-col md:flex-row md:items-end justify-between gap-1.5 mb-4 select-none">
    <div>
        <h2 class="text-lg md:text-2xl font-bold text-neutral-800 tracking-tight leading-tight">
            {{ $title }}
        </h2>
        @if($subtitle)
            <p class="text-[11px] md:text-sm text-neutral-500 font-medium mt-1">
                {{ $subtitle }}
            </p>
        @endif
    </div>
    
    @if($linkText)
        <a href="{{ $linkUrl }}" class="flex items-center gap-1 text-[11px] md:text-sm font-bold text-primary-600 hover:text-primary-400 transition-colors group self-start md:self-end mt-1 md:mt-0">
            <span>{{ $linkText }}</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
            </svg>
        </a>
    @endif
</div>
