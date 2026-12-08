@php
    /**
     * کارت تیم / مدرس — one person, fully controllable.
     *
     * The photo falls back to a neutral avatar placeholder (never an empty
     * hole), the platform list and icons come from the shared SocialNetworks
     * catalogue, and every colour ships as a light/dark pair. The `side`
     * layout puts the photo at the inline start (right in RTL) and stacks
     * below 640px with a smaller photo so text never gets squeezed.
     */
    use Elearnac\PageBuilder\Support\SafeUrl;
    use Elearnac\PageBuilder\Support\SocialNetworks;

    $scope = 'pb-team-'.substr(md5((string) $path), 0, 10);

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

    $name = trim((string) $setting('name', ''));
    $role = trim((string) $setting('role', ''));
    $bio = trim((string) $setting('bio', ''));
    $showBio = (bool) $setting('show_bio', true);
    $photo = app(\Elearnac\PageBuilder\Services\DynamicData::class)->imageUrl($setting('image'));

    $imageShape = $oneOf($setting('image_shape'), ['circle', 'rounded', 'square'], 'circle');
    $imageSize = $num($setting('image_size'), 120, 40, 400);
    $layout = $oneOf($setting('layout'), ['stacked', 'side'], 'stacked');
    $align = $oneOf($setting('align'), ['start', 'center', 'end'], 'center');
    $textAlign = $align === 'start' ? 'start' : $align;
    $justify = match ($align) {
        'start' => 'flex-start',
        'end' => 'flex-end',
        default => 'center',
    };

    $links = [];
    foreach ((array) $setting('social', []) as $entry) {
        if (! is_array($entry)) {
            continue;
        }
        $platform = (string) ($entry['platform'] ?? '');
        $url = SafeUrl::sanitize((string) ($entry['url'] ?? ''));
        if ($platform === '' || $url === '') {
            continue;
        }
        $links[] = [
            'platform' => $platform,
            'url' => $url,
            'icon' => SocialNetworks::icon($platform),
            'label' => SocialNetworks::label($platform),
        ];
    }

    $padding = $num($setting('padding'), 24, 0, 200);
    $gap = $num($setting('gap'), 12, 0, 100);
    $radius = $num($setting('radius'), 18, 0, 80);
    $borderWidth = $num($setting('border_width'), 1, 0, 20);
    $shadow = (bool) $setting('shadow', true);
    $iconSize = $num($setting('icon_size'), 16, 8, 60);
    $iconShape = $oneOf($setting('icon_shape'), ['circle', 'square', 'plain'], 'circle');

    $vars = implode(';', [
        '--team-name:'.$hex($setting('name_color'), '#0f172a'),
        '--team-name-d:'.$hex($setting('name_color_dark'), '#f8fafc'),
        '--team-role:'.$hex($setting('role_color'), '#18b7a5'),
        '--team-role-d:'.$hex($setting('role_color_dark'), '#22d3ee'),
        '--team-bio:'.$hex($setting('bio_color'), '#64748b'),
        '--team-bio-d:'.$hex($setting('bio_color_dark'), '#94a3b8'),
        '--team-bg:'.$hex($setting('background'), '#ffffff'),
        '--team-bg-d:'.$hex($setting('background_dark'), '#0f172a'),
        '--team-border:'.$hex($setting('border_color'), '#e2e8f0'),
        '--team-border-d:'.$hex($setting('border_color_dark'), '#334155'),
        '--team-icon:'.$hex($setting('icon_color'), '#334155'),
        '--team-icon-d:'.$hex($setting('icon_color_dark'), '#e2e8f0'),
        '--team-icon-bg:'.$hex($setting('icon_bg'), '#f1f5f9'),
        '--team-icon-bg-d:'.$hex($setting('icon_bg_dark'), '#1e293b'),
        '--team-icon-bg-hover:'.$hex($setting('icon_bg_hover'), '#18b7a5'),
        '--team-icon-bg-hover-d:'.$hex($setting('icon_bg_hover_dark'), '#22d3ee'),
        '--team-icon-hover:'.$hex($setting('icon_hover'), '#ffffff'),
        '--team-icon-hover-d:'.$hex($setting('icon_hover_dark'), '#083344'),
        '--team-photo:'.$imageSize.'px',
        '--team-pad:'.$padding.'px',
        '--team-gap:'.$gap.'px',
        '--team-radius:'.$radius.'px',
        '--team-bw:'.$borderWidth.'px',
        '--team-icon-size:'.$iconSize.'px',
        '--team-text-align:'.$textAlign,
        '--team-justify:'.$justify,
    ]);

    $classes = trim('pb-team-card '.($classes ?? ''));
    $rootClasses = $classes.' '.$scope.' pb-team--'.$layout.($shadow ? ' pb-team-shadow' : '');
