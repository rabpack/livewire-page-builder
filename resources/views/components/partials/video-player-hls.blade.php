<script data-page-builder-video-hls>
    /**
     * Streaming module: attaches hls.js to an .m3u8 source (the site layout
     * ships `assets/js/hls.js`, which may parse AFTER this script, so the
     * attach waits for it), reports the real quality levels to the settings
     * menu and turns a fatal stream failure into a Persian message instead of
     * a silent black frame.
     */
    (function () {
        window.__pbvModules = window.__pbvModules || {};

        /** Give up on a manifest that never arrives instead of spinning forever. */
        var MANIFEST_TIMEOUT_MS = 12000;

        /**
         * Chromium answers `canPlayType('application/vnd.apple.mpegurl')` with a
         * "maybe" it cannot honour, so native playback may only be chosen after
         * hls.js has had time to appear — otherwise a late-loading hls.js is
         * silently skipped and the stream never starts.
         */
        var NATIVE_GRACE_POLLS = 15;

        window.__pbvModules.hls = function (ctx) {
            var video = ctx.video;
            var source = video.querySelector('source');
            var src = (source && source.getAttribute('src')) || video.getAttribute('src') || '';

            if (!/\.m3u8([?#]|$)/i.test(src)) { return; }

            var hls = null;
            var attempts = 0;
            var guard = null;
            ctx.setLoading(true);

            var stopGuard = function () {
                if (guard) { clearTimeout(guard); guard = null; }
            };

            var fail = function (message) {
                stopGuard();
                ctx.setLoading(false);
                if (hls) {
                    try { hls.destroy(); } catch (_) {}
                    hls = null;
                }
                ctx.showError(message);
            };

            var start = function () {
                var hlsSupported = !!(window.Hls && window.Hls.isSupported());

                if (!hlsSupported) {
                    // Native HLS (Safari) has no level list, so no quality UI —
                    // but only after the grace period, so a slow hls.js wins.
                    if (attempts >= NATIVE_GRACE_POLLS && video.canPlayType('application/vnd.apple.mpegurl')) {
                        video.src = src;
                        video.load();
                        ctx.setLoading(false);
                        return true;
                    }

                    return false;
                }

                hls = new window.Hls();
                ctx.root.__pbvHls = true;
                hls.loadSource(src);
                hls.attachMedia(video);

                guard = setTimeout(function () {
                    guard = null;
                    fail('پخش استریم ویدیو ممکن نشد؛ اتصال اینترنت را بررسی کنید.');
                }, MANIFEST_TIMEOUT_MS);

                hls.on(window.Hls.Events.MANIFEST_PARSED, function () {
                    stopGuard();
                    var levels = (hls.levels || []).map(function (level, index) {
                        return {
                            index: index,
                            label: level.height
                                ? level.height + 'p'
                                : Math.round((level.bitrate || 0) / 1000) + ' kbps',
                        };
                    });
                    ctx.emit('levels', levels);
                    ctx.setLoading(false);
                });

                hls.on(window.Hls.Events.LEVEL_SWITCHED, function (event, data) {
                    ctx.emit('level-current', hls.autoLevelEnabled ? -1 : data.level);
                });

                ctx.on('quality-select', function (index) {
                    if (hls) { hls.currentLevel = index; }
                });

                var recoveries = 0;
                hls.on(window.Hls.Events.ERROR, function (event, data) {
                    if (!data || !data.fatal) { return; }
                    if (data.type === window.Hls.ErrorTypes.NETWORK_ERROR && recoveries < 2) {
                        recoveries++;
                        hls.startLoad();
                        return;
                    }
                    if (data.type === window.Hls.ErrorTypes.MEDIA_ERROR && recoveries < 2) {
                        recoveries++;
                        hls.recoverMediaError();
                        return;
                    }
                    fail('پخش استریم ویدیو ممکن نشد؛ اتصال اینترنت را بررسی کنید.');
                });

                return true;
            };

            var poll = function () {
                if (start()) { return; }
                attempts++;
                if (attempts > 50) {
                    fail('پخش استریم در این مرورگر پشتیبانی نمی‌شود.');
                    return;
                }
                setTimeout(poll, 200);
            };

            poll();
        };
    })();
</script>
