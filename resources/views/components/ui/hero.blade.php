@props([
    'title',
    'subtitle',
    'image' => 'assets/tentang/hero.png'
])

<div class="relative w-full rounded-2xl overflow-hidden shadow-md bg-neutral-0 flex items-center justify-center animate-hero-reveal" style="view-transition-name: hero;">
    <!-- Uncropped, proportional pure Hero Image -->
    <img src="{{ asset($image) }}" alt="{{ $title }}" width="923" height="345" fetchpriority="high" decoding="async" class="w-full h-auto object-contain block scale-[1.01] aspect-[923/345]">
    
    <!-- Dark Brand Gradient Overlay (fades from left/solid to right/transparent for left-aligned text contrast) -->
    <div class="absolute inset-0 bg-gradient-to-r from-[#01483A]/90 via-[#01483A]/30 to-transparent z-10" aria-hidden="true"></div>
    
    <!-- Content Overlay (left-aligned) -->
    <div class="absolute inset-y-0 left-0 right-1/4 z-20 flex flex-col justify-center items-start text-left p-6 md:p-12 gap-1 md:gap-2.5 text-white">
        <h1 class="text-base sm:text-2xl md:text-3xl font-bold text-white tracking-tight leading-tight">
            {{ $title }}
        </h1>
        <p class="text-[9px] sm:text-xs md:text-sm text-white/90 font-normal leading-relaxed max-w-lg">
            {{ $subtitle }}
        </p>
    </div>
</div>
