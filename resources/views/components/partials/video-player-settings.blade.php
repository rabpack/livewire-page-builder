<script data-page-builder-video-settings>
    /**
     * Menu module for the bundled player: the subtitle toggle and the unified
     * settings gear — speed, quality with «خودکار» (HLS levels for streams,
     * uploaded variants for plain files), repeat mode and subtitles, each in
     * its own RTL sub-view. Quality lives ONLY inside the gear — the
     * standalone bar button was removed on request. Registered by name so a
     * re-injected script cannot wire the same player twice.
     */
    (function () {
        window.__pbvModules = window.__pbvModules || {};

        window.__pbvModules.settings = function (ctx) {
            var root = ctx.root;
            var video = ctx.video;

            var ccBtn = root.querySelector('[data-pbv="cc"]');
            var settingsBtn = root.querySelector('[data-pbv="settings"]');
            var settingsPanel = root.querySelector('.pbv-settings');
            var gearSpeedValue = root.querySelector('[data-pbv-settings-speed]');
            var gearQualityValue = root.querySelector('[data-pbv-settings-quality]');
            var gearRepeatValue = root.querySelector('[data-pbv-settings-repeat]');
            var gearCcValue = root.querySelector('[data-pbv-settings-cc]');

            var levels = [];
            var currentLevel = -1;
            var track = null;
            var repeatMode = video.loop ? 'one' : 'off';

            // Plain uploads bring no adaptive levels: the admin's quality
            // variants are the menu, the main file stays «خودکار».
            var variants = [];
            try { variants = JSON.parse(root.getAttribute('data-pb-quality') || '[]'); } catch (error) { variants = []; }
            if (!Array.isArray(variants)) { variants = []; }
            variants = variants.filter(function (variant) { return variant && variant.src; });

            var sourceElement = video.querySelector('source');
            var originalSrc = (sourceElement && sourceElement.getAttribute('src')) || video.getAttribute('src') || '';
            var currentVariant = -1;

            // --- state ------------------------------------------------------
            function closeSettings() {
                if (!settingsPanel) { return; }
                settingsPanel.hidden = true;
                if (settingsBtn) { settingsBtn.setAttribute('aria-expanded', 'false'); }
            }

            function showView(name) {
                var views = root.querySelectorAll('[data-pbv-settings-view]');
                for (var i = 0; i < views.length; i++) {
                    views[i].hidden = views[i].getAttribute('data-pbv-settings-view') !== name;
                }
            }

            function openSettings() {
                if (!settingsPanel || !settingsBtn) { return; }
                showView('main');
                settingsPanel.hidden = false;
                settingsBtn.setAttribute('aria-expanded', 'true');
                ctx.wake();
            }

            ctx.registerMenu(settingsPanel, closeSettings);

            if (settingsPanel) {
                ctx.menuChecks.push(function () {
                    return !settingsPanel.hidden;
                });
            }

            // --- speed (gear sub-view only; there is no bar button anymore) ---
            function setRate(rate) {
                video.playbackRate = rate;
                ctx.refresh();
            }

            // One delegated handler drives EVERY rate option of the gear.
            root.addEventListener('click', function (event) {
                var option = event.target.closest && event.target.closest('[data-pbv-rate]');
                if (!option || !root.contains(option)) { return; }
                setRate(Number(option.getAttribute('data-pbv-rate')));
                showView('main');
                if (settingsBtn) { settingsBtn.focus(); }
                ctx.wake();
            });

            video.addEventListener('ratechange', ctx.refresh);

            // --- quality: HLS levels for streams, uploaded variants otherwise ---
            function variantMode() { return levels.length === 0 && variants.length > 0; }

            function activeQualityIndex() { return variantMode() ? currentVariant : currentLevel; }

            function levelLabel(index) {
                if (variantMode()) {
                    if (index < 0 || !variants[index]) { return 'خودکار'; }
                    return variants[index].label || ('کیفیت ' + (index + 1));
                }
                if (index === -1) { return 'خودکار'; }
                for (var i = 0; i < levels.length; i++) {
                    if (levels[i].index === index) { return levels[i].label; }
                }
                return 'خودکار';
            }

            // Swap a plain file for another quality file, keeping the position
            // and the play state the viewer already had.
            function swapVariant(index) {
                var target = index < 0 ? originalSrc : (variants[index] ? variants[index].src : '');
                if (!target) { return; }

                var absolute;
                try { absolute = new URL(target, location.href).href; } catch (error) { absolute = target; }
                if (video.currentSrc === absolute) { return; }

                var time = video.currentTime;
                var wasPlaying = !video.paused && !video.ended;

                video.src = target;

                var restore = function () {
                    video.removeEventListener('loadedmetadata', restore);
                    if (time > 0) {
                        try { video.currentTime = time; } catch (error) {}
                    }
                    if (wasPlaying) {
                        var playing = video.play();
                        if (playing && playing.catch) { playing.catch(function () {}); }
                    }
                    ctx.refresh();
                };
                video.addEventListener('loadedmetadata', restore);
                ctx.refresh();
            }

            function renderQualityLists() {
                var active = activeQualityIndex();
                var entries = [{ value: -1, label: 'خودکار' }];
                var i;
                if (variantMode()) {
                    for (i = 0; i < variants.length; i++) {
                        entries.push({ value: i, label: variants[i].label || ('کیفیت ' + (i + 1)) });
                    }
                } else {
                    for (i = 0; i < levels.length; i++) {
                        entries.push({ value: levels[i].index, label: levels[i].label });
                    }
                }

                var html = '';
                for (i = 0; i < entries.length; i++) {
                    html += '<button type="button" role="menuitem" data-pbv-quality-level="' + entries[i].value + '"'
                        + (entries[i].value === active ? ' class="is-active"' : '') + '>'
                        + entries[i].label + '</button>';
                }
                var lists = root.querySelectorAll('[data-pbv-quality-list]');
                for (var c = 0; c < lists.length; c++) { lists[c].innerHTML = html; }
            }

            root.addEventListener('click', function (event) {
                var option = event.target.closest && event.target.closest('[data-pbv-quality-level]');
                if (!option || !root.contains(option)) { return; }
                var index = Number(option.getAttribute('data-pbv-quality-level'));
                if (variantMode()) {
                    currentVariant = index;
                    swapVariant(index);
                } else {
                    currentLevel = index;
                    ctx.emit('quality-select', index);
                }
                renderQualityLists();
                ctx.refresh();
                // Every quality list lives inside the gear: hand focus back
                // to the gear button, like the other sub-views do.
                showView('main');
                if (settingsBtn) { settingsBtn.focus(); }
                ctx.wake();
            });

            // --- repeat mode (gear sub-view) ------------------------------------
            function applyRepeat(mode) {
                repeatMode = mode === 'one' ? 'one' : 'off';
                video.loop = repeatMode === 'one';
                ctx.refresh();
            }

            root.addEventListener('click', function (event) {
                var option = event.target.closest && event.target.closest('[data-pbv-repeat]');
                if (!option || !root.contains(option)) { return; }
                applyRepeat(option.getAttribute('data-pbv-repeat'));
                showView('main');
                if (settingsBtn) { settingsBtn.focus(); }
                ctx.wake();
            });

            // --- subtitles ------------------------------------------------------
            function resolveTrack() {
                if (!video.textTracks || !video.textTracks.length) { return; }
                track = video.textTracks[0];
                var wanted = root.getAttribute('data-pbv-subtitle-default') === '1' ? 'showing' : 'disabled';
                if (track.mode !== wanted) { track.mode = wanted; }
                ctx.refresh();
            }

            function ccOn() { return !!track && track.mode === 'showing'; }

            function toggleCc() {
                if (!track) { return; }
                track.mode = ccOn() ? 'disabled' : 'showing';
                ctx.refresh();
            }

            video.addEventListener('loadedmetadata', resolveTrack);
            if (video.textTracks && video.textTracks.addEventListener) {
                video.textTracks.addEventListener('addtrack', resolveTrack);
            }
            resolveTrack();

            if (ccBtn) {
                ccBtn.addEventListener('click', function (event) {
                    event.stopPropagation();
                    toggleCc();
                    ctx.wake();
                });
            }

            // --- gear rows --------------------------------------------------------
            if (settingsBtn && settingsPanel) {
                settingsBtn.addEventListener('click', function (event) {
                    event.stopPropagation();
                    if (settingsPanel.hidden) { openSettings(); } else { closeSettings(); ctx.wake(); }
                });

                var rows = root.querySelectorAll('[data-pbv-settings-row]');
                for (var r = 0; r < rows.length; r++) {
                    rows[r].addEventListener('click', function (event) {
                        event.stopPropagation();
                        var row = event.currentTarget.getAttribute('data-pbv-settings-row');
                        if (row === 'cc') { toggleCc(); return; }
                        showView(row);
                        ctx.wake();
                    });
                }

                var backs = root.querySelectorAll('[data-pbv-settings-back]');
                for (var b = 0; b < backs.length; b++) {
                    backs[b].addEventListener('click', function (event) {
                        event.stopPropagation();
                        showView('main');
                        ctx.wake();
                    });
                }
            }

            // --- label sync (one refresher keeps every surface truthful) ----------
            ctx.refreshers.push(function () {
                var rate = video.playbackRate;
                var rateText = rate + 'x';

                if (gearSpeedValue) { gearSpeedValue.textContent = rateText; }

                var rateButtons = root.querySelectorAll('[data-pbv-rate]');
                for (var i = 0; i < rateButtons.length; i++) {
                    rateButtons[i].classList.toggle('is-active',
                        Number(rateButtons[i].getAttribute('data-pbv-rate')) === rate);
                }

                // The gear row always exists and always tells the truth:
                // «خودکار» until an HLS stream or an upload offers a real choice.
                var activeLabel = levelLabel(activeQualityIndex());
                if (gearQualityValue) { gearQualityValue.textContent = activeLabel; }

                if (gearRepeatValue) { gearRepeatValue.textContent = repeatMode === 'one' ? 'تکرار این ویدیو' : 'خاموش'; }
                var repeatButtons = root.querySelectorAll('[data-pbv-repeat]');
                for (var r = 0; r < repeatButtons.length; r++) {
                    repeatButtons[r].classList.toggle('is-active',
                        repeatButtons[r].getAttribute('data-pbv-repeat') === repeatMode);
                }

                var hasCc = !!track;
                if (ccBtn) {
                    ccBtn.hidden = !hasCc;
                    ccBtn.setAttribute('aria-pressed', ccOn() ? 'true' : 'false');
                }
                if (gearCcValue) {
                    gearCcValue.closest('[data-pbv-settings-row]').hidden = !hasCc;
                    gearCcValue.textContent = ccOn() ? 'روشن' : 'خاموش';
                }
            });

            // --- stream facts arrive from the HLS module ------------------------
            ctx.on('levels', function (list) {
                levels = Array.isArray(list) ? list : [];
                renderQualityLists();
                ctx.refresh();
            });

            ctx.on('level-current', function (index) {
                currentLevel = Number(index);
                renderQualityLists();
                ctx.refresh();
            });

            renderQualityLists();
            ctx.refresh();
        };
    })();
</script>