@endphp
<div class="{{ $rootClasses }}" data-pb-team-card style="{{ $style ?? '' }}{{ ($style ?? '') !== '' ? ';' : '' }}{{ $vars }};">
    <style>
        .{{ $scope }}{box-sizing:border-box;padding:var(--team-pad);background:var(--team-bg);border:var(--team-bw) solid var(--team-border);border-radius:var(--team-radius);text-align:var(--team-text-align)}
        .{{ $scope }}.pb-team-shadow{box-shadow:0 14px 34px -20px rgba(15,23,42,.45)}
        .{{ $scope }} .pb-team-body{display:flex;flex-direction:column;align-items:center;gap:var(--team-gap)}
        .{{ $scope }}.pb-team--side .pb-team-body{flex-direction:row;align-items:center}
        .{{ $scope }} .pb-team-photo{flex:none;display:grid;place-items:center;overflow:hidden;width:var(--team-photo);height:var(--team-photo);background:var(--team-icon-bg);color:var(--team-icon);font-size:calc(var(--team-photo) * .42)}
        .{{ $scope }} .pb-team-photo-circle{border-radius:50%}
        .{{ $scope }} .pb-team-photo-rounded{border-radius:22%}
        .{{ $scope }} .pb-team-photo-square{border-radius:0}
        .{{ $scope }} .pb-team-photo img{width:100%;height:100%;object-fit:cover;display:block}
        .{{ $scope }} .pb-team-text{display:flex;flex-direction:column;gap:calc(var(--team-gap) * .45);min-width:0}
        .{{ $scope }} .pb-team-name{margin:0;font-size:1.1em;font-weight:800;line-height:1.5;color:var(--team-name)}
        .{{ $scope }} .pb-team-role{margin:0;font-size:.92em;font-weight:700;line-height:1.6;color:var(--team-role)}
        .{{ $scope }} .pb-team-bio{margin:0;font-size:.88em;line-height:1.9;color:var(--team-bio)}
        .{{ $scope }} .pb-team-social{display:flex;flex-wrap:wrap;align-items:center;justify-content:var(--team-justify);gap:calc(var(--team-gap) * .7);margin-top:var(--team-gap)}
        .{{ $scope }} .pb-team-link{display:grid;place-items:center;width:calc(var(--team-icon-size) * 2.4);height:calc(var(--team-icon-size) * 2.4);font-size:var(--team-icon-size);background:var(--team-icon-bg);color:var(--team-icon);border-radius:50%;text-decoration:none;transition:background .18s ease,color .18s ease,transform .18s ease}
        .{{ $scope }} .pb-team-link:hover,.{{ $scope }} .pb-team-link:focus-visible{background:var(--team-icon-bg-hover);color:var(--team-icon-hover);transform:translateY(-2px)}
        .{{ $scope }} .pb-team-link-square{border-radius:28%}
        .{{ $scope }} .pb-team-link-plain{width:auto;height:auto;padding:.4em;background:transparent;border-radius:0}
        .dark .{{ $scope }}{background:var(--team-bg-d);border-color:var(--team-border-d)}
        .dark .{{ $scope }} .pb-team-name{color:var(--team-name-d)}
        .dark .{{ $scope }} .pb-team-role{color:var(--team-role-d)}
        .dark .{{ $scope }} .pb-team-bio{color:var(--team-bio-d)}
        .dark .{{ $scope }} .pb-team-photo{background:var(--team-icon-bg-d);color:var(--team-icon-d)}
        .dark .{{ $scope }} .pb-team-link{background:var(--team-icon-bg-d);color:var(--team-icon-d)}
        .dark .{{ $scope }} .pb-team-link:hover,.dark .{{ $scope }} .pb-team-link:focus-visible{background:var(--team-icon-bg-hover-d);color:var(--team-icon-hover-d)}
        /* موبایل: در چیدمان کناری، تصویر کوچک میشود تا متن فشار نیاید. */
        @media(max-width:640px){
            .{{ $scope }}.pb-team--side .pb-team-body{flex-direction:column}
            .{{ $scope }}.pb-team--side .pb-team-photo{width:min(var(--team-photo),96px);height:min(var(--team-photo),96px)}
        }
    </style>

    <div class="pb-team-body">
        <div class="pb-team-photo pb-team-photo-{{ $imageShape }}" aria-hidden="{{ $photo === null ? 'true' : 'false' }}">
            @if ($photo !== null)
                <img src="{{ $photo }}" alt="{{ $name !== '' ? $name : 'تصویر پروفایل' }}" loading="lazy" width="{{ $imageSize }}" height="{{ $imageSize }}">
            @else
                <i class="fas fa-user" aria-hidden="true"></i>
            @endif
        </div>

        <div class="pb-team-text">
            @if ($name !== '')
                <h3 class="pb-team-name" @include('page-builder::components.partials.inline-attrs', ['path' => $path, 'key' => 'name', 'editable' => $editable])>{{ $name }}</h3>
            @endif
            @if ($role !== '')
                <p class="pb-team-role" @include('page-builder::components.partials.inline-attrs', ['path' => $path, 'key' => 'role', 'editable' => $editable])>{{ $role }}</p>
            @endif
            @if ($showBio && $bio !== '')
                <p class="pb-team-bio" @include('page-builder::components.partials.inline-attrs', ['path' => $path, 'key' => 'bio', 'editable' => $editable])>{{ $bio }}</p>
            @endif
        </div>
    </div>

    @if (count($links) > 0)
        <div class="pb-team-social">
            @foreach ($links as $link)
                @if ($link['url'] === '#')
                    <span class="pb-team-link pb-team-link-{{ $iconShape }}" title="{{ $link['label'] }}" aria-label="{{ $link['label'] }}">
                        <i class="{{ $link['icon'] }}" aria-hidden="true"></i>
                    </span>
                @else
                    <a class="pb-team-link pb-team-link-{{ $iconShape }}"
                       href="{{ $link['url'] }}"
                       title="{{ $link['label'] }}"
                       aria-label="{{ $link['label'] }}"
                       target="_blank" rel="noopener noreferrer">
                        <i class="{{ $link['icon'] }}" aria-hidden="true"></i>
                    </a>
                @endif
            @endforeach
        </div>
    @endif
</div>
