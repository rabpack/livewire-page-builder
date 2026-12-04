<script data-page-builder-video-extras>
    /**
     * Display module: the ±10s skip buttons and double-click zones, theater
     * mode, picture-in-picture and every keyboard shortcut. The module only
     * borrows actions from the core context (`ctx.skip`, `ctx.toggle`, …), so
     * the core stays small and the shortcuts cannot drift from the buttons.
     */
    (function () {
        window.__pbvModules = window.__pbvModules || {};

        var SKIP_STEP = 10;
        var VOLUME_STEP = 0.05;

        window.__pbvModules.controls = function (ctx) {
            var root = ctx.root;
            var video = ctx.video;
            var frame = ctx.frame;

            // --- skip buttons + double-click zones --------------------------
            var backBtn = root.querySelector('[data-pbv="back10"]');
            var fwdBtn = root.querySelector('[data-pbv="fwd10"]');
            if (backBtn) {
                backBtn.addEventListener('click', function (event) {
                    event.stopPropagation();
                    ctx.skip(-SKIP_STEP);
                });
            }
            if (fwdBtn) {
                fwdBtn.addEventListener('click', function (event) {
                    event.stopPropagation();
                    ctx.skip(SKIP_STEP);
                });
            }

            video.addEventListener('dblclick', function (event) {
                var rect = video.getBoundingClientRect();
                var x = rect.width > 0 ? (event.clientX - rect.left) / rect.width : 0.5;
                if (x < 0.33) { ctx.skip(-SKIP_STEP); }
                else if (x > 0.67) { ctx.skip(SKIP_STEP); }
                else { ctx.toggleFullscreen(); }
            });

            // --- theater mode ------------------------------------------------
            var theaterBtn = root.querySelector('[data-pbv="theater"]');
            if (theaterBtn) {
                theaterBtn.addEventListener('click', function (event) {
                    event.stopPropagation();
                    var on = !root.classList.contains('is-theater');
                    root.classList.toggle('is-theater', on);
                    theaterBtn.setAttribute('aria-pressed', on ? 'true' : 'false');
                    theaterBtn.setAttribute('aria-label', on ? 'حالت عادی' : 'حالت سینمایی');
                    theaterBtn.setAttribute('title', on ? 'حالت عادی' : 'حالت سینمایی');
                    if (on && root.scrollIntoView) {
                        root.scrollIntoView({ block: 'center', behavior: 'smooth' });
                    }
                    ctx.wake();
                });
            }

            // --- picture in picture ------------------------------------------
            var pipBtn = root.querySelector('[data-pbv="pip"]');
            if (pipBtn) {
                if (!document.pictureInPictureEnabled || video.disablePictureInPicture) {
                    pipBtn.hidden = true;
                } else {
                    pipBtn.addEventListener('click', function (event) {
                        event.stopPropagation();
                        if (document.pictureInPictureElement === video) {
                            document.exitPictureInPicture().catch(function () {});
                        } else {
                            video.requestPictureInPicture().catch(function () {});
                        }
                        ctx.wake();
                    });
                }
            }

            // --- keyboard (bound to the frame, never the whole window) -------
            var target = frame || root;
            target.addEventListener('keydown', function (event) {
                var tag = (event.target.tagName || '').toLowerCase();
                if (tag === 'input' || tag === 'textarea' || tag === 'select' || event.target.isContentEditable) { return; }

                // While an ad covers the frame no shortcut may touch the main
                // video (Escape still exits fullscreen / closes menus).
                if (root.classList.contains('pbv-ad-active') && event.key !== 'Escape') { return; }

                switch (event.key) {
                    case ' ':
                    case 'Spacebar':
                        event.preventDefault();
                        ctx.toggle();
                        break;
                    case 'ArrowRight':
                        event.preventDefault();
                        ctx.skip(SKIP_STEP);
                        break;
                    case 'ArrowLeft':
                        event.preventDefault();
                        ctx.skip(-SKIP_STEP);
                        break;
                    case 'ArrowUp':
                        event.preventDefault();
                        video.muted = false;
                        video.volume = Math.min(1, video.volume + VOLUME_STEP);
                        ctx.showHud();
                        break;
                    case 'ArrowDown':
                        event.preventDefault();
                        video.volume = Math.max(0, video.volume - VOLUME_STEP);
                        ctx.showHud();
                        break;
                    case 'm':
                    case 'M':
                        event.preventDefault();
                        video.muted = !video.muted;
                        video.dispatchEvent(new Event('volumechange'));
                        break;
                    case 'f':
                    case 'F':
                        event.preventDefault();
                        ctx.toggleFullscreen();
                        break;
                    case 'Escape':
                        event.preventDefault();
                        if (!ctx.closeMenus(true)) {
                            if (document.fullscreenElement) { document.exitFullscreen().catch(function () {}); }
                        }
                        ctx.wake();
                        break;
                }
            });
        };
    })();
</script>
