<x-layouts.app>
    <x-slot:title>
        Gangguan Koneksi - UPA Perpustakaan Universitas Siliwangi
    </x-slot:title>

    <div class="max-w-[1200px] mx-auto w-full px-4 py-16 flex flex-col items-center justify-center text-center min-h-[50vh]">
        <div class="flex flex-col items-center max-w-md">
            <div class="w-16 h-16 text-rose-600 mb-4 flex items-center justify-center">
                <svg class="w-full h-full" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            
            <h1 class="text-[22px] font-semibold text-neutral-900 tracking-tight leading-snug">
                Gangguan Koneksi Pustaka
            </h1>
            
            <p class="text-sm text-neutral-500 mt-2">
                {{ $message ?? 'Gagal menghubungkan pustaka data SLiMS saat memuat informasi buku. Silakan coba kembali beberapa saat lagi.' }}
            </p>

            <button onclick="window.location.reload()" class="mt-6 px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-md font-bold text-sm tracking-wide transition-colors focus:outline-none focus:ring-2 focus:ring-primary-500 cursor-pointer">
                Coba Lagi
            </button>
        </div>
    </div>
</x-layouts.app>
