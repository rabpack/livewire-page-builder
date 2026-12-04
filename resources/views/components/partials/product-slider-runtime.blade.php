<script data-page-builder-product-slider-runtime>
(() => {
    'use strict';

    /**
     * An icon anywhere on the page can drive the slider it names:
     * data-pb-slider-arrow="<slider identifier>" + data-pb-arrow-dir="prev|next".
     */
    const bindExternalArrows = () => {
        if (window.PageBuilderExternalArrows) return;
        window.PageBuilderExternalArrows = true;

        // Capture phase: inside the builder every block frame stops the click
        // from bubbling (`@click.stop` for selection), so a bubble listener on
        // document would never see it. Capture still lets the frame's own
        // selection handler run afterwards.
        document.addEventListener('click', (event) => {
            if (event.defaultPrevented) return;
            const trigger = event.target?.closest?.('[data-pb-slider-arrow]');
            if (!trigger) return;

            const identifier = (trigger.getAttribute('data-pb-slider-arrow') || '').trim();
            if (identifier === '') return;

            const target = document.getElementById(identifier);
            const root = target?.matches?.('[data-pb-product-slider]')
                ? target
                : target?.closest?.('[data-pb-product-slider]');
            const instance = root?.__pbProductSlider;
            if (!instance || instance.destroyed) return;

            event.preventDefault();
            if (trigger.getAttribute('data-pb-arrow-dir') === 'prev') instance.slidePrev();
            else instance.slideNext();
        }, true);
    };

    bindExternalArrows();

    if (window.PageBuilderProductSlider?.scan) return;

    /**
     * Each arrow may name an external element (an icon's HTML id) that should
     * trigger it. The element is tagged with the slider's own attributes so the
     * delegated click handler above drives the right instance.
     */
    /**
     * Several elements may legitimately share one id (copy-pasted icons), so
     * every element carrying the configured id is tagged, not just the first
     * one `getElementById` would return. The slider root itself is excluded —
     * a click anywhere inside the slider must not re-trigger it.
     */
    const elementsById = (id) => {
        const escaped = String(id).replace(/["\\]/g, '\\$&');
        try {
            return [...document.querySelectorAll('[id="' + escaped + '"]')];
        } catch {
            return [];
        }
    };

    const bindArrowTargets = (root) => {
        const raw = root.getAttribute('data-pb-arrow-targets') || '';
        let targets = null;
        try {
            targets = raw ? JSON.parse(raw) : null;
        } catch {
            targets = null;
        }
        targets = targets && typeof targets === 'object' && !Array.isArray(targets) ? targets : {};

        const bound = [];
        ['prev', 'next'].forEach((direction) => {
            const id = String(targets[direction] || '').trim();
            if (id === '') return;
            elementsById(id).forEach((element) => {
                if (element === root || bound.includes(element)) return;
                bound.push(element);
                element.setAttribute('data-pb-slider-arrow', root.id || '');
                element.setAttribute('data-pb-arrow-dir', direction);
            });
        });

        (root.__pbArrowTargets || []).forEach((element) => {
            if (bound.includes(element)) return;
            if ((element.getAttribute('data-pb-slider-arrow') || '') === (root.id || '')) {
                element.removeAttribute('data-pb-slider-arrow');
                element.removeAttribute('data-pb-arrow-dir');
            }
        });
        root.__pbArrowTargets = bound;
    };

    const unbindArrowTargets = (root) => {
        const bound = root.__pbArrowTargets || [];
        const rootId = root.id || '';
        bound.forEach((element) => {
            if ((element.getAttribute('data-pb-slider-arrow') || '') !== rootId) return;
            element.removeAttribute('data-pb-slider-arrow');
            element.removeAttribute('data-pb-arrow-dir');
        });
        delete root.__pbArrowTargets;
    };

    const selector = '[data-pb-product-slider][data-swiper-config]';
    const roots = new Set();
    let observer;
    let queued = false;
    let started = false;

    const readConfig = (root) => {
        const script = root.querySelector(':scope > script[type="application/json"][data-swiper-config], :scope > script[type="application/json"][data-pb-product-slider-config]');
        const source = root.getAttribute('data-swiper-config')?.trim() || script?.textContent?.trim() || '';
        if (!source) return null;

        try {
            const config = JSON.parse(source);
            return config && typeof config === 'object' && !Array.isArray(config) ? { config, source } : null;
        } catch (error) {
            console.error('[Page Builder] Invalid Swiper JSON configuration.', { slider: root.id || null, error });
            return null;
        }
    };

    const syncMotionPreference = (root, query, autoplay) => {
        const instance = root.__pbProductSlider;
        if (!instance || instance.destroyed || !autoplay) return;

        const reduced = query.matches;
        if (instance.params.autoplay && typeof instance.params.autoplay === 'object') {
            instance.params.autoplay.enabled = !reduced;
        } else {
            instance.params.autoplay = reduced ? false : { ...autoplay, enabled: true };
        }

        if (reduced) instance.autoplay?.stop();
        else instance.autoplay?.start();
    };

    const destroyRoot = (root) => {
        const instance = root.__pbProductSlider;
        root.__pbProductSliderMotionCleanup?.();
        roots.delete(root);
        unbindArrowTargets(root);
        delete root.__pbProductSlider;
        delete root.__pbProductSliderSource;
        delete root.__pbProductSliderElement;
        delete root.__pbProductSliderControls;
        delete root.__pbProductSliderMotionCleanup;

        if (!instance) return;
        try {
            instance.destroy(true, true);
        } catch {}
    };

    const prune = () => {
        for (const root of [...roots]) {
            if (!root.isConnected || !root.matches(selector)) destroyRoot(root);
        }
    };

    const controlElements = (root, config) => [
        config.navigation?.nextEl,
        config.navigation?.prevEl,
        config.pagination?.el,
        config.scrollbar?.el,
    ].map(selector => typeof selector === 'string' && selector !== '' ? root.querySelector(selector) : null);

    const initialize = (root) => {
        const parsed = readConfig(root);
        const element = root.querySelector('.swiper');
        const current = root.__pbProductSlider;
        const controls = parsed ? controlElements(root, parsed.config) : [];
        const controlsUnchanged = controls.every((control, index) => control === root.__pbProductSliderControls?.[index]);

        if (current && root.__pbProductSliderSource === parsed?.source && root.__pbProductSliderElement === element && controlsUnchanged && !current.destroyed) return;
        if (current) destroyRoot(root);
        if (!parsed || !element || typeof window.Swiper !== 'function') return;

        const config = parsed.config;
        if (root.closest('[data-page-builder-preview]')) config.breakpointsBase = 'container';

        const motionQuery = window.matchMedia?.('(prefers-reduced-motion: reduce)') || null;
        const autoplay = config.autoplay && typeof config.autoplay === 'object' ? { ...config.autoplay } : false;
        if (autoplay && motionQuery?.matches) config.autoplay = { ...autoplay, enabled: false };

        try {
            root.__pbProductSlider = new window.Swiper(element, config);
            root.__pbProductSliderSource = parsed.source;
            root.__pbProductSliderElement = element;
            root.__pbProductSliderControls = controls;
            roots.add(root);

            if (motionQuery && autoplay) {
                const onMotionChange = () => syncMotionPreference(root, motionQuery, autoplay);
                if (typeof motionQuery.addEventListener === 'function') {
                    motionQuery.addEventListener('change', onMotionChange);
                    root.__pbProductSliderMotionCleanup = () => motionQuery.removeEventListener('change', onMotionChange);
                } else if (typeof motionQuery.addListener === 'function') {
                    motionQuery.addListener(onMotionChange);
                    root.__pbProductSliderMotionCleanup = () => motionQuery.removeListener(onMotionChange);
                }
            }
        } catch (error) {
            console.error('[Page Builder] Swiper initialization failed.', { slider: root.id || null, error });
            delete root.__pbProductSlider;
            delete root.__pbProductSliderSource;
            delete root.__pbProductSliderElement;
            delete root.__pbProductSliderControls;
            delete root.__pbProductSliderMotionCleanup;
            roots.delete(root);
        }
    };

    const scan = (scope = document) => {
        prune();
        if (!scope?.querySelectorAll) return;

        const candidates = [];
        if (scope.nodeType === 1 && scope.matches(selector)) candidates.push(scope);
        candidates.push(...scope.querySelectorAll(selector));

        for (const root of candidates) {
            if (root.isConnected) {
                initialize(root);
                bindArrowTargets(root);
            }
        }
    };

    const destroy = (root = null) => {
        if (root?.__pbProductSlider) destroyRoot(root);
        for (const tracked of [...roots]) {
            if (!root || root === tracked || root.contains?.(tracked)) destroyRoot(tracked);
        }
    };

    const schedule = () => {
        if (queued) return;
        queued = true;
        queueMicrotask(() => {
            queued = false;
            scan();
        });
    };

    const start = () => {
        if (started) return;
        started = true;
        observer.observe(document.documentElement, {
            childList: true,
            subtree: true,
            attributes: true,
            attributeFilter: ['data-pb-product-slider', 'data-swiper-config', 'data-pb-arrow-targets'],
        });
        scan();
    };

    observer = new MutationObserver(schedule);
    window.PageBuilderProductSlider = { scan, destroy };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start, { once: true });
    } else {
        start();
    }

    window.addEventListener('load', schedule, { once: true });
    document.addEventListener('livewire:navigated', schedule);
    document.addEventListener('livewire:navigating', () => destroy());
})();
</script>
