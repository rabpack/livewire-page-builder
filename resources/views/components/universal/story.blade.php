@php
    $catalog = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class);
    $classes = $catalog->classes($settings);

    $defaults = [
        'surface' => '#ffffff', 'surface_dark' => '#0f172a',
        'text_color' => '#0f172a', 'text_color_dark' => '#f1f5f9',
        'accent' => '#18b7a5', 'accent_dark' => '#22d3ee',
        'accent2' => '#0f3d6e', 'accent2_dark' => '#38bdf8',
        'ring_seen' => '#cbd5e1', 'ring_seen_dark' => '#475569',
        'overlay_color' => '#020617', 'overlay_color_dark' => '#000000',
        'progress_color' => '#ffffff', 'progress_color_dark' => '#ffffff',
        'control_bg' => '#ffffff', 'control_bg_dark' => '#0f172a',
        'control_fg' => '#0f172a', 'control_fg_dark' => '#f8fafc',
    ];

    $storage = app(\Elearnac\PageBuilder\Services\AssetStorage::class);

    $isImage = fn (string $type, string $src): bool => $type === 'image'
        || ($type !== 'video' && (bool) preg_match('/\.(jpe?g|png|webp|gif)$/i', parse_url($src, PHP_URL_PATH) ?? $src));

    $items = [];
    foreach ((array) $setting('stories', []) as $item) {
        if (! is_array($item)) {
            continue;
        }
        // One place decides what a stored upload looks like on the page; a path
        // outside the upload directory never reaches the markup.
        $src = $storage->url(trim((string) ($item['media'] ?? '')));
        if ($src === null) {
            continue;
        }
        $type = ($item['media_type'] ?? 'auto') === 'video' ? 'video' : 'auto';
        $items[] = [
            'src' => $src,
            'type' => $isImage($type, $src) ? 'image' : 'video',
            'title' => trim((string) ($item['title'] ?? '')),
            'link' => \Elearnac\PageBuilder\Support\SafeUrl::sanitize((string) ($item['link'] ?? '')),
            'duration' => max(2, min(60, (int) ($item['duration'] ?? 0))),
        ];
    }

    $root = 'pbst-'.substr(md5($path ?: 'story'), 0, 10);
    $storyId = 'pb-story-'.substr(md5($path ?: 'story'), 0, 10);
    $heading = trim((string) $setting('heading', ''));
    $align = in_array($setting('align', 'center'), ['start', 'center', 'end'], true) ? $setting('align', 'center') : 'center';

    $config = json_encode([
        'items' => $items,
        'imageDuration' => max(2, min(60, (int) $setting('image_duration', 5))),
        'autoplay' => filter_var($setting('autoplay', true), FILTER_VALIDATE_BOOLEAN),
        'loop' => filter_var($setting('loop', true), FILTER_VALIDATE_BOOLEAN),
        'muted' => filter_var($setting('muted', true), FILTER_VALIDATE_BOOLEAN),
        'showProgress' => filter_var($setting('show_progress', true), FILTER_VALIDATE_BOOLEAN),
        'showCounter' => filter_var($setting('show_counter', true), FILTER_VALIDATE_BOOLEAN),
        'showArrows' => filter_var($setting('show_arrows', true), FILTER_VALIDATE_BOOLEAN),
        'showClose' => filter_var($setting('show_close', true), FILTER_VALIDATE_BOOLEAN),
        'showMute' => filter_var($setting('show_mute', true), FILTER_VALIDATE_BOOLEAN),
        'showCaption' => filter_var($setting('show_caption', true), FILTER_VALIDATE_BOOLEAN),
        'showLabels' => filter_var($setting('show_labels', true), FILTER_VALIDATE_BOOLEAN),
        'visitLabel' => 'مشاهده',
    ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
@endphp
<section id="{{ $storyId }}"
         class="pb-story {{ $root }} {{ $classes }}"
         style="{{ $style }}"
         data-pb-story
         data-pb-story-config="{{ $config }}"
         @if ($heading !== '') aria-labelledby="{{ $storyId }}-heading" @else aria-label="استوری‌ها" @endif>
    @include('page-builder::components.partials.story-style', ['root' => $root, 'defaults' => $defaults])

    @if ($heading !== '')
        <h2 id="{{ $storyId }}-heading" class="pb-story-heading" style="text-align:{{ $align }}">{{ $heading }}</h2>
    @endif

    @if (count($items) === 0)
        @if ($editable)
            <div class="pbst-empty">استوری خالی است — از ستون تنظیمات، «افزودن استوری» را بزنید و تصویر یا ویدیو انتخاب کنید.</div>
        @endif
    @else
        <div class="pbst-strip" data-pbst-align="{{ $align }}" data-pbst-strip>
            @foreach ($items as $index => $item)
                <button type="button"
                        class="pbst-item"
                        data-pbst-index="{{ $index }}"
                        data-pbst-type="{{ $item['type'] }}"
                        @if ($item['link'] !== '#') data-pbst-link="{{ $item['link'] }}" @endif
                        aria-label="باز کردن استوری {{ $index + 1 }}{{ $item['title'] !== '' ? ' — '.$item['title'] : '' }}">
                    <span class="pbst-ring">
                        <span class="pbst-thumb">
                            <span class="pbst-fallback"><i class="{{ $item['type'] === 'image' ? 'fas fa-image' : 'fas fa-play' }}"></i></span>
                            @if ($item['type'] === 'image')
                                <img src="{{ $item['src'] }}" alt="{{ $item['title'] !== '' ? $item['title'] : 'استوری '.($index + 1) }}" loading="lazy" data-pbst-img>
                            @else
                                <video src="{{ $item['src'] }}" muted playsinline preload="metadata" data-pbst-clip></video>
                                <span class="pbst-play" aria-hidden="true"><i class="fas fa-play"></i></span>
                            @endif
                        </span>
                    </span>
                    @if (filter_var($setting('show_labels', true), FILTER_VALIDATE_BOOLEAN) && $item['title'] !== '')
                        <span class="pbst-label">{{ $item['title'] }}</span>
                    @endif
                </button>
            @endforeach
        </div>
    @endif

    <div class="pbst-viewer"
         data-pbst-viewer
         hidden
         aria-hidden="true"
         data-pbst-progress="{{ filter_var($setting('show_progress', true), FILTER_VALIDATE_BOOLEAN) ? 1 : 0 }}"
         data-pbst-counter="{{ filter_var($setting('show_counter', true), FILTER_VALIDATE_BOOLEAN) ? 1 : 0 }}"
         data-pbst-arrows="{{ filter_var($setting('show_arrows', true), FILTER_VALIDATE_BOOLEAN) ? 1 : 0 }}"
         data-pbst-close="{{ filter_var($setting('show_close', true), FILTER_VALIDATE_BOOLEAN) ? 1 : 0 }}"
         data-pbst-mute="{{ filter_var($setting('show_mute', true), FILTER_VALIDATE_BOOLEAN) ? 1 : 0 }}"
         data-pbst-cap="{{ filter_var($setting('show_caption', true), FILTER_VALIDATE_BOOLEAN) ? 1 : 0 }}"
         data-pbst-hasvideo="0"
         data-pbst-single="{{ count($items) > 1 ? 0 : 1 }}">
        <div class="pbst-stage" role="dialog" aria-modal="true" aria-label="نمایش استوری" tabindex="-1">
            <div class="pbst-bars" data-pbst-bars></div>
            <button type="button" class="pbst-ctl pbst-close" data-pbst-close-btn aria-label="بستن نمایش استوری"><i class="fas fa-times"></i></button>
            <div class="pbst-media" data-pbst-media></div>
            <div class="pbst-scrim"><span class="pbst-chip"><span data-pbst-counter-txt></span></span></div>
            <div class="pbst-cap" data-pbst-cap-box>
                <div class="pbst-cap-row">
                    <b data-pbst-title></b>
                    <button type="button" class="pbst-visit" data-pbst-visit hidden><span data-pbst-visit-label></span></button>
                </div>
            </div>
            <div class="pbst-pause" data-pbst-pause><i class="fas fa-pause"></i></div>
            <button type="button" class="pbst-ctl pbst-arrow pbst-prev" data-pbst-prev aria-label="استوری قبلی"><i class="fas fa-chevron-right"></i></button>
            <button type="button" class="pbst-ctl pbst-arrow pbst-next" data-pbst-next aria-label="استوری بعدی"><i class="fas fa-chevron-left"></i></button>
            <button type="button" class="pbst-ctl pbst-mute" data-pbst-mute-btn aria-label="قطع یا وصل کردن صدا"><i class="fas fa-volume-up" data-pbst-mute-icon></i></button>
        </div>
    </div>

    @include('page-builder::components.partials.story-script')
</section>
