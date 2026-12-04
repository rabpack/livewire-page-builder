{{--
    Safety net for the canvas: an interrupted or oversized morph can leave
    the builder root hidden or half-stripped (everything on screen vanishes
    until the next Livewire reaction). As soon as the damage survives two
    checks, the component is refreshed so the DOM rebuilds itself.
--}}
<script data-page-builder-self-heal data-navigate-once>
    (() => {
        if (window.__pageBuilderSelfHeal) return;
        window.__pageBuilderSelfHeal = true;

        const GRACE_MS = 4000;
        const CONFIRM_MS = 400;
        const COOLDOWN_MS = 4000;
        const MAX_HEALS = 5;
        const MAX_RELOADS = 3;

        const startedAt = Date.now();
        let brokenSince = null;
        let lastHealAt = 0;
        let healCount = 0;
        let sawBuilder = false;
        let builderUrl = '';
        let watching = false;

        const root = () => document.querySelector('[data-page-builder-builder]');

        function damage() {
            const el = root();

            if (!el) {
                return sawBuilder && builderUrl === location.href ? 'missing-root' : 'none';
            }

            sawBuilder = true;
            builderUrl = location.href;

            if (el.getClientRects().length === 0) return 'hidden';
            if (!el.querySelector('[data-page-builder-preview]')) return 'stripped';

            const preview = el.querySelector('[data-page-builder-preview]');

            return preview.children.length === 0 ? 'empty-preview' : 'ok';
        }

        function reloadOnce() {
            const count = Number(sessionStorage.getItem('page-builder-heal-reloads') || 0);

            if (count >= MAX_RELOADS) return;

            sessionStorage.setItem('page-builder-heal-reloads', String(count + 1));
            location.reload();
        }

        function heal(state) {
            const now = Date.now();

            if (now - startedAt < GRACE_MS) return;
            if (now - lastHealAt < COOLDOWN_MS) return;
            if (healCount >= MAX_HEALS) return;

            const el = root();

            if (!el) {
                reloadOnce();

                return;
            }

            // A hidden canvas means an ancestor stopped rendering: a
            // refresh rebuilds the DOM, and a reload is the last resort
            // when that was not enough.
            if (state === 'hidden' && healCount > 0) {
                reloadOnce();

                return;
            }

            const wireId = el.getAttribute('wire:id');

            if (!wireId || !window.Livewire) return;

            let component = null;

            try {
                component = Livewire.find(wireId);
            } catch (error) {
                return;
            }

            if (!component) return;

            lastHealAt = now;
            healCount++;

            try {
                component.$refresh();
            } catch (error) {
                healCount--;
            }
        }

        function check() {
            if (document.readyState === 'loading') return;

            const state = damage();

            if (state === 'ok' || state === 'none') {
                brokenSince = null;

                return;
            }

            if (brokenSince === null) {
                brokenSince = Date.now();

                return;
            }

            if (Date.now() - brokenSince < CONFIRM_MS) return;

            brokenSince = null;
            heal(state);
        }

        function watch() {
            if (watching || !window.Livewire) return;

            watching = true;

            Livewire.hook('morphed', () => {
                setTimeout(check, 60);
                setTimeout(check, CONFIRM_MS + 100);
            });
        }

        if (window.Livewire) {
            watch();
        } else {
            document.addEventListener('livewire:init', watch, { once: true });
        }

        setInterval(check, 2500);
    })();
</script>
