{{--
    Controls module — registered BEFORE the core script (include order is
    binding: the core invokes every `window.__pbaModules` entry with the
    player's api).

    Optional chrome that needs the player api: the speed menu, the repeat
    cycle, playlist row clicks and the keyboard map. Keeping it out of the
    core keeps both files small and lets the core boot a player even if this
    partial is ever removed.
--}}
<script data-page-builder-audio-player-controls>
(function () {
    'use strict';

    window.__pbaModules = window.__pbaModules || {};

    if (window.__pbaModules.controls) {
        return;
    }

    window.__pbaModules.controls = function (api) {
        var root = api.root;
        var audio = api.audio;
        var speedBtn = root.querySelector('[data-pba="speed"]');
        var speedMenu = root.querySelector('.pba-speed');
        var repeatBtn = root.querySelector('[data-pba="repeat"]');
        var repeatBadge = root.querySelector('[data-pba-repeat-badge]');
        var items = Array.prototype.slice.call(root.querySelectorAll('[data-pba-item]'));

        // ---- speed menu -----------------------------------------------------
        function hideSpeed() {
            if (speedMenu) {
                speedMenu.hidden = true;
            }
            if (speedBtn) {
                speedBtn.setAttribute('aria-expanded', 'false');
            }
        }

        function showSpeed() {
            if (speedMenu) {
                speedMenu.hidden = false;
            }
            if (speedBtn) {
                speedBtn.setAttribute('aria-expanded', 'true');
            }
        }

        if (speedBtn && speedMenu) {
            speedBtn.addEventListener('click', function (event) {
                event.stopPropagation();
                speedMenu.hidden ? showSpeed() : hideSpeed();
            });

            Array.prototype.forEach.call(speedMenu.querySelectorAll('button'), function (button) {
                button.addEventListener('click', function (event) {
                    event.stopPropagation();
                    api.setSpeed(parseFloat(button.getAttribute('data-pba-speed')));
                    speedBtn.focus();
                });
            });

            document.addEventListener('click', function (event) {
                if (!speedMenu.hidden && !root.contains(event.target)) {
                    hideSpeed();
                }
            });
        }

        // ---- repeat (off → whole list → this episode → off) ----------------
        // The mode itself is stored on the element so the playback side can
        // read it without depending on this module; this half only paints it.
        var REPEAT_LABELS = {
            off: 'تکرار خاموش — کلیک: تکرار کل فهرست',
            all: 'تکرار کل فهرست — کلیک: تکرار همین قسمت',
            one: 'تکرار همین قسمت — کلیک: خاموش'
        };

        function currentRepeat() {
            return root.getAttribute('data-pba-repeat') || 'off';
        }

        function renderRepeat() {
            if (!repeatBtn) {
                return;
            }

            var mode = currentRepeat();
            var label = REPEAT_LABELS[mode] || REPEAT_LABELS.off;

            repeatBtn.classList.toggle('is-active', mode !== 'off');
            repeatBtn.setAttribute('aria-pressed', mode !== 'off' ? 'true' : 'false');
            repeatBtn.setAttribute('title', label);
            repeatBtn.setAttribute('aria-label', label);

            if (repeatBadge) {
                repeatBadge.hidden = mode !== 'one';
            }
        }

        function cycleRepeat() {
            var mode = currentRepeat();
            root.setAttribute('data-pba-repeat', mode === 'off' ? 'all' : mode === 'all' ? 'one' : 'off');
            renderRepeat();
        }

        if (repeatBtn) {
            repeatBtn.addEventListener('click', function (event) {
                event.stopPropagation();
                cycleRepeat();
            });
        }

        renderRepeat();

        // ---- playlist rows --------------------------------------------------
        items.forEach(function (item) {
            item.addEventListener('click', function () {
                var target = parseInt(item.getAttribute('data-pba-item'), 10);

                if (target === api.index) {
                    api.toggle();
                } else {
                    api.setIndex(target, true);
                }
            });
        });

        // ---- keyboard -------------------------------------------------------
        root.addEventListener('keydown', function (event) {
            var tag = (event.target.tagName || '').toLowerCase();

            if ((tag === 'input' && event.target.type !== 'range') || tag === 'textarea' || tag === 'select' || event.target.isContentEditable) {
                return;
            }

            var handled = true;

            switch (event.key) {
                case ' ':
                case 'k':
                    api.toggle();
                    break;
                case 'ArrowRight':
                    api.skipBy(api.skipSeconds);
                    break;
                case 'ArrowLeft':
                    api.skipBy(-api.skipSeconds);
                    break;
                case 'ArrowUp':
                    api.setVolume(audio.volume + 0.05);
                    break;
                case 'ArrowDown':
                    api.setVolume(audio.volume - 0.05);
                    break;
                case 'm':
                case 'M':
                    audio.muted = !audio.muted;
                    api.renderVolume();
                    break;
                case 'n':
                case 'N':
                    api.next();
                    break;
                case 'p':
                case 'P':
                    api.prev();
                    break;
                case 'r':
                case 'R':
                    cycleRepeat();
                    break;
                case 'Escape':
                    hideSpeed();
                    break;
                default:
                    handled = false;
            }

            if (handled) {
                event.preventDefault();
                event.stopPropagation();
            }
        });
    };
})();
</script>
