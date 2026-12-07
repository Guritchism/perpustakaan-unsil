<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $shortName = 'UPA PERPUSTAKAAN';
        $institutionName = 'Universitas Siliwangi';
    @endphp

    <x-layouts.seo 
        :title="$title ?? null" 
        :description="$description ?? null" 
        :keywords="$keywords ?? null" 
        :canonical="$canonicalUrl ?? null" 
        :image="$ogImage ?? null" 
        :type="$ogType ?? 'website'" 
        :robots="$robots ?? 'index, follow'" 
    />

    <link rel="icon" href="{{ asset('assets/logos/favicon-perpustakaan.svg') }}" type="image/svg+xml">

    <!-- Preconnect to YouTube for faster podcast thumbnail loading -->
    <link rel="preconnect" href="https://i.ytimg.com">
    <link rel="preconnect" href="https://www.youtube.com">
    
    <!-- View Transition API support -->
    <meta name="view-transition" content="same-document">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-neutral-0 text-neutral-700 antialiased min-h-screen flex flex-col">

    <!-- Accessibility Skip Link -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-3 focus:left-3 bg-[#01483A] text-white px-3 py-1.5 rounded-lg shadow-md z-[100] text-xs font-bold transition-all focus-visible:ring-2 focus-visible:ring-primary-500">
        Skip to content
    </a>

    <!-- Mobile Header (Visible on screen < 1024px, styled in premium dark green) -->
    <header id="mobile-header" data-turbo-permanent class="lg:hidden bg-[#01483A] text-white px-3.5 py-2.5 sticky top-0 z-50 flex items-center justify-between shadow-md select-none">
        <div class="flex items-center gap-3">
            <!-- Hamburger Menu Button with focus visible states -->
            <button id="mobile-menu-toggle" class="p-1 hover:bg-[#00382D] rounded transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-200 cursor-pointer" aria-label="Toggle Navigation Menu">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5.5 w-5.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            
            <!-- Mobile Brand Logo (Emblem matched with desktop) -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-200 rounded p-0.5">
                <div class="w-8 h-8 text-white flex items-center justify-center flex-shrink-0">
                    <svg viewBox="0 0 1953 1347" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full" aria-hidden="true">
                        <path d="M0.0720062 982.732L0 820.73C141.221 821.87 284.625 819.09 425.564 821.043C352.454 788.109 272.843 755.742 198.404 723.949L106.953 684.881C90.895 678.037 69.793 668.462 53.69 662.839L113.124 523.889C181.075 553.741 249.278 583.226 317.728 612.343C398.524 647.642 479.763 682.285 561.431 716.282L190.551 397.389L280.054 292.715L489.141 468.929C553.938 523.993 620.189 581.405 686.598 635.032C678.974 620.944 667.426 603.207 658.765 589.024L410.32 181.932L522.353 110.384C533.331 126.356 544.874 146.13 555.238 162.797L809.365 572.484C792.845 514.034 777.591 453.859 762.111 395.145L669.669 49.0587C706.933 39.0282 744.006 27.624 781.334 17.5615L924.835 541.618C925.925 518.682 925.405 493.957 925.425 470.829L925.485 0.0159878L1038.81 0L1038.9 390.417C1038.89 449.442 1037.17 514.937 1039.3 573.443L1190.34 19.6139C1221.04 27.2167 1256.63 38.4451 1288.35 46.7906C1283.35 70.3496 1273.91 100.984 1267.49 124.831L1230.19 262.631C1221.75 299.791 1208.58 343.307 1198.46 380.81L1130.23 635.918C1143.09 616.648 1156.34 592.993 1168.31 573.051L1236.84 458.93L1440.96 116.653C1466.79 131.531 1494.53 150.115 1520.21 165.864L1203.55 700.693C1243.49 664.293 1286.06 620.888 1325.28 583.218L1652.35 269.411C1669.75 285.783 1696.21 312.473 1711.73 329.643L1392.93 640.758C1349.13 683.851 1303.07 727.583 1260.65 771.434C1306.62 747.891 1357.12 724.5 1404.12 701.899L1670.42 573.642C1722.98 548.207 1778.26 521.94 1829.89 495.418C1841.5 520.08 1854.7 545.308 1866.7 570.081C1792.03 604.533 1715.18 643.273 1641.42 679.323C1532.33 732.638 1421.47 786.153 1313.3 840.616C1379.84 826.695 1446.51 813.145 1513.28 799.969L1920.64 717.824C1926.77 743.483 1932.7 769.182 1938.42 794.898C1853.47 812.651 1766.35 829.289 1681.03 846.311L1283.82 925.915C1269.81 857.026 1242.21 797.445 1181.77 745.24C1117.54 689.896 1024.14 657.768 929.605 673.445C790.195 696.557 704.118 799.05 678.122 904.708C671.713 930.758 670.088 956.169 669.291 982.566L0.0720062 982.732Z" fill="currentColor"/>
                        <path d="M1.983 1190.17L1.93401 1054.32L671.782 1054.25C700.986 1054.24 732.528 1053.63 761.552 1054.45C854.225 1057.07 916.525 1105.03 975.405 1156.27C1035.82 1103.77 1105.91 1052.86 1201.55 1054.18C1224.1 1054.49 1247.31 1054.16 1269.93 1054.17L1952.62 1054.03L1952.65 1189.73C1889.66 1190.32 1825.5 1189.82 1762.36 1189.83L1249.85 1189.82C1228.05 1189.81 1194.28 1188.02 1173.72 1190.8C1083.75 1202.95 1042.01 1284.82 1034.43 1346.12L921.945 1346.17C915.535 1300 899.375 1255.45 858.465 1220.93C814.915 1184.19 768.919 1190 711.62 1190.02L1.983 1190.17Z" fill="currentColor"/>
                    </svg>
                </div>
                <div class="leading-tight text-white">
                    <span class="block font-extrabold text-[12px] tracking-tight uppercase">{{ $shortName }}</span>
                    <span class="block text-[9px] text-primary-100 font-bold -mt-0.5">{{ $institutionName }}</span>
                </div>
            </a>
        </div>
    </header>

    <!-- Mobile Backdrop Overlay -->
    <div id="mobile-menu-backdrop" class="fixed inset-0 bg-neutral-900/50 z-40 hidden transition-opacity duration-300 opacity-0" aria-hidden="true"></div>

    <!-- Mobile Navigation Drawer -->
    <aside id="mobile-menu-drawer" data-turbo-permanent class="fixed top-0 left-0 bottom-0 w-[280px] bg-white z-50 shadow-2xl transform -translate-x-full transition-transform duration-300 ease-in-out overflow-y-auto flex flex-col">
        <!-- Drawer Header -->
        <div class="bg-[#01483A] text-white p-4 flex items-center justify-between">
            <span class="font-bold text-xs uppercase tracking-wider">Navigasi Utama</span>
            <button id="mobile-menu-close" class="text-white/80 hover:text-white hover:bg-[#00382D] p-1 rounded transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-100 cursor-pointer" aria-label="Close Menu">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5.5 w-5.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        
        <!-- Drawer Content Container (copied from desktop sidebar dynamically) -->
        <div id="mobile-menu-content" class="flex-1 p-4 flex flex-col gap-6">
            <!-- Populated via JavaScript on toggle -->
        </div>
    </aside>

    <!-- Main Container Wrapper -->
    <div class="flex-1 flex flex-col">
        {{ $slot }}
        <x-layouts.app-footer />
    </div>

    <!-- Vanilla Javascript for Mobile Menu Drawer Toggle -->
    <script>
        document.addEventListener('turbo:load', () => {
            const toggleBtn = document.getElementById('mobile-menu-toggle');
            const closeBtn = document.getElementById('mobile-menu-close');
            const backdrop = document.getElementById('mobile-menu-backdrop');
            const drawer = document.getElementById('mobile-menu-drawer');
            const drawerContent = document.getElementById('mobile-menu-content');

            function openMobileMenu() {
                // Populate mobile drawer with sidebar left content (specifically the navigation and contacts)
                const sidebarNav = document.querySelector('.desktop-navigation');
                const sidebarBrand = document.querySelector('.desktop-brand');
                const sidebarContact = document.querySelector('.desktop-contact');
                
                if (drawerContent && drawerContent.children.length === 0) {
                    if (sidebarBrand) {
                        const brandClone = sidebarBrand.cloneNode(true);
                        brandClone.classList.remove('hidden', 'lg:flex');
                        drawerContent.appendChild(brandClone);
                    }
                    if (sidebarNav) {
                        const navClone = sidebarNav.cloneNode(true);
                        navClone.classList.remove('hidden', 'lg:block');
                        drawerContent.appendChild(navClone);
                    }
                    if (sidebarContact) {
                        const contactClone = sidebarContact.cloneNode(true);
                        contactClone.classList.remove('hidden', 'lg:block');
                        drawerContent.appendChild(contactClone);
                    }
                }

                backdrop?.classList.remove('hidden');
                setTimeout(() => {
                    backdrop?.classList.remove('opacity-0');
                    drawer?.classList.remove('-translate-x-full');
                }, 10);
                document.body.classList.add('overflow-hidden');
            }

            function closeMobileMenu() {
                backdrop?.classList.add('opacity-0');
                drawer?.classList.add('-translate-x-full');
                document.body.classList.remove('overflow-hidden');
                setTimeout(() => {
                    backdrop?.classList.add('hidden');
                }, 300);
            }

            toggleBtn?.addEventListener('click', openMobileMenu);
            closeBtn?.addEventListener('click', closeMobileMenu);
            backdrop?.addEventListener('click', closeMobileMenu);
        });
    </script>
</body>
</html>
