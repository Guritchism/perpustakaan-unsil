<x-filament-panels::page>
    @if($lastUpdatedInfo)
        <!-- Website Settings Versioning Info Banner -->
        <div class="p-3.5 bg-neutral-50 border border-neutral-200 rounded-xl shadow-xs flex items-center gap-3 select-none">
            <div class="w-8 h-8 rounded-full bg-amber-50 text-amber-700 flex items-center justify-center flex-shrink-0 border border-amber-100" style="width: 2rem; height: 2rem;">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" style="width: 1.25rem; height: 1.25rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 111.063.852l-.708 2.836a.75.75 0 001.063.852l.041-.028M12 20.25a8.25 8.25 0 110-16.5 8.25 8.25 0 010 16.5zm0-11.25a.75.75 0 110-1.5.75 0 010 1.5z" />
                </svg>
            </div>
            <span class="text-xs text-neutral-600 font-semibold leading-relaxed">
                {{ $lastUpdatedInfo }}
            </span>
        </div>
    @endif

    <form wire:submit="save">
        {{ $this->form }}

        <div class="mt-6 flex flex-wrap gap-3">
            @foreach ($this->getFormActions() as $action)
                {{ $action }}
            @endforeach
        </div>
    </form>
</x-filament-panels::page>
