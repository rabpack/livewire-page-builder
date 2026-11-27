@php
    $catalog = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class);
    $classes = trim('pb-button '.$catalog->classes($settings));
    $target = (string) $setting('target', '_self') === '_blank' ? '_blank' : '_self';
    // In the builder the click must never navigate away from the canvas.
    $href = $editable ? '#' : ((string) $setting('link', '/'));
    $rel = $target === '_blank' ? 'noopener noreferrer' : null;
@endphp
<a href="{{ $href }}" target="{{ $target }}" @if ($rel) rel="{{ $rel }}" @endif @if ($classes !== '') class="{{ $classes }}" @endif>
    <span @include('page-builder::components.partials.inline-attrs', ['path' => $path, 'key' => 'label', 'editable' => $editable])>{{ $setting('label', 'اطلاعات بیشتر') }}</span>
</a>
