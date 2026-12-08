<script data-page-builder-sticky>
    // بخش چسبان: فقط `data-stuck` را عوض میکند تا سایه و حاشیه دقیقاً وقتی
    // نوار روی محتوا شناور شد ظاهر شود. هیچ کار دیگری نمیکند — چسبیدن خودِ
    // CSS است، پس بدون جاوااسکریپت هم درست کار میکند.
    (function () {
        if (window.__pbSticky) return;
        window.__pbSticky = true;

        var queued = false;

        function check() {
            queued = false;

            document.querySelectorAll('[data-pb-sticky]').forEach(function (bar) {
                if (bar.getAttribute('data-sticky') === 'off') {
                    bar.removeAttribute('data-stuck');
                    return;
                }

                var threshold = parseFloat(bar.getAttribute('data-pb-sticky-top') || '0') || 0;
                var stuck = bar.getBoundingClientRect().top <= threshold + 1;

                if (stuck) bar.setAttribute('data-stuck', '1');
                else bar.removeAttribute('data-stuck');
            });
        }

        function schedule() {
            if (queued) return;
            queued = true;
            window.requestAnimationFrame(check);
        }

        window.addEventListener('scroll', schedule, { passive: true });
        window.addEventListener('resize', schedule, { passive: true });

        check();
        document.addEventListener('livewire:navigated', schedule);
    })();
</script>
