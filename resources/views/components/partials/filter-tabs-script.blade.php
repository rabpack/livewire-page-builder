<script data-page-builder-filter-tabs>
    // فیلتر دستهبندی + پنل هر تب: یک شنوندهٔ سراسری در فاز capture — در ویرایشگر،
    // کلیک روی المان توسط قابش متوقف میشود (click.stop برای انتخاب)، پس شنوندهٔ
    // حبابی هرگز اجرا نمیشود. هیچ المانی به المان دیگری وصل نیست: فقط `target` (id)
    // و توکن `data-pb-category` هدف، همین. پنلها با `data-pb-ft-owner` به همین نوار
    // وصل میشوند چون چند تب روی یک صفحه کاملاً طبیعی است.
    (function () {
        if (window.__pbFilterTabs) return;
        window.__pbFilterTabs = true;

        // The tab an author chose lives here, keyed by the bar's stable id:
        // a Livewire morph rewrites the markup back to the server's default.
        var activeByBar = Object.create(null);

        function panelsOf(bar) {
            var id = bar.getAttribute('data-pb-ft-id');
            return id ? document.querySelectorAll('[data-pb-ft-owner="' + id + '"]') : [];
        }

        function isEditor(bar) {
            return !!bar.closest('[data-page-builder-builder]');
        }

        function targetOf(bar) {
            var id = (bar.getAttribute('data-pb-filter-target') || '').replace(/^#/, '');
            if (!id) return null;
            try {
                return document.getElementById(id);
            } catch (err) {
                return null;
            }
        }

        function activeIndex(bar, count) {
            var id = bar.getAttribute('data-pb-ft-id') || '';
            var stored = activeByBar[id];
            if (stored === undefined) {
                stored = parseInt(bar.getAttribute('data-pb-ft-active') || '0', 10);
                if (isNaN(stored)) stored = 0;
            }
            // A remembered tab that no longer exists must never hide every panel.
            stored = count > 0 ? Math.max(0, Math.min(stored, count - 1)) : 0;
            activeByBar[id] = stored;

            return stored;
        }

        function apply(bar) {
            var buttons = bar.querySelectorAll('.pb-ft-item');
            var index = activeIndex(bar, buttons.length);

            buttons.forEach(function (button, i) {
                var on = i === index;
                button.classList.toggle('is-active', on);
                button.setAttribute('aria-pressed', on ? 'true' : 'false');
            });

            // Only the published page hides panels: in the builder every panel
            // stays open, because content you cannot see cannot be edited.
            if (! isEditor(bar)) {
                panelsOf(bar).forEach(function (panel) {
                    var own = parseInt(panel.getAttribute('data-pb-ft-panel') || '0', 10);
                    panel.hidden = own !== index;
                });
            }

            var target = targetOf(bar);
            if (! target) return;

            var active = bar.querySelector('.pb-ft-item.is-active');
            var key = active ? (active.getAttribute('data-filter') || '') : '';

            target.querySelectorAll('[data-pb-category]').forEach(function (item) {
                var own = (item.getAttribute('data-pb-category') || '').trim();
                var show = key === '' || own === key;
                item.classList.toggle('pb-filter-off', ! show);
            });
        }

        function activate(bar, button) {
            var buttons = Array.prototype.slice.call(bar.querySelectorAll('.pb-ft-item'));
            var index = buttons.indexOf(button);
            if (index < 0) return;

            activeByBar[bar.getAttribute('data-pb-ft-id') || ''] = index;
            apply(bar);

            // In the editor the panels are all visible, so a click has to take
            // the author to the panel instead of revealing it.
            if (isEditor(bar)) {
                var panel = panelsOf(bar)[index];
                if (panel && panel.scrollIntoView) {
                    panel.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
                    panel.classList.remove('pb-ft-flash');
                    void panel.offsetWidth;
                    panel.classList.add('pb-ft-flash');
                }
            }
        }

        document.addEventListener('click', function (event) {
            var node = event.target;
            if (!node || !node.closest) return;

            var button = node.closest('.pb-ft-item');
            if (!button) return;

            var bar = button.closest('[data-pb-filter-tabs]');
            if (!bar) return;

            event.preventDefault();
            activate(bar, button);
        }, true);

        function rescan() {
            document.querySelectorAll('[data-pb-filter-tabs]').forEach(apply);
        }

        if (window.Livewire) rescan();
        else document.addEventListener('livewire:init', rescan, { once: true });

        document.addEventListener('livewire:navigated', rescan);

        // The editor morphs the preview on every change and resets the markup
        // to the server's default tab — restore what the author was looking at.
        if (window.MutationObserver && document.querySelector('[data-page-builder-builder]')) {
            var queued = false;
            var queue = function () {
                if (queued) return;
                queued = true;
                requestAnimationFrame(function () {
                    queued = false;
                    rescan();
                });
            };
            new MutationObserver(queue).observe(document.documentElement, { childList: true, subtree: true });
        }
    })();
</script>
