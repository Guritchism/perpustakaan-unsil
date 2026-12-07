@props([
    'name',
    'description',
    'image',
    'location' => null,
    'capacity' => null,
    'hours' => null
])

<div class="bg-neutral-0 border border-neutral-200 rounded-xl overflow-hidden shadow-sm hover:border-[#01483A]/40 hover:shadow-md flex flex-col md:flex-row gap-5 p-5 min-w-0 card-hover-lift">
    <!-- Image Column -->
    <div class="w-full md:w-72 h-48 shrink-0 rounded-lg overflow-hidden shadow-xs">
        <img src="{{ $image }}" alt="{{ $name }}" width="1600" height="1067" loading="lazy" decoding="async" class="w-full h-full object-cover aspect-[3/2]">
    </div>
    
    <!-- Info Column -->
    <div class="flex-1 flex flex-col justify-between min-w-0">
        <div class="flex flex-col gap-2 min-w-0">
            <h3 class="text-xs md:text-sm font-bold text-neutral-800 tracking-tight leading-tight break-words">{{ $name }}</h3>
            <p class="text-[11px] md:text-xs text-neutral-600 font-normal leading-relaxed break-words">{{ $description }}</p>
        </div>
        
        <!-- Metadata Row (Location, Capacity, Hours) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 border-t border-neutral-100 pt-4 mt-3">
            @if($location)
                <div class="flex items-center gap-2 text-[10px] md:text-xs text-neutral-500 font-medium min-w-0">
                    <!-- Pin Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#01483A] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    <span class="truncate">{{ $location }}</span>
                </div>
            @endif
            @if($capacity)
                <div class="flex items-center gap-2 text-[10px] md:text-xs text-neutral-500 font-medium min-w-0">
                    <!-- Users Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#01483A] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    <span class="truncate">{{ $capacity }}</span>
                </div>
            @endif
            @if($hours)
                <div class="flex items-center gap-2 text-[10px] md:text-xs text-neutral-500 font-medium min-w-0">
                    <!-- Clock Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#01483A] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span class="truncate">{{ $hours }}</span>
                </div>
            @endif
        </div>
    </div>
</div>
