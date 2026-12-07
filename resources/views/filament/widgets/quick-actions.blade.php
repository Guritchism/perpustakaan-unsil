<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">Aksi Cepat (Quick Actions)</x-slot>
        
        <div class="grid grid-cols-2 md:grid-cols-6 gap-4">
            @foreach ($this->getActionsData() as $action)
                <a href="{{ $action['url'] }}" 
                   target="{{ $action['target'] ?? '_self' }}"
                   class="flex flex-col items-center justify-center p-4 bg-neutral-50 hover:bg-neutral-100 dark:bg-neutral-900/40 dark:hover:bg-neutral-900/80 border border-neutral-200 dark:border-neutral-800 rounded-xl transition group text-center focus:outline-none focus:ring-2 focus:ring-[#01483A]">
                    <div class="p-3 {{ $action['color'] }} text-white rounded-lg group-hover:scale-105 transition-transform duration-200 shadow-xs mb-2">
                        <x-filament::icon icon="{{ $action['icon'] }}" class="h-5 w-5" />
                    </div>
                    <span class="text-xs font-bold text-neutral-850 dark:text-neutral-200 leading-tight">{{ $action['label'] }}</span>
                </a>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
