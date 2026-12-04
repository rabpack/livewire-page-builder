<script data-page-builder-video-ads>
    /**
     * Ad module: pre-rolls (start = 0) play before the video starts, mid-rolls
     * fire when playback reaches their second, and each ad shows a countdown
     * then a Persian skip button once its configured delay passed (0 = the ad
     * can never be skipped). The main video is paused underneath and resumes
     * exactly where it stopped. Registered by name so a re-injected script
     * cannot wire the same player twice.
     */
    (function () {
        window.__pbvModules = window.__pbvModules || {};

        window.__pbvModules.ads = function (ctx) {
            var root = ctx.root;
            var video = ctx.video;

            // The editor only configures ads — it never plays them.
            if (root.getAttribute('data-pbv-editable') === '1') { return; }

            var ads = [];
            try { ads = JSON.parse(root.getAttribute('data-pb-ads') || '[]'); } catch (error) { ads = []; }
            if (!Array.isArray(ads)) { return; }

            var overlay = root.querySelector('[data-pbv-ad]');
            var adVideo = root.querySelector('[data-pbv-ad-video]');
            var titleEl = root.querySelector('[data-pbv-ad-title]');
            var skipWrap = root.querySelector('[data-pbv-ad-skip]');
            var skipCount = root.querySelector('[data-pbv-ad-count]');
            var skipBtn = root.querySelector('[data-pbv-ad-skip-btn]');
            if (!overlay || !adVideo || !skipWrap || !skipBtn) { return; }

            var preQueue = [];
            var midQueue = [];
            for (var i = 0; i < ads.length; i++) {
                var ad = ads[i];
                if (!ad || typeof ad.src !== 'string' || ad.src === '') { continue; }
                if (Number(ad.start) > 0) { midQueue.push(ad); } else { preQueue.push(ad); }
            }
            midQueue.sort(function (a, b) { return Number(a.start) - Number(b.start); });
            if (!preQueue.length && !midQueue.length) { return; }

            // "pre" until the first pre-roll chain hands over to real playback.
            var phase = preQueue.length ? 'pre' : 'main';
            var active = false;
            var resumeMain = false;
            var countTimer = null;

            function clearCount() {
                if (countTimer) { clearInterval(countTimer); countTimer = null; }
            }

            function armSkip(ad) {
                clearCount();
                var delay = Math.max(0, Number(ad.skip) || 0);
                skipWrap.hidden = false;

                // No delay configured: the ad simply cannot be skipped.
                if (delay <= 0) {
                    if (skipCount) { skipCount.hidden = true; }
                    skipBtn.hidden = true;
                    return;
                }

                var left = Math.ceil(delay);
                if (skipCount) { skipCount.hidden = false; skipCount.textContent = String(left); }
                skipBtn.hidden = true;
                countTimer = setInterval(function () {
                    left -= 1;
                    if (left > 0) {
                        if (skipCount) { skipCount.textContent = String(left); }
                        return;
                    }
                    clearCount();
                    if (skipCount) { skipCount.hidden = true; }
                    skipBtn.hidden = false;
                }, 1000);
            }

            function startAd(ad) {
                active = true;
                // Pre-rolls must start the video afterwards; mid-rolls resume
                // it only when it was actually playing.
                resumeMain = resumeMain || phase === 'pre' || !video.paused;
                video.pause();

                overlay.hidden = false;
                root.classList.add('pbv-ad-active');
                if (titleEl) {
                    titleEl.textContent = typeof ad.title === 'string' ? ad.title : '';
                    titleEl.hidden = titleEl.textContent === '';
                }

                adVideo.muted = video.muted;
                adVideo.src = ad.src;
                adVideo.load();

                var attempt = adVideo.play();
                if (attempt && attempt.catch) {
                    attempt.catch(function () {
                        // Sound refused (autoplay policy): retry silent, then
                        // give up on this ad instead of freezing the player.
                        adVideo.muted = true;
                        var silent = adVideo.play();
                        if (silent && silent.catch) { silent.catch(finishAd); }
                    });
                }

                armSkip(ad);
                try { overlay.focus({ preventScroll: true }); } catch (ignore) {}
                ctx.wake();
            }

            function pump() {
                if (active) { return; }
                if (preQueue.length) { startAd(preQueue.shift()); return; }
                if (phase === 'main' && !video.paused && midQueue.length
                    && video.currentTime >= Number(midQueue[0].start)) {
                    startAd(midQueue.shift());
                }
            }

            function finishAd() {
                if (!active) { return; }
                clearCount();
                active = false;

                adVideo.removeAttribute('src');
                adVideo.load();
                overlay.hidden = true;
                skipWrap.hidden = true;
                skipBtn.hidden = true;
                if (skipCount) { skipCount.hidden = false; }
                root.classList.remove('pbv-ad-active');

                var shouldResume = resumeMain;
                if (!preQueue.length) { phase = 'main'; }
                pump();

                // The next ad (if any) inherited `resumeMain`; only the last
                // one hands the main video back to the viewer.
                if (!active && shouldResume) {
                    resumeMain = false;
                    video.play().catch(function () {});
                }
            }

            video.addEventListener('play', function () {
                if (active) { return; }
                if (preQueue.length) {
                    // The first press of play is spent on the pre-roll chain.
                    video.pause();
                    resumeMain = true;
                    pump();
                    return;
                }
                phase = 'main';
                pump();
            });

            video.addEventListener('timeupdate', function () {
                if (!active) { pump(); }
            });

            adVideo.addEventListener('ended', finishAd);
            adVideo.addEventListener('error', finishAd);

            skipBtn.addEventListener('click', function (event) {
                event.stopPropagation();
                finishAd();
            });

            // The overlay owns the keyboard while an ad runs: everything but
            // Escape (fullscreen / menus) stops here and Space pauses the ad.
            overlay.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') { return; }
                event.stopPropagation();
                if (event.key === ' ' || event.key === 'Spacebar') {
                    event.preventDefault();
                    if (adVideo.paused) { adVideo.play().catch(function () {}); }
                    else { adVideo.pause(); }
                }
            });
        };
    })();
</script>
