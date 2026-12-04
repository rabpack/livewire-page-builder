@php
    // Free canvas: every child is absolutely positioned, so the board itself is
    // only a styled relative box with an admin-defined height. It has no content
    // fields of its own — the shared visual controls are the whole appearance.
    $boardHeight = max(120, min(4000, (int) $setting('height', 480)));
    $boardClasses = trim(app(\Elearnac\PageBuilder\Support\TailwindCatalog::class)->classes($settings));
    $childCount = is_array($children ?? null) ? count($children) : 0;
@endphp
<div class="pb-free-canvas-shell {{ $editable ? 'pb-free-canvas-shell-editable' : '' }}"
     data-pb-free-canvas-shell
     @if ($editable)
         ondragover="event.preventDefault();event.currentTarget.classList.add('pb-drop-active')"
         ondragleave="if (! event.currentTarget.contains(event.relatedTarget)) { event.currentTarget.classList.remove('pb-drop-active'); }"
         ondrop="event.preventDefault();event.stopPropagation();event.currentTarget.classList.remove('pb-drop-active');const shell=event.currentTarget;const board=shell.querySelector('.pb-free-canvas');const rect=board.getBoundingClientRect();const rtl=getComputedStyle(board).direction==='rtl';const x=rtl?rect.right-event.clientX:event.clientX-rect.left;const y=event.clientY-rect.top;window.dispatchEvent(new CustomEvent('pb-drop',{detail:{type:event.dataTransfer.getData('text/plain'),index:{{ $childCount }},parent:'{{ $path }}',position:{unit:'%',x:Math.round(x/rect.width*1000)/10,y:Math.round(y/rect.height*1000)/10}}}))"
     @endif>
    <div class="pb-free-canvas {{ $boardClasses }}"
         data-pb-free-canvas
         data-pb-canvas-path="{{ $path }}"
         style="position:relative;min-height:{{ $boardHeight }}px">
        @if ($editable && $childCount === 0)
            <div style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:.3rem;text-align:center;font-size:11px;font-weight:700;color:#0d9488;pointer-events:none">
                <i class="far fa-square-plus" style="font-size:18px"></i>
                <span>المان را از پنل کنار بکشید و در هر نقطه — حتی بیرون از کادر بوم — رها کنید</span>
            </div>
        @endif
        @include('page-builder::components.partials.children', [
            'children' => $children,
            'path' => $path,
            'editable' => $editable,
            'freeBoard' => true,
        ])
    </div>
    @if ($editable)
        <div class="pb-free-canvas-drop">
            @include('page-builder::builder.partials.drop-zone', [
                'parent' => $path,
                'index' => $childCount,
                'compact' => true,
                'hint' => 'افزودن المان به بوم',
                'position' => ['unit' => '%', 'x' => 0, 'y' => 0],
            ])
        </div>
    @endif
</div>
