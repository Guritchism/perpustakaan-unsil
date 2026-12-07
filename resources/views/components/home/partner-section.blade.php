@props([
    'partners' => []
])

<div class="flex flex-col select-none border-t border-neutral-200/55 pt-6 mt-2">
    <!-- Mobile Auto-scrolling Marquee (visible only on mobile) -->
    <div class="flex sm:hidden overflow-hidden relative w-full group/marquee">
        <div class="animate-marquee-slow gap-4 py-1">
            @foreach ($partners as $partner)
                <x-home.partner-logo :partner="$partner" />
            @endforeach
            <!-- Duplicate for seamless loop -->
            @foreach ($partners as $partner)
                <x-home.partner-logo :partner="$partner" />
            @endforeach
        </div>
    </div>

    <!-- Desktop/Tablet Standard Flex Row (hidden on mobile) -->
    <div class="hidden sm:flex sm:flex-wrap items-center justify-center gap-4 md:gap-5 w-full">
        @foreach ($partners as $partner)
            <div class="w-[130px] sm:w-[140px] md:w-[150px] lg:w-[160px] flex-shrink-0">
                <x-home.partner-logo :partner="$partner" />
            </div>
        @endforeach
    </div>
</div>

<style>
    @keyframes partnerMarquee {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    .animate-marquee-slow {
        display: flex;
        width: max-content;
        animation: partnerMarquee 15s linear infinite;
        /* Compenses flex gap */
        padding-right: 1rem;
    }
    .group\/marquee:active .animate-marquee-slow,
    .group\/marquee:hover .animate-marquee-slow {
        animation-play-state: paused;
    }
</style>
