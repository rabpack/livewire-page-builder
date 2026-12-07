<script data-page-builder-tailwind-runtime>
    (function () {
        if (window.__pbTailwindLoaded) { return; }
        window.__pbTailwindLoaded = true;
        var config = @json(config('page-builder.code_element.tailwind_config'));
        var script = document.createElement('script');
        script.src = @json(config('page-builder.code_element.tailwind_cdn'));
        // Applied the moment the runtime is ready — the documented
        // "config script after the CDN script" pattern, without a
        // render-blocking tag: dark mode follows the site's `.dark`
        // class and preflight never resets the site's own styles.
        script.onload = function () { window.tailwind.config = config; };
        script.onerror = function () { window.__pbTailwindLoaded = false; };
        document.head.appendChild(script);
    })();
</script>
