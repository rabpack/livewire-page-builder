<script data-page-builder-counter>
    // شمارشگر: عدد را از «عدد شروع» تا «عدد نهایی» وقتی المان دیده میشود
    // میشمارد. مقدار نهایی را همیشه سرور در HTML میگذارد؛ اسکریپت فقط
    // سفر را بازپخش میکند، بنابراین بدون جاوااسکریپت و برای موتور جستجو
    // همان عدد درست دیده میشود.
    (function () {
        if (window.__pbCounter) return;
        window.__pbCounter = true;

        var FA = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        var started = new WeakSet();
        var observer = null;
        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function format(number, separator, digits) {
            var text = separator
                ? Math.round(number).toLocaleString('en-US')
                : String(Math.round(number));

            if (digits === 'fa') {
                text = text.replace(/\d/g, function (d) { return FA[Number(d)]; }).replace(/,/g, '٬');
            }

            return text;
        }

        function ease(progress, mode) {
            if (mode === 'linear') return progress;
            if (mode === 'easeInOut') {
                return progress < 0.5
                    ? 2 * progress * progress
                    : 1 - Math.pow(-2 * progress + 2, 2) / 2;
            }
            return 1 - Math.pow(1 - progress, 3);
        }

        function finalText(node) {
            return format(
                Number(node.getAttribute('data-to') || 0),
                node.getAttribute('data-separator') === '1',
                node.getAttribute('data-digits') || 'fa'
            );
        }

        function run(node) {
            if (started.has(node)) return;
            started.add(node);

            var separator = node.getAttribute('data-separator') === '1';
            var digits = node.getAttribute('data-digits') || 'fa';
            var to = Number(node.getAttribute('data-to') || 0);
            var from = Number(node.getAttribute('data-from') || 0);
            var duration = Number(node.getAttribute('data-duration') || 2000);
            var delay = Number(node.getAttribute('data-delay') || 0);
            var easing = node.getAttribute('data-easing') || 'easeOut';

            if (reduce || from === to) {
                node.textContent = format(to, separator, digits);
                return;
            }

            var beganAt = null;

            function frame(now) {
                if (beganAt === null) beganAt = now;
                var elapsed = now - beganAt - delay;

                if (elapsed < 0) {
                    window.requestAnimationFrame(frame);
                    return;
                }

                var progress = Math.min(1, elapsed / duration);
                node.textContent = format(from + (to - from) * ease(progress, easing), separator, digits);

                if (progress < 1) window.requestAnimationFrame(frame);
                else node.textContent = format(to, separator, digits);
            }

            window.requestAnimationFrame(frame);
        }

        function scan(root) {
            var nodes = (root || document).querySelectorAll('[data-pb-counter-value]');

            nodes.forEach(function (node) {
                // بدون انیمیشن، مقدار نهایی از قبل در HTML هست و دست نمیزنیم.
                if (node.getAttribute('data-animate') !== '1') return;
                if (started.has(node)) return;

                if (!('IntersectionObserver' in window)) {
                    run(node);
                    return;
                }

                if (!observer) {
                    observer = new IntersectionObserver(function (entries) {
                        entries.forEach(function (entry) {
                            if (!entry.isIntersecting) return;
                            observer.unobserve(entry.target);
                            run(entry.target);
                        });
                    }, { threshold: 0.35, rootMargin: '0px 0px -5% 0px' });
                }

                observer.observe(node);
            });
        }

        function schedule() {
            if (window.__pbCounterScan) return;
            window.__pbCounterScan = window.setTimeout(function () {
                window.__pbCounterScan = null;
                scan(document);
            }, 120);
        }

        function start() {
            scan(document);
        }

        if (window.Livewire) start();
        else document.addEventListener('livewire:init', start, { once: true });

        document.addEventListener('livewire:navigated', schedule);

        if (window.MutationObserver) {
            // فقط افزودن گره تازه را دوباره بررسی میکند؛ تغییر متن حین شمارش
            // با این تایمرِ کوتاه به حلقهٔ بینهایت تبدیل نمیشود.
            new MutationObserver(schedule).observe(document.body, { childList: true, subtree: true });
        }
    })();
</script>
