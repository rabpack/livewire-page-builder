<script data-page-builder-countdown>
    // شمارش معکوس مستقل: هر ثانیه همهٔ ساعتهای باز را تازه میکند و وقتی یکی
    // به صفر رسید، فقط `data-phase` را عوض میکند تا پیام «پایان رسید» جایگزین
    // شود. برخلاف شمارش معکوس تخفیف، اینجا خبری به سرور فرستاده نمیشود —
    // این المان فازی ندارد و رویداد شمارش معکوسِ تخفیف مال اسلایدر ویژه است.
    (function () {
        if (window.__pbCountdown) return;
        window.__pbCountdown = true;

        var FA = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];

        function fa(value) {
            return String(value).replace(/\d/g, function (d) { return FA[Number(d)]; });
        }

        function pad(value) {
            return value < 10 ? '0' + value : String(value);
        }

        function tick(root) {
            var now = Math.floor(Date.now() / 1000);
            var nodes = (root || document).querySelectorAll('[data-pb-cd-target]');

            nodes.forEach(function (node) {
                var until = parseInt(node.getAttribute('data-pb-cd-until') || '0', 10);
                var left = Math.max(0, until - now);
                var digits = node.getAttribute('data-digits') || 'fa';
                var parts = {
                    days: Math.floor(left / 86400),
                    hours: Math.floor((left % 86400) / 3600),
                    minutes: Math.floor((left % 3600) / 60),
                    seconds: left % 60
                };

                Object.keys(parts).forEach(function (key) {
                    var unit = node.querySelector('[data-unit="' + key + '"] .pb-cntd-num');
                    if (!unit) return;
                    // فقط وقتی متن واقعاً فرق کرده بنویس؛ نوشتنِ بی‌اثر هم DOM را
                    // تغییر میدهد و observer بالا حلقهٔ بی‌نهایت میسازد.
                    var raw = key === 'seconds' ? String(parts[key]) : pad(parts[key]);
                    var text = digits === 'fa' ? fa(raw) : raw;
                    if (unit.textContent !== text) unit.textContent = text;
                });

                if (left > 0) return;
                var scope = node.closest('[data-pb-countdown-standalone]');
                if (scope) scope.setAttribute('data-phase', 'expired');
            });
        }

        function start() {
            tick(document);
            if (window.__pbCountdownTimer) clearInterval(window.__pbCountdownTimer);
            window.__pbCountdownTimer = setInterval(function () { tick(document); }, 1000);
        }

        if (window.Livewire) start();
        else document.addEventListener('livewire:init', start, { once: true });

        document.addEventListener('livewire:navigated', function () { tick(document); });

        if (window.MutationObserver) {
            new MutationObserver(function () {
                // فقط مطمئن شو تایمر بالاست؛ خودِ tick DOM را تغییر میدهد و
                // فراخوانی آن از دل observer حلقهٔ بی‌نهایت میساخت.
                if (!window.__pbCountdownTimer) start();
            }).observe(document.body, { childList: true, subtree: true });
        }
    })();
</script>
