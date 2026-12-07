@php
    $catalog = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class);
    $classes = $catalog->classes($settings);
    $code = app(\Elearnac\PageBuilder\Services\CustomCode::class);
    $html = (string) $setting('html_code', '');
    $css = (string) $setting('css_code', '');
    $alpine = trim((string) $setting('alpine_code', ''));
    $hasCode = trim($html) !== '' || trim($css) !== '' || $alpine !== '';
    // One scope class per block: the owner's CSS is prefixed with it, so it
    // can only ever restyle this element.
    $scope = 'pb-code-'.substr(md5((string) $path), 0, 10);
    $scopedCss = $code->scopeCss($css, $scope);

    // The FIRST output byte must be a real element. Livewire captures a
    // child's tag with `preg_match('/<([a-zA-Z0-9\-]*)/')` on its HTML to
    // build the nesting stub on re-render; a leading morph marker
    // (`<!--[if BLOCK]…`) would yield an empty tag and the stub would show
    // up as literal text in the builder preview.
    $isEmpty = $editable && ! $hasCode;
    $rootClass = $isEmpty
        ? 'pb-code pb-code-empty rounded-xl border-2 border-dashed border-slate-300 p-6 text-center text-sm text-slate-500 dark:border-slate-600 dark:text-slate-400'
        : 'pb-code '.$scope.($classes !== '' ? ' '.$classes : '');
@endphp
<div class="{{ $rootClass }}"
    @if ($isEmpty) role="note"
    @elseif ($alpine !== '') x-data="{{ $alpine }}"
    @endif
    data-pb-code>
    @if ($isEmpty)
        <i class="fas fa-code mb-2 block text-2xl" aria-hidden="true"></i>
        <span>کد خود را در تنظیمات این المان بنویسید: HTML، CSS و الپاین.</span>
    @else
        @include('page-builder::components.partials.tailwind-runtime')
        @if ($scopedCss !== '')
            <style data-pb-code-style>{!! $scopedCss !!}</style>
        @endif
        {!! $code->sanitizeHtml($html) !!}
    @endif
</div>
