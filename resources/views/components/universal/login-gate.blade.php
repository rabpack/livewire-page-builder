@php
    // The decision is made on the SERVER: AccessGate already stripped the
    // children of a hide-mode gate from the document before anything mounted,
    // and this view refuses to render them again — a render path that forgot
    // the filter still shows nothing.
    $gate = app(\Elearnac\PageBuilder\Services\AccessGate::class);
    $mode = $gate->mode((array) $settings);
    $isBlur = $mode === \Elearnac\PageBuilder\Services\AccessGate::MODE_BLUR;
    $locked = ! $gate->passes();
    $blur = max(0, min(30, (int) $setting('blur_amount', 10)));
    $showMessage = (bool) $setting('show_message', true);
    $message = trim((string) $setting('message', ''));
    if ($message === '') {
        $message = 'برای مشاهده این محتوا باید وارد حساب کاربری خود شوید';
    }
    $loginUrl = trim((string) $setting('login_url', ''));
    if ($loginUrl === '') {
        $loginUrl = \Illuminate\Support\Facades\Route::has('login') ? route('login') : '/login';
    }
    $loginLabel = trim((string) $setting('login_label', ''));
    if ($loginLabel === '') {
        $loginLabel = 'ورود به حساب کاربری';
    }
    // A guest only ever receives the children in blur mode.
    $showChildren = ! $locked || $isBlur;
    $hasChildren = count((array) $children) > 0;
    // The message floats above the blurred content, or takes its place.
    $overlay = $locked && $isBlur && $hasChildren;
@endphp
<section
    class="pb-login-gate relative {{ $classes }}"
    data-pb-login-gate="{{ $locked ? 'locked' : 'open' }}"
    data-pb-gate-mode="{{ $mode }}"
    @if ($locked) data-pb-gate-blur="{{ $blur }}" @endif
    {{-- The overlay card needs room of its own: without a floor, short
         blurred content (a single line) collapses the section and the card
         spills over the block above it. --}}
    @if ($overlay) data-pb-gate-overlay="1" style="min-height: 15rem" @endif>
    @if ($showChildren)
        @if ($locked)
            <div data-pb-gate-content inert aria-hidden="true"
                 style="filter: blur({{ $blur }}px); user-select: none; -webkit-user-select: none; pointer-events: none;">
        @endif
        @include('page-builder::components.partials.children', [
            'children' => $children,
            'path' => $path,
            'editable' => $editable,
        ])
        @if ($locked)
            </div>
        @endif
    @endif

    @if ($locked && $showMessage)
        @if ($overlay)
            <div class="pointer-events-none absolute inset-0 z-10 flex items-center justify-center p-4">
        @endif
        <div class="{{ $overlay ? 'pointer-events-auto ' : '' }}rounded-2xl border border-slate-200 bg-white/95 px-6 py-5 text-center shadow-lg backdrop-blur dark:border-slate-700 dark:bg-slate-900/95">
            <span class="mx-auto mb-3 grid size-11 place-items-center rounded-full bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-300">
                <i class="far fa-lock" aria-hidden="true"></i>
            </span>
            <p class="text-sm font-bold text-slate-800 dark:text-slate-100">{{ $message }}</p>
            <a href="{{ $loginUrl }}"
               class="mt-3 inline-flex items-center gap-2 rounded-xl bg-brand-600 px-5 py-2.5 text-xs font-bold text-white transition hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-400">
                <i class="far fa-right-to-bracket" aria-hidden="true"></i>{{ $loginLabel }}
            </a>
        </div>
        @if ($overlay)
            </div>
        @endif
    @endif

    @if ($locked && $isBlur)
        <script data-page-builder-login-gate>
            (function () {
                if (window.__pbLoginGateLock) {
                    return;
                }
                window.__pbLoginGateLock = true;

                // Re-applies the lock whenever inspect edits, removes or
                // replaces any part of it: the gate snaps back every time.
                var lock = function (root) {
                    if (root.getAttribute('data-pb-login-gate') !== 'locked') {
                        root.setAttribute('data-pb-login-gate', 'locked');
                    }
                    // The original value is remembered at wire time, so even
                    // deleting the data attribute cannot change the strength.
                    var blur = root.__pbGateBlur || root.getAttribute('data-pb-gate-blur') || '10';
                    if (root.getAttribute('data-pb-gate-blur') !== blur) {
                        root.setAttribute('data-pb-gate-blur', blur);
                    }
                    // The card overlay needs the floor back if inspect removed it.
                    if (root.__pbGateOverlay) {
                        if (root.getAttribute('data-pb-gate-overlay') !== '1') {
                            root.setAttribute('data-pb-gate-overlay', '1');
                        }
                        if (root.style.minHeight !== '15rem') {
                            root.style.minHeight = '15rem';
                        }
                    }
                    var content = root.querySelector('[data-pb-gate-content], .pb-gate-content');
                    if (!content) {
                        return;
                    }
                    var style = 'filter: blur(' + blur + 'px); user-select: none; -webkit-user-select: none; pointer-events: none;';
                    if (content.getAttribute('style') !== style) {
                        content.setAttribute('style', style);
                    }
                    if (!content.classList.contains('pb-gate-content')) {
                        content.classList.add('pb-gate-content');
                    }
                    if (!content.hasAttribute('inert')) {
                        content.setAttribute('inert', '');
                    }
                    if (content.getAttribute('aria-hidden') !== 'true') {
                        content.setAttribute('aria-hidden', 'true');
                    }
                    if (!content.__pbGateObserved) {
                        content.__pbGateObserved = true;
                        new MutationObserver(function () { lock(root); })
                            .observe(content, { attributes: true, attributeFilter: ['style', 'inert', 'aria-hidden', 'class'] });
                    }
                };

                var start = function () {
                    var roots = document.querySelectorAll('[data-pb-login-gate="locked"]');
                    for (var i = 0; i < roots.length; i++) {
                        var root = roots[i];
                        if (root.__pbGateObserved) {
                            continue;
                        }
                        root.__pbGateObserved = true;
                        root.__pbGateBlur = root.getAttribute('data-pb-gate-blur') || '10';
                        root.__pbGateOverlay = root.getAttribute('data-pb-gate-overlay') === '1';
                        lock(root);
                        new MutationObserver(function () { lock(root); })
                            .observe(root, { attributes: true, childList: true, subtree: false });
                    }
                };

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', start);
                } else {
                    start();
                }
                document.addEventListener('livewire:navigated', start);
            })();
        </script>
    @endif
</section>
