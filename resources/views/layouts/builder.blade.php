<!DOCTYPE html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Page Builder</title>
    @php
        $pbAssets = (array) config('page-builder.assets', []);
        $pbAsset = static fn (string $key): ?string => ! empty($pbAssets[$key]) ? asset($pbAssets[$key]) : null;
    @endphp
    @foreach ((array) ($pbAssets['styles'] ?? []) as $pbStyle)
        <link rel="stylesheet" href="{{ \Illuminate\Support\Str::startsWith((string) $pbStyle, ['http://', 'https://', '//', '/']) ? $pbStyle : asset($pbStyle) }}">
    @endforeach
    @if ($pbSwiperCss = $pbAsset('swiper_css'))
        <link rel="stylesheet" href="{{ $pbSwiperCss }}">
    @endif
    @if ($pbIconsCss = $pbAsset('icons_css'))
        <link rel="stylesheet" href="{{ $pbIconsCss }}">
    @endif
    @if ($pbEditorCss = $pbAsset('editor_css'))
        <link rel="stylesheet" href="{{ $pbEditorCss }}">
    @endif
    @include('page-builder::partials.fonts')
    @if (config('page-builder.framework') === 'tailwind' && ! empty($pbAssets['vite']))
        @vite((array) $pbAssets['vite'])
    @endif
    @livewireStyles
    @include('page-builder::partials.style')
    <script>
        (function () {
            const stored = localStorage.getItem('theme');
            document.documentElement.classList.toggle('dark', stored ? stored === 'dark' : false);
        })();
    </script>
    <style>
        [x-cloak] { display:none !important; }
        .ck.ck-editor { width: 100% !important; max-width: 100%; }
        .ck.ck-toolbar, .ck.ck-toolbar__items { display: flex !important; flex-wrap: wrap !important; max-width: 100%; }
        .ck.ck-editor__editable_inline { min-height: 120px; max-height: 260px; overflow-y: auto; }
        .ck.ck-label.ck-voice-label { display: none; }
        .pb-canvas { min-width: 0; }
        .pb-dropzone {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            border: 2px dashed #5eead4; border-radius: 10px; background: rgba(24,183,165,.05);
            color: #0f766e; text-align: center; cursor: copy;
            transition: min-height .15s ease, background-color .15s ease, border-color .15s ease, opacity .15s ease;
        }
        .pb-dropzone-large { min-height: 168px; gap: .35rem; }
        .pb-dropzone-compact { min-height: 12px; margin: .3rem 0; flex-direction: row; border-width: 1px; opacity: .55; }
        .pb-dropzone-compact:hover { min-height: 34px; opacity: 1; }
        .pb-dropzone-line { display: inline-flex; align-items: center; gap: .3rem; font-size: 10px; font-weight: 700; }
        .pb-dropzone-icon { display: grid; place-items: center; width: 42px; height: 42px; border-radius: 9999px; background: rgba(24,183,165,.12); font-size: 20px; }
        .pb-dropzone-title { font-size: 13px; font-weight: 800; }
        .pb-dropzone-help { font-size: 10px; color: #94a3b8; }
        .pb-dropzone-grid { grid-column: 1 / -1; }
        .pb-drop-active { background: rgba(24, 183, 165, .16) !important; border-color: #0d9488 !important; opacity: 1 !important; }
        .pb-block { position: relative; min-width: 0; padding: 2px; border: 1px solid transparent; border-radius: 8px; transition: border-color .15s ease, box-shadow .15s ease; }
        .pb-grid > .pb-block { min-width: 0; }
        .pb-block:hover { border-color: rgba(24,183,165,.35); }
        .pb-block-selected { border-color: #18b7a5 !important; box-shadow: 0 0 0 2px rgba(24,183,165,.18); }
        .pb-block-hidden { opacity: .42; }
        /* Free canvas: a placed element is dragged with the pointer; the frame
           follows the cursor live and keeps the release point. */
        [data-page-builder-preview] .pb-free-item { cursor: grab; touch-action: pan-y; }
        [data-page-builder-preview] .pb-free-item.pb-free-moving { cursor: grabbing; z-index: 9999 !important; outline: 2px dashed #0d9488; outline-offset: 2px; box-shadow: 0 20px 45px -20px rgba(15,23,42,.55); }
        [data-page-builder-preview] .pb-free-item.pb-free-moving::after { content: attr(data-pb-drag-label); position: absolute; inset-block-start: -26px; inset-inline-start: 0; z-index: 9999; padding: 2px 6px; border-radius: 4px; background: #0f172a; color: #fff; font-size: 10px; font-weight: 700; white-space: nowrap; direction: ltr; }
        body.pb-free-dragging-active, body.pb-free-dragging-active * { user-select: none !important; }
        /* Short blocks (and inline-editable titles) cannot be grabbed by their
           body, so every free element carries its own grab handle. */
        [data-page-builder-preview] .pb-free-handle { position: absolute; inset-block-start: -30px; inset-inline-start: 0; z-index: 33; display: flex; align-items: center; gap: .25rem; white-space: nowrap; border-radius: 5px; background: #0f766e; color: #fff; padding: 2px 6px; font-size: 9px; font-weight: 800; box-shadow: 0 4px 10px rgba(15,23,42,.18); cursor: grab; opacity: 0; pointer-events: none; transition: opacity .12s ease; }
        [data-page-builder-preview] .pb-free-item:hover > .pb-free-handle,
        [data-page-builder-preview] .pb-free-item.pb-block-selected > .pb-free-handle { opacity: 1; pointer-events: auto; }
        [data-page-builder-preview] .pb-free-item.pb-free-moving > .pb-free-handle { opacity: 0; pointer-events: none; }
        /* Resize grips sit on the child's own edges: dragging one changes the
           box (width / height) instead of the point. Logical corners, so RTL
           mirrors them exactly like the move handle does. */
        [data-page-builder-preview] .pb-free-resize { position: absolute; inset: 0; z-index: 34; pointer-events: none; }
        [data-page-builder-preview] .pb-free-resize > span { position: absolute; pointer-events: none; touch-action: none; opacity: 0; transition: opacity .12s ease, background-color .12s ease; }
        [data-page-builder-preview] .pb-free-resize-x { inset-block: 0; inset-inline-end: -5px; width: 10px; cursor: ew-resize; }
        [data-page-builder-preview] .pb-free-resize-y { inset-inline: 0; inset-block-end: -5px; height: 10px; cursor: ns-resize; }
        [data-page-builder-preview] .pb-free-resize-corner { inset-inline-end: -6px; inset-block-end: -6px; width: 16px; height: 16px; border-radius: 4px; background: #0d9488; cursor: nwse-resize; }
        [data-page-builder-preview] .pb-free-item:hover .pb-free-resize > span,
        [data-page-builder-preview] .pb-free-item.pb-block-selected .pb-free-resize > span { opacity: 1; pointer-events: auto; }
        [data-page-builder-preview] .pb-free-item.pb-free-resizing .pb-free-resize > span { opacity: 1; pointer-events: auto; }
        [data-page-builder-preview] .pb-free-item.pb-free-resizing { z-index: 9999 !important; outline: 2px dashed #0d9488; outline-offset: 2px; }
        /* Touch has no precise edge to grab: the grips would only swallow the
           scroll gesture, and the panel already offers the exact numbers. */
        @media (hover: none), (pointer: coarse) { [data-page-builder-preview] .pb-free-resize { display: none !important; } }
        [data-page-builder-preview] .pb-free-item.pb-free-resizing::after { content: attr(data-pb-drag-label); position: absolute; inset-block-start: -26px; inset-inline-start: 0; z-index: 9999; padding: 2px 6px; border-radius: 4px; background: #0f172a; color: #fff; font-size: 10px; font-weight: 700; white-space: nowrap; direction: ltr; }
        [data-page-builder-preview] .pb-free-item > .pb-block-tools { inset-block-start: -30px; }
        [data-page-builder-preview] .pb-free-item:not(.pb-block-selected) > .pb-block-tools { display: none; }
        [data-page-builder-preview] .pb-free-item > .pb-block-badge { display: none !important; }
        [data-page-builder-preview] [contenteditable="true"] { outline: 1px dashed transparent; outline-offset: 3px; border-radius: 3px; cursor: text; transition: outline-color .15s ease, background-color .15s ease; }
        [data-page-builder-preview] [contenteditable="true"]:hover { outline-color: rgba(24,183,165,.55); background: rgba(24,183,165,.05); }
        [data-page-builder-preview] [contenteditable="true"]:focus { outline: 2px solid #18b7a5; background: rgba(24,183,165,.08); }
        .pb-layer-drop-active { height: 20px !important; border-color: #18b7a5 !important; background: rgba(24,183,165,.18) !important; }
        .pb-block-badge { position: absolute; inset-block-start: -10px; inset-inline-start: 8px; z-index: 30; display: none; align-items: center; gap: .3rem; border-radius: 4px; background: #18b7a5; padding: 2px 6px; color: #fff; font-size: 9px; font-weight: 800; pointer-events: none; }
        /* Layer-row actions stay hidden until the row is hovered/selected … */
        .pb-layer-action { opacity: 0; transition: opacity .15s ease; }
        .pb-layer-row:hover .pb-layer-action, .pb-layer-row.pb-layer-active .pb-layer-action { opacity: 1; }
        /* … but a touch device never hovers: reveal them there, otherwise the
           rename / move / copy / delete controls are permanently invisible. */
        @media (hover: none), (pointer: coarse) { .pb-layer-action { opacity: 1; } }
        .pb-block-tools { position: absolute; inset-block-start: -13px; inset-inline-end: 8px; z-index: 31; display: none; gap: 2px; border: 1px solid #e2e8f0; border-radius: 6px; background: #fff; padding: 2px; box-shadow: 0 4px 12px rgba(15,23,42,.12); }
        .pb-block:hover > .pb-block-badge, .pb-block-selected > .pb-block-badge,
        .pb-block:hover > .pb-block-tools, .pb-block-selected > .pb-block-tools { display: flex; }
        .pb-block-tools button { display: grid; place-items: center; width: 22px; height: 22px; border-radius: 4px; background: #f8fafc; color: #475569; font-size: 9px; }
        .pb-block-tools button:hover { background: #ccfbf1; color: #0f766e; }
        .pb-block-tools .pb-block-delete { background: #e11d48; color: #fff; }
        .dark .pb-dropzone { border-color: rgba(94,234,212,.45); background: rgba(24,183,165,.06); color: #5eead4; }
        .dark .pb-dropzone-help { color: #64748b; }
        .dark .pb-block-tools { border-color: #334155; background: #0f172a; box-shadow: 0 4px 12px rgba(0,0,0,.4); }
        .dark .pb-block-tools button { background: #1e293b; color: #cbd5e1; }
        [data-page-builder-preview] [id*="trustseal"],
        [data-page-builder-preview] [class*="trustseal"],
        [data-page-builder-preview] [class*="trust-seal"],
        [data-page-builder-preview] iframe[src*="trustseal"] { display: none !important; }
    </style>
</head>
<body x-data="{ darkMode: document.documentElement.classList.contains('dark'), toggleTheme(){ this.darkMode = ! this.darkMode; localStorage.setItem('theme', this.darkMode ? 'dark' : 'light'); } }"
      x-init="$watch('darkMode', v => document.documentElement.classList.toggle('dark', v))"
      :class="darkMode ? 'dark bg-slate-950' : 'bg-slate-50'"
      style="font-family: {{ app(\Elearnac\PageBuilder\Services\FontRegistry::class)->stack(null) }}">
    @if (config('page-builder.editor.component'))
        <div class="hidden" aria-hidden="true">
            <x-dynamic-component :component="config('page-builder.editor.component')"
                                 id="pb-editor-bootstrap"
                                 name="page_builder_bootstrap"
                                 :isFileUpload="false"
                                 :menuBar="false"
                                 :toolbar="config('page-builder.editor.toolbar')" />
        </div>
    @endif
    {{ $slot }}
    @if (config('page-builder.file_manager.component'))
        @php
            $fileManagerComponent = config('page-builder.file_manager.component');
            $fileManagerSettings = [
                'name' => config('page-builder.file_manager.name'),
                'title' => 'انتخاب تصویر از مدارک سایت',
                'fileTypes' => config('page-builder.file_manager.file_types'),
                'multipleSelect' => true,
                'streamUpload' => true,
                'showTrigger' => false,
            ];
        @endphp
        <div class="pb-global-file-manager" style="height: 0; overflow: hidden">
            @livewire($fileManagerComponent, $fileManagerSettings)
        </div>
    @endif
    @if (class_exists(\Masmerise\Toaster\ToasterHub::class))
        <x-toaster-hub/>
    @endif
    @foreach ((array) ($pbAssets['scripts'] ?? []) as $pbScript)
        <script src="{{ \Illuminate\Support\Str::startsWith((string) $pbScript, ['http://', 'https://', '//', '/']) ? $pbScript : asset($pbScript) }}"></script>
    @endforeach
    @if ($pbHlsJs = $pbAsset('hls_js'))
        <script src="{{ $pbHlsJs }}"></script>
    @endif
    @if ($pbSwiperJs = $pbAsset('swiper_js'))
        <script src="{{ $pbSwiperJs }}"></script>
    @endif
    @include('page-builder::components.partials.product-slider-runtime')
    @include('page-builder::components.partials.interactions-runtime')
    <script data-page-builder-echo-stub>
        if (! window.Echo) {
            const channel = { listen: () => channel, stopListening: () => channel, notification: () => channel, whisper: () => channel };
            window.Echo = {
                socketId: () => null,
                channel: () => channel,
                private: () => channel,
                encryptedPrivate: () => channel,
                join: () => channel,
                leave: () => channel,
                listen: () => channel,
            };
        }
    </script>
    @livewireScripts
    @include('page-builder::layouts.partials.self-heal')
    @if (! empty($pbAssets['filepond_js']))
        @php
            $filepondScript = public_path((string) $pbAssets['filepond_js']);
            $filepondVersion = is_file($filepondScript) ? filemtime($filepondScript) : 1;
        @endphp
        @if (! empty($pbAssets['filepond_css']))
            <link rel="stylesheet" href="{{ asset($pbAssets['filepond_css']) }}?v={{ $filepondVersion }}">
        @endif
        <script type="module" src="{{ asset($pbAssets['filepond_js']) }}?v={{ $filepondVersion }}" data-navigate-once defer data-navigate-track></script>
    @endif
    <script data-page-builder-shortcuts>
        (() => {
            if (window.__pageBuilderShortcuts) return;
            window.__pageBuilderShortcuts = true;

            const component = () => {
                const root = document.querySelector('[data-page-builder-builder][wire\\:id]');
                return root && window.Livewire ? window.Livewire.find(root.getAttribute('wire:id')) : null;
            };
            const selectedPath = () => document.querySelector('.pb-block-selected[data-pb-path]')?.dataset.pbPath ?? null;
            const isEditing = (target) => !! target?.closest?.('input, textarea, select, [contenteditable="true"]');
            const emit = (name, detail) => window.dispatchEvent(new CustomEvent(name, { detail }));

            document.addEventListener('keydown', (event) => {
                if (! document.querySelector('[data-page-builder-builder]')) return;
                const wire = component();
                if (! wire) return;

                const key = event.key.toLowerCase();
                const modifier = event.ctrlKey || event.metaKey;

                if (modifier && key === 's') {
                    event.preventDefault();
                    wire.call('save');
                    return;
                }
                if (modifier && key === 'k') {
                    event.preventDefault();
                    emit('pb-open-add', {});
                    setTimeout(() => document.getElementById('pb-element-search')?.focus(), 150);
                    return;
                }
                if (modifier && key === 'z') {
                    event.preventDefault();
                    wire.call(event.shiftKey ? 'redo' : 'undo');
                    return;
                }
                if (modifier && key === 'y') {
                    event.preventDefault();
                    wire.call('redo');
                    return;
                }
                if (key === 'escape') {
                    // An open preview overlay (multi-select dropdown, date picker) closes
                    // itself; the block must stay selected while it does.
                    if (document.querySelector('[data-pb-overlay="1"]')) return;
                    wire.call('deselect');
                    return;
                }
                // While a preview overlay is open (dropdown, date picker, story
                // viewer) delete/backspace, arrows and duplicate must not touch
                // the document. The modifier shortcuts above stay available.
                if (document.querySelector('[data-pb-overlay="1"]')) return;

                if (isEditing(event.target)) return;

                const path = selectedPath();
                if (modifier && key === 'd' && path) {
                    event.preventDefault();
                    emit('pb-duplicate', { path });
                    return;
                }
                if ((key === 'delete' || key === 'backspace') && path) {
                    event.preventDefault();
                    emit('pb-remove', { path });
                    return;
                }
                if (key === 'arrowdown' || key === 'arrowup') {
                    event.preventDefault();
                    wire.call('selectRelative', key === 'arrowdown' ? 1 : -1);
                }
            });
        })();
    </script>
    <script data-page-builder-free-drag>
        (() => {
            if (window.__pageBuilderFreeDrag) return;
            window.__pageBuilderFreeDrag = true;

            const LIMIT = 5000;
            const THRESHOLD = 4;
            const clamp = (value) => Math.max(-LIMIT, Math.min(LIMIT, value));
            const round = (value) => Math.round(value * 100) / 100;
            // Structural UI, form controls and swipeable media keep their own
            // gesture. Everything else — headings, text, images, buttons, links —
            // drags its element as soon as the pointer moves.
            const KEEP_GESTURE = 'input, textarea, select, .pb-block-tools, .pb-block-badge, .pb-dropzone, .pb-free-canvas-drop, .pb-free-resize, [data-pb-resize], [data-pb-no-drag], iframe, .swiper';
            let dragging = false;
            let suppressClick = false;

            // A native text/image drag cancels the pointer stream after a few
            // pixels, which would kill the move; the browser never gets one.
            document.addEventListener('dragstart', (event) => {
                const frame = event.target.closest?.('.pb-free-item[data-pb-path]');
                if (! frame || ! frame.closest('[data-page-builder-preview]')) return;
                if (event.target.closest?.('[data-pb-path]') !== frame) return;
                event.preventDefault();
            }, true);

            document.addEventListener('click', (event) => {
                if (! suppressClick) return;
                suppressClick = false;
                event.preventDefault();
                event.stopPropagation();
            }, true);

            document.addEventListener('pointerdown', (event) => {
                if (event.button !== 0 || dragging || window.__pageBuilderFreeGesture) return;
                const frame = event.target.closest?.('.pb-free-item[data-pb-path]');
                if (! frame || ! frame.closest('[data-page-builder-preview]')) return;
                // A press on a nested block keeps that block's own behaviour
                // (reorder drag, inline editing); only the free element itself
                // is dragged here.
                const pressedBlock = event.target.closest?.('[data-pb-path]');
                if (pressedBlock !== frame) return;
                if (event.target.closest?.(KEEP_GESTURE)) return;

                const board = frame.closest('.pb-free-canvas');
                if (! board) return;

                // Editable text keeps its native caret (a click must still start
                // inline editing); everything else cancels the default so a press
                // becomes a clean drag with no selection and no image drag.
                if (! event.target.closest?.('[contenteditable="true"]')) event.preventDefault();

                const rect = board.getBoundingClientRect();
                const rtl = getComputedStyle(board).direction === 'rtl';
                const unit = frame.dataset.pbCanvasUnit === 'px' ? 'px' : '%';
                const startX = parseFloat(frame.dataset.pbCanvasX || '0') || 0;
                const startY = parseFloat(frame.dataset.pbCanvasY || '0') || 0;
                const pointerX = event.clientX;
                const pointerY = event.clientY;
                const point = { x: startX, y: startY };
                let engaged = false;

                dragging = true;

                const label = (number) => number + (unit === '%' ? '٪' : 'px');

                const engage = () => {
                    engaged = true;
                    window.getSelection()?.removeAllRanges();
                    document.body.classList.add('pb-free-dragging-active');
                    frame.classList.add('pb-free-moving');
                };

                const onMove = (moveEvent) => {
                    const dx = moveEvent.clientX - pointerX;
                    const dy = moveEvent.clientY - pointerY;
                    // A press stays a plain click until the pointer really moves;
                    // only then does the element start following the cursor.
                    if (! engaged) {
                        if (Math.abs(dx) < THRESHOLD && Math.abs(dy) < THRESHOLD) return;
                        engage();
                    }
                    moveEvent.preventDefault();

                    // inset-inline-start is the right edge in RTL, so the pointer
                    // delta flips sign there — moving right must return to the start.
                    const inline = rtl ? -dx : dx;
                    point.x = round(clamp(unit === '%' ? startX + inline / (rect.width || 1) * 100 : startX + inline));
                    point.y = round(clamp(unit === '%' ? startY + dy / (rect.height || 1) * 100 : startY + dy));

                    frame.style.insetInlineStart = point.x + unit;
                    frame.style.top = point.y + unit;
                    frame.dataset.pbCanvasX = point.x;
                    frame.dataset.pbCanvasY = point.y;
                    frame.dataset.pbDragLabel = 'X ' + label(point.x) + ' · Y ' + label(point.y);
                };

                const onFinish = () => {
                    window.removeEventListener('pointermove', onMove);
                    window.removeEventListener('pointerup', onFinish);
                    window.removeEventListener('pointercancel', onFinish);
                    document.body.classList.remove('pb-free-dragging-active');
                    frame.classList.remove('pb-free-moving');
                    dragging = false;

                    if (! engaged) {
                        // A plain press is a normal click: the frame's own click
                        // handler selects the element (click survives a canceled
                        // pointerdown), so nothing is dispatched here.
                        return;
                    }

                    window.getSelection()?.removeAllRanges();
                    suppressClick = true;
                    window.setTimeout(() => { suppressClick = false; }, 0);
                    window.dispatchEvent(new CustomEvent('pb-free-move', {
                        detail: { path: frame.dataset.pbPath, x: point.x, y: point.y, unit },
                    }));
                };

                window.addEventListener('pointermove', onMove);
                window.addEventListener('pointerup', onFinish);
                window.addEventListener('pointercancel', onFinish);
            });
        })();
    </script>
    <script data-page-builder-free-resize>
        (() => {
            if (window.__pageBuilderFreeResize) return;
            window.__pageBuilderFreeResize = true;

            const MAX = 5000;
            const MIN = 1;
            const THRESHOLD = 3;
            const clamp = (value) => Math.max(MIN, Math.min(MAX, value));
            const round = (value) => Math.round(value * 100) / 100;

            // The three grips live on the child's own edges. Pressing one starts
            // a resize; the move gesture above ignores them (KEEP_GESTURE).
            document.addEventListener('pointerdown', (event) => {
                if (event.button !== 0 || window.__pageBuilderFreeGesture) return;

                const grip = event.target.closest?.('[data-pb-resize]');
                if (!grip) return;

                const frame = grip.closest?.('.pb-free-item[data-pb-path]');
                if (!frame || !frame.closest('[data-page-builder-preview]')) return;

                const board = frame.closest('.pb-free-canvas');
                if (!board) return;

                event.preventDefault();
                event.stopPropagation();

                const mode = grip.getAttribute('data-pb-resize'); // w | h | both
                const rtl = getComputedStyle(board).direction === 'rtl';
                const unit = frame.dataset.pbCanvasUnit === 'px' ? 'px' : '%';
                const boardRect = board.getBoundingClientRect();
                const frameRect = frame.getBoundingClientRect();
                const pointerX = event.clientX;
                const pointerY = event.clientY;

                // A child still on "auto" starts from the box it has right now,
                // expressed in the unit the element already uses.
                const auto = (px, boardPx) => (unit === '%' ? (boardPx ? px / boardPx * 100 : 0) : px);
                const storedW = parseFloat(frame.dataset.pbCanvasW || '0') || 0;
                const storedH = parseFloat(frame.dataset.pbCanvasH || '0') || 0;
                const startW = storedW > 0 ? storedW : round(auto(frameRect.width, boardRect.width));
                const startH = storedH > 0 ? storedH : round(auto(frameRect.height, boardRect.height));
                const box = { width: startW, height: startH };
                let engaged = false;

                window.__pageBuilderFreeGesture = true;
                document.body.classList.add('pb-free-dragging-active');
                frame.classList.add('pb-free-resizing');

                const label = (number) => number + (unit === '%' ? '٪' : 'px');
                const paint = () => {
                    frame.style.width = box.width + unit;
                    frame.style.height = box.height + unit;
                    frame.dataset.pbCanvasW = box.width;
                    frame.dataset.pbCanvasH = box.height;
                    frame.dataset.pbDragLabel = 'W ' + label(box.width) + ' · H ' + label(box.height);
                };

                const onMove = (moveEvent) => {
                    const dx = moveEvent.clientX - pointerX;
                    const dy = moveEvent.clientY - pointerY;
                    if (! engaged) {
                        if (Math.abs(dx) < THRESHOLD && Math.abs(dy) < THRESHOLD) return;
                        engaged = true;
                        window.getSelection()?.removeAllRanges();
                    }
                    moveEvent.preventDefault();

                    // The inline axis flips in RTL: dragging the end-grip left
                    // must widen the box there exactly as it does in LTR.
                    const inline = rtl ? -dx : dx;
                    if (mode !== 'h') {
                        box.width = round(clamp(unit === '%' ? startW + inline / (boardRect.width || 1) * 100 : startW + inline));
                    }
                    if (mode !== 'w') {
                        box.height = round(clamp(unit === '%' ? startH + dy / (boardRect.height || 1) * 100 : startH + dy));
                    }
                    paint();
                };

                const onFinish = () => {
                    window.removeEventListener('pointermove', onMove);
                    window.removeEventListener('pointerup', onFinish);
                    window.removeEventListener('pointercancel', onFinish);
                    window.__pageBuilderFreeGesture = false;
                    document.body.classList.remove('pb-free-dragging-active');
                    frame.classList.remove('pb-free-resizing');

                    if (! engaged) return;

                    window.getSelection()?.removeAllRanges();
                    frame.removeAttribute('data-pb-drag-label');
                    window.dispatchEvent(new CustomEvent('pb-free-resize', {
                        detail: { path: frame.dataset.pbPath, width: box.width, height: box.height },
                    }));
                };

                window.addEventListener('pointermove', onMove);
                window.addEventListener('pointerup', onFinish);
                window.addEventListener('pointercancel', onFinish);
            });
        })();
    </script>
    <script data-page-builder-file-manager data-navigate-once>
        window.addEventListener('pb-open-file-manager', function () {
            const host = document.querySelector('.pb-global-file-manager');
            const root = host ? host.querySelector('[wire\\:id]') : null;
            if (! root || ! window.Livewire) {
                return;
            }
            window.Livewire.find(root.getAttribute('wire:id')).openFileModal();
        });
    </script>
    @stack('scripts')
</body>
</html>
