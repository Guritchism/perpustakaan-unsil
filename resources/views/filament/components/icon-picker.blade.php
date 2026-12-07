<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <style>
        .icon-picker-container {
            display: flex;
            flex-direction: column;
            gap: 16px;
            padding: 16px;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            background-color: #ffffff;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        }
        .dark .icon-picker-container {
            border-color: #374151;
            background-color: #1f2937;
        }
        .icon-picker-search {
            display: block;
            width: 100%;
            max-width: 288px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            padding: 8px 12px;
            font-size: 13px;
            line-height: 20px;
            outline: none;
            transition: border-color 0.15s ease;
        }
        .icon-picker-search:focus {
            border-color: rgb(var(--primary-600, 22, 163, 74));
            box-shadow: 0 0 0 2px rgba(var(--primary-600, 22, 163, 74), 0.2);
        }
        .dark .icon-picker-search {
            border-color: #4b5563;
            background-color: #374151;
            color: #ffffff;
        }
        .dark .icon-picker-search:focus {
            border-color: rgb(var(--primary-500, 34, 197, 94));
        }
        
        /* Grid layout */
        .icon-picker-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            max-height: 260px;
            overflow-y: auto;
            padding: 8px;
            background-color: rgba(249, 250, 251, 0.7);
            border-radius: 12px;
        }
        .dark .icon-picker-grid {
            background-color: rgba(17, 24, 39, 0.7);
        }
        @media (min-width: 640px) {
            .icon-picker-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }
        @media (min-width: 768px) {
            .icon-picker-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }
        @media (min-width: 1024px) {
            .icon-picker-grid {
                grid-template-columns: repeat(5, minmax(0, 1fr));
            }
        }
        
        /* Card item */
        .icon-picker-card {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 12px;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            text-align: center;
            cursor: pointer;
            user-select: none;
            height: 90px;
            background-color: #ffffff;
            transition: all 0.2s ease-in-out;
            outline: none;
        }
        .dark .icon-picker-card {
            border-color: #374151;
            background-color: #1f2937;
        }
        .icon-picker-card:hover {
            border-color: rgb(var(--primary-600, 22, 163, 74));
            background-color: rgba(var(--primary-500, 34, 197, 94), 0.04);
        }
        .icon-picker-card:focus-visible {
            box-shadow: 0 0 0 2px rgba(var(--primary-600, 22, 163, 74), 0.4);
        }
        .icon-picker-card.is-selected {
            border-color: rgb(var(--primary-600, 22, 163, 74));
            background-color: rgba(var(--primary-500, 34, 197, 94), 0.08);
            box-shadow: 0 0 0 2px rgba(var(--primary-600, 22, 163, 74), 0.2);
        }
        .dark .icon-picker-card.is-selected {
            border-color: rgb(var(--primary-500, 34, 197, 94));
            background-color: rgba(var(--primary-500, 34, 197, 94), 0.15);
        }
        
        /* Icon wrapper */
        .icon-picker-icon-wrapper {
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgb(var(--primary-600, 22, 163, 74));
            transition: transform 0.2s ease-in-out;
        }
        .dark .icon-picker-icon-wrapper {
            color: rgb(var(--primary-400, 74, 222, 128));
        }
        .icon-picker-card.is-selected .icon-picker-icon-wrapper {
            transform: scale(1.1);
        }
        .icon-picker-icon-wrapper svg {
            width: 28px;
            height: 28px;
        }
        
        /* Check Badge */
        .icon-picker-check-badge {
            position: absolute;
            top: 6px;
            right: 6px;
            display: flex;
            height: 16px;
            width: 16px;
            align-items: center;
            justify-content: center;
            background-color: rgb(var(--primary-600, 22, 163, 74));
            color: #ffffff;
            border-radius: 50%;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.15);
        }
        .dark .icon-picker-check-badge {
            background-color: rgb(var(--primary-500, 34, 197, 94));
        }
        .icon-picker-check-badge svg {
            height: 10px;
            width: 10px;
        }
        
        /* Labels */
        .icon-picker-label {
            font-size: 11px;
            font-weight: 550;
            color: #4b5563;
            margin-top: 8px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            width: 100%;
            padding: 0 2px;
        }
        .dark .icon-picker-label {
            color: #d1d5db;
        }
        
        /* Categories */
        .icon-picker-categories {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            padding-top: 4px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f3f4f6;
        }
        .dark .icon-picker-categories {
            border-bottom-color: rgba(55, 65, 81, 0.5);
        }
        .icon-picker-category-btn {
            padding: 6px 12px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease-in-out;
            border: none;
            outline: none;
        }
        .icon-picker-category-btn.is-active {
            background-color: rgb(var(--primary-600, 22, 163, 74));
            color: #ffffff;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }
        .dark .icon-picker-category-btn.is-active {
            background-color: rgb(var(--primary-500, 34, 197, 94));
        }
        .icon-picker-category-btn:not(.is-active) {
            background-color: #f3f4f6;
            color: #4b5563;
        }
        .dark .icon-picker-category-btn:not(.is-active) {
            background-color: #374151;
            color: #d1d5db;
        }
        .icon-picker-category-btn:not(.is-active):hover {
            background-color: #e5e7eb;
        }
        .dark .icon-picker-category-btn:not(.is-active):hover {
            background-color: #4b5563;
        }
    </style>

    <div 
        x-data="{
            state: $wire.$entangle('{{ $getStatePath() }}'),
            search: '',
            category: 'all',
            icons: @js(array_map(fn($case) => [
                'value' => $case->value,
                'label' => $case->getLabel(),
                'category' => $case->getCategory(),
                'path' => $case->getSvgPath()
            ], \App\Enums\IconLibrary::cases())),
            categories: [
                'all',
                'Library',
                'Academic',
                'People',
                'Event',
                'Media',
                'Digital',
                'Contact',
                'General'
            ]
        }"
        class="icon-picker-container"
    >
        <!-- Search & Info Bar -->
        <div class="flex flex-col sm:flex-row gap-3 items-center justify-between" style="display: flex; justify-content: space-between; align-items: center; gap: 12px; width: 100%;">
            <input 
                type="text" 
                x-model="search" 
                placeholder="Cari ikon layanan..." 
                class="icon-picker-search"
            />
            
            <div class="text-xs text-gray-500 dark:text-gray-400 font-medium">
                Terpilih: <span class="text-primary-600 dark:text-primary-400 font-bold" style="color: rgb(var(--primary-600, 22, 163, 74)); font-weight: 700;" x-text="state ? (icons.find(i => i.value === state)?.label.split(' (')[0] ?? state) : '(Belum Memilih)'"></span>
            </div>
        </div>

        <!-- Category Tabs -->
        <div class="icon-picker-categories">
            <template x-for="cat in categories" :key="cat">
                <button 
                    type="button"
                    @click="category = cat"
                    :class="category === cat ? 'icon-picker-category-btn is-active' : 'icon-picker-category-btn'"
                    x-text="cat === 'all' ? 'Semua' : cat"
                ></button>
            </template>
        </div>

        <!-- Icons Grid -->
        <div class="icon-picker-grid">
            <template x-for="icon in icons" :key="icon.value">
                <button 
                    type="button"
                    x-show="(category === 'all' || icon.category === category) && (search === '' || icon.label.toLowerCase().includes(search.toLowerCase()) || icon.value.toLowerCase().includes(search.toLowerCase()))"
                    @click="state = icon.value"
                    :class="state === icon.value ? 'icon-picker-card is-selected' : 'icon-picker-card'"
                    :aria-label="'Pilih ikon ' + icon.label.split(' (')[0]"
                    :aria-selected="state === icon.value ? 'true' : 'false'"
                >
                    <!-- Check Badge at corner -->
                    <span class="icon-picker-check-badge" x-show="state === icon.value">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                    </span>

                    <!-- Icon SVG wrapper -->
                    <div class="icon-picker-icon-wrapper">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" x-html="icon.path"></svg>
                    </div>
                    
                    <!-- Label -->
                    <span class="icon-picker-label" x-text="icon.label.split(' (')[0]"></span>
                </button>
            </template>
        </div>
    </div>
</x-dynamic-component>
