<script data-page-builder-video-player>
    (function () {
        if (window.__pbVideoPlayer) {
            window.__pbVideoPlayer.scan();
            return;
        }

        var IDLE_MS = 3000;

        function formatTime(seconds) {
            if (!isFinite(seconds) || seconds < 0) { seconds = 0; }
            var total = Math.floor(seconds);
            var h = Math.floor(total / 3600);
            var m = Math.floor((total % 3600) / 60);
            var s = total % 60;
            var pad = function (n) { return (n < 10 ? '0' : '') + n; };
            return h > 0 ? h + ':' + pad(m) + ':' + pad(s) : m + ':' + pad(s);
        }

        function icon(button, name, label) {
            var i = button.querySelector('i');
            if (i) { i.className = 'fas ' + name; }
            button.setAttribute('aria-label', label);
        }

        function init(root) {
            if (root.__pbv) { return; }
            var video = root.querySelector('video.pbv-el');
            if (!video) { return; }
            root.__pbv = true;
            root.setAttribute('data-pb-video-ready', '1');

            var frame = root.querySelector('.pbv-frame');
            var ui = root.querySelector('.pbv-ui');
            var custom = root.getAttribute('data-pb-ui') === '1' && ui;

            if (custom) {
                video.removeAttribute('controls');
                ui.hidden = false;
            }

            var seek = root.querySelector('[data-pbv="seek"]');
            var played = root.querySelector('.pbv-seek-played');
            var buffer = root.querySelector('.pbv-seek-buffer');
            var current = root.querySelector('[data-pbv="current"]');
            var duration = root.querySelector('[data-pbv="duration"]');
            var muteBtn = root.querySelector('[data-pbv="mute"]');
            var volume = root.querySelector('[data-pbv="volume"]');
            var fullscreenBtn = root.querySelector('[data-pbv="fullscreen"]');
            var hud = root.querySelector('[data-pbv-hud]');
            var hudBar = root.querySelector('[data-pbv-hud-bar]');
            var hudText = root.querySelector('[data-pbv-hud-text]');
            var flash = root.querySelector('[data-pbv-flash]');
            var errorBox = root.querySelector('[data-pbv-error]');
            var errorText = root.querySelector('[data-pbv-error-text]');

            var idleTimer = null;
            var hudTimer = null;
            var flashTimer = null;
            var loading = false;
            var dragging = false;

            function playing() { return !video.paused && !video.ended; }

            // --- player context every module builds on ------------------------
            var ctx = {
                root: root,
                video: video,
                frame: frame,
                playing: playing,
                wake: null,
                setLoading: null,
                showError: null,
                refresh: null,
                menuChecks: [],
                refreshers: [],
                menus: [],
                registerMenu: function (el, close, trigger) {
                    if (el) { this.menus.push({ el: el, close: close, trigger: trigger }); }
                },
                closeMenus: function (refocus) {
                    var any = false;
                    for (var i = 0; i < this.menus.length; i++) {
                        var menu = this.menus[i];
                        if (!menu.el.hidden) {
                            menu.close();
                            any = true;
                            if (refocus && menu.trigger) { menu.trigger.focus(); }
                        }
                    }
                    return any;
                },
                listeners: {},
                on: function (event, handler) {
                    (this.listeners[event] = this.listeners[event] || []).push(handler);
                },
                emit: function (event, payload) {
                    var handlers = this.listeners[event] || [];
                    for (var i = 0; i < handlers.length; i++) { handlers[i](payload); }
                },
            };

            function menuOpen() {
                for (var i = 0; i < ctx.menuChecks.length; i++) {
                    if (ctx.menuChecks[i]()) { return true; }
                }
                return false;
            }

            function runRefreshers() {
                for (var i = 0; i < ctx.refreshers.length; i++) { ctx.refreshers[i](); }
            }

            function wake() {
                root.classList.remove('pbv-idle');
                if (idleTimer) { clearTimeout(idleTimer); }
                // Armed only by interaction (mousemove, play, seek) — never by
                // timeupdate, or it resets every frame and the chrome never
                // fades while playing.
                if (playing() && !menuOpen()) {
                    idleTimer = setTimeout(function () { root.classList.add('pbv-idle'); }, IDLE_MS);
                }
            }

            function setLoading(on) {
                loading = !!on;
                root.classList.toggle('pbv-loading', loading);
            }

            function showError(message) {
                if (errorText) { errorText.textContent = message; }
                if (errorBox) { errorBox.hidden = false; }
                setLoading(false);
            }

            ctx.wake = wake;
            ctx.setLoading = setLoading;
            ctx.showError = showError;
            ctx.refresh = runRefreshers;

            function syncPlayState() {
                root.classList.toggle('is-playing', playing());
                var buttons = root.querySelectorAll('[data-pbv="play"]');
                for (var i = 0; i < buttons.length; i++) {
                    icon(buttons[i], playing() ? 'fa-pause' : 'fa-play', playing() ? 'توقف' : 'پخش');
                }
                wake();
            }

            function toggle() {
                if (playing()) { video.pause(); } else { video.play().catch(function () {}); }
            }

            function seekTo(ratio) {
                if (isFinite(video.duration) && video.duration > 0) {
                    video.currentTime = Math.max(0, Math.min(1, ratio)) * video.duration;
                }
                wake();
            }

            function skip(seconds) {
                if (!isFinite(video.duration) || video.duration <= 0) { return; }
                video.currentTime = Math.max(0, Math.min(video.duration, video.currentTime + seconds));
                showFlash((seconds > 0 ? '+' : '') + seconds + 's', seconds > 0);
                wake();
            }

            function showFlash(text, forward) {
                if (!flash) { return; }
                flash.textContent = text;
                flash.classList.toggle('pbv-flash-end', !!forward);
                flash.hidden = false;
                flash.classList.remove('pbv-flash-show');
                void flash.offsetWidth;
                flash.classList.add('pbv-flash-show');
                if (flashTimer) { clearTimeout(flashTimer); }
                flashTimer = setTimeout(function () { flash.hidden = true; }, 700);
            }

            function syncVolume() {
                var level = video.muted ? 0 : video.volume;
                if (volume) { volume.value = Math.round(level * 100); }
                if (muteBtn) {
                    // Font Awesome 5 names: up / down / mute (never volume-high/low).
                    icon(muteBtn, level === 0 ? 'fa-volume-mute' : (level < 0.5 ? 'fa-volume-down' : 'fa-volume-up'),
                        video.muted ? 'روشن کردن صدا' : 'بیصدا');
                }
            }

            function showHud() {
                if (!hud) { return; }
                var percent = Math.round((video.volume || 0) * 100);
                if (hudText) { hudText.textContent = percent + '%'; }
                if (hudBar) { hudBar.style.width = percent + '%'; }
                hud.hidden = false;
                if (hudTimer) { clearTimeout(hudTimer); }
                hudTimer = setTimeout(function () { hud.hidden = true; }, 900);
            }

            function setFullscreen(on) {
                if (!fullscreenBtn) { return; }
                icon(fullscreenBtn, on ? 'fa-compress' : 'fa-expand', on ? 'خروج از تمام صفحه' : 'تمام صفحه');
            }

            function toggleFullscreen() {
                if (document.fullscreenElement) {
                    document.exitFullscreen().catch(function () {});
                    return;
                }
                if (root.requestFullscreen) {
                    root.requestFullscreen().catch(function () {});
                } else if (video.webkitEnterFullscreen) {
                    video.webkitEnterFullscreen();
                }
            }

            // Actions the optional modules (settings, extras) build on.
            ctx.toggle = toggle;
            ctx.skip = skip;
            ctx.showHud = showHud;
            ctx.toggleFullscreen = toggleFullscreen;

            // --- play / pause ------------------------------------------------
            var playButtons = root.querySelectorAll('[data-pbv="play"]');
            for (var p = 0; p < playButtons.length; p++) {
                playButtons[p].addEventListener('click', function (e) { e.stopPropagation(); toggle(); });
            }
            video.addEventListener('click', toggle);
            video.addEventListener('play', syncPlayState);
            video.addEventListener('pause', syncPlayState);
            video.addEventListener('ended', syncPlayState);

            // --- buffering / media errors ---------------------------------------
            video.addEventListener('waiting', function () { setLoading(true); });
            video.addEventListener('canplay', function () { setLoading(false); });
            video.addEventListener('playing', function () { setLoading(false); });
            video.addEventListener('loadeddata', function () { setLoading(false); });
            video.addEventListener('error', function () {
                setLoading(false);
                if (!root.__pbvHls) {
                    showError('پخش ویدیو ممکن نشد؛ آدرس فایل و اتصال اینترنت را بررسی کنید.');
                }
            });

            // --- progress / timing ----------------------------------------------
            video.addEventListener('loadedmetadata', function () {
                if (duration) { duration.textContent = formatTime(video.duration); }
            });
            video.addEventListener('timeupdate', function () {
                var d = video.duration;
                var valid = isFinite(d) && d > 0;
                var ratio = valid ? video.currentTime / d : 0;
                if (played) { played.style.width = (ratio * 100).toFixed(2) + '%'; }
                if (current) { current.textContent = formatTime(video.currentTime); }
                if (valid && buffer && video.buffered.length) {
                    buffer.style.width = ((video.buffered.end(video.buffered.length - 1) / d) * 100).toFixed(2) + '%';
                }
                if (seek) {
                    seek.setAttribute('aria-valuenow', String(Math.round(ratio * 100)));
                    seek.setAttribute('aria-valuetext', Math.round(ratio * 100) + '%');
                }
            });

            // --- seeking by drag / click -------------------------------------------
            if (seek) {
                var ratioOf = function (event) {
                    var rect = seek.getBoundingClientRect();
                    return rect.width > 0 ? (event.clientX - rect.left) / rect.width : 0;
                };
                seek.addEventListener('pointerdown', function (event) {
                    dragging = true;
                    seek.classList.add('is-dragging');
                    // Seeking first: a browser that refuses pointer capture
                    // must not swallow the click on the bar.
                    seekTo(ratioOf(event));
                    try { seek.setPointerCapture(event.pointerId); } catch (_) {}
                });
                seek.addEventListener('pointermove', function (event) {
                    if (dragging) { seekTo(ratioOf(event)); }
                });
                var stopSeek = function () { dragging = false; seek.classList.remove('is-dragging'); };
                seek.addEventListener('pointerup', stopSeek);
                seek.addEventListener('pointercancel', stopSeek);
            }

            // --- volume -------------------------------------------------------------------
            if (volume) {
                volume.addEventListener('input', function () {
                    video.muted = false;
                    video.volume = Number(volume.value) / 100;
                    syncVolume();
                    wake();
                });
            }
            if (muteBtn) {
                muteBtn.addEventListener('click', function (e) { e.stopPropagation(); video.muted = !video.muted; syncVolume(); });
            }
            video.addEventListener('volumechange', syncVolume);

            // --- fullscreen ---------------------------------------------------------------
            if (fullscreenBtn) {
                fullscreenBtn.addEventListener('click', function (e) { e.stopPropagation(); toggleFullscreen(); });
            }
            document.addEventListener('fullscreenchange', function () {
                setFullscreen(document.fullscreenElement === root);
            });

            // --- menus close on any outside click -------------------------------------------
            document.addEventListener('click', function (event) {
                var changed = false;
                for (var i = 0; i < ctx.menus.length; i++) {
                    var menu = ctx.menus[i];
                    if (!menu.el.hidden && !menu.el.contains(event.target)) {
                        menu.close();
                        changed = true;
                    }
                }
                if (changed) { wake(); }
            });

            // --- controls visibility --------------------------------------------------------
            root.addEventListener('mousemove', wake);
            root.addEventListener('mouseleave', function () {
                if (playing()) { root.classList.add('pbv-idle'); }
            });
            ['contextmenu', 'selectstart', 'dragstart'].forEach(function (name) {
                root.addEventListener(name, function (event) { event.preventDefault(); });
            });

            // --- modules: settings menus and HLS streaming ---------------------------------
            var modules = window.__pbvModules || {};
            Object.keys(modules).forEach(function (name) {
                try { modules[name](ctx); } catch (error) {
                    if (window.console && console.warn) { console.warn('pb player module "' + name + '" failed', error); }
                }
            });

            // --- watermark + first paint ---------------------------------------------------
            if (window.PbWatermarkMotion) { window.PbWatermarkMotion.attach(root); }

            syncPlayState();
            syncVolume();
            runRefreshers();
            if (duration) { duration.textContent = formatTime(video.duration); }
            wake();
        }

        function scan() {
            var nodes = document.querySelectorAll('[data-pb-video]:not([data-pb-video-ready])');
            for (var i = 0; i < nodes.length; i++) { init(nodes[i]); }
        }

        window.__pbVideoPlayer = { scan: scan };

        // A re-render (Livewire morph, wire:navigate, an element added to
        // the canvas) drops fresh markup in without re-running this script.
        var scanQueued = false;
        function scheduleScan() {
            if (scanQueued) { return; }
            scanQueued = true;
            requestAnimationFrame(function () { scanQueued = false; scan(); });
        }

        if (typeof MutationObserver !== 'undefined' && document.body) {
            new MutationObserver(scheduleScan).observe(document.body, { childList: true, subtree: true });
        }
        document.addEventListener('livewire:navigated', scheduleScan);
        scan();
    })();
</script>
