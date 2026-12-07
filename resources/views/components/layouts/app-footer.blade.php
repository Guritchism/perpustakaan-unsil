<!-- Footer Layout -->
<footer class="w-full bg-white mt-auto border-t border-neutral-200 select-none">
    
    <!-- Top Footer Bar (Border Box matching the mockup) -->
    <div class="max-w-[1600px] mx-auto px-4 lg:px-6 py-6">
        @if(!empty($websiteSettings->footer_description))
            <p class="text-xs text-neutral-500 font-medium mb-4 max-w-3xl leading-relaxed">
                {{ $websiteSettings->footer_description }}
            </p>
        @endif
        <div class="border border-neutral-300 rounded-xl p-6 flex flex-col md:flex-row items-center justify-between gap-4">
            <!-- Legal Links -->
            <div class="flex items-center gap-6 text-xs font-semibold text-neutral-600">
                <a href="{{ route('privacy') }}" class="hover:text-primary-700 transition-colors">Kebijakan Privasi</a>
            </div>
            
            <!-- Copyright Notice -->
            <span class="text-xs text-neutral-500 font-medium">
                {{ $websiteSettings->copyright ?? 'Copyright © 2026 UPA Perpustakaan Universitas Siliwangi' }}
            </span>
            
            <!-- Developer Credit -->
            <span class="text-[10px] text-neutral-400 font-medium tracking-tight">
                dikembangkan oleh @didan.grtch
            </span>
        </div>
    </div>

    <!-- Solid Brand Bottom Bar -->
    <div class="w-full bg-primary-800 py-3 text-center text-white text-xs font-bold tracking-widest uppercase">
        #ULINDIPERPUSUNSIL
    </div>
    
</footer>
