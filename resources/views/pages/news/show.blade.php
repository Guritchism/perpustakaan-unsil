<x-layouts.app>
    <x-slot:title>
        {{ $news->title }} - UPA Perpustakaan Universitas Siliwangi
    </x-slot:title>

    @php
        // Prepare SEO variables for the layout head
        $description = \Illuminate\Support\Str::limit(strip_tags($news->content), 200, '...');
        $ogImage = $news->thumbnail_url;
        $canonicalUrl = url('/berita/' . $news->slug);
    @endphp

    <!-- Pass metadata variables to layout implicitly -->
    @isset($description)
        @php $GLOBALS['description'] = $description; @endphp
    @endisset
    @isset($ogImage)
        @php $GLOBALS['ogImage'] = $ogImage; @endphp
    @endisset
    @isset($canonicalUrl)
        @php $GLOBALS['canonicalUrl'] = $canonicalUrl; @endphp
    @endisset

    <x-layouts.three-column>
        <div class="flex flex-col select-none max-w-4xl mx-auto w-full">

            <!-- Title -->
            <h1 class="text-xl md:text-3xl font-extrabold text-[#01483A] tracking-tight leading-tight mb-4">
                {{ $news->title }}
            </h1>

            <!-- Metadata Row -->
            <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-neutral-500 text-[10px] md:text-xs font-semibold mb-6 pb-6 border-b border-neutral-100">
                <!-- Date -->
                <div class="flex items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-[#01483A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                    </svg>
                    <span>{{ $news->published_at->translatedFormat('d F Y') }}</span>
                </div>

                <!-- Author -->
                <div class="flex items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-[#01483A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                    <span>{{ $news->author }}</span>
                </div>

                <!-- Reading Time -->
                <div class="flex items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-[#01483A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ $readingTime }} menit baca</span>
                </div>

                <!-- Views -->
                <div class="flex items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-[#01483A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.43 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>Dilihat {{ $news->view_count }} kali</span>
                </div>
            </div>

            <!-- Thumbnail Image -->
            <div class="w-full max-w-xl mx-auto aspect-video rounded-xl overflow-hidden shadow-xs border border-neutral-100 mb-6 bg-neutral-50 select-none">
                <img src="{{ $news->thumbnail_url }}" alt="{{ $news->title }}" width="600" height="400" fetchpriority="high" decoding="async" class="w-full h-full object-cover aspect-video">
            </div>

            <!-- Rich Content Editor Container -->
            <div class="rich-content text-xs md:text-sm text-neutral-700 leading-relaxed font-normal mb-8">
                {!! $news->content !!}
            </div>

            <!-- Custom Styles for Rich Text Content Styling -->
            <style>
                .rich-content h1 { font-size: 1.4rem; font-weight: 800; color: #01483A; margin-top: 1.75rem; margin-bottom: 0.75rem; line-height: 1.35; }
                .rich-content h2 { font-size: 1.2rem; font-weight: 800; color: #01483A; margin-top: 1.5rem; margin-bottom: 0.5rem; line-height: 1.35; }
                .rich-content h3 { font-size: 1.05rem; font-weight: 700; color: #01483A; margin-top: 1.25rem; margin-bottom: 0.5rem; }
                .rich-content p { margin-bottom: 1rem; }
                .rich-content ul { list-style-type: disc; padding-left: 1.25rem; margin-bottom: 1rem; }
                .rich-content ol { list-style-type: decimal; padding-left: 1.25rem; margin-bottom: 1rem; }
                .rich-content li { margin-bottom: 0.25rem; }
                .rich-content a { color: #01483A; text-decoration: underline; font-weight: 700; }
                .rich-content a:hover { color: #00382D; }
                .rich-content img { border-radius: 0.75rem; max-width: 100%; height: auto; margin: 1.5rem 0; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
                .rich-content table { width: 100%; border-collapse: collapse; margin: 1rem 0; font-size: 0.95em; }
                .rich-content th, .rich-content td { border: 1px solid #e5e7eb; padding: 0.5rem 0.75rem; text-align: left; }
                .rich-content th { bg-color: #f9fafb; font-weight: 700; color: #01483A; }
            </style>

            <!-- Attachments Section -->
            @if ($news->attachments->isNotEmpty())
                <div class="bg-neutral-50 rounded-xl border border-neutral-200/60 p-4 md:p-6 mb-8 select-none">
                    <h3 class="text-xs md:text-sm font-extrabold text-[#01483A] uppercase tracking-wider mb-4 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 0A3 3 0 1011.25 12h.008a4.499 4.499 0 004.24-3.176M18.364 5.636a9 9 0 01-12.728 0m12.728 0a9 9 0 010 12.728m-12.728 0l3.536-3.536m0 0a3 3 0 104.5 3.536m-4.5-3.536a4.499 4.499 0 00-3.536 3.536m0 0a9 9 0 010-12.728" />
                        </svg>
                        <span>Lampiran Berita (Dokumen)</span>
                    </h3>
                    
                    <div class="flex flex-col gap-3">
                        @foreach ($news->attachments as $attachment)
                            <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-neutral-200 hover:border-[#01483A]/30 hover:shadow-xs transition-all duration-200">
                                <div class="flex items-center gap-3 min-w-0 pr-3">
                                    <!-- Document Icon -->
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 bg-neutral-50 border border-neutral-100">
                                        @if ($attachment->icon === 'pdf')
                                            <!-- PDF Icon -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m.75 12h4.5m-4.5 3H12m-9-3.75h.008v.008H3v-.008z" />
                                            </svg>
                                        @elseif ($attachment->icon === 'word')
                                            <!-- Word Icon -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                            </svg>
                                        @elseif ($attachment->icon === 'excel')
                                            <!-- Excel Icon -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v16.5M20.25 3v16.5M3.75 5.25h16.5M3.75 12h16.5M3.75 18.75h16.5" />
                                            </svg>
                                        @elseif ($attachment->icon === 'archive')
                                            <!-- Zip/Archive Icon -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375C2.754 3.75 2.25 4.254 2.25 4.875v1.5c0 .621.504 1.125 1.125 1.125z" />
                                            </svg>
                                        @else
                                            <!-- Generic Document Icon -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-neutral-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h11.25m-11.25 3h11.25M9.75 8.25h1.5m-1.5 3h1.5m-7.5 3h15M3 5.625c0-.621.504-1.125 1.125-1.125h15.75c.621 0 1.125.504 1.125 1.125v12.75c0 .621-.504 1.125-1.125 1.125H4.125C3.504 19.5 3 18.996 3 18.375V5.625z" />
                                            </svg>
                                        @endif
                                    </div>
                                    
                                    <div class="min-w-0">
                                        <span class="block text-xs font-bold text-neutral-700 truncate hover:text-[#01483A]">
                                            {{ $attachment->title }}
                                        </span>
                                        <span class="block text-[10px] text-neutral-400 font-semibold mt-0.5 uppercase">
                                            {{ $attachment->formatted_size }} &bull; {{ explode('/', $attachment->mime_type)[1] ?? 'File' }}
                                        </span>
                                    </div>
                                </div>
                                
                                <!-- Download Button -->
                                <a href="{{ $attachment->download_url }}" 
                                   download
                                   class="flex items-center gap-1.5 px-3 py-1.5 bg-[#01483A] text-white hover:bg-[#00382D] rounded-lg text-[10px] md:text-xs font-extrabold shadow-xs transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#01483A] flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                    </svg>
                                    <span>Unduh</span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Back to News Button -->
            <div class="mt-4 pb-6 border-t border-neutral-100 pt-6">
                <a href="{{ route('news.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#01483A] hover:text-[#00382D] transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#01483A] rounded">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    <span>Kembali ke Berita</span>
                </a>
            </div>
        </div>
    </x-layouts.three-column>
</x-layouts.app>
