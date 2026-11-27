@php
    // Grid row: a 12-track system whose per-device track count comes from the
    // `columns` setting (mobile base, md, xl, 2xl) — classes are pre-computed
    // for every device in UniversalBlock so the page stays responsive.
    $rowClasses = trim(($classes ?? '').' '.($structuralClasses ?? ''));
@endphp
<div @if ($rowClasses !== '') class="{{ $rowClasses }}" @endif>
    @include('page-builder::components.partials.children', [
        'children' => $children,
        'path' => $path,
        'editable' => $editable,
        'parentIsGrid' => true,
    ])
</div>
