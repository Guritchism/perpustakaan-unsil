@php
    $phone = $websiteSettings->phone ?? '(0265) 330 634';
    $email = $websiteSettings->email ?? 'perpus@unsil.ac.id';
    $whatsapp = $websiteSettings->whatsapp ?? '628123456789';
    $fax = $websiteSettings->fax ?? '(0265) 330 634';
    
    // Clean up urls
    $phoneUrl = 'tel:' . preg_replace('/[^0-9+]/', '', $phone);
    $emailUrl = 'mailto:' . $email;
    $whatsappUrl = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $whatsapp);
    $faxUrl = 'fax:' . preg_replace('/[^0-9+]/', '', $fax);
@endphp
<div class="desktop-contact flex flex-col gap-2 border-t border-neutral-200 pt-3 pb-2 select-none mt-auto">
    <h3 class="text-[10px] font-bold text-neutral-800 uppercase tracking-wider mb-1">Hubungi kami</h3>
    <x-ui.contact-item type="phone" :value="$phone" :url="$phoneUrl" />
    <x-ui.contact-item type="whatsapp" :value="'+' . preg_replace('/[^0-9]/', '', $whatsapp)" :url="$whatsappUrl" />
    <x-ui.contact-item type="email" :value="$email" :url="$emailUrl" />
    <x-ui.contact-item type="fax" :value="$fax" :url="$faxUrl" />
</div>
