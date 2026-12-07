<x-layouts.app>
    <x-slot:title>
        {{ $article->title }} | Teras Unsil
    </x-slot:title>

    <!-- Schema.org NewsArticle JSON-LD for SEO -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "NewsArticle",
      "headline": "{{ $article->title }}",
      "image": [
        "{{ $article->newspaper_image_url }}"
      ],
      "datePublished": "{{ $article->published_at->toIso8601String() }}",
      "dateModified": "{{ $article->updated_at->toIso8601String() }}",
      "author": {
        "@@type": "Person",
        "name": "{{ $article->author }}"
      },
      "publisher": {
        "@@type": "Organization",
        "name": "UPA Perpustakaan Universitas Siliwangi",
        "logo": {
          "@@type": "ImageObject",
          "url": "{{ asset('assets/logos/favicon-perpustakaan.svg') }}"
        }
      },
      "description": "Kliping publikasi Teras Unsil: {{ $article->title }} oleh {{ $article->author }}"
    }
    </script>

    <x-layouts.three-column>
        <div id="teras-unsil-detail-wrapper" class="flex flex-col gap-6">
            
            @if(isset($isPreview) && $isPreview)
                <!-- Preview Banner Notice -->
                <div class="bg-amber-50 border border-amber-250 rounded-xl p-4 flex items-center gap-3 text-amber-800 shadow-xs select-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-amber-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <div class="flex flex-col">
                        <span class="text-xs font-extrabold">Mode Pratinjau Tulisan</span>
                        <span class="text-[10px] text-amber-700 font-medium mt-0.5">Tulisan ini sedang dipratinjau. Pastikan seluruh konten, heading, gambar koran, dan spacing sudah sesuai sebelum diterbitkan.</span>
                    </div>
                </div>
            @endif

            <!-- Back to index -->
            <div class="flex items-center">
                <a href="{{ route('teras-unsil') }}" class="inline-flex items-center gap-1 text-[#01483A] hover:text-primary-750 text-xs font-bold transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    <span>Kembali ke Teras Unsil</span>
                </a>
            </div>

            <!-- Main Article Card (1-Column Layout) -->
            <article class="bg-white border border-neutral-100 rounded-2xl p-6 md:p-8 shadow-xs flex flex-col gap-6">
                <!-- Header Metadata -->
                <div class="flex flex-col gap-3.5 border-b border-neutral-100 pb-5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="bg-[#E6F3F0] text-[#01483A] text-[9px] md:text-[10px] font-extrabold px-2.5 py-0.5 rounded-md select-none">
                            Radar Tasikmalaya
                        </span>
                        <span class="text-neutral-400 text-[10px] md:text-xs">•</span>
                        <span class="text-neutral-500 text-[10px] md:text-xs font-bold">
                            {{ $article->formatted_published_date }}
                        </span>
                    </div>

                    <!-- Articles Header -->
                    <div class="flex flex-col gap-4">
                        @if(!empty($article->articles) && count($article->articles) > 0)
                            @foreach($article->articles as $art)
                                <div class="flex flex-col gap-1.5 {{ !$loop->first ? 'border-t border-neutral-100 pt-4' : '' }}">
                                    <h1 class="text-lg md:text-2xl font-black text-neutral-900 leading-tight tracking-tight">
                                        {{ $art['title'] }}
                                    </h1>
                                    
                                    <!-- Author Meta info -->
                                    <div class="flex items-center gap-2.5 text-neutral-700 text-xs md:text-sm font-semibold select-none mt-1">
                                        <div class="w-7 h-7 rounded-full bg-[#01483A] text-white flex items-center justify-center font-bold text-xs flex-shrink-0">
                                            {{ substr($art['author'], 0, 1) }}
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-neutral-900 font-extrabold text-[11px] md:text-xs">Oleh: {{ $art['author'] }}</span>
                                            @if(!empty($art['author_position']))
                                                <span class="text-neutral-500 text-[9.5px] md:text-[10.5px] font-medium leading-none mt-0.5">{{ $art['author_position'] }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="flex flex-col gap-1.5">
                                <h1 class="text-lg md:text-2xl font-black text-neutral-900 leading-tight tracking-tight">
                                    {{ $article->title }}
                                </h1>
                                
                                <div class="flex items-center gap-2.5 text-neutral-700 text-xs md:text-sm font-semibold select-none mt-1">
                                    <div class="w-7 h-7 rounded-full bg-[#01483A] text-white flex items-center justify-center font-bold text-xs flex-shrink-0">
                                        {{ substr($article->author, 0, 1) }}
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-neutral-900 font-extrabold text-[11px] md:text-xs">Oleh: {{ $article->author }}</span>
                                        @if($article->author_position)
                                            <span class="text-neutral-500 text-[9.5px] md:text-[10.5px] font-medium leading-none mt-0.5">{{ $article->author_position }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Newspaper Image Documentation (Centered & Clean) -->
                <div class="flex flex-col gap-2 items-center bg-neutral-50 border border-neutral-100 p-4 rounded-xl">
                    <div class="max-w-md w-full overflow-hidden rounded-lg shadow-xs bg-white border border-neutral-200 p-2 flex items-center justify-center">
                        <img src="{{ $article->newspaper_image_url }}" alt="Dokumentasi Koran Radar Tasikmalaya - {{ $article->title }}" class="w-full h-auto object-contain max-h-[350px] rounded">
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 w-full max-w-md mt-2 select-none">
                        <p class="text-[10px] md:text-xs text-neutral-500 font-medium">Bukti Cetak Publikasi Media Radar Tasikmalaya</p>
                        <a href="{{ $article->newspaper_image_url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 text-[#01483A] hover:text-primary-750 text-[10px] md:text-xs font-bold transition-colors">
                            <span>Buka Gambar Koran Ukuran Penuh</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Artikel Terkait -->
            @if($relatedArticles->count() > 0)
                <section aria-labelledby="related-articles-heading" class="flex flex-col gap-4 mt-4">
                    <x-ui.section-header title="Tulisan Teras Unsil Lainnya" id="related-articles-heading" />
                    
                    <div class="flex flex-row overflow-x-auto sm:grid sm:grid-cols-2 md:grid-cols-3 gap-4 w-full snap-x snap-mandatory scrollbar-hide py-1 px-0.5 scroll-smooth">
                        @foreach($relatedArticles as $related)
                            <div class="flex-shrink-0 w-[290px] sm:w-auto snap-start">
                                <x-ui.teras-unsil-card :item="$related" />
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

        </div>
    </x-layouts.three-column>
</x-layouts.app>
