@php
    $catalog = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class);
    $classes = $catalog->classes($settings);
    $iconImage = $iconImage ?? null;
    $source = trim((string) $setting('icon_source', 'fontawesome'));
    $source = in_array($source, ['fontawesome', 'image', 'svg'], true) ? $source : 'fontawesome';
    $icon = \Elearnac\PageBuilder\Support\FontAwesomeIcon::normalize($setting('icon'));
    $alt = trim((string) $setting('icon_alt', ''));
    $hasImage = $source === 'image' && is_string($iconImage) && $iconImage !== '';
    $svg = $source === 'svg'
        ? app(\Elearnac\PageBuilder\Support\SvgSanitizer::class)->sanitize($setting('icon_svg'))
        : '';
    $hasSvg = $svg !== '';
    $hasExplicitSize = preg_match('/(^|\s)(w|h|size)-/', $classes) === 1;
    $defaultSize = $hasExplicitSize ? '' : 'width:1em;height:1em;';
@endphp

<span style="display: contents">
@if ($hasImage)
    <img src="{{ $iconImage }}" alt="{{ $alt }}"
         @if ($alt === '') aria-hidden="true" @endif
         @if ($classes !== '') class="{{ $classes }}" @endif
         style="object-fit:contain;{{ $defaultSize }}" loading="lazy">
@elseif ($hasSvg)
    <span class="inline-flex shrink-0 items-center justify-center @if ($classes !== '') {{ $classes }} @endif"
          @if (! $hasExplicitSize) style="width:1em;height:1em" @endif
          aria-hidden="true">{!! $svg !!}</span>
@elseif ($source === 'fontawesome')
    <i class="{{ $icon }} @if ($classes !== '') {{ $classes }} @endif" aria-hidden="true"></i>
@elseif ($editable)
    <div class="grid place-items-center rounded-lg border border-dashed border-brand-300 bg-brand-50/50 px-4 py-6 text-center text-[11px] font-bold text-brand-700 dark:border-brand-500/40 dark:bg-brand-500/10 dark:text-brand-300">
        <span>
            <i class="{{ $source === 'image' ? 'far fa-image' : 'fas fa-code' }} mb-1 block text-lg"></i>
            @if ($source === 'image')
                تصویر آیکون انتخاب نشده — از بخش محتوا، تصویر را از مدارک سایت انتخاب کنید.
            @else
                کد SVG معتبر نیست — یک SVG تمیز و بدون اسکریپت جای‌گذاری کنید.
            @endif
        </span>
    </div>
@endif
</span>
