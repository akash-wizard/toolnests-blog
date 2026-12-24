@php
    $slotKey = $slot ?? 'display';
    $format = $format ?? ($slotKey === 'in_article' ? 'fluid' : ($slotKey === 'multiplex' ? 'autorelaxed' : 'auto'));
    $layout = $layout ?? ($slotKey === 'in_article' ? 'in-article' : null);
    $slotId = config('toolnests.ads.slots.'.$slotKey) ?? config('toolnests.ads.slots.display');
@endphp
@if (config('toolnests.ads.enabled') && filled(config('toolnests.ads.client')) && filled($slotId))
<aside class="ad-slot" aria-label="{{ $label ?? 'Advertisement' }}">
    <p class="ad-label">{{ $label ?? 'Advertisement' }}</p>
    <ins class="adsbygoogle"
         style="display:block"
         data-ad-client="{{ config('toolnests.ads.client') }}"
         data-ad-slot="{{ $slotId }}"
         data-ad-format="{{ $format }}"
         @if ($layout) data-ad-layout="{{ $layout }}" @endif
         data-full-width-responsive="true"></ins>
</aside>
@endif
