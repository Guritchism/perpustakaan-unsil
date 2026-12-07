@props([
    'title',
    'description',
    'file',
    'size' => null,
    'date' => null
])

<div class="bg-neutral-0 border border-neutral-200 rounded-lg p-5 shadow-sm hover:border-[#01483A]/40 hover:shadow-md flex flex-col justify-between gap-4 min-w-0 card-hover-lift">
    <div class="flex flex-col gap-2 min-w-0">
        <div class="flex items-center justify-between gap-2 border-b border-neutral-100 pb-2">
            <span class="px-2 py-0.5 rounded text-[9px] font-bold bg-danger/10 text-danger uppercase tracking-wider">
                PDF
            </span>
            @if($date)
                <span class="text-[10px] text-neutral-500 font-medium">Berlaku: {{ $date }}</span>
            @endif
        </div>
        <h3 class="text-xs md:text-sm font-bold text-neutral-800 leading-tight break-words">{{ $title }}</h3>
        <p class="text-[11px] md:text-xs text-neutral-600 font-normal leading-relaxed break-words">{{ $description }}</p>
    </div>
    
    <div class="flex flex-col sm:flex-row gap-2 pt-2 border-t border-neutral-100 sm:items-center justify-between">
        @if($size)
            <span class="text-[10px] text-neutral-500 font-medium shrink-0">Ukuran: {{ $size }}</span>
        @else
            <div></div>
        @endif
        <div class="flex gap-2 shrink-0">
            <a href="{{ asset($file) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center px-3 py-1.5 border border-primary-600 text-primary-600 hover:bg-primary-50 text-[10px] font-bold rounded transition-all shadow-xs cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-1 focus-visible:ring-primary-500">
                Lihat PDF
            </a>
            <a href="{{ asset($file) }}" download class="inline-flex items-center justify-center px-3 py-1.5 bg-primary-600 hover:bg-primary-700 text-white text-[10px] font-bold rounded transition-all shadow-xs cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-1 focus-visible:ring-primary-500">
                Unduh
            </a>
        </div>
    </div>
</div>
