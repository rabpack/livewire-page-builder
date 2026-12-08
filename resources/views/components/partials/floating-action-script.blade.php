<script data-page-builder-floating-action>
    // دکمه شناور: فقط `data-open` را عوض میکند و با کلیک بیرون میبندد. فاز
    // capture لازم است — در ویرایشگر کلیک روی المان توسط قابش متوقف میشود.
    //
    // Besides that, every stack publishes the height it rests at as
    // `--pb-fab-h-<corner>` on the document root, so the «بازگشت به بالا»
    // button — or any other floating control — can clear that corner instead
    // of being covered by it.
    (function () {
        if (window.__pbFloatingAction) return;
        window.__pbFloatingAction = true;

        var CORNERS = ['br', 'bl', 'tr', 'tl'];

        function close(stack) {
            stack.setAttribute('data-open', '0');
            var toggle = stack.querySelector('[data-pb-fab-toggle]');
            if (toggle) toggle.setAttribute('aria-expanded', 'false');
        }

        function cornerOf(stack) {
            for (var i = 0; i < CORNERS.length; i++) {
                if (stack.classList.contains('pb-fab--' + CORNERS[i])) return CORNERS[i];
            }
            return null;
        }

        // The resting footprint, not the opened one: an open stack is a
        // deliberate overlay, while the closed stack is what permanently
        // occupies the corner. Measuring while closed costs one forced layout
        // and never flickers, because the state is restored in the same turn.
        function restingHeight(stack) {
            var open = stack.getAttribute('data-open');
            if (open === '1') stack.setAttribute('data-open', '0');
            var height = stack.offsetHeight;
            if (open !== null) stack.setAttribute('data-open', open);

            return height;
        }

        function publishFootprint() {
            var root = document.documentElement;

            CORNERS.forEach(function (corner) {
                var tallest = 0;
                document.querySelectorAll('[data-pb-fab]').forEach(function (stack) {
                    if (cornerOf(stack) !== corner) return;
                    // A stack hidden by its device rule reserves nothing.
                    if (window.getComputedStyle(stack).display === 'none') return;
                    tallest = Math.max(tallest, restingHeight(stack));
                });

                // Always written, so a stack that moved away (or was deleted)
                // releases the room it used to claim.
                root.style.setProperty('--pb-fab-h-' + corner, Math.ceil(tallest) + (tallest > 0 ? 12 : 0) + 'px');
            });
        }

        document.addEventListener('click', function (event) {
            var node = event.target;
            if (!node || !node.closest) return;

            var toggle = node.closest('[data-pb-fab-toggle]');
            if (toggle) {
                var own = toggle.closest('[data-pb-fab]');
                if (!own) return;

                var open = own.getAttribute('data-open') === '1';
                own.setAttribute('data-open', open ? '0' : '1');
                toggle.setAttribute('aria-expanded', open ? 'false' : 'true');
                return;
            }

            var inside = node.closest('[data-pb-fab]');
            document.querySelectorAll('[data-pb-fab][data-open="1"]').forEach(function (stack) {
                if (stack !== inside) close(stack);
            });
        }, true);

        function schedulePublish() {
            requestAnimationFrame(publishFootprint);
            setTimeout(publishFootprint, 120);
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', schedulePublish, { once: true });
        } else {
            schedulePublish();
        }

        window.addEventListener('resize', schedulePublish);
        document.addEventListener('livewire:navigated', schedulePublish);
        // Icons and web fonts change the resting height once they arrive.
        if (document.fonts && document.fonts.ready) document.fonts.ready.then(schedulePublish);
    })();
</script>
