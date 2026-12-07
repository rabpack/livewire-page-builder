<script data-page-builder-social>
    // شبکههای اجتماعی: دکمهها و لینکها را سرور میسازد؛ این اسکریپت فقط
    // دو کار کوچک میکند — آدرس صفحهٔ جاری را در لینکهای اشتراک میگذارد (وقتی
    // کاربر آدرس دلخواهی نداده) و دکمهٔ «کپی لینک» را عملی میکند.
    (function () {
        if (window.__pbSocial) return;
        window.__pbSocial = true;

        var COPIED_MS = 1600;
        var scheduled = null;
        var copied = new WeakSet();

        // معادل PHP rawurlencode تا رشتهای که سرور در href گذاشته همیشه با
        // رشتهای که اینجا میسازیم یکی باشد.
        function rawEncode(value) {
            return encodeURIComponent(value).replace(/[!'()*]/g, function (ch) {
                return '%' + ch.charCodeAt(0).toString(16).toUpperCase();
            });
        }

        function rewriteShareUrls(root) {
            if (root.getAttribute('data-pb-editable') === '1') return;

            var from = root.getAttribute('data-pb-page-url');
            if (!from) return;

            var to = rawEncode(location.href);
            if (to === from) return;

            root.querySelectorAll('a[href]').forEach(function (anchor) {
                var href = anchor.getAttribute('href') || '';
                if (href.indexOf(from) === -1) return;
                anchor.setAttribute('href', href.split(from).join(to));
            });

            root.setAttribute('data-pb-page-url', to);
        }

        function scan(root) {
            (root || document).querySelectorAll('[data-pb-social]').forEach(rewriteShareUrls);
        }

        function pageAddress(root) {
            var encoded = root.getAttribute('data-pb-page-url');
            if (!encoded) return location.href;

            try {
                return decodeURIComponent(encoded);
            } catch (error) {
                return location.href;
            }
        }

        function copyText(text) {
            if (navigator.clipboard && window.isSecureContext) {
                return navigator.clipboard.writeText(text);
            }

            // مرورگرهای قدیمی و سرویسهای بدون Clipboard API.
            return new Promise(function (resolve, reject) {
                var field = document.createElement('textarea');
                field.value = text;
                field.setAttribute('readonly', 'readonly');
                field.style.position = 'fixed';
                field.style.opacity = '0';
                document.body.appendChild(field);
                field.select();

                try {
                    document.execCommand('copy') ? resolve() : reject(new Error('copy failed'));
                } catch (error) {
                    reject(error);
                } finally {
                    document.body.removeChild(field);
                }
            });
        }

        function flash(button) {
            button.setAttribute('data-copied', '1');
            window.setTimeout(function () {
                button.removeAttribute('data-copied');
                copied.delete(button);
            }, COPIED_MS);
        }

        document.addEventListener('click', function (event) {
            var button = event.target && event.target.closest
                ? event.target.closest('[data-pb-share-copy]')
                : null;
            if (!button) return;

            var root = button.closest('[data-pb-social]');
            event.preventDefault();

            // داخل ویرایشگر هیچ عملی انجام نمیشود؛ پیشنمایش فقط ظاهر را نشان میدهد.
            if (!root || root.getAttribute('data-pb-editable') === '1') return;
            if (copied.has(button)) return;

            copied.add(button);
            copyText(pageAddress(root)).then(function () {
                flash(button);
            }).catch(function () {
                copied.delete(button);
            });
        });

        function schedule() {
            if (window.__pbSocialScan) return;
            window.__pbSocialScan = window.setTimeout(function () {
                window.__pbSocialScan = null;
                scan(document);
            }, 120);
        }

        if (window.Livewire) scan(document);
        else document.addEventListener('livewire:init', function () { scan(document); }, { once: true });

        document.addEventListener('livewire:navigated', schedule);

        if (window.MutationObserver) {
            new MutationObserver(schedule).observe(document.body, { childList: true, subtree: true });
        }
    })();
</script>
