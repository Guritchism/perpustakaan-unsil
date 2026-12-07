<x-layouts.app>
    <x-slot:title>
        Berita & Pengumuman - UPA Perpustakaan Universitas Siliwangi
    </x-slot:title>

    <x-layouts.three-column>
        <div class="flex flex-col select-none">

            <!-- Page Title -->
            <div class="mb-6">
                <h1 class="text-xl md:text-3xl font-extrabold text-[#01483A] tracking-tight leading-tight">
                    Berita & Pengumuman
                </h1>
                <p class="text-xs md:text-sm text-neutral-500 font-medium mt-1">
                    Informasi resmi, info kegiatan, dan tulisan literasi terbaru dari UPA Perpustakaan Universitas Siliwangi.
                </p>
            </div>

            <!-- News Grid -->
            @if ($newsList->isEmpty())
                <div class="flex flex-col items-center justify-center text-center py-16 px-4 bg-neutral-50/50 border border-dashed border-neutral-200 rounded-2xl w-full">
                    <div class="w-12 h-12 rounded-full bg-neutral-100 text-neutral-400 flex items-center justify-center mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z" />
                        </svg>
                    </div>
                    <h4 class="text-sm md:text-base font-extrabold text-neutral-800 tracking-tight">Belum Ada Berita</h4>
                    <p class="text-xs md:text-sm text-neutral-500 mt-1 font-semibold max-w-md">Tidak ada berita yang diterbitkan saat ini.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-6 py-1">
                    @foreach ($newsList as $item)
                        <x-ui.news-card :item="$item" />
                    @endforeach
                </div>

                <!-- Pagination Section -->
                <div class="mt-8">
                    {{ $newsList->links() }}
                </div>
            @endif
        </div>
    </x-layouts.three-column>
</x-layouts.app>
