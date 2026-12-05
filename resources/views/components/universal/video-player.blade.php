@php
    // ---- source ------------------------------------------------------------
    $storage = app(\Elearnac\PageBuilder\Services\AssetStorage::class);

    $uploaded = trim((string) $setting('video', ''));
    $external = trim((string) $setting('video_url', ''));
    $src = $storage->url($uploaded);

    if ($src === null && preg_match('~^https?://~i', $external) === 1) {
        $src = $external;
    }

    $poster = $storage->url($setting('poster', ''));
    $subtitle = $storage->url($setting('subtitle', ''));

    // ---- playback ----------------------------------------------------------
    $withControls = (bool) $setting('show_controls', true);
    $settingsMenu = (bool) $setting('settings_menu', true);
    $skipButtons = (bool) $setting('skip_buttons', true);
    $pipButton = (bool) $setting('pip', true);
    $theaterButton = (bool) $setting('theater', true);
    $autoplay = (bool) $setting('autoplay');
    $muted = (bool) $setting('muted');

    // Repeat mode: the sidebar writes `repeat`; documents saved before it
    // existed still carry the old boolean `loop` switch.
    $repeat = array_key_exists('repeat', $settings) ? (string) $settings['repeat'] : (($settings['loop'] ?? false) ? 'one' : 'off');
    if (! in_array($repeat, ['off', 'one'], true)) {
        $repeat = 'off';
    }

    // ---- ads (pre-roll when start = 0, mid-roll after that) ----------------
    $adsPayload = [];
    foreach ((array) $setting('ads', []) as $ad) {
        if (! is_array($ad)) {
            continue;
        }

        $adSrc = $storage->url(trim((string) ($ad['video'] ?? '')));

        if ($adSrc === null) {
            $adExternal = trim((string) ($ad['video_url'] ?? ''));
            $adSrc = preg_match('~^https?://~i', $adExternal) === 1 ? $adExternal : null;
        }

        if ($adSrc === null) {
            continue;
        }

        $adsPayload[] = [
            'src' => $adSrc,
            'start' => max(0, (int) ($ad['start'] ?? 0)),
            'skip' => max(0, (int) ($ad['skip_after'] ?? 0)),
            'title' => trim((string) ($ad['title'] ?? '')),
        ];
    }

    $preload = strtoupper((string) $setting('preload', 'metadata'));
    if (! in_array($preload, ['METADATA', 'AUTO', 'NONE'], true)) {
        $preload = 'METADATA';
    }

    // ---- quality variants (plain uploads have no adaptive levels) ----------
    // The main video becomes «خودکار»; each usable variant is one more entry
    // in the quality menu. m3u8 sources ignore this (HLS brings its own).
    $qualityPayload = [];
    foreach ((array) $setting('quality_variants', []) as $variant) {
        if (! is_array($variant)) {
            continue;
        }

        $variantSrc = $storage->url(trim((string) ($variant['video'] ?? '')));

        if ($variantSrc === null) {
            $variantExternal = trim((string) ($variant['video_url'] ?? ''));
            $variantSrc = preg_match('~^https?://~i', $variantExternal) === 1 ? $variantExternal : null;
        }

        if ($variantSrc === null) {
            continue;
        }

        $qualityPayload[] = [
            'label' => trim((string) ($variant['label'] ?? '')),
            'src' => $variantSrc,
        ];
    }

    $aspect = trim((string) $setting('aspect', '16/9'));
    if (! in_array($aspect, ['16/9', '4/3', '1/1', '21/9', 'auto'], true)) {
        $aspect = '16/9';
    }

    // ---- presentation ------------------------------------------------------
    $accent = (string) $setting('accent', '#9333ea');
    $accent2 = (string) $setting('accent2', '#2563eb');
    if (preg_match('/^#[0-9a-fA-F]{6}$/', $accent) !== 1 && preg_match('/^#[0-9a-fA-F]{3}$/', $accent) !== 1) {
        $accent = '#9333ea';
    }
    if (preg_match('/^#[0-9a-fA-F]{6}$/', $accent2) !== 1 && preg_match('/^#[0-9a-fA-F]{3}$/', $accent2) !== 1) {
        $accent2 = '#2563eb';
    }

    $watermark = trim((string) $setting('watermark', ''));
    $ariaLabel = trim((string) $setting('title', ''));
    if ($ariaLabel === '') {
        $ariaLabel = 'ویدیو';
    }

    $styleClasses = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class)->classes($settings);
    $classes = trim(($classes ?? '').' '.$styleClasses);

    $mimeTypes = [
        'mp4' => 'video/mp4', 'm4v' => 'video/x-m4v', 'webm' => 'video/webm',
        'ogv' => 'video/ogg', 'ogg' => 'video/ogg', 'mov' => 'video/quicktime',
        'm3u8' => 'application/vnd.apple.mpegurl', 'mpd' => 'application/dash+xml',
    ];
    $extension = strtolower((string) pathinfo((string) parse_url((string) $src, PHP_URL_PATH), PATHINFO_EXTENSION));
    $sourceType = $mimeTypes[$extension] ?? null;
    $isHls = $extension === 'm3u8';

    // An adaptive stream carries its own quality levels — variants never apply.
    if ($isHls) {
        $qualityPayload = [];
    }

    $subtitleLabel = trim((string) $setting('subtitle_label', 'زیرنویس فارسی'));
    if ($subtitleLabel === '') {
        $subtitleLabel = 'زیرنویس';
    }
    $subtitleDefault = (bool) $setting('subtitle_default');

    $speeds = [0.5, 0.75, 1, 1.25, 1.5, 2];

    // ---- per-device part hiding ------------------------------------------
    // The ticked parts live in the tablet/mobile override; the published page
    // is rendered for desktop, so they are re-emitted as max-width queries in
    // the style partial. The builder preview runs at desktop width, therefore
    // the previewed device's own list travels in an attribute instead.
    $partVisibility = app(\Elearnac\PageBuilder\Services\PartVisibility::class);
    $partSelectors = [
        'theater' => '[data-pbv="theater"]',
        'pip' => '[data-pbv="pip"]',
        'settings' => '[data-pbv="settings"]',
        'skip' => '.pbv-skip',
        'subtitle' => '[data-pbv="cc"]',
        'watermark' => '.pbv-watermark',
    ];
    $hideLists = $partVisibility->lists($settings, array_keys($partSelectors));
    $hidePreview = $editable ? array_values(array_intersect(array_keys($partSelectors), (array) $setting('mobile_hide', []))) : [];
