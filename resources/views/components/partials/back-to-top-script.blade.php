<script data-page-builder-back-to-top>
    // بازگشت به بالا: فقط `data-visible` را عوض میکند و به بالا میپرد. یک
    // شنونده برای همهٔ دکمههای صفحه، با احترام به prefers-reduced-motion.
    (function () {
        if (window.__pbBackToTop) return;
        window.__pbBackToTop = true;

        var queued = false;

        function check() {
            queued = false;
            var y = window.scrollY || document.documentElement.scrollTop || 0;

            document.querySelectorAll('[data-pb-back-to-top]').forEach(function (button) {
                var after = parseFloat(button.getAttribute('data-pb-back-to-top') || '0') || 0;
                button.setAttribute('data-visible', y >= after ? '1' : '0');
            });
        }

        function schedule() {
            if (queued) return;
            queued = true;
            window.requestAnimationFrame(check);
        }

        window.addEventListener('scroll', schedule, { passive: true });
        window.addEventListener('resize', schedule, { passive: true });

        document.addEventListener('click', function (event) {
            var node = event.target;
            if (!node || !node.closest) return;

            var button = node.closest('[data-pb-back-to-top]');
            if (!button) return;

            event.preventDefault();
            var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
        }, true);

        check();
        document.addEventListener('livewire:navigated', schedule);
    })();
</script>
