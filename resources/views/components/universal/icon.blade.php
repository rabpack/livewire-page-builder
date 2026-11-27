@php
    $catalog = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class);
    $classes = $catalog->classes($settings);
    $icon = trim((string) $setting('icon', 'far fa-star'));
    // Only Font Awesome class names are accepted — never user HTML.
    $icon = preg_match('/^(fa[srb]?\b|fa(r|s|b|d)?-)[\w\s-]*$/', $icon) ? $icon : 'far fa-star';
@endphp
<i class="{{ $icon }} @if ($classes !== '') {{ $classes }} @endif" aria-hidden="true"></i>
