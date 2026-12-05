<script data-page-builder-audio-player>
(function () {
    'use strict';

    if (window.__pbAudioPlayer) {
        return;
    }

    var POS_PREFIX = 'pba-pos:';

    function fmt(seconds) {
        if (!isFinite(seconds) || seconds < 0) {
            return '0:00';
        }

        var s = Math.floor(seconds);
        var h = Math.floor(s / 3600);
        var m = Math.floor((s % 3600) / 60);
        var r = s % 60;
        var mm = h > 0 && m < 10 ? '0' + m : '' + m;
        var ss = r < 10 ? '0' + r : '' + r;

        return (h > 0 ? h + ':' + mm : mm) + ':' + ss;
    }

    function remember(key, value) {
        try { window.localStorage.setItem(POS_PREFIX + key, value); } catch (error) { /* private mode */ }
    }

    function recalled(key) {
        try { return window.localStorage.getItem(POS_PREFIX + key); } catch (error) { return null; }
    }

    function create(root) {
        if (root.__pba) {
            return root.__pba;
        }

        var audio = root.querySelector('.pba-el');
        var playlist;

        try {
            playlist = JSON.parse(root.getAttribute('data-pba-playlist') || '[]');
        } catch (error) {
            playlist = [];
        }

        if (!audio || !playlist.length) {
            return null;
        }

        var withWave = root.getAttribute('data-pba-wave') === '1';
        var withMemory = root.getAttribute('data-pba-remember') === '1';
        var autoNext = root.getAttribute('data-pba-autonext') === '1';
        var skipSeconds = parseInt(root.getAttribute('data-pba-skip') || '10', 10);
        var storageKey = root.getAttribute('data-pba-storage') || playlist[0].src;
        var index = 0;
        var seeking = false;

        // The repeat mode lives on the element, not in a variable: the controls
        // module owns the button and writes it, this side only ever reads it.
        function repeatMode() {
            return root.getAttribute('data-pba-repeat') || 'off';
        }

        var els = {
            seek: root.querySelector('[data-pba="seek"]'),
            wave: root.querySelector('[data-pba="seek-wave"]'),
            played: root.querySelector('.pba-seek-played'),
            buffer: root.querySelector('.pba-seek-buffer'),
            current: root.querySelector('[data-pba="current"]'),
            duration: root.querySelector('[data-pba="duration"]'),
            nowTitle: root.querySelector('[data-pba="now-title"]'),
            volume: root.querySelector('[data-pba="volume"]'),
            mute: root.querySelector('[data-pba="mute"]'),
            speedLabel: root.querySelector('[data-pba="speed-label"]'),
            download: root.querySelector('[data-pba="download"]'),
            error: root.querySelector('[data-pba-error]'),
            errorText: root.querySelector('[data-pba-error-text]'),
            canvas: root.querySelector('[data-pba-canvas]'),
            play: root.querySelector('[data-pba="play"]'),
            items: Array.prototype.slice.call(root.querySelectorAll('[data-pba-item]'))
        };

        // ---- errors ---------------------------------------------------------
        function showError(message) {
            if (els.error && els.errorText) {
                els.errorText.textContent = message;
                els.error.hidden = false;
            }
        }

        function hideError() {
            if (els.error) {
                els.error.hidden = true;
            }
        }

        // ---- waveform -------------------------------------------------------
        function drawWave(reset) {
            if (withWave && window.__pbaWave) {
                window.__pbaWave.draw(root, audio, els.canvas, reset);
            }
        }

        // ---- rendering ------------------------------------------------------
        function render() {
            var duration = audio.duration;
            var ratio = isFinite(duration) && duration > 0 ? audio.currentTime / duration : 0;
            var percent = Math.round(ratio * 100);

            if (els.played) {
                els.played.style.width = (ratio * 100).toFixed(2) + '%';
            }
            if (els.seek) {
                els.seek.setAttribute('aria-valuenow', percent);
                els.seek.setAttribute('aria-valuetext', percent + '%');
            }
            if (els.wave) {
                els.wave.setAttribute('aria-valuenow', percent);
                els.wave.setAttribute('aria-valuetext', percent + '%');
            }
            if (els.current) {
                els.current.textContent = fmt(audio.currentTime);
            }
            if (els.duration) {
                els.duration.textContent = fmt(duration);
            }
            if (els.buffer && audio.buffered.length && isFinite(duration) && duration > 0) {
                els.buffer.style.width = ((audio.buffered.end(audio.buffered.length - 1) / duration) * 100).toFixed(2) + '%';
            }

            drawWave(false);
        }

        function renderVolume() {
            if (els.volume) {
                els.volume.value = String(Math.round(audio.volume * 100));
            }
            if (els.mute) {
                var icon = els.mute.querySelector('i');
                if (icon) {
                    icon.className = audio.muted || audio.volume === 0
                        ? 'fas fa-volume-mute'
                        : audio.volume < 0.5 ? 'fas fa-volume-down' : 'fas fa-volume-up';
                }
                els.mute.setAttribute('aria-pressed', audio.muted ? 'true' : 'false');
            }
        }

        function markItems() {
            els.items.forEach(function (item, i) {
                var active = i === index;
                item.setAttribute('aria-current', active ? 'true' : 'false');
                item.classList.toggle('is-playing', active && !audio.paused);
            });
        }

        // ---- position memory -------------------------------------------------
        function savePosition() {
            if (withMemory && audio.duration > 0 && audio.currentTime > 3 && audio.currentTime < audio.duration - 3) {
                remember(storageKey + ':' + index, String(Math.floor(audio.currentTime)));
            }
        }

        function restorePosition() {
            if (!withMemory) {
                return;
            }

            var saved = recalled(storageKey + ':' + index);

            if (saved === null) {
                return;
            }

            var apply = function () {
                var target = parseFloat(saved);
                if (isFinite(target) && target > 0 && target < audio.duration - 1) {
                    try { audio.currentTime = target; } catch (error) { /* not seekable yet */ }
                }
                audio.removeEventListener('loadedmetadata', apply);
            };

            if (audio.readyState >= 1) {
                apply();
            } else {
                audio.addEventListener('loadedmetadata', apply);
            }
        }

        // ---- episodes --------------------------------------------------------
        function setIndex(next, autoplay) {
            if (next < 0 || next >= playlist.length) {
                return;
            }

            var episode = playlist[next];

            savePosition();
            index = next;

            // Boot passes the src the markup already carries: reloading it
            // would restart the metadata fetch for nothing.
            if (audio.getAttribute('src') !== episode.src) {
                audio.setAttribute('src', episode.src);
                audio.load();
            }

            hideError();

            if (els.download) {
                els.download.setAttribute('href', episode.src);
            }
            if (els.nowTitle) {
                els.nowTitle.textContent = episode.title || '';
            }

            markItems();

            if (autoplay) {
                play();
            } else if (withMemory) {
                restorePosition();
            }

            drawWave(true);
        }

        // Manual navigation: clamp at the ends, wrap only when the listener
        // asked for a full-list repeat. `autoNext` never applies here — it
        // decides what happens when a track ENDS, not when «بعدی» is pressed.
        function step(delta) {
            var mode = repeatMode();
            var next = index + delta;

            if (next < 0) {
                next = mode === 'all' ? playlist.length - 1 : 0;
            } else if (next >= playlist.length) {
                next = mode === 'all' ? 0 : playlist.length - 1;
            }

            if (next === index) {
                return;
            }

            setIndex(next, true);
        }

        function handleEnded() {
            var mode = repeatMode();

            if (mode === 'one') {
                audio.currentTime = 0;
                play();
            } else if (index < playlist.length - 1) {
                if (autoNext || mode === 'all') {
                    setIndex(index + 1, true);
                } else {
                    pause();
                }
            } else if (mode === 'all') {
                setIndex(0, true);
            } else {
                pause();
            }
        }

        // ---- transport -------------------------------------------------------
        function play() {
            hideError();

            var attempt = audio.play();

            if (attempt && typeof attempt.catch === 'function') {
                attempt.catch(function () { showError('پخش انجام نشد — فایل را دوباره امتحان کنید.'); });
            }

            if (window.__pbaWave) {
                window.__pbaWave.resume(window.__pbaWave.attach(root, audio));
            }
        }

        function pause() { audio.pause(); }

        function toggle() { audio.paused ? play() : pause(); }

        function seekTo(ratio) {
            if (!isFinite(audio.duration) || audio.duration <= 0) {
                return;
            }

            try {
                audio.currentTime = Math.min(Math.max(ratio, 0), 0.999) * audio.duration;
            } catch (error) { /* not seekable yet */ }

            render();
        }

        function skipBy(seconds) { seekTo((audio.currentTime + seconds) / audio.duration); }

        function setVolume(value) {
            audio.volume = Math.min(Math.max(value, 0), 1);
            audio.muted = audio.volume === 0;
            renderVolume();
        }

        function setSpeed(rate) {
            audio.playbackRate = rate;

            if (els.speedLabel) {
                els.speedLabel.textContent = rate + 'x';
            }

            Array.prototype.forEach.call(root.querySelectorAll('.pba-speed button'), function (button) {
                button.classList.toggle('is-active', parseFloat(button.getAttribute('data-pba-speed')) === rate);
            });
        }

        // ---- api handed to the registered modules ---------------------------
        var api = {
            root: root,
            audio: audio,
            els: els,
            playlist: playlist,
            skipSeconds: skipSeconds,
            get index() { return index; },
            setIndex: setIndex,
            toggle: toggle,
            seekTo: seekTo,
            skipBy: skipBy,
            setVolume: setVolume,
            setSpeed: setSpeed,
            render: render,
            renderVolume: renderVolume,
            markItems: markItems,
            savePosition: savePosition,
            showError: showError,
            handleEnded: handleEnded,
            next: function () { step(1); },
            prev: function () { step(-1); },
            isSeeking: function () { return seeking; },
            setSeeking: function (value) { seeking = value; }
        };

        // ---- boot ------------------------------------------------------------
        var modules = window.__pbaModules || {};

        Object.keys(modules).forEach(function (name) {
            try {
                modules[name](api);
            } catch (error) {
                // A broken optional module must never stop the player booting.
            }
        });

        root.__pba = api;
        setIndex(0, false);
        renderVolume();
        drawWave(true);

        if (root.getAttribute('data-pba-autoload') === '1') {
            play();
        }

        return api;
    }

    function scan(scope) {
        Array.prototype.forEach.call((scope || document).querySelectorAll('[data-pb-audio]'), create);
    }

    window.__pbAudioPlayer = { scan: scan, create: create };

    scan();

    if (window.Livewire && typeof window.Livewire.hook === 'function') {
        window.Livewire.hook('morphed', function () { scan(); });
    }

    document.addEventListener('livewire:navigated', function () { scan(); });

    if (window.MutationObserver) {
        new MutationObserver(function () { scan(); }).observe(document.body, { childList: true, subtree: true });
    }
})();
</script>
