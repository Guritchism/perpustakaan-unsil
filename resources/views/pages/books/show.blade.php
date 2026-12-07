<x-layouts.app>
    <x-slot:title>
        {{ $isSkeleton ? 'Memuat Detail Buku...' : $book->title }} - UPA Perpustakaan Universitas Siliwangi
    </x-slot:title>

    <x-layouts.three-column>
        <div id="book-content-wrapper" class="{{ $isSkeleton ? 'pointer-events-none' : '' }} flex flex-col gap-6">

            <!-- Detail Grid Layout -->
            <div class="grid grid-cols-1 md:grid-cols-[180px_1fr] gap-6 md:gap-8">
                
                <!-- Left Details Column (Cover & OPAC CTA & Inventory Cards) -->
                <div class="flex flex-col gap-6">
                    <!-- Cover Image -->
                    <div id="book-cover-container" class="w-[140px] md:w-full aspect-[3/4] mx-auto md:mx-0 rounded-lg overflow-hidden border border-neutral-200/50 shadow-sm relative bg-neutral-50">
                        @if ($isSkeleton)
                            <div class="absolute inset-0 bg-neutral-200 animate-pulse"></div>
                        @else
                            <img src="{{ $book->localCoverUrl() }}" alt="Sampul buku {{ $book->title }}" width="300" height="400" fetchpriority="high" decoding="async" class="w-full h-full object-cover aspect-[3/4]">
                        @endif
                    </div>

                    <!-- OPAC CTA Button -->
                    <div id="cta-container" class="w-[140px] md:w-full mx-auto md:mx-0">
                        @if ($isSkeleton)
                            <div class="h-10 w-full bg-neutral-200 animate-pulse rounded-md"></div>
                        @else
                            <a href="{{ $book->opacDetailUrl ?? 'https://digilib.unsil.ac.id/index.php?p=show_detail&id=' . $book->id }}" 
                               target="_blank" 
                               rel="noopener noreferrer" 
                               class="w-full py-2.5 px-4 bg-primary-600 hover:bg-primary-700 text-white rounded-md font-bold text-sm tracking-wide text-center flex items-center justify-center gap-2 transition-all duration-150 ease-out hover:-translate-y-0.5 hover:shadow-sm active:translate-y-0 focus:outline-none focus:ring-2 focus:ring-primary-500">
                                <span>Lihat di Digilib</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                </svg>
                            </a>
                        @endif
                    </div>

                    <!-- Copies Statistics Inventory Cards -->
                    <div class="flex flex-col gap-3 w-full max-w-[240px] mx-auto md:mx-0">
                        <h3 class="text-[14px] font-semibold text-neutral-800 tracking-tight text-center md:text-left">Status Ketersediaan</h3>
                        <div class="grid grid-cols-3 gap-2">
                            <!-- Total -->
                            <div class="border border-neutral-200 rounded-md py-2.5 px-1.5 text-center bg-white shadow-sm flex flex-col items-center">
                                <span id="copies-total" class="text-[18px] font-bold text-neutral-800 {{ $isSkeleton ? 'h-6 w-8 bg-neutral-200 animate-pulse rounded-md' : '' }}">{{ $isSkeleton ? '' : $book->availability['total_copies'] }}</span>
                                <span class="text-[9px] font-normal text-neutral-500 mt-0.5">Total</span>
                            </div>
                            <!-- Tersedia -->
                            <div class="border border-neutral-200 rounded-md py-2.5 px-1.5 text-center bg-white shadow-sm flex flex-col items-center">
                                <span id="copies-available" class="text-[18px] font-bold text-neutral-800 {{ $isSkeleton ? 'h-6 w-8 bg-neutral-200 animate-pulse rounded-md' : '' }}">{{ $isSkeleton ? '' : $book->availability['available_copies'] }}</span>
                                <span class="text-[9px] font-normal text-neutral-500 mt-0.5">Tersedia</span>
                            </div>
                            <!-- Dipinjam -->
                            <div class="border border-neutral-200 rounded-md py-2.5 px-1.5 text-center bg-white shadow-sm flex flex-col items-center">
                                <span id="copies-borrowed" class="text-[18px] font-bold text-neutral-800 {{ $isSkeleton ? 'h-6 w-8 bg-neutral-200 animate-pulse rounded-md' : '' }}">{{ $isSkeleton ? '' : max(0, $book->availability['total_copies'] - $book->availability['available_copies']) }}</span>
                                <span class="text-[9px] font-normal text-neutral-500 mt-0.5">Dipinjam</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Details Column (Title, Badges, Description, Metadata List, Attachments) -->
                <div class="flex flex-col gap-6">
                    <!-- Hero Header Details -->
                    <div class="flex flex-col gap-3">
                        <!-- Subjects Badges -->
                        <div id="subject-badges-container" class="flex flex-wrap gap-2">
                            @if ($isSkeleton)
                                <div class="h-6 w-20 bg-neutral-200 animate-pulse rounded-md"></div>
                                <div class="h-6 w-24 bg-neutral-200 animate-pulse rounded-md"></div>
                            @else
                                @foreach ($book->subjects as $subject)
                                    <span class="px-2.5 py-1 text-[9px] md:text-[10px] font-extrabold uppercase bg-primary-50 text-primary-600 rounded-[4px] tracking-wider">
                                        {{ $subject }}
                                    </span>
                                @endforeach
                                @if (empty($book->subjects))
                                    <span class="px-2.5 py-1 text-[9px] md:text-[10px] font-extrabold uppercase bg-neutral-100 text-neutral-600 rounded-[4px] tracking-wider">
                                        Buku
                                    </span>
                                @endif
                            @endif
                        </div>

                        <!-- Title -->
                        <h1 id="book-title" class="text-[28px] font-bold text-neutral-900 tracking-tight leading-tight {{ $isSkeleton ? 'h-9 w-3/4 bg-neutral-200 animate-pulse rounded-md' : '' }}">
                            {{ $isSkeleton ? '' : $book->title }}
                        </h1>

                        <!-- Author & Year -->
                        <p id="book-author-line" class="text-sm text-neutral-500 font-medium {{ $isSkeleton ? 'h-5 w-1/3 bg-neutral-200 animate-pulse rounded-md mt-1' : '' }}">
                            {{ $isSkeleton ? '' : $book->authorLine }}
                        </p>

                        <!-- Status Availability Badge -->
                        <div class="flex items-center mt-1">
                            <span id="availability-status-badge" class="px-3 py-1 text-[11px] font-bold rounded-full text-white {{ $isSkeleton ? 'h-6 w-16 bg-neutral-200 animate-pulse' : $book->availabilityColor }}">
                                {{ $isSkeleton ? '' : $book->availabilityLabel }}
                            </span>
                        </div>
                    </div>

                    <hr class="border-neutral-200">

                    <!-- Description -->
                    <div id="description-section" class="flex flex-col gap-2 {{ !$isSkeleton && empty($book->description) ? 'hidden' : '' }}">
                        <h3 class="text-[18px] font-semibold text-neutral-800 tracking-tight">Ringkasan Buku</h3>
                        <p id="book-description" class="text-sm leading-relaxed text-neutral-700 text-justify whitespace-pre-line {{ $isSkeleton ? 'h-24 w-full bg-neutral-200 animate-pulse rounded-md' : '' }}">
                            {{ $isSkeleton ? '' : $book->description }}
                        </p>
                    </div>

                    <!-- Metadata Description List -->
                    <div class="flex flex-col gap-3">
                        <h3 class="text-[18px] font-semibold text-neutral-800 tracking-tight">Detail Informasi</h3>
                        <dl id="metadata-list" class="flex flex-col text-sm text-neutral-700">
                            @if ($isSkeleton)
                                @for ($k = 0; $k < 5; $k++)
                                    <div class="py-3 border-b border-neutral-200 flex flex-col gap-1">
                                        <div class="h-4 w-20 bg-neutral-200 animate-pulse rounded-md"></div>
                                        <div class="h-5 w-40 bg-neutral-200 animate-pulse rounded-md"></div>
                                    </div>
                                @endfor
                            @else
                                <div class="py-3 border-b border-neutral-200 grid grid-cols-1 sm:grid-cols-4 gap-1 sm:gap-4 items-center">
                                    <dt class="font-medium text-neutral-500 sm:col-span-1">Penerbit</dt>
                                    <dd class="font-semibold text-neutral-800 sm:col-span-3">{{ $book->publisherName ?: '-' }}</dd>
                                </div>
                                <div class="py-3 border-b border-neutral-200 grid grid-cols-1 sm:grid-cols-4 gap-1 sm:gap-4 items-center">
                                    <dt class="font-medium text-neutral-500 sm:col-span-1">ISBN</dt>
                                    <dd class="font-semibold text-neutral-800 sm:col-span-3">{{ $book->isbn ?: '-' }}</dd>
                                </div>
                                <div class="py-3 border-b border-neutral-200 grid grid-cols-1 sm:grid-cols-4 gap-1 sm:gap-4 items-center">
                                    <dt class="font-medium text-neutral-500 sm:col-span-1">No. Panggil</dt>
                                    <dd class="font-semibold text-neutral-800 sm:col-span-3">{{ $book->callNumber ?: '-' }}</dd>
                                </div>
                                <div class="py-3 border-b border-neutral-200 grid grid-cols-1 sm:grid-cols-4 gap-1 sm:gap-4 items-center">
                                    <dt class="font-medium text-neutral-500 sm:col-span-1">Bahasa</dt>
                                    <dd class="font-semibold text-neutral-800 sm:col-span-3">{{ $book->language ?: '-' }}</dd>
                                </div>
                                <div class="py-3 border-b border-neutral-200 grid grid-cols-1 sm:grid-cols-4 gap-1 sm:gap-4 items-center">
                                    <dt class="font-medium text-neutral-500 sm:col-span-1">Kolasi / Halaman</dt>
                                    <dd class="font-semibold text-neutral-800 sm:col-span-3">{{ $book->collation ?: '-' }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>

                    <!-- Attachments Section -->
                    <div id="attachments-section" class="flex flex-col gap-3 {{ $isSkeleton || !empty($book->attachments) ? '' : 'hidden' }}">
                        <h3 class="text-[18px] font-semibold text-neutral-800 tracking-tight">Lampiran File</h3>
                        <div id="attachments-list" class="flex flex-col gap-2">
                            @if ($isSkeleton)
                                <div class="h-10 w-full bg-neutral-200 animate-pulse rounded-md"></div>
                            @else
                                @foreach ($book->attachments as $attachment)
                                    <a href="{{ $attachment['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="p-3 border border-neutral-200 rounded-md hover:border-primary-400 hover:bg-primary-50 transition-colors flex items-center justify-between text-neutral-700 hover:text-primary-700">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                            <span class="font-semibold text-xs">{{ $attachment['title'] ?? $attachment['file_name'] ?? 'File Lampiran' }}</span>
                                        </div>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                    </a>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

            </div>

            <hr class="border-neutral-200">

            <!-- Related Books Section (Bottom of Center Content, Carousel layout) -->
            <div id="related-books-section" class="flex flex-col gap-6 {{ $isSkeleton ? 'hidden' : '' }}">
                <h2 class="text-[22px] font-semibold text-neutral-900 tracking-tight">Rekomendasi Lainnya</h2>
                
                <div class="relative w-full group/carousel">
                    <!-- Navigation Buttons -->
                    <button type="button" id="related-prev-btn" 
                            onclick="document.getElementById('related-books-scroll').scrollBy({ left: -240, behavior: 'smooth' })"
                            class="hidden md:flex absolute -left-4 top-[50%] -translate-y-1/2 z-20 w-8 h-8 rounded-full border border-neutral-200 bg-white/95 text-neutral-600 hover:text-primary-700 hover:border-primary-300 items-center justify-center transition-all duration-150 cursor-pointer shadow-xs focus:outline-none" 
                            aria-label="Geser ke kiri">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <button type="button" id="related-next-btn" 
                            onclick="document.getElementById('related-books-scroll').scrollBy({ left: 240, behavior: 'smooth' })"
                            class="hidden md:flex absolute -right-4 top-[50%] -translate-y-1/2 z-20 w-8 h-8 rounded-full border border-neutral-200 bg-white/95 text-neutral-600 hover:text-primary-700 hover:border-primary-300 items-center justify-center transition-all duration-150 cursor-pointer shadow-xs focus:outline-none" 
                            aria-label="Geser ke kanan">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>

                    <div id="related-books-scroll" class="flex flex-row overflow-x-auto snap-x snap-mandatory scrollbar-hide gap-4 md:gap-6 mt-1 py-2 px-0.5 w-full scroll-smooth">
                        @if (!$isSkeleton)
                            @foreach ($relatedBooks as $related)
                                @php
                                    $relatedDto = is_array($related) ? \App\DTOs\BookSummaryData::fromArray($related) : $related;
                                @endphp
                                <div class="flex-shrink-0 w-[120px] sm:w-[140px] md:w-[160px] lg:w-[170px] snap-start">
                                    <x-ui.book-card 
                                        :title="$relatedDto->title" 
                                        :author="$relatedDto->authorLine" 
                                        :category="$relatedDto->badgeLabel"
                                        :badgeBg="$relatedDto->availabilityBadgeColor"
                                        :coverImage="$relatedDto->localCoverUrl()" 
                                        :digilibUrl="$relatedDto->detailUrl"
                                        :target="'_self'"
                                    />
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </x-layouts.three-column>

    @if ($isSkeleton)
    <script>
        document.addEventListener("turbo:load", function () {
            const bookId = {{ $bookId }};
            const endpoint = `{{ route('books.json', $bookId) }}`;
            
            // Helper function to normalize cover URL to absolute URL on digilib.unsil.ac.id
            function normalizeCoverUrl(url) {
                if (!url) return '';
                url = url.trim().replace(/ /g, '%20');
                if (/^https?:\/\//i.test(url)) {
                    return url;
                }
                if (url.startsWith('/')) {
                    url = url.substring(1);
                }
                if (url.startsWith('images/docs/')) {
                    return 'https://digilib.unsil.ac.id/' + url;
                }
                return 'https://digilib.unsil.ac.id/images/docs/' + url;
            }

            fetch(endpoint)
                .then(response => {
                    if (!response.ok) {
                        if (response.status === 404) {
                            window.location.href = '/404';
                            throw new Error('Book not found');
                        }
                        throw new Error('Server response error');
                    }
                    return response.json();
                })
                .then(data => {
                    if (!data.success) {
                        throw new Error(data.message || 'Failed to load details');
                    }
                    
                    const book = data.book;
                    const related = data.related || [];

                    // 1. Process Metadata Presenter Logic on Client Side
                    const authors = Array.isArray(book.authors) 
                        ? book.authors.map(a => typeof a === 'object' ? a.name : a)
                        : [];
                    const authorString = authors.length === 0 ? 'Penulis Tidak Diketahui' : authors.join(', ');
                    const publishYear = book.publication_year || book.publish_year || null;
                    const authorLine = authorString + (publishYear ? ' - ' + publishYear : '');

                    const publisherName = book.publisher ? (typeof book.publisher === 'object' ? book.publisher.name : book.publisher) : null;
                    
                    // Subjects
                    let subjects = [];
                    if (Array.isArray(book.subjects)) {
                        subjects = book.subjects.map(s => typeof s === 'object' ? s.name : s);
                    } else if (book.subject) {
                        subjects = [book.subject];
                    }
                    subjects = subjects.map(s => {
                        let cleaned = s.trim().replace(/[;,]+$/, '');
                        if (cleaned.toUpperCase() === cleaned) {
                            cleaned = cleaned.toLowerCase().replace(/\b\w/g, c => c.toUpperCase());
                        }
                        return cleaned;
                    });

                    // Availability
                    const totalCopies = parseInt(book.availability?.total_copies || 0);
                    const availableCopies = parseInt(book.availability?.available_copies || 0);
                    const isAvailable = !!book.availability?.available;
                    const borrowedCopies = Math.max(0, totalCopies - availableCopies);
                    
                    const availabilityColor = isAvailable ? 'bg-emerald-600/95' : 'bg-rose-600/95';
                    const availabilityLabel = isAvailable ? 'Tersedia' : 'Dipinjam';

                    // Cover Proxy URL
                    let coverProxyUrl = '{{ asset('images/book-placeholder.png') }}';
                    if (book.cover_url) {
                        const normalizedCover = normalizeCoverUrl(book.cover_url);
                        coverProxyUrl = `{{ route('books.cover') }}?url=${btoa(normalizedCover)}`;
                    }

                    // 2. Inject Into DOM Elements
                    document.title = `${book.title} - UPA Perpustakaan Universitas Siliwangi`;
                    const breadcrumbTitle = document.getElementById('breadcrumb-title');
                    if (breadcrumbTitle) {
                        breadcrumbTitle.textContent = book.title;
                    }
                    
                    // Title
                    const titleEl = document.getElementById('book-title');
                    titleEl.textContent = book.title;
                    titleEl.className = 'text-[28px] font-bold text-neutral-900 tracking-tight leading-tight';

                    // Author
                    const authorEl = document.getElementById('book-author-line');
                    authorEl.textContent = authorLine;
                    authorEl.className = 'text-sm text-neutral-500 font-medium';

                    // Badges
                    const badgeContainer = document.getElementById('subject-badges-container');
                    badgeContainer.innerHTML = '';
                    if (subjects.length > 0) {
                        subjects.forEach(sub => {
                            const span = document.createElement('span');
                            span.className = 'px-2.5 py-1 text-[9px] md:text-[10px] font-extrabold uppercase bg-primary-50 text-primary-600 rounded-[4px] tracking-wider';
                            span.textContent = sub;
                            badgeContainer.appendChild(span);
                        });
                    } else {
                        const span = document.createElement('span');
                        span.className = 'px-2.5 py-1 text-[9px] md:text-[10px] font-extrabold uppercase bg-neutral-100 text-neutral-600 rounded-[4px] tracking-wider';
                        span.textContent = 'Buku';
                        badgeContainer.appendChild(span);
                    }

                    // Availability Status Badge
                    const statusEl = document.getElementById('availability-status-badge');
                    statusEl.className = `px-3 py-1 text-[11px] font-bold rounded-full text-white ${availabilityColor}`;
                    statusEl.textContent = availabilityLabel;

                    // Cover Image
                    const coverContainer = document.getElementById('book-cover-container');
                    coverContainer.innerHTML = `<img src="${coverProxyUrl}" alt="Sampul buku ${book.title}" width="300" height="400" fetchpriority="high" decoding="async" class="w-full h-full object-cover aspect-[3/4]">`;

                    // CTA Button
                    const opacUrl = book.opac_detail_url || `https://digilib.unsil.ac.id/index.php?p=show_detail&id=${book.id}`;
                    document.getElementById('cta-container').innerHTML = `
                        <a href="${opacUrl}" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           class="w-full py-2.5 px-4 bg-primary-600 hover:bg-primary-700 text-white rounded-md font-bold text-sm tracking-wide text-center flex items-center justify-center gap-2 transition-all duration-150 ease-out hover:-translate-y-0.5 hover:shadow-sm active:translate-y-0 focus:outline-none focus:ring-2 focus:ring-primary-500">
                            <span>Lihat di Digilib</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                            </svg>
                        </a>
                    `;

                    // Copies cards (Neutral Styling)
                    const cTotal = document.getElementById('copies-total');
                    cTotal.textContent = totalCopies;
                    cTotal.className = 'text-[18px] font-bold text-neutral-800';
                    cTotal.parentElement.className = 'border border-neutral-200 rounded-md py-2.5 px-1.5 text-center bg-white shadow-sm flex flex-col items-center';

                    const cAvail = document.getElementById('copies-available');
                    cAvail.textContent = availableCopies;
                    cAvail.className = 'text-[18px] font-bold text-neutral-800';
                    cAvail.parentElement.className = 'border border-neutral-200 rounded-md py-2.5 px-1.5 text-center bg-white shadow-sm flex flex-col items-center';

                    const cBorrowed = document.getElementById('copies-borrowed');
                    cBorrowed.textContent = borrowedCopies;
                    cBorrowed.className = 'text-[18px] font-bold text-neutral-800';
                    cBorrowed.parentElement.className = 'border border-neutral-200 rounded-md py-2.5 px-1.5 text-center bg-white shadow-sm flex flex-col items-center';

                    // Description
                    const descSection = document.getElementById('description-section');
                    const descEl = document.getElementById('book-description');
                    if (book.description && book.description.trim() !== '') {
                        descEl.textContent = book.description;
                        descEl.className = 'text-sm leading-relaxed text-neutral-700 text-justify whitespace-pre-line';
                        descSection.classList.remove('hidden');
                    } else {
                        descSection.classList.add('hidden');
                    }

                    // Metadata Details dl (always showing, fallback to '-')
                    const metaDl = document.getElementById('metadata-list');
                    metaDl.innerHTML = '';
                    
                    const metaFields = [
                        { label: 'Penerbit', val: publisherName },
                        { label: 'ISBN', val: book.isbn },
                        { label: 'No. Panggil', val: book.call_number },
                        { label: 'Bahasa', val: book.language || 'Indonesia' },
                        { label: 'Kolasi / Halaman', val: book.collation }
                    ];
                    
                    metaFields.forEach(f => {
                        let normalizedVal = f.val ? String(f.val).trim() : '-';
                        if (normalizedVal === '') {
                            normalizedVal = '-';
                        }
                        
                        if (normalizedVal !== '-' && f.label === 'Kolasi / Halaman') {
                            normalizedVal = normalizedVal
                                .replace(/hlm/gi, ' hlm')
                                .replace(/cm/gi, ' cm')
                                .replace(/\s+/g, ' ')
                                .replace(/\s*,\s*/g, ', ')
                                .replace(/\s*;\s*/g, ' ; ')
                                .trim();
                        }
                        
                        const div = document.createElement('div');
                        div.className = 'py-3 border-b border-neutral-200 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1 sm:gap-4';
                        div.innerHTML = `
                            <dt class="font-medium text-neutral-500">${f.label}</dt>
                            <dd class="font-semibold text-neutral-800 sm:text-right">${normalizedVal}</dd>
                        `;
                        metaDl.appendChild(div);
                    });

                    // Attachments
                    const attachSection = document.getElementById('attachments-section');
                    const attachList = document.getElementById('attachments-list');
                    const rawAttachments = book.attachments || book.documents || book.files || [];
                    attachList.innerHTML = '';
                    if (rawAttachments.length > 0) {
                        rawAttachments.forEach(att => {
                            const a = document.createElement('a');
                            a.href = att.url || '#';
                            a.target = '_blank';
                            a.rel = 'noopener noreferrer';
                            a.className = 'p-3 border border-neutral-200 rounded-md hover:border-primary-400 hover:bg-primary-50 transition-colors flex items-center justify-between text-neutral-700 hover:text-primary-700';
                            a.innerHTML = `
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    <span class="font-semibold text-xs">${att.title || att.file_name || 'File Lampiran'}</span>
                                </div>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            `;
                            attachList.appendChild(a);
                        });
                        attachSection.classList.remove('hidden');
                    } else {
                        attachSection.classList.add('hidden');
                    }

                    // Related Books Section (Carousel layout)
                    const relatedSection = document.getElementById('related-books-section');
                    const relatedScroll = document.getElementById('related-books-scroll');
                    relatedScroll.innerHTML = '';
                    if (related.length > 0) {
                        related.forEach(r => {
                            const rTitle = r.title || '';
                            
                            const rAuthors = Array.isArray(r.authors) 
                                ? r.authors.map(a => typeof a === 'object' ? a.name : a)
                                : [];
                            const rAuthorString = rAuthors.length === 0 ? 'Penulis Tidak Diketahui' : rAuthors.join(', ');
                            const rPublishYear = r.publication_year || r.publish_year || null;
                            const rAuthorLine = rAuthorString + (rPublishYear ? ' - ' + rPublishYear : '');
                            
                            let rSubject = 'Buku';
                            if (r.subject) {
                                rSubject = r.subject;
                            } else if (Array.isArray(r.subjects) && r.subjects.length > 0) {
                                const firstSub = r.subjects[0];
                                rSubject = typeof firstSub === 'object' ? firstSub.name : firstSub;
                            }
                            
                            let rSubjectCleaned = rSubject.trim().replace(/[;,]+$/, '');
                            if (rSubjectCleaned.toUpperCase() === rSubjectCleaned) {
                                rSubjectCleaned = rSubjectCleaned.toLowerCase().replace(/\b\w/g, c => c.toUpperCase());
                            }
                            if (rSubjectCleaned.length > 20) {
                                rSubjectCleaned = rSubjectCleaned.substring(0, 17) + '...';
                            }

                            const rIsAvailable = !!r.availability?.available;
                            const rBadgeColor = rIsAvailable ? 'bg-emerald-600/95' : 'bg-rose-600/95';

                            let rCoverProxyUrl = '{{ asset('images/book-placeholder.png') }}';
                            if (r.cover_url) {
                                const normalizedRCover = normalizeCoverUrl(r.cover_url);
                                rCoverProxyUrl = `{{ route('books.cover') }}?url=${btoa(normalizedRCover)}`;
                            }

                            const rDetailUrl = `{{ url('/books') }}/${r.id}`;

                            const col = document.createElement('div');
                            col.className = 'flex-shrink-0 w-[120px] sm:w-[140px] md:w-[160px] lg:w-[170px] snap-start';
                            col.innerHTML = `
                                <a href="${rDetailUrl}" target="_self" class="block relative w-full aspect-[3/4] rounded-2xl overflow-hidden shadow-sm border border-neutral-200/50 select-none group transition-[transform,box-shadow] duration-300 hover:shadow-md hover:-translate-y-1">
                                    <img src="${rCoverProxyUrl}" alt="Sampul buku ${rTitle}" width="300" height="400" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105 aspect-[3/4]">
                                    <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-[#01483A]/95 via-[#01483A]/50 to-transparent z-10" aria-hidden="true"></div>
                                    <div class="absolute top-3 right-3 px-3 py-1 ${rBadgeColor} rounded-full text-[9px] md:text-[10px] font-extrabold uppercase tracking-widest text-white shadow-sm z-20">
                                        ${rSubjectCleaned}
                                    </div>
                                    <div class="absolute inset-x-0 bottom-0 p-4 flex flex-col justify-end items-center text-center z-20 leading-tight">
                                        <h4 class="text-xs md:text-sm font-extrabold text-white tracking-tight drop-shadow-sm line-clamp-2 uppercase [text-wrap:balance]">
                                            ${rTitle}
                                        </h4>
                                        <span class="text-[9px] md:text-[10px] text-neutral-300 mt-1 font-semibold drop-shadow-xs line-clamp-1">
                                            ${rAuthorLine}
                                        </span>
                                    </div>
                                </a>
                            `;
                            relatedScroll.appendChild(col);
                        });
                        relatedSection.classList.remove('hidden');
                    } else {
                        relatedSection.classList.add('hidden');
                    }

                    // 3. Inject JSON-LD Schema dynamically
                    const schemaScript = document.createElement('script');
                    schemaScript.type = 'application/ld+json';
                    const schemaData = {
                        "@@context": "https://schema.org",
                        "@@type": "Book",
                        "name": book.title,
                        "author": authors.map(name => ({ "@@type": "Person", "name": name })),
                        "isbn": book.isbn,
                        "publisher": publisherName ? { "@@type": "Organization", "name": publisherName } : null,
                        "datePublished": publishYear,
                        "image": book.cover_url
                    };
                    schemaScript.textContent = JSON.stringify(schemaData);
                    document.head.appendChild(schemaScript);

                    // Enable pointer events
                    document.getElementById('book-content-wrapper').classList.remove('pointer-events-none');
                })
                .catch(err => {
                    console.error(err);
                    if (err.message !== 'Book not found') {
                        document.getElementById('book-content-wrapper').innerHTML = `
                            <div class="flex flex-col items-center justify-center text-center py-16 px-4 bg-neutral-50/50 border border-dashed border-neutral-200 rounded-2xl w-full">
                                <div class="w-12 h-12 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                </div>
                                <h4 class="text-sm md:text-base font-extrabold text-neutral-800 tracking-tight">Koneksi Pustaka Terputus</h4>
                                <p class="text-xs md:text-sm text-neutral-500 mt-1 font-semibold max-w-md">Gagal menghubungkan pustaka data SLiMS saat memuat detail buku. Silakan segarkan halaman atau coba lagi beberapa saat lagi.</p>
                                <button onclick="window.location.reload();" class="mt-4 px-4 py-2 bg-[#01483A] hover:bg-primary-700 text-white font-bold text-xs rounded-lg shadow-sm transition-colors duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-primary-500 cursor-pointer">Segarkan Halaman</button>
                            </div>
                        `;
                        document.getElementById('book-content-wrapper').classList.remove('pointer-events-none');
                    }
                });
        });
    </script>
    @else
    <!-- If Server Rendered, inject JSON-LD server side -->
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "Book",
        "name": "{{ $book->title }}",
        "author": [
            @foreach($book->authors as $index => $author)
                {
                    "@@type": "Person",
                    "name": "{{ $author }}"
                }{{ $index < count($book->authors) - 1 ? ',' : '' }}
            @endforeach
        ],
        "isbn": "{{ $book->isbn }}",
        "publisher": {
            "@@type": "Organization",
            "name": "{{ $book->publisherName }}"
        },
        "datePublished": "{{ $book->publishYear }}",
        "image": "{{ $book->coverUrl }}"
    }
    </script>
    @endif
</x-layouts.app>