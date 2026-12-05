@php
    // ---- source: one row per playable episode ----------------------------
    $storage = app(\Elearnac\PageBuilder\Services\AssetStorage::class);

    $episodes = [];
    foreach ((array) $setting('episodes', []) as $episode) {
        if (! is_array($episode)) {
            continue;
        }

        $src = $storage->url(trim((string) ($episode['audio'] ?? '')));

        if ($src === null) {
            $external = trim((string) ($episode['audio_url'] ?? ''));
            $src = preg_match('~^https?://~i', $external) === 1 ? $external : null;
        }

        if ($src === null) {
            continue;
        }

        $title = trim((string) ($episode['title'] ?? ''));
        $episodes[] = [
            'src' => $src,
            'title' => $title !== '' ? $title : 'قسمت '.(count($episodes) + 1),
            'summary' => trim((string) ($episode['summary'] ?? '')),
            'duration' => trim((string) ($episode['duration'] ?? '')),
        ];
    }

    $cover = $storage->url($setting('cover', ''));
    $title = trim((string) $setting('title', ''));
    $subtitle = trim((string) $setting('subtitle', ''));

    // ---- playback ---------------------------------------------------------
    $withControls = (bool) $setting('show_controls', true);
    $skipButtons = (bool) $setting('skip_buttons', true);
    $skipSeconds = (int) $setting('skip_seconds', 10);
    if (! in_array($skipSeconds, [5, 10, 15, 30], true)) {
        $skipSeconds = 10;
    }

    $speedMenu = (bool) $setting('speed', true);
    $downloadButton = (bool) $setting('download', true);
    $waveform = (bool) $setting('waveform', true);
    $rememberPosition = (bool) $setting('remember_position', true);
    $showPlaylist = (bool) $setting('show_playlist', true);
    $autoplayNext = (bool) $setting('autoplay_next', true);
    $autoplay = (bool) $setting('autoplay');

    $repeat = (string) $setting('repeat', 'off');
    if (! in_array($repeat, ['off', 'one', 'all'], true)) {
        $repeat = 'off';
    }

    $preload = strtoupper((string) $setting('preload', 'metadata'));
    if (! in_array($preload, ['METADATA', 'AUTO', 'NONE'], true)) {
        $preload = 'METADATA';
    }

    // ---- presentation -----------------------------------------------------
    // Every colour the admin picks is checked here, once: a value that is not
    // a hex colour falls back to the theme default instead of reaching CSS.
    $hex = function (mixed $value, string $fallback): string {
        $value = trim((string) $value);

        return preg_match('/^#[0-9a-fA-F]{6}$/', $value) === 1 || preg_match('/^#[0-9a-fA-F]{3}$/', $value) === 1
            ? $value
            : $fallback;
    };

    $accent = $hex($setting('accent', '#18b7a5'), '#18b7a5');
    $accent2 = $hex($setting('accent2', '#0f3d6e'), '#0f3d6e');
    $accentDark = $hex($setting('accent_dark', '#2dd4bf'), '#2dd4bf');
    $accent2Dark = $hex($setting('accent2_dark', '#38bdf8'), '#38bdf8');

    // The download icon is a free Font Awesome class list; anything that is
    // not a plain class name is dropped so it can never break out of the tag.
    $downloadIcon = preg_replace('/[^a-z0-9 _:-]/i', '', trim((string) $setting('download_icon', 'fas fa-download')));
    if ($downloadIcon === '' || strpos($downloadIcon, 'fa-') === false) {
        $downloadIcon = 'fas fa-download';
    }

    $ariaLabel = $title !== '' ? $title : 'پخش کننده صوتی';
    $styleClasses = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class)->classes($settings);
    $classes = trim(($classes ?? '').' '.$styleClasses);

    $first = $episodes[0]['src'] ?? null;

    // Where the «continue from here» position is remembered: the element id
    // when it has one, otherwise a stable fingerprint of this playlist.
    $storageKey = trim((string) $setting('html_id', ''));
    if ($storageKey === '') {
        $storageKey = 'pba-'.substr(md5($title.'|'.implode('|', array_column($episodes, 'src'))), 0, 16);
    }

    // ---- per-device part hiding ------------------------------------------
    // Same contract as the video player: the ticked tablet/mobile parts reach
    // the published page as max-width queries (emitted in the style partial),
    // and the previewed device's own list travels in an attribute because the
    // builder preview always renders at desktop width.
    $partVisibility = app(\Elearnac\PageBuilder\Services\PartVisibility::class);
    $partSelectors = [
        'playlist' => '.pba-list',
        'cover' => '.pba-cover-wrap',
        'waveform' => '.pba-wave-wrap',
        'download' => '.pba-dl',
        'speed' => '.pba-speed-wrap',
        'repeat' => '.pba-repeat',
    ];
    $hideLists = $partVisibility->lists($settings, array_keys($partSelectors));
    $hidePreview = $editable ? array_values(array_intersect(array_keys($partSelectors), (array) $setting('mobile_hide', []))) : [];
@endphp
<div style="display: contents">
@if ($first !== null)
    <div class="pba pb-player{{ $classes !== '' ? ' '.$classes : '' }}"
         style="{{ $style }}{{ $style !== '' ? ';' : '' }}--pba-accent:{{ $accent }};--pba-accent-2:{{ $accent2 }};--pba-accent-dark:{{ $accentDark }};--pba-accent-2-dark:{{ $accent2Dark }};"
         data-pb-audio
         data-pba-ui="{{ $withControls ? '1' : '0' }}"
         data-pba-editable="{{ $editable ? '1' : '0' }}"
         data-pba-wave="{{ $waveform ? '1' : '0' }}"
         data-pba-remember="{{ $rememberPosition ? '1' : '0' }}"
         data-pba-autonext="{{ $autoplayNext ? '1' : '0' }}"
         data-pba-list="{{ $showPlaylist ? '1' : '0' }}"
         data-pba-speed="{{ $speedMenu ? '1' : '0' }}"
         data-pba-download="{{ $downloadButton ? '1' : '0' }}"
         data-pba-skip="{{ $skipSeconds }}"
         data-pba-repeat="{{ $repeat }}"
         data-pba-autoload="{{ $autoplay ? '1' : '0' }}"
         data-pba-storage="{{ $storageKey }}"
         data-pba-playlist="{{ json_encode($episodes) }}"
         @if ($hideLists['tablet'] !== []) data-pba-hide-tablet="{{ $partVisibility->attribute($hideLists, 'tablet') }}" @endif
         @if ($hideLists['mobile'] !== []) data-pba-hide-mobile="{{ $partVisibility->attribute($hideLists, 'mobile') }}" @endif
         @if ($hidePreview !== []) data-pba-hide-preview="{{ implode(' ', $hidePreview) }}" @endif
         tabindex="0"
         role="region"
         aria-label="{{ $ariaLabel }}">
        <div class="pba-card">
            @if ($cover !== null || $title !== '' || $subtitle !== '')
                <header class="pba-head">
                    @if ($cover !== null)
                        <span class="pba-cover-wrap">
                            <img class="pba-cover" src="{{ $cover }}" alt="{{ $title !== '' ? $title : 'کاور پادکست' }}" loading="lazy" width="104" height="104">
                        </span>
                    @endif
                    <div class="pba-meta">
                        @if ($title !== '')<p class="pba-title">{{ $title }}</p>@endif
                        @if ($subtitle !== '')<p class="pba-sub">{{ $subtitle }}</p>@endif
                        <p class="pba-count"><i class="far fa-headphones" aria-hidden="true"></i>{{ count($episodes) }} قسمت</p>
                    </div>
                </header>
            @endif

            @if ($withControls)
                @if ($waveform)
                    <div class="pba-wave-wrap" dir="ltr" data-pba="seek-wave" role="slider" tabindex="-1"
                         aria-label="جابه‌جایی در فایل صوتی" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" aria-valuetext="0%">
                        <canvas class="pba-wave" data-pba-canvas height="64" aria-hidden="true"></canvas>
                    </div>
                @endif

                <div class="pba-seek" data-pba="seek" dir="ltr" role="slider" tabindex="-1"
                     aria-label="نوار پیشرفت پخش" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" aria-valuetext="0%">
                    <div class="pba-seek-track">
                        <div class="pba-seek-buffer"></div>
                        <div class="pba-seek-played"><span class="pba-seek-thumb"></span></div>
                    </div>
                </div>

                <div class="pba-bar">
                    {{-- RTL: the first group hugs the right edge and the last
                         one the left edge. So download + repeat live on the
                         right, the transport (prev · next · play) on the left,
                         and the now-playing text sits between them. --}}
                    <div class="pba-side">
                        @if ($downloadButton)
                            <a class="pba-btn pba-dl" data-pba="download" href="{{ $first }}" download
                               title="دانلود فایل" aria-label="دانلود فایل">
                                <i class="{{ $downloadIcon }}" aria-hidden="true"></i>
                            </a>
                        @endif

                        <button type="button" class="pba-btn pba-repeat" data-pba="repeat"
                                title="تکرار پخش" aria-label="تکرار پخش" aria-pressed="false">
                            <i class="fas fa-sync-alt" aria-hidden="true"></i>
                            <span class="pba-repeat-badge" data-pba-repeat-badge hidden>۱</span>
                        </button>

                        @if ($speedMenu)
                            <div class="pba-speed-wrap">
                                <button type="button" class="pba-btn pba-speed-btn" data-pba="speed"
                                        aria-haspopup="menu" aria-expanded="false" title="سرعت پخش" aria-label="سرعت پخش">
                                    <span data-pba="speed-label" dir="ltr">1x</span>
                                </button>
                                <div class="pba-speed" hidden role="menu" aria-label="سرعت پخش">
                                    @foreach ([0.5, 0.75, 1, 1.25, 1.5, 2] as $rate)
                                        <button type="button" role="menuitem" data-pba-speed="{{ $rate }}"
                                                class="{{ $rate === 1 ? 'is-active' : '' }}">{{ rtrim(rtrim(number_format($rate, 2, '.', ''), '0'), '.') }}x</button>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="pba-now" aria-live="polite">
                        <span class="pba-now-title" data-pba="now-title"></span>
                        <span class="pba-time" dir="ltr">
                            <span data-pba="current">0:00</span>
                            <span class="pba-time-sep">/</span>
                            <span data-pba="duration">0:00</span>
                        </span>
                    </div>

                    <div class="pba-transport">
                        @if ($skipButtons)
                            <button type="button" class="pba-btn pba-skip" data-pba="back" title="{{ $skipSeconds }} ثانیه به عقب" aria-label="{{ $skipSeconds }} ثانیه به عقب">
                                <i class="fas fa-undo" aria-hidden="true"></i><span class="pba-skip-num">{{ $skipSeconds }}</span>
                            </button>
                            <button type="button" class="pba-btn pba-skip" data-pba="fwd" title="{{ $skipSeconds }} ثانیه به جلو" aria-label="{{ $skipSeconds }} ثانیه به جلو">
                                <i class="fas fa-redo" aria-hidden="true"></i><span class="pba-skip-num">{{ $skipSeconds }}</span>
                            </button>
                        @endif

                        {{-- The volume group lives here so the whole left
                             cluster reads: play · prev · next · volume · skip. --}}
                        <div class="pba-volume" dir="ltr">
                            <button type="button" class="pba-btn" data-pba="mute" title="بیصدا" aria-label="بیصدا">
                                <i class="fas fa-volume-up" aria-hidden="true"></i>
                            </button>
                            {{-- The slider is collapsed until the group is
                                 hovered or focused, so the bar stays compact. --}}
                            <input type="range" class="pba-vol" data-pba="volume" min="0" max="100" value="100"
                                   dir="ltr" aria-label="میزان صدا">
                        </div>

                        {{-- The seek timeline is `dir="ltr"`, so the transport
                             reads the same way: «قبلی» on the left pointing
                             left, «بعدی» on the right pointing right. In RTL the
                             first button renders on the RIGHT — hence next first. --}}
                        @if (count($episodes) > 1)
                            <button type="button" class="pba-btn" data-pba="next" title="قسمت بعدی" aria-label="قسمت بعدی">
                                <i class="fas fa-chevron-right" aria-hidden="true"></i>
                            </button>
                            <button type="button" class="pba-btn" data-pba="prev" title="قسمت قبلی" aria-label="قسمت قبلی">
                                <i class="fas fa-chevron-left" aria-hidden="true"></i>
                            </button>
                        @endif

                        <button type="button" class="pba-big" data-pba="play" aria-label="پخش">
                            <i class="fas fa-play" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            @endif

            @if ($showPlaylist && count($episodes) > 1)
                <ul class="pba-list" data-pba-list>
                    @foreach ($episodes as $index => $episode)
                        <li>
                            <button type="button" class="pba-item" data-pba-item="{{ $index }}" aria-current="false">
                                <span class="pba-item-num" dir="ltr">{{ $index + 1 }}</span>
                                <span class="pba-item-text">
                                    <span class="pba-item-title">{{ $episode['title'] }}</span>
                                    @if ($episode['summary'] !== '')
                                        <span class="pba-item-summary">{{ $episode['summary'] }}</span>
                                    @endif
                                </span>
                                @if ($episode['duration'] !== '')
                                    <span class="pba-item-time" dir="ltr">{{ $episode['duration'] }}</span>
                                @endif
                            </button>
                        </li>
                    @endforeach
                </ul>
            @endif

            <div class="pba-error" data-pba-error hidden role="alert">
                <i class="fas fa-exclamation-triangle" aria-hidden="true"></i>
                <span data-pba-error-text></span>
            </div>
        </div>

        {{-- Native controls stay on the element as the no-JS fallback; the
             script removes them the moment the custom chrome takes over. --}}
        <audio class="pba-el" controls src="{{ $first }}" preload="{{ strtolower($preload) }}"
               @if ($autoplay) autoplay @endif aria-label="{{ $ariaLabel }}">
            مرورگر شما از پخش صدا پشتیبانی نمی‌کند.
        </audio>

        @include('page-builder::components.partials.audio-player-style')
        @include('page-builder::components.partials.audio-player-waveform')
        @include('page-builder::components.partials.audio-player-controls')
        @include('page-builder::components.partials.audio-player-wire')
        @include('page-builder::components.partials.audio-player-script')
    </div>
@elseif ($editable)
    <div class="grid place-items-center rounded-lg border border-dashed border-brand-300 bg-brand-50/50 px-4 py-10 text-center text-[11px] font-bold text-brand-700 dark:border-brand-500/40 dark:bg-brand-500/10 dark:text-brand-300">
        <span><i class="far fa-headphones mb-1 block text-lg"></i>فایل صوتی انتخاب نشده — از بخش محتوا یک قسمت اضافه کنید.</span>
    </div>
@endif
</div>
