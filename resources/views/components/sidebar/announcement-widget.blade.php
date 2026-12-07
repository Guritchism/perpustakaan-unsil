@inject('announcementService', 'App\Services\AnnouncementService')

@php
    $activeAnnouncement = $announcementService->getActiveAnnouncement();

    $typeClasses = [
        'info' => [
            'bg' => 'bg-blue-50/50',
            'border' => 'border-blue-200',
            'text' => 'text-blue-700',
            'content' => 'text-blue-900',
            'date' => 'text-blue-500',
        ],
        'warning' => [
            'bg' => 'bg-amber-50/50',
            'border' => 'border-amber-200',
            'text' => 'text-amber-700',
            'content' => 'text-amber-900',
            'date' => 'text-amber-500',
        ],
        'danger' => [
            'bg' => 'bg-red-50/50',
            'border' => 'border-red-200',
            'text' => 'text-red-700',
            'content' => 'text-red-900',
            'date' => 'text-red-500',
        ],
        'success' => [
            'bg' => 'bg-emerald-50/50',
            'border' => 'border-emerald-200',
            'text' => 'text-emerald-700',
            'content' => 'text-emerald-900',
            'date' => 'text-emerald-500',
        ],
    ];

    $classes = $activeAnnouncement ? ($typeClasses[$activeAnnouncement->type] ?? $typeClasses['info']) : null;
@endphp

<div class="flex flex-col gap-3">
    <!-- Pengumuman Card (Dynamic Style) -->
    @if($activeAnnouncement && $classes)
        <div class="{{ $classes['bg'] }} border {{ $classes['border'] }} rounded-lg p-3 shadow-xs select-none">
            <div class="flex items-center gap-1.5 {{ $classes['text'] }} font-bold text-[11px] mb-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                </svg>
                <span>{{ $activeAnnouncement->title }}</span>
            </div>
            <p class="text-[11px] {{ $classes['content'] }} leading-normal font-medium">
                {{ $activeAnnouncement->content }}
            </p>
            <span class="block text-[9px] {{ $classes['date'] }} font-medium mt-2 text-right">
                {{ $activeAnnouncement->updated_at->timezone('Asia/Jakarta')->translatedFormat('d F Y') }}
            </span>
        </div>
    @endif

    <!-- Featured Actions List -->
    @if(isset($featuredActions) && count($featuredActions) > 0)
        @foreach($featuredActions as $action)
            <div class="bg-amber-50/40 border border-amber-200 rounded-lg p-3 shadow-xs hover:shadow-md hover:translate-y-[-1px] transition-all duration-200 select-none flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-1.5 text-amber-700 font-bold text-[11px] mb-1.5">
                        <!-- Gold Star Icon (Heroicons v2 Outline) -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="h-3.5 w-3.5 text-amber-600" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499c.158-.383.74-.383.899 0l2.24 5.4 5.872.484c.418.034.585.55.274.836l-4.522 4.17 1.34 5.753c.095.41-.34.727-.708.514L12 17.567l-5.103 2.603c-.368.213-.803-.104-.708-.514l1.34-5.753-4.522-4.17c-.312-.286-.145-.802.274-.836l5.872-.484 2.24-5.4z" />
                        </svg>
                        <span>{{ $action->title }}</span>
                    </div>
                    @if(!empty($action->description))
                        <p class="text-[11px] text-amber-900 leading-normal font-medium">
                            {{ $action->description }}
                        </p>
                    @endif
                </div>
                
                <a href="{{ $action->url }}" 
                   @if($action->isExternalUrl())
                       target="_blank" 
                       rel="noopener noreferrer" 
                   @endif
                   class="inline-flex items-center justify-center gap-1 w-full mt-2.5 px-3 py-1.5 bg-amber-600 hover:bg-amber-700 active:bg-amber-800 text-white font-bold text-[10px] rounded-md transition-all shadow-xs hover:shadow cursor-pointer select-none focus:outline-none focus-visible:ring-1 focus-visible:ring-amber-500">
                    <span>{{ $action->button_text }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>
        @endforeach
    @endif
</div>
