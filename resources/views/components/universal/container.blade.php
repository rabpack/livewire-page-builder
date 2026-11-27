@php
    $allowedTags = ['div', 'section', 'article', 'aside', 'header', 'footer', 'main', 'nav', 'figure', 'form'];
    $tag = (string) $setting('tag', 'div');
    if (! in_array($tag, $allowedTags, true)) {
        $tag = 'div';
    }

    $htmlId = trim((string) $setting('html_id', ''));
    $ariaLabel = trim((string) $setting('aria_label', ''));
    // Tailwind classes on the tag come only from the visual styles list.
    $classes = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class)->classes($settings);
@endphp
<{{ $tag }}
    @if ($htmlId !== '') id="{{ $htmlId }}" @endif
    @if ($ariaLabel !== '') aria-label="{{ $ariaLabel }}" @endif
    @if ($classes !== '') class="{{ $classes }}" @endif>
    @include('page-builder::components.partials.children', [
        'children' => $children,
        'path' => $path,
        'editable' => $editable,
    ])
</{{ $tag }}>
