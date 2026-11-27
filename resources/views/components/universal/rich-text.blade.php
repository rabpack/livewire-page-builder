@php
    $catalog = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class);
    $classes = $catalog->classes($settings);
    $html = app(\Elearnac\PageBuilder\Services\RichText::class)->clean($setting('body', ''));
@endphp
<div @if ($classes !== '') class="pb-rich {{ $classes }}" @else class="pb-rich" @endif>{!! $html !!}</div>
