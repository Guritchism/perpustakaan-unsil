<div class="max-w-[1600px] mx-auto w-full px-3.5 md:px-4 lg:px-6 py-4 md:py-6 grid grid-cols-1 lg:grid-cols-[180px_1fr_180px] xl:grid-cols-[200px_1fr_200px] gap-6 flex-1">
    
    <!-- Left Sidebar (Desktop only) -->
    <aside class="hidden lg:block relative">
        <div class="sticky-sidebar flex flex-col gap-6">
            <x-sidebar.sidebar-left />
        </div>
    </aside>

    <!-- Main Content Area -->
    <main id="page-content" tabindex="-1" class="min-w-0 flex flex-col gap-6 md:gap-10 focus:outline-none">
        {{ $slot }}
    </main>

    <!-- Right Sidebar (Desktop only) -->
    <aside class="hidden lg:block relative">
        <div class="sticky-sidebar flex flex-col gap-6">
            <x-sidebar.sidebar-right />
        </div>
    </aside>

</div>
