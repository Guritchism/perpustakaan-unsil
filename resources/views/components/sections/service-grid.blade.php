<!-- Service Grid Section -->
<div class="flex flex-col">
    <!-- Section Header (reusable) -->
    <x-ui.section-header 
        title="Layanan" 
        subtitle="Yang bisa kita layani untuk anda!" 
        linkText="Lihat semua layanan" 
        linkUrl="{{ route('services') }}" 
    />
    
    <!-- Service cards grid (Responsive: 2 columns mobile, 4 columns desktop) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-4 md:gap-x-5 gap-y-4 md:gap-y-6">
        <x-ui.service-card 
            title="OPAC" 
            description="Katalog Perpustakaan digital"
            icon="book-open" 
            url="https://digilib.unsil.ac.id/" 
            :isExternal="true" 
        />
        <x-ui.service-card 
            title="Jurnal Internasional" 
            description="Akses resmi"
            icon="globe-alt" 
            url="{{ route('international-journals') }}" 
            :isExternal="false" 
        />
        <x-ui.service-card 
            title="SIGITA" 
            description="E-Book Perpustakaan"
            icon="computer-desktop" 
            url="{{ route('sigita') }}" 
            :isExternal="false" 
        />
        <x-ui.service-card 
            title="Repositori" 
            description="Katalog Perpustakaan digital"
            icon="archive-box" 
            url="{{ route('repository') }}" 
            :isExternal="false" 
        />
    </div>
</div>
