@php
    /**
     * لوگو اعتماد — a responsive grid of partner / client logos with an
     * optional heading.
     *
     * Each logo is a page-builder upload (or a site file id / absolute URL),
     * resolved through DynamicData::imageUrl — the one resolver every repeater
     * image in the package goes through. Every colour ships as a light/dark
     * pair, columns/logo size/gap/gray/opacity are controls, and the mobile
     * column count is its own control so nothing overflows at 390px.
     */
    use Elearnac\PageBuilder\Support\SafeUrl;

    $scope = 'pb-logo-'.substr(md5((string) $path), 0, 10);

    $hex = static function (mixed $value, string $fallback): string {
        $value = trim((string) $value);

        if ($value === '') {
            return $fallback;
        }

        return preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $value) === 1 ? $value : $fallback;
    };
    $num = static function (mixed $value, int $fallback, int $min, int $max): int {
        $value = filter_var($value, FILTER_VALIDATE_INT);

        return $value === false ? $fallback : max($min, min($max, (int) $value));
    };
    $oneOf = static fn (mixed $value, array $allowed, string $fallback): string => in_array((string) $value, $allowed, true) ? (string) $value : $fallback;

    $resolver = app(\Elearnac\PageBuilder\Services\DynamicData::class);

    $logos = [];
    foreach ((array) $setting('logos', []) as $entry) {
        if (! is_array($entry)) {
            continue;
        }
        $src = $resolver->imageUrl($entry['image'] ?? null);
        if ($src === null) {
            continue;
        }
        $logos[] = [
            'src' => $src,
            'name' => trim((string) ($entry['name'] ?? '')),
            'url' => SafeUrl::sanitize((string) ($entry['url'] ?? '')),
        ];
    }

    $heading = trim((string) $setting('heading', ''));
    $linkNewTab = (bool) $setting('link_new_tab', true);
    $emptyMessage = trim((string) $setting('empty_message', ''));

    $columns = $num($setting('columns'), 5, 1, 8);
    $columnsTablet = $num($setting('columns_tablet'), 4, 1, 8);
    $columnsMobile = $num($setting('columns_mobile'), 2, 1, 6);
    $logoHeight = $num($setting('logo_height'), 40, 8, 300);
    $gap = $num($setting('gap'), 24, 0, 200);
    $padding = $num($setting('padding'), 24, 0, 200);
    $grayscale = (bool) $setting('grayscale', true);
    $opacity = $num($setting('opacity'), 70, 10, 100);
    $hoverReveal = (bool) $setting('hover_reveal', true);
    $align = $oneOf($setting('align'), ['start', 'center', 'end'], 'center');
    $justify = match ($align) {
        'start' => 'flex-start',
        'end' => 'flex-end',
        default => 'center',
    };

    $vars = implode(';', [
        '--logo-bg:'.$hex($setting('background'), 'transparent'),
        '--logo-bg-d:'.$hex($setting('background_dark'), 'transparent'),
        '--logo-heading:'.$hex($setting('heading_color'), '#334155'),
        '--logo-heading-d:'.$hex($setting('heading_color_dark'), '#e2e8f0'),
        '--logo-height:'.$logoHeight.'px',
        '--logo-gap:'.$gap.'px',
        '--logo-pad:'.$padding.'px',
        '--logo-filter:'.($grayscale ? 'grayscale(100%)' : 'none'),
        '--logo-opacity:'.($opacity / 100),
        '--logo-cols:'.$columns,
        '--logo-cols-tablet:'.$columnsTablet,
        '--logo-cols-mobile:'.$columnsMobile,
        '--logo-justify:'.$justify,
    ]);

    $classes = trim('pb-logo-cloud '.($classes ?? ''));
    $rootClasses = $classes.' '.$scope.($hoverReveal ? ' pb-logo-hover' : '');
@endphp
{{-- The root must always exist: a Livewire component view without a root tag throws. --}}
<div style="display: contents">
@if (count($logos) > 0 || $editable)
    <div class="{{ $rootClasses }}" data-pb-logo-cloud style="{{ $style ?? '' }}{{ ($style ?? '') !== '' ? ';' : '' }}{{ $vars }};">
        <style>
            .{{ $scope }}{box-sizing:border-box;padding:var(--logo-pad);background:var(--logo-bg)}
            .{{ $scope }} .pb-logo-heading{margin:0 0 var(--logo-gap);font-size:1.1em;font-weight:800;line-height:1.7;text-align:var(--logo-justify);color:var(--logo-heading)}
            .{{ $scope }} .pb-logo-grid{display:grid;grid-template-columns:repeat(var(--logo-cols),minmax(0,1fr));gap:var(--logo-gap);align-items:center}
            .{{ $scope }} .pb-logo-cell{display:flex;align-items:center;justify-content:center;min-width:0}
            .{{ $scope }} .pb-logo-cell img{max-width:100%;height:var(--logo-height);width:auto;object-fit:contain;display:block;filter:var(--logo-filter);opacity:var(--logo-opacity);transition:filter .2s ease,opacity .2s ease}
            .{{ $scope }}.pb-logo-hover .pb-logo-cell:hover img{filter:none;opacity:1}
            .{{ $scope }} .pb-logo-cell a{display:flex;align-items:center;justify-content:center;max-width:100%;text-decoration:none}
            .{{ $scope }} .pb-logo-empty{margin:0;font-size:13px;line-height:1.8;text-align:var(--logo-justify);color:var(--logo-heading);opacity:.75}
            .dark .{{ $scope }}{background:var(--logo-bg-d)}
            .dark .{{ $scope }} .pb-logo-heading{color:var(--logo-heading-d)}
            .dark .{{ $scope }} .pb-logo-empty{color:var(--logo-heading-d)}
            /* تبلت و موبایل: ستونها کم میشوند تا هیچ لوگویی از عرض صفحه بیرون نزند. */
            @media(max-width:1024px){.{{ $scope }} .pb-logo-grid{grid-template-columns:repeat(var(--logo-cols-tablet),minmax(0,1fr))}}
            @media(max-width:640px){
                .{{ $scope }} .pb-logo-grid{grid-template-columns:repeat(var(--logo-cols-mobile),minmax(0,1fr))}
                .{{ $scope }} .pb-logo-cell img{height:calc(var(--logo-height) * .85)}
            }
        </style>

        @if ($heading !== '')
            <h2 class="pb-logo-heading">{{ $heading }}</h2>
        @endif

        @if (count($logos) === 0)
            @if ($editable && $emptyMessage !== '')
                <p class="pb-logo-empty">{{ $emptyMessage }}</p>
            @endif
        @else
            <div class="pb-logo-grid">
                @foreach ($logos as $logo)
                    <div class="pb-logo-cell">
                        @if ($logo['url'] !== '#')
                            <a href="{{ $logo['url'] }}" @if ($linkNewTab) target="_blank" rel="noopener noreferrer" @endif>
                                <img src="{{ $logo['src'] }}" alt="{{ $logo['name'] !== '' ? $logo['name'] : 'لوگو' }}" loading="lazy">
                            </a>
                        @else
                            <img src="{{ $logo['src'] }}" alt="{{ $logo['name'] !== '' ? $logo['name'] : 'لوگو' }}" loading="lazy">
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endif
</div>
