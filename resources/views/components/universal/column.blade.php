@php
    // Grid column: a child of a row whose per-device span (col-span-1..12)
    // comes from the `span` setting — classes are pre-computed for every
    // device in UniversalBlock so the page stays responsive.
    $columnClasses = trim(($classes ?? '').' '.($structuralClasses ?? ''));
    // Advertising the configured slot count in the empty state makes the
    // side-by-side layout visible before anything is dropped.
    $minSlots = (int) $responsiveValue($device, 'slots', '1');
@endphp
<div @if ($columnClasses !== '') class="{{ $columnClasses }}" @endif>
    @include('page-builder::components.partials.children', [
        'children' => $children,
        'path' => $path,
        'editable' => $editable,
        'minSlots' => $minSlots,
        'parentIsGrid' => $minSlots > 1,
    ])
</div>