@endphp
<div style="display: contents">
@if ($src !== null)
    <div class="pbv pb-player{{ $classes !== '' ? ' '.$classes : '' }}"
         style="{{ $style }}{{ $style !== '' ? ';' : '' }}--pbv-accent:{{ $accent }};--pbv-accent-2:{{ $accent2 }};{{ $aspect === 'auto' ? '' : 'aspect-ratio:'.$aspect.';' }}"
         data-pb-video
         data-pb-ui="{{ $withControls ? '1' : '0' }}"
         data-pbv-editable="{{ $editable ? '1' : '0' }}"
         data-pb-ads="{{ json_encode($adsPayload) }}"
         data-pb-quality="{{ json_encode($qualityPayload) }}"
         data-pbv-subtitle-default="{{ $subtitleDefault ? '1' : '0' }}"
         @if ($watermark !== '') data-pbv-watermark="{{ $watermark }}" @endif
         @if ($hideLists['tablet'] !== []) data-pbv-hide-tablet="{{ $partVisibility->attribute($hideLists, 'tablet') }}" @endif
         @if ($hideLists['mobile'] !== []) data-pbv-hide-mobile="{{ $partVisibility->attribute($hideLists, 'mobile') }}" @endif
         @if ($hidePreview !== []) data-pbv-hide-preview="{{ implode(' ', $hidePreview) }}" @endif>
        <div class="pbv-frame" tabindex="0" aria-label="{{ $ariaLabel }}">
            <video class="pbv-el"
                   controls
                   playsinline
                   preload="{{ strtolower($preload) }}"
                   @if ($autoplay) autoplay @endif
                   @if ($repeat === 'one') loop @endif
                   @if ($muted) muted @endif
                   @if ($poster !== null) poster="{{ $poster }}" @endif
                   aria-label="{{ $ariaLabel }}">
                <source src="{{ $src }}" @if ($sourceType !== null) type="{{ $sourceType }}" @endif>
                @if ($subtitle !== null)
                    <track kind="subtitles" src="{{ $subtitle }}" srclang="fa" label="{{ $subtitleLabel }}"
                           @if ($subtitleDefault) default @endif>
                @endif
                مرورگر شما از پخش ویدیو پشتیبانی نمی‌کند.
            </video>

            <canvas class="pbv-watermark" data-pbv-watermark-canvas aria-hidden="true"></canvas>

            <div class="pbv-spinner" aria-hidden="true"><span></span><span></span><span></span></div>

            <div class="pbv-flash" data-pbv-flash hidden aria-hidden="true"></div>

            <div class="pbv-error" data-pbv-error hidden role="alert">
                <i class="fas fa-exclamation-triangle" aria-hidden="true"></i>
                <span data-pbv-error-text></span>
            </div>

            @if (count($adsPayload) > 0)
                {{-- YouTube-style ad layer: covers the whole frame while an ad
                     runs, so the main transport cannot be touched underneath. --}}
                <div class="pbv-ad" data-pbv-ad tabindex="-1" hidden>
                    <video class="pbv-ad-video" data-pbv-ad-video playsinline preload="metadata" tabindex="-1"></video>
                    <div class="pbv-ad-top">
                        <span class="pbv-ad-badge"><i class="fas fa-bullhorn" aria-hidden="true"></i>تبلیغ</span>
                        <span class="pbv-ad-title" data-pbv-ad-title></span>
                    </div>
                    <div class="pbv-ad-skip" data-pbv-ad-skip hidden>
                        <span class="pbv-ad-count" data-pbv-ad-count aria-live="polite"></span>
                        <button type="button" class="pbv-ad-skip-btn" data-pbv-ad-skip-btn>رد کردن تبلیغ</button>
                    </div>
                </div>
            @endif

            @if ($withControls)
                <div class="pbv-center">
                    <button type="button" class="pbv-big" data-pbv="play" aria-label="پخش ویدیو">
                        <i class="fas fa-play" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="pbv-ui" hidden>
                    <div class="pbv-seek" data-pbv="seek" dir="ltr" role="slider" tabindex="-1"
                         aria-label="نوار پیشرفت پخش" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" aria-valuetext="0%">
                        <div class="pbv-seek-track">
                            <div class="pbv-seek-buffer"></div>
                            <div class="pbv-seek-played"><span class="pbv-seek-thumb"></span></div>
                        </div>
                    </div>

                    <div class="pbv-bar">
                        <div class="pbv-group">
                            <button type="button" class="pbv-btn" data-pbv="play" aria-label="پخش">
                                <i class="fas fa-play" aria-hidden="true"></i>
                            </button>

                            @if ($skipButtons)
                                <button type="button" class="pbv-btn pbv-skip" data-pbv="back10" title="۱۰ ثانیه به عقب" aria-label="۱۰ ثانیه به عقب">
                                    <i class="fas fa-undo" aria-hidden="true"></i><span class="pbv-skip-num">10</span>
                                </button>
                                <button type="button" class="pbv-btn pbv-skip" data-pbv="fwd10" title="۱۰ ثانیه به جلو" aria-label="۱۰ ثانیه به جلو">
                                    <i class="fas fa-redo" aria-hidden="true"></i><span class="pbv-skip-num">10</span>
                                </button>
                            @endif

                            {{-- RTL: the first span lands on the RIGHT — total
                                 duration belongs there, elapsed time on the
                                 left (YouTube-style "elapsed / total"). --}}
                            <span class="pbv-time">
                                <span data-pbv="duration">0:00</span>
                                <span class="pbv-time-sep">/</span>
                                <span data-pbv="current">0:00</span>
                            </span>

                            <div class="pbv-volume" dir="ltr">
                                <button type="button" class="pbv-btn" data-pbv="mute" title="بیصدا" aria-label="بیصدا">
                                    <i class="fas fa-volume-up" aria-hidden="true"></i>
                                </button>
                                <input type="range" class="pbv-vol" data-pbv="volume" min="0" max="100" value="100"
                                       dir="ltr" aria-label="میزان صدا">
                            </div>
                        </div>

                        <div class="pbv-spacer"></div>

                        <div class="pbv-group">
                            {{-- Quality has NO bar button: it lives only inside
                                 the settings gear (its sub-view below). --}}
                            <button type="button" class="pbv-btn" data-pbv="cc" hidden
                                    title="زیرنویس" aria-pressed="false" aria-label="زیرنویس">
                                <i class="fas fa-closed-captioning" aria-hidden="true"></i>
                            </button>

                            @if ($settingsMenu)
                                <div class="pbv-settings-wrap">
                                    <button type="button" class="pbv-btn" data-pbv="settings"
                                            title="تنظیمات پخش" aria-haspopup="menu" aria-expanded="false" aria-label="تنظیمات پخش">
                                        <i class="fas fa-cog" aria-hidden="true"></i>
                                    </button>

                                    <div class="pbv-settings" hidden role="menu" aria-label="تنظیمات پخش">
                                        <div data-pbv-settings-view="main">
                                            <button type="button" role="menuitem" data-pbv-settings-row="speed">
                                                <span class="pbv-settings-label"><i class="fas fa-tachometer-alt" aria-hidden="true"></i>سرعت پخش</span>
                                                <span class="pbv-settings-value" data-pbv-settings-speed>1x</span>
                                                <i class="far fa-chevron-left" aria-hidden="true"></i>
                                            </button>
                                            <button type="button" role="menuitem" data-pbv-settings-row="quality">
                                                <span class="pbv-settings-label"><i class="fas fa-list" aria-hidden="true"></i>کیفیت ویدیو</span>
                                                <span class="pbv-settings-value" data-pbv-settings-quality>خودکار</span>
                                                <i class="far fa-chevron-left" aria-hidden="true"></i>
                                            </button>
                                            <button type="button" role="menuitem" data-pbv-settings-row="repeat">
                                                <span class="pbv-settings-label"><i class="fas fa-redo" aria-hidden="true"></i>تکرار پخش</span>
                                                <span class="pbv-settings-value" data-pbv-settings-repeat>خاموش</span>
                                                <i class="far fa-chevron-left" aria-hidden="true"></i>
                                            </button>
                                            <button type="button" role="menuitem" data-pbv-settings-row="cc">
                                                <span class="pbv-settings-label"><i class="fas fa-closed-captioning" aria-hidden="true"></i>زیرنویس</span>
                                                <span class="pbv-settings-value" data-pbv-settings-cc>خاموش</span>
                                            </button>
                                        </div>

                                        <div data-pbv-settings-view="speed" hidden>
                                            <button type="button" class="pbv-settings-back" data-pbv-settings-back>
                                                <i class="far fa-chevron-right" aria-hidden="true"></i>سرعت پخش
                                            </button>
                                            @include('page-builder::components.partials.video-player-rate-list', ['speeds' => $speeds])
                                        </div>

                                        <div data-pbv-settings-view="quality" hidden>
                                            <button type="button" class="pbv-settings-back" data-pbv-settings-back>
                                                <i class="far fa-chevron-right" aria-hidden="true"></i>کیفیت ویدیو
                                            </button>
                                            <div data-pbv-quality-list></div>
                                        </div>

                                        <div data-pbv-settings-view="repeat" hidden>
                                            <button type="button" class="pbv-settings-back" data-pbv-settings-back>
                                                <i class="far fa-chevron-right" aria-hidden="true"></i>تکرار پخش
                                            </button>
                                            <button type="button" role="menuitem" data-pbv-repeat="off">خاموش</button>
                                            <button type="button" role="menuitem" data-pbv-repeat="one">تکرار این ویدیو</button>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if ($theaterButton)
                                <button type="button" class="pbv-btn" data-pbv="theater"
                                        title="حالت سینمایی" aria-pressed="false" aria-label="حالت سینمایی">
                                    <i class="fas fa-tv" aria-hidden="true"></i>
                                </button>
                            @endif

                            @if ($pipButton)
                                <button type="button" class="pbv-btn" data-pbv="pip"
                                        title="تصویر در تصویر" aria-label="تصویر در تصویر">
                                    <i class="fas fa-window-restore" aria-hidden="true"></i>
                                </button>
                            @endif

                            <button type="button" class="pbv-btn" data-pbv="fullscreen" title="تمام صفحه" aria-label="تمام صفحه">
                                <i class="fas fa-expand" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="pbv-hud" data-pbv-hud hidden aria-hidden="true">
                    <div class="pbv-hud-pill" dir="ltr">
                        <i class="fas fa-volume-up" aria-hidden="true"></i>
                        <span data-pbv-hud-text>100%</span>
                        <span class="pbv-hud-track"><span data-pbv-hud-bar style="width:100%"></span></span>
                    </div>
                </div>
            @endif
        </div>

        @include('page-builder::components.partials.video-player-style')

        @include('page-builder::components.partials.video-watermark-motion')
        @include('page-builder::components.partials.video-player-settings')
        @include('page-builder::components.partials.video-player-hls')
        @include('page-builder::components.partials.video-player-extras')
        @include('page-builder::components.partials.video-player-ads')
        @include('page-builder::components.partials.video-player-script')
    </div>
@elseif ($editable)
    <div class="grid place-items-center rounded-lg border border-dashed border-brand-300 bg-brand-50/50 px-4 py-10 text-center text-[11px] font-bold text-brand-700 dark:border-brand-500/40 dark:bg-brand-500/10 dark:text-brand-300">
        <span><i class="far fa-play-circle mb-1 block text-lg"></i>ویدیو انتخاب نشده — از بخش محتوا فایل ویدیو را از کامپیوتر آپلود کنید.</span>
    </div>
@endif
</div>
