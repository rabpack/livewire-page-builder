<script data-page-builder-image-hotspot>
    // نقطه تعامل تصویر: یک شنوندهٔ سراسری در فاز capture — در ویرایشگر، کلیک روی
    // المان توسط قابش متوقف میشود، پس شنوندهٔ حبابی هرگز اجرا نمیشود.
    // هاور روی دسکتاپ با CSS انجام میشود؛ اینجا فقط لمس/کلیک، بستن بیرون و Escape.
    //
    // The Blade already chose a side and an anchor. What it cannot know is the
    // pixel room of a frame whose image has not loaded yet, so this half only
    // re-fits: restore the authored side, and if that side does not fit inside
    // the image, flip it — then pull the tooltip back with `--hs-shift`.
    (function () {
        if (window.__pbHotspot) return;
        window.__pbHotspot = true;

        function closeAll(except) {
            document.querySelectorAll('.pb-hs-tip.is-open').forEach(function (tip) {
                if (tip === except) return;
                tip.classList.remove('is-open');
                var dot = tip.previousElementSibling;
                if (dot && dot.classList.contains('pb-hs-dot')) dot.setAttribute('aria-expanded', 'false');
            });
        }

        function toggle(dot) {
            var tip = dot.nextElementSibling;
            if (!tip || !tip.classList.contains('pb-hs-tip')) return;

            var open = tip.classList.toggle('is-open');
            dot.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (open) closeAll(tip);
        }

        function authoredSide(tip) {
            var side = tip.getAttribute('data-pb-hs-side');
            if (!side) {
                side = tip.classList.contains('pb-hs-side-top') ? 'top' : 'bottom';
                tip.setAttribute('data-pb-hs-side', side);
            }

            return side;
        }

        function setSide(tip, side) {
            tip.classList.toggle('pb-hs-side-top', side === 'top');
            tip.classList.toggle('pb-hs-side-bottom', side === 'bottom');
        }

        function fit(tip) {
            var frame = tip.closest ? tip.closest('.pb-hs-frame') : null;
            if (!frame) return;

            var authored = authoredSide(tip);
            setSide(tip, authored);

            var frameBox = frame.getBoundingClientRect();
            if (!frameBox.height) return;

            var box = tip.getBoundingClientRect();
            var outside = box.bottom > frameBox.bottom + 1 || box.top < frameBox.top - 1;
            if (outside) {
                setSide(tip, authored === 'top' ? 'bottom' : 'top');
                box = tip.getBoundingClientRect();
            }

            var shift = 0;
            if (box.bottom > frameBox.bottom) shift = frameBox.bottom - box.bottom;
            if (box.top + shift < frameBox.top) shift = frameBox.top - box.top;
            tip.style.setProperty('--hs-shift', shift + 'px');
        }

        function fitAll() {
            document.querySelectorAll('.pb-hs-tip').forEach(fit);
        }

        document.addEventListener('click', function (event) {
            var node = event.target;
            if (!node || !node.closest) return;

            var dot = node.closest('.pb-hs-dot');
            if (dot) {
                event.preventDefault();
                toggle(dot);
                return;
            }

            // داخل خودِ توضیح میمانیم؛ فقط کلیک بیرون همه را میبندد.
            if (!node.closest('.pb-hs-tip')) closeAll(null);
        }, true);

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') closeAll(null);
        });

        // در ویرایشگر هیچ لینکی نباید صفحه را عوض کند.
        document.addEventListener('click', function (event) {
            if (!document.querySelector('[data-page-builder-builder]')) return;
            var link = event.target && event.target.closest ? event.target.closest('.pb-hs-tip a') : null;
            if (link) event.preventDefault();
        }, true);

        function rescan() {
            document.querySelectorAll('.pb-hs-dot[aria-controls]').forEach(function (dot) {
                var tip = document.getElementById(dot.getAttribute('aria-controls'));
                if (tip && tip.classList.contains('is-shown')) dot.setAttribute('aria-expanded', 'true');
            });
            fitAll();
            observeFrames();
        }

        // The image is lazy, so the frame changes height after the first fit.
        var observed = new WeakSet();
        function observeFrames() {
            if (!window.ResizeObserver) return;
            document.querySelectorAll('.pb-hs-frame').forEach(function (frame) {
                if (observed.has(frame)) return;
                observed.add(frame);
                new ResizeObserver(function () {
                    (frame.querySelectorAll('.pb-hs-tip') || []).forEach(fit);
                }).observe(frame);
            });
        }

        rescan();
        window.addEventListener('load', fitAll);
        window.addEventListener('resize', fitAll);
        document.addEventListener('livewire:navigated', rescan);
        if (window.Livewire) {
            document.addEventListener('livewire:init', function () {
                if (window.Livewire.hook) window.Livewire.hook('morphed', rescan);
            });
        }
    })();
</script>
