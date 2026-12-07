@php
    // Construct the socials array dynamically using settings database if present, otherwise fallback
    $socials = [];
    
    $instagramUrl = $websiteSettings->instagram_url ?? 'https://www.instagram.com/perpusunsil_official';
    $youtubeUrl = $websiteSettings->youtube_url ?? 'https://www.youtube.com/@PerpustakaanUnsil';
    $tiktokUrl = $websiteSettings->tiktok_url ?? 'https://www.tiktok.com/@perpustakaanunsil';
    
    if (!function_exists('parseUsername')) {
        function parseUsername($url, $platformDefault) {
            if (!$url) return $platformDefault;
            $path = parse_url($url, PHP_URL_PATH);
            if (!$path) return $platformDefault;
            $parts = explode('/', trim($path, '/'));
            $lastPart = end($parts);
            if ($lastPart) {
                // Prepend @ if it doesn't have one and it's a typical social handle
                if (!str_starts_with($lastPart, '@') && !str_starts_with($lastPart, 'channel')) {
                    return '@' . $lastPart;
                }
                return $lastPart;
            }
            return $platformDefault;
        }
    }
    
    if ($instagramUrl) {
        $socials[] = [
            'platform' => 'Instagram',
            'username' => parseUsername($instagramUrl, '@perpusunsil_official'),
            'url' => $instagramUrl
        ];
    }
    if ($youtubeUrl) {
        $socials[] = [
            'platform' => 'YouTube',
            'username' => parseUsername($youtubeUrl, '@PerpustakaanUnsil'),
            'url' => $youtubeUrl
        ];
    }
    if ($tiktokUrl) {
        $socials[] = [
            'platform' => 'TikTok',
            'username' => parseUsername($tiktokUrl, '@perpustakaanunsil'),
            'url' => $tiktokUrl
        ];
    }
@endphp

@if(!empty($socials))
    <div {{ $attributes->merge(['class' => 'flex flex-col gap-2 border-t border-neutral-200 pt-3 select-none']) }}>
        <h3 class="text-[11px] font-bold text-neutral-800 uppercase tracking-wider mb-1">Stay Connected</h3>
        
        <div class="flex flex-col gap-1.5">
            @foreach($socials as $social)
                @if(!empty($social['url']))
                    <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" title="{{ $social['platform'] }}: {{ $social['username'] }}" class="flex items-center justify-between p-2 rounded-lg hover:bg-neutral-50 border border-transparent hover:border-neutral-200/50 transition-all duration-200 group cursor-pointer focus:outline-none focus-visible:ring-1 focus-visible:ring-primary-500">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <!-- Icon Circle wrapper -->
                            <div class="w-7 h-7 rounded-full bg-neutral-100 flex items-center justify-center text-neutral-400 group-hover:text-primary-700 group-hover:bg-primary-50 transition-colors flex-shrink-0">
                                @switch(strtolower($social['platform']))
                                    @case('instagram')
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-instagram"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
                                        @break
                                    @case('youtube')
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-youtube"><path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17z"/><polygon points="10 15 15 12 10 9"/></svg>
                                        @break
                                    @case('tiktok')
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-tiktok"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/></svg>
                                        @break
                                    @default
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-share-2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"/></svg>
                                @endswitch
                            </div>
                            
                            <!-- Platform details -->
                            <div class="flex flex-col min-w-0 leading-tight">
                                <span class="text-[11px] font-bold text-neutral-800">{{ $social['platform'] }}</span>
                                <span class="text-[10px] text-neutral-500 truncate mt-0.5">{{ $social['username'] }}</span>
                            </div>
                        </div>
                        
                        <!-- External Link Arrow Indicator (animates on hover) -->
                        <div class="text-neutral-400 group-hover:text-primary-700 transition-all duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up-right" aria-hidden="true">
                                <line x1="7" y1="17" x2="17" y2="7"/>
                                <polyline points="7 7 17 7 17 17"/>
                            </svg>
                        </div>
                    </a>
                @endif
            @endforeach
        </div>
    </div>
@endif
