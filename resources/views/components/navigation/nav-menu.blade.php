<nav class="desktop-navigation flex flex-col gap-1 py-2 relative" aria-label="Sidebar Navigation">
    <div id="nav-active-sliding-pill" class="absolute left-1 w-1 h-5 rounded-full bg-[#01483A] opacity-0 transition-transform duration-[240ms] pointer-events-none z-10" style="transition-timing-function: cubic-bezier(0.2, 0.8, 0.2, 1); transform: translateY(0px) translateY(-50%); top: 0px;"></div>
    <x-navigation.nav-menu-item label="Beranda" :url="route('home')" :active="request()->is('/')" icon="home" />
    <x-navigation.nav-menu-item label="Layanan" :url="route('services')" :active="request()->is('services*') || request()->is('repository*') || request()->is('sigita*') || request()->is('international-journals*') || request()->is('books*')" icon="service" />
    <x-navigation.nav-menu-item label="Pedoman" :url="route('guidelines')" :active="request()->is('guidelines*')" icon="book" />
    <x-navigation.nav-menu-item label="Keanggotaan" :url="route('membership')" :active="request()->is('membership*')" icon="users" />
    <x-navigation.nav-menu-item label="Fasilitas" :url="route('facilities')" :active="request()->is('facilities*')" icon="building" />
    <x-navigation.nav-menu-item label="Tentang" :url="route('about')" :active="request()->is('about*')" icon="info" />
    <x-navigation.nav-menu-item label="PPID" :url="route('ppid')" :active="request()->is('ppid*')" icon="shield" />
</nav>
