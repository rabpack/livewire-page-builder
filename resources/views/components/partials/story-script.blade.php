<script data-page-builder-story>
(() => {
    // One shared engine for every story element on the page (same contract as
    // the audio/video players): a guarded singleton, a scan that adopts roots
    // Livewire morphs in, and no dependency on Alpine inside child roots.
    if (window.__pbStory) return;
    window.__pbStory = true;

    const fa = (value) => String(value).replace(/[0-9]/g, (d) => '۰۱۲۳۴۵۶۷۸۹'[d]);
    const REDUCED = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

    const parseConfig = (root) => {
        try {
            return JSON.parse(root.getAttribute('data-pb-story-config') || '{}');
        } catch (e) {
            return {};
        }
    };

    function create(root) {
        const cfg = parseConfig(root);
        const items = Array.isArray(cfg.items) ? cfg.items : [];
        const viewer = root.querySelector('[data-pbst-viewer]');
        const stage = viewer && viewer.querySelector('.pbst-stage');
        if (!viewer || !stage) return null;

        const barsBox = viewer.querySelector('[data-pbst-bars]');
        const mediaBox = viewer.querySelector('[data-pbst-media]');
        const counterTxt = viewer.querySelector('[data-pbst-counter-txt]');
        const titleEl = viewer.querySelector('[data-pbst-title]');
        const visitBtn = viewer.querySelector('[data-pbst-visit]');
        const visitLabel = viewer.querySelector('[data-pbst-visit-label]');
        const pauseEl = viewer.querySelector('[data-pbst-pause]');
        const pauseIcon = pauseEl && pauseEl.querySelector('i');
        const muteIcon = viewer.querySelector('[data-pbst-mute-icon]');
        const stripBtns = Array.from(root.querySelectorAll('[data-pbst-index]'));

        let index = 0;
        let elapsed = 0;
        let last = 0;
        let raf = 0;
        let playing = false;
        let isOpen = false;
        let media = null;
        let moved = false;
        let touchX = null;
        const seen = new Set();
        let userMuted = cfg.muted !== false;

        if (muteIcon) muteIcon.className = userMuted ? 'fas fa-volume-mute' : 'fas fa-volume-up';

        const durationOf = () => {
            const item = items[index] || {};
            const configured = item.duration > 0 ? item.duration : 0;
            if (item.type === 'image') return configured || cfg.imageDuration || 5;
            const native = media && media.tagName === 'VIDEO' && isFinite(media.duration) && media.duration > 0
                ? media.duration : 0;
            if (configured > 0) return native > 0 ? Math.min(configured, native) : configured;
            return native;
        };

        const stopTick = () => {
            if (raf) cancelAnimationFrame(raf);
            raf = 0;
            last = 0;
        };

        const startTick = () => {
            stopTick();
            if (!playing || !isOpen) return;
            raf = requestAnimationFrame(tick);
        };

        const setPlaying = (on) => {
            playing = on;
            if (!on) stopTick();
            if (pauseIcon) pauseIcon.className = on ? 'fas fa-pause' : 'fas fa-play';
            if (pauseEl) pauseEl.classList.toggle('pbst-show', !on);
        };

        const paint = () => {
            const fills = barsBox.querySelectorAll('.pbst-fill');
            const dur = durationOf();
            const pct = dur > 0 ? Math.min(1, elapsed / dur) : 0;
            fills.forEach((fill, i) => {
                fill.style.width = i < index ? '100%' : (i === index ? (pct * 100).toFixed(2) + '%' : '0%');
            });
        };

        function tick(now) {
            if (!playing || !isOpen) return;
            const dt = last ? Math.min(0.5, (now - last) / 1000) : 0;
            last = now;
            if (media && media.tagName === 'VIDEO') {
                elapsed = media.currentTime || 0;
            } else {
                elapsed += dt;
            }
            paint();
            const dur = durationOf();
            if (dur > 0 && elapsed >= dur) {
                advance();
                return;
            }
            raf = requestAnimationFrame(tick);
        }

        const disposeMedia = () => {
            if (media && media.tagName === 'VIDEO') {
                try { media.pause(); } catch (e) { /* already detached */ }
            }
            mediaBox.innerHTML = '';
            media = null;
        };

        const fallback = (message, wasVideo) => {
            if (wasVideo) setPlaying(false);
            mediaBox.innerHTML = '';
            const box = document.createElement('div');
            box.className = 'pbst-media-fb';
            const icon = document.createElement('i');
            icon.className = 'fas fa-exclamation-triangle';
            const text = document.createElement('span');
            text.textContent = message;
            box.appendChild(icon);
            box.appendChild(text);
            mediaBox.appendChild(box);
            media = null;
        };

        const createMedia = (item) => {
            if (item.type === 'image') {
                const img = document.createElement('img');
                img.src = item.src;
                img.alt = item.title || '';
                img.addEventListener('error', () => { if (media === img) fallback('تصویر بارگذاری نشد', false); });
                mediaBox.appendChild(img);
                media = img;
                if (cfg.autoplay !== false) {
                    setPlaying(true);
                    startTick();
                } else {
                    setPlaying(false);
                    paint();
                }
                return;
            }
            const video = document.createElement('video');
            video.src = item.src;
            video.playsInline = true;
            video.muted = userMuted;
            video.setAttribute('playsinline', '');
            video.addEventListener('error', () => { if (media === video) fallback('ویدیو بارگذاری نشد', true); });
            video.addEventListener('ended', () => { if (media === video) advance(); });
            video.addEventListener('play', () => { if (media === video) { setPlaying(true); startTick(); } });
            video.addEventListener('pause', () => { if (media === video && isOpen) setPlaying(false); });
            video.addEventListener('loadedmetadata', () => { if (media === video) paint(); });
            mediaBox.appendChild(video);
            media = video;
            if (cfg.autoplay !== false) {
                const attempt = video.play();
                if (attempt && typeof attempt.catch === 'function') {
                    attempt.catch(() => { if (media === video) setPlaying(false); });
                }
                startTick();
            } else {
                setPlaying(false);
                paint();
            }
        };

        const show = (next) => {
            if (!items.length) return;
            index = ((next % items.length) + items.length) % items.length;
            elapsed = 0;
            stopTick();
            disposeMedia();
            const item = items[index];
            seen.add(index);
            stripBtns.forEach((btn, i) => {
                if (seen.has(i)) btn.setAttribute('data-pbst-seen', '1');
            });
            barsBox.querySelectorAll('.pbst-fill').forEach((fill, i) => {
                fill.style.width = i < index ? '100%' : '0%';
            });
            if (counterTxt) counterTxt.textContent = fa(index + 1) + ' از ' + fa(items.length);
            if (titleEl) titleEl.textContent = item.title || '';
            if (visitBtn) {
                visitBtn.hidden = !(item.link && item.link !== '#');
                visitBtn.onclick = (event) => {
                    event.stopPropagation();
                    if (item.link && item.link !== '#') window.location.href = item.link;
                };
            }
            viewer.setAttribute('data-pbst-hasvideo', item.type === 'video' ? '1' : '0');
            stage.setAttribute('aria-label', 'استوری ' + fa(index + 1));
            createMedia(item);
        };

        function advance() {
            if (!isOpen) return;
            if (index + 1 >= items.length) {
                if (cfg.loop !== false) show(0);
                else close();
                return;
            }
            show(index + 1);
        }

        const previous = () => {
            if (!isOpen) return;
            show(index === 0 ? 0 : index - 1);
        };

        const togglePlay = () => {
            if (!isOpen) return;
            if (media && media.tagName === 'VIDEO') {
                if (media.paused) {
                    const attempt = media.play();
                    if (attempt && typeof attempt.catch === 'function') attempt.catch(() => {});
                    setPlaying(true);
                } else {
                    media.pause();
                    setPlaying(false);
                }
                return;
            }
            if (playing) {
                setPlaying(false);
            } else {
                setPlaying(true);
                startTick();
            }
        };

        const toggleMute = () => {
            userMuted = !userMuted;
            if (media && media.tagName === 'VIDEO') media.muted = userMuted;
            if (muteIcon) muteIcon.className = userMuted ? 'fas fa-volume-mute' : 'fas fa-volume-up';
        };

        const openStory = (i) => {
            if (!items.length) return;
            isOpen = true;
            viewer.hidden = false;
            viewer.setAttribute('aria-hidden', 'false');
            // Tells the builder's keyboard shortcuts to leave the document alone
            // (same contract as the dropdown/date-picker overlays).
            viewer.setAttribute('data-pb-overlay', '1');
            requestAnimationFrame(() => viewer.classList.add('pbst-open'));
            show(i);
            stage.focus({ preventScroll: true });
        };

        const close = () => {
            if (!isOpen) return;
            isOpen = false;
            viewer.classList.remove('pbst-open');
            viewer.removeAttribute('data-pb-overlay');
            viewer.setAttribute('aria-hidden', 'true');
            stopTick();
            if (media && media.tagName === 'VIDEO') {
                try { media.pause(); } catch (e) { /* detached */ }
            }
            setPlaying(false);
            window.setTimeout(() => {
                if (isOpen) return;
                viewer.hidden = true;
                disposeMedia();
            }, REDUCED ? 0 : 280);
            if (stripBtns[index]) stripBtns[index].focus({ preventScroll: true });
        };

        // ——— wiring ———
        const buildBars = () => {
            barsBox.innerHTML = '';
            items.forEach((item, i) => {
                const bar = document.createElement('button');
                bar.type = 'button';
                bar.className = 'pbst-bar';
                bar.setAttribute('aria-label', 'رفتن به استوری ' + fa(i + 1));
                const fill = document.createElement('span');
                fill.className = 'pbst-fill';
                bar.appendChild(fill);
                bar.addEventListener('click', (event) => {
                    event.stopPropagation();
                    show(i);
                });
                barsBox.appendChild(bar);
            });
        };

        stripBtns.forEach((btn, i) => btn.addEventListener('click', () => openStory(i)));
        const closeBtn = viewer.querySelector('[data-pbst-close-btn]');
        if (closeBtn) closeBtn.addEventListener('click', (event) => { event.stopPropagation(); close(); });
        const prevBtn = viewer.querySelector('[data-pbst-prev]');
        if (prevBtn) prevBtn.addEventListener('click', (event) => { event.stopPropagation(); previous(); });
        const nextBtn = viewer.querySelector('[data-pbst-next]');
        if (nextBtn) nextBtn.addEventListener('click', (event) => { event.stopPropagation(); advance(); });
        const muteBtn = viewer.querySelector('[data-pbst-mute-btn]');
        if (muteBtn) muteBtn.addEventListener('click', (event) => { event.stopPropagation(); toggleMute(); });

        stage.addEventListener('click', (event) => {
            if (moved) { moved = false; return; }
            if (event.target.closest('button')) return;
            togglePlay();
        });
        mediaBox.addEventListener('pointerdown', (event) => {
            touchX = event.clientX;
            moved = false;
        });
        mediaBox.addEventListener('pointerup', (event) => {
            if (touchX === null) return;
            const dx = event.clientX - touchX;
            touchX = null;
            if (Math.abs(dx) < 50) return;
            moved = true;
            if (dx > 0) previous(); else advance();
        });

        const onDocKey = (event) => {
            if (!isOpen) return;
            if (event.key === 'Escape') {
                event.preventDefault();
                event.stopPropagation();
                close();
            } else if (event.key === 'ArrowLeft') {
                event.preventDefault();
                event.stopPropagation();
                advance();
            } else if (event.key === 'ArrowRight') {
                event.preventDefault();
                event.stopPropagation();
                previous();
            } else if (event.key === ' ' || event.key === 'Spacebar') {
                event.preventDefault();
                event.stopPropagation();
                togglePlay();
            }
        };
        // Document level so Escape still works after a click moved focus out of
        // the dialog; the builder's own shortcuts are neutralised by the
        // `data-pb-overlay` marker this element sets while open.
        document.addEventListener('keydown', onDocKey);
        viewer.addEventListener('click', (event) => {
            if (event.target === viewer) close();
        });

        buildBars();
        return {
            open: openStory,
            close,
            destroy: () => {
                document.removeEventListener('keydown', onDocKey);
                if (isOpen) close();
            },
        };
    }

    const roots = [];

    /**
     * The circle placeholder is absolutely positioned over the media, so it
     * must step aside as soon as the real picture (or first video frame) has
     * loaded — otherwise every circle shows the icon instead of the photo.
     */
    function wireThumbs(root) {
        root.querySelectorAll('.pbst-thumb').forEach((thumb) => {
            if (thumb.dataset.pbstWired === '1') return;
            thumb.dataset.pbstWired = '1';
            const media = thumb.querySelector('img, video');
            if (!media) return;
            const mark = () => thumb.setAttribute('data-pbst-loaded', '1');
            if (media.tagName === 'IMG') {
                if (media.complete && media.naturalWidth > 0) { mark(); return; }
                media.addEventListener('load', mark, { once: true });
            } else {
                if (media.readyState >= 2) { mark(); return; }
                media.addEventListener('loadeddata', mark, { once: true });
            }
        });
    }

    function scan() {
        document.querySelectorAll('[data-pb-story]').forEach((root) => {
            wireThumbs(root);
            if (root.__pbStory) return;
            const api = create(root);
            if (!api) return;
            root.__pbStory = api;
            roots.push(root);
        });
        // A morph replaces the section: drop the document listener of the root
        // that left the page instead of leaking one per edit.
        for (let i = roots.length - 1; i >= 0; i--) {
            if (roots[i].isConnected) continue;
            const api = roots[i].__pbStory;
            if (api && typeof api.destroy === 'function') api.destroy();
            roots.splice(i, 1);
        }
    }

    scan();
    if (window.Livewire && typeof window.Livewire.hook === 'function') {
        window.Livewire.hook('morphed', () => requestAnimationFrame(scan));
    }
    document.addEventListener('livewire:navigated', () => requestAnimationFrame(scan));
    if (document.body) {
        new MutationObserver(() => requestAnimationFrame(scan))
            .observe(document.body, { childList: true, subtree: true });
    }
})();
</script>
