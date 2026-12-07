@inject('statusService', 'App\Services\LibraryStatusService')
@php
    $status = $statusService->getStatus();
@endphp

<div class="flex flex-col gap-2.5 border-t border-neutral-200 pt-3 select-none">
    @if(!$status['configured'])
        <p class="text-[11px] text-neutral-500 font-medium">{{ $status['message'] }}</p>
    @else
        <h3 class="text-[11px] font-bold text-neutral-800 uppercase tracking-wider mb-0.5">Perpustakaan Hari Ini :</h3>
        
        <!-- Part 1: Current Status Badge -->
        @if($status['is_open'])
            <div class="flex items-center gap-1.5 self-start px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200/50">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-pulse" aria-hidden="true"></span>
                <span>Sedang Buka</span>
            </div>
        @else
            <div class="flex items-center gap-1.5 self-start px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-800 border border-rose-200/50">
                <span class="w-1.5 h-1.5 rounded-full bg-rose-600" aria-hidden="true"></span>
                <span>Sedang Tutup</span>
            </div>
        @endif

        <!-- Part 2: Today's Info Details -->
        <div class="flex flex-col text-[11px] text-neutral-600 font-medium leading-relaxed gap-0.5 mt-0.5">
            @foreach($status['today']['lines'] as $line)
                @if(str_contains($line, 'Hari ini'))
                    <span class="text-neutral-800 font-bold">{{ $line }}</span>
                @elseif(str_contains($line, 'sedang tutup') || str_contains($line, 'Buka kembali'))
                    <span class="text-neutral-500">{{ $line }}</span>
                @elseif(str_contains($line, 'WIB') && !str_contains($line, 'Tutup pukul'))
                    <span class="text-neutral-800 font-bold text-xs">{{ $line }}</span>
                @else
                    <span>{{ $line }}</span>
                @endif
            @endforeach
        </div>

        <!-- Part 3: Weekly Operating Hours Accordion (Vanilla JS) -->
        <div class="flex flex-col gap-2 border-t border-neutral-200/80 pt-2.5 mt-1">
            <!-- Header Trigger Button -->
            <button type="button" id="toggle-operating-hours" class="flex items-center justify-between w-full text-[10px] font-bold text-neutral-700 uppercase tracking-wider mb-0.5 focus:outline-none group cursor-pointer">
                <span>Jam Operasional</span>
                <svg id="accordion-chevron" xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-neutral-500 group-hover:text-primary-700 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            
            <!-- Collapsible Body (Animated) -->
            <div id="operating-hours-content" class="grid grid-rows-[0fr] opacity-0 transition-all duration-300 ease-in-out overflow-hidden mt-1">
                <div class="min-h-0 flex flex-col gap-1.5">
                    @foreach($status['weekly'] as $dayGroup)
                        <div class="text-[11px] leading-snug {{ $dayGroup['is_today'] ? 'bg-primary-50/40 border-l-2 border-primary-600 pl-2 pr-1 py-0.5 rounded-r-sm' : 'pl-2.5' }}">
                            <div class="font-bold {{ $dayGroup['is_today'] ? 'text-primary-800' : 'text-neutral-800' }}">
                                {{ $dayGroup['label'] }}
                            </div>
                            <div class="font-medium {{ $dayGroup['is_today'] ? 'text-primary-700' : 'text-neutral-600' }}">
                                {{ $dayGroup['hours'] }}
                            </div>
                            @if(!empty($dayGroup['break']))
                                <div class="text-[10px] text-neutral-500 font-normal">
                                    {{ $dayGroup['break'] }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>

<script>
    document.addEventListener('turbo:load', () => {
        const toggleBtn = document.getElementById('toggle-operating-hours');
        const content = document.getElementById('operating-hours-content');
        const chevron = document.getElementById('accordion-chevron');

        if (toggleBtn && content && chevron) {
            toggleBtn.addEventListener('click', () => {
                const isOpen = content.classList.contains('grid-rows-[1fr]');
                if (isOpen) {
                    content.classList.remove('grid-rows-[1fr]', 'opacity-100');
                    content.classList.add('grid-rows-[0fr]', 'opacity-0');
                    chevron.classList.remove('rotate-180');
                } else {
                    content.classList.remove('grid-rows-[0fr]', 'opacity-0');
                    content.classList.add('grid-rows-[1fr]', 'opacity-100');
                    chevron.classList.add('rotate-180');
                }
            });
        }
    });
</script>
