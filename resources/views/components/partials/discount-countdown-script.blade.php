<script data-page-builder-discount-countdown>
    // شمارش معکوس تخفیف: هر ثانیه همهٔ ساعتهای باز را تازه می‌کند. وقتی یکی
    // به صفر رسید، سرور را خبر می‌دهد تا فاز (قبل/در جریان/پایان) عوض شود.
    (function () {
        if (window.__pbDiscountCountdown) return;
        window.__pbDiscountCountdown = true;

        var FA = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        var done = new WeakSet();

        function fa(value) {
            return String(value).replace(/\d/g, function (d) { return FA[Number(d)]; });
        }

        function pad(value) {
            return value < 10 ? '0' + value : String(value);
        }

        function tick(root) {
            var nodes = (root || document).querySelectorAll('[data-pb-countdown-target]');
            var now = Math.floor(Date.now() / 1000);

            nodes.forEach(function (node) {
                var until = parseInt(node.getAttribute('data-pb-countdown-until') || '0', 10);
                var left = Math.max(0, until - now);

                var parts = {
                    days: Math.floor(left / 86400),
                    hours: Math.floor((left % 86400) / 3600),
                    minutes: Math.floor((left % 3600) / 60),
                    seconds: left % 60
                };

                Object.keys(parts).forEach(function (key) {
                    var unit = node.querySelector('[data-unit="' + key + '"] .pb-cd-num');
                    if (!unit) return;
                    // فقط وقتی متن واقعاً فرق کرده بنویس؛ نوشتنِ بی‌اثر هم DOM را
                    // تغییر می‌دهد و با observer بالا حلقهٔ بی‌نهایت می‌شود.
                    var text = key === 'seconds' ? fa(parts[key]) : fa(pad(parts[key]));
                    if (unit.textContent !== text) unit.textContent = text;
                });

                if (left > 0 || done.has(node)) return;
                done.add(node);

                var holder = node.closest('[wire\\:id]');
                if (holder && window.Livewire && Livewire.dispatch) {
                    Livewire.dispatch('pb-special-slider-elapsed', {
                        componentId: holder.getAttribute('wire:id'),
                        phase: node.getAttribute('data-pb-countdown-phase')
                    });
                }
            });
        }

        function start() {
            tick(document);
            if (window.__pbDiscountTimer) clearInterval(window.__pbDiscountTimer);
            window.__pbDiscountTimer = setInterval(function () { tick(document); }, 1000);
        }

        if (window.Livewire) start();
        else document.addEventListener('livewire:init', start, { once: true });

        document.addEventListener('livewire:navigated', function () { tick(document); });

        if (window.MutationObserver) {
            new MutationObserver(function () {
                // فقط مطمئن شو تایمر بالاست؛ خودِ tick DOM را تغییر می‌دهد و
                // فراخوانی آن از دل observer حلقهٔ بی‌نهایت می‌ساخت.
                if (!window.__pbDiscountTimer) start();
            }).observe(document.body, { childList: true, subtree: true });
        }
    })();
</script>
