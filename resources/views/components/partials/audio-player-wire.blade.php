{{--
    Wire module — registered BEFORE the core script (include order is
    binding: the core invokes every `window.__pbaModules` entry with the
    player's api).

    Binds every DOM listener a player needs: the two seek bars (progress and
    waveform), the transport buttons, the audio element's own events and the
    requestAnimationFrame loop that only runs while playing. Pure wiring —
    all decisions live in the core's api.
--}}
<script data-page-builder-audio-player-wire>
(function () {
    'use strict';

    window.__pbaModules = window.__pbaModules || {};

    if (window.__pbaModules.wire) {
        return;
    }

    window.__pbaModules.wire = function (api) {
        var root = api.root;
        var audio = api.audio;
        var els = api.els;
        var frame = 0;

        // ---- seek bars ------------------------------------------------------
        function bindSeek(element) {
            if (!element) {
                return;
            }

            var ratioAt = function (event) {
                var rect = element.getBoundingClientRect();
                return rect.width > 0 ? (event.clientX - rect.left) / rect.width : 0;
            };

            element.addEventListener('pointerdown', function (event) {
                api.setSeeking(true);
                root.classList.add('is-seeking');

                if (element.setPointerCapture) {
                    try { element.setPointerCapture(event.pointerId); } catch (error) { /* ignore */ }
                }

                api.seekTo(ratioAt(event));
            });

            element.addEventListener('pointermove', function (event) {
                if (api.isSeeking()) {
                    api.seekTo(ratioAt(event));
                }
            });

            var release = function () {
                api.setSeeking(false);
                root.classList.remove('is-seeking');
            };

            element.addEventListener('pointerup', release);
            element.addEventListener('pointercancel', release);
        }

        bindSeek(els.seek);
        bindSeek(els.wave);

        // ---- transport buttons ---------------------------------------------
        if (els.play) {
            els.play.addEventListener('click', function (event) {
                event.stopPropagation();
                api.toggle();
            });
        }

        Array.prototype.forEach.call(root.querySelectorAll('[data-pba="back"]'), function (button) {
            button.addEventListener('click', function (event) {
                event.stopPropagation();
                api.skipBy(-api.skipSeconds);
            });
        });

        Array.prototype.forEach.call(root.querySelectorAll('[data-pba="fwd"]'), function (button) {
            button.addEventListener('click', function (event) {
                event.stopPropagation();
                api.skipBy(api.skipSeconds);
            });
        });

        var prevBtn = root.querySelector('[data-pba="prev"]');
        var nextBtn = root.querySelector('[data-pba="next"]');

        if (prevBtn) {
            prevBtn.addEventListener('click', function (event) {
                event.stopPropagation();
                api.prev();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function (event) {
                event.stopPropagation();
                api.next();
            });
        }

        if (els.mute) {
            els.mute.addEventListener('click', function (event) {
                event.stopPropagation();
                audio.muted = !audio.muted;
                api.renderVolume();
            });
        }

        if (els.volume) {
            els.volume.addEventListener('input', function () {
                api.setVolume(parseInt(els.volume.value, 10) / 100);
            });
        }

        // ---- animation loop (only while playing) ----------------------------
        function loop() {
            api.render();
            frame = window.requestAnimationFrame(loop);
        }

        function startLoop() {
            if (!frame) {
                frame = window.requestAnimationFrame(loop);
            }
        }

        function stopLoop() {
            if (frame) {
                window.cancelAnimationFrame(frame);
                frame = 0;
            }
        }

        // ---- audio events ---------------------------------------------------
        audio.addEventListener('play', function () {
            if (els.play) {
                els.play.querySelector('i').className = 'fas fa-pause';
                els.play.setAttribute('aria-label', 'مکث');
            }
            api.markItems();
            startLoop();
        });

        audio.addEventListener('pause', function () {
            if (els.play) {
                els.play.querySelector('i').className = 'fas fa-play';
                els.play.setAttribute('aria-label', 'پخش');
            }
            api.savePosition();
            api.markItems();
            stopLoop();
            api.render();
        });

        audio.addEventListener('timeupdate', function () {
            if (!api.isSeeking()) {
                api.render();
            }
        });

        audio.addEventListener('progress', api.render);
        audio.addEventListener('loadedmetadata', api.render);
        audio.addEventListener('durationchange', api.render);

        audio.addEventListener('ended', function () {
            api.savePosition();
            api.handleEnded();
        });

        audio.addEventListener('error', function () {
            if (audio.getAttribute('src')) {
                api.showError('این فایل صوتی پخش نشد — فرمت یا آدرس را بررسی کنید.');
            }
        });

        // ---- page lifecycle --------------------------------------------------
        window.addEventListener('beforeunload', api.savePosition);

        document.addEventListener('visibilitychange', function () {
            if (document.hidden) {
                api.savePosition();
            }
        });
    };
})();
</script>
