@props([
    'partner'
])

<a href="{{ $partner['url'] }}" 
   target="_blank" 
   rel="noopener noreferrer" 
   title="{{ $partner['name'] }}" 
   class="flex-shrink-0 w-[130px] sm:w-auto snap-start flex items-center justify-center p-3.5 bg-white border border-neutral-200/30 rounded-xl hover:border-primary-200/50 hover:shadow-xs transition-all duration-300 h-16 group focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-primary-500">
    <img src="{{ asset($partner['logo']) }}" alt="{{ $partner['name'] }}" width="400" height="200" loading="lazy" decoding="async" class="max-h-9 max-w-full object-contain filter grayscale opacity-60 group-hover:grayscale-0 group-hover:opacity-100 transition-all duration-300 aspect-[2/1]">
</a>
