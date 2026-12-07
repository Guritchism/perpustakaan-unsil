<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">Informasi Sistem (System Information)</x-slot>
        
        @php
            $info = $this->getSystemInfo();
        @endphp

        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <div class="p-4 bg-neutral-50 dark:bg-neutral-900/40 border border-neutral-200 dark:border-neutral-800 rounded-xl select-none">
                <span class="block text-[10px] font-bold text-neutral-400 uppercase">Framework</span>
                <span class="block text-sm font-extrabold text-neutral-800 dark:text-neutral-200 mt-1">Laravel {{ $info['laravel_version'] }}</span>
            </div>

            <div class="p-4 bg-neutral-50 dark:bg-neutral-900/40 border border-neutral-200 dark:border-neutral-800 rounded-xl select-none">
                <span class="block text-[10px] font-bold text-neutral-400 uppercase">PHP Version</span>
                <span class="block text-sm font-extrabold text-neutral-800 dark:text-neutral-200 mt-1">PHP {{ $info['php_version'] }}</span>
            </div>

            <div class="p-4 bg-neutral-50 dark:bg-neutral-900/40 border border-neutral-200 dark:border-neutral-800 rounded-xl select-none">
                <span class="block text-[10px] font-bold text-neutral-400 uppercase">Database</span>
                <span class="block text-xs font-extrabold text-neutral-800 dark:text-neutral-200 mt-1 truncate" title="{{ $info['db_driver'] }} ({{ $info['db_version'] }})">
                    {{ $info['db_driver'] }} ({{ explode('-', $info['db_version'])[0] }})
                </span>
            </div>

            <div class="p-4 bg-neutral-50 dark:bg-neutral-900/40 border border-neutral-200 dark:border-neutral-800 rounded-xl select-none">
                <span class="block text-[10px] font-bold text-neutral-400 uppercase">Timezone</span>
                <span class="block text-xs font-extrabold text-neutral-800 dark:text-neutral-200 mt-1 truncate" title="{{ $info['timezone'] }}">{{ $info['timezone'] }}</span>
            </div>

            <div class="p-4 bg-neutral-50 dark:bg-neutral-900/40 border border-neutral-200 dark:border-neutral-800 rounded-xl select-none col-span-2 md:col-span-1">
                <span class="block text-[10px] font-bold text-neutral-400 uppercase">Cache Status</span>
                <span class="block text-sm font-extrabold text-[#01483A] dark:text-[#028b70] mt-1">Aktif ({{ $info['cache_driver'] }})</span>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
