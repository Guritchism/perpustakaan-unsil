@props([
    'podcasts' => []
])

<!-- Podcast Section -->
<div class="flex flex-col select-none">
    <x-ui.section-header 
        title="Teman Bicara (SINIAR)" 
        subtitle="Podcast menarik dan informatif untuk menambah wawasan Anda!" 
        linkText="Lihat semua SINIAR" 
        linkUrl="https://www.youtube.com/@PerpustakaanUnsil" 
    />
    
    <x-home.podcast-carousel :items="$podcasts" />
</div>
