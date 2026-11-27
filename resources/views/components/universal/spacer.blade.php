@php
    $catalog = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class);
    $classes = $catalog->classes($settings);
@endphp
<div @if ($classes !== '') class="{{ $classes }}" @endif aria-hidden="true"></div>
