@php
    $definition = $components[$block['type']] ?? [];
    $label = trim((string) ($block['label'] ?? '')) ?: ($definition['label'] ?? $block['type']);
    $icon = $definition['icon'] ?? 'far fa-cube';
    $isSelected = $selected === $path;
    $visible = ! ($block['hidden'] ?? false) && data_get($block, 'devices.'.$device, true);
    $gridZone = $gridZone ?? false;
    $gridStyle = $gridZone ? app(\Elearnac\PageBuilder\Services\ResponsiveSettings::class)->childVariables($block['settings']) : '';
    // A free-canvas child is the absolute element itself: its frame carries the
    // point so the preview matches the published page exactly, and the pointer
    // drag reads the same numbers from the data attributes.
    $canvasStyle = $canvasStyle ?? '';
    $canvasPosition = $canvasPosition ?? null;
    // Livewire re-uses the DOM the client already has for a child component
    // whose key did not change — it never re-renders it with the new props.
    // The key therefore has to describe the WHOLE subtree: the element's own
    // settings plus every child below it. That way adding, removing, moving or
    // editing anything inside this element rebuilds exactly this element (and
    // nothing else on the page), which is what keeps a container such as the
    // tab panels showing the block that was just dropped into it.
    $contentSignature = md5(json_encode($block, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE));
    // Structural widgets (row/column) carry their grid classes on the frame:
    // the frame is the actual grid item of the parent row.
    $structural = \Elearnac\PageBuilder\Support\StructuralClasses::itemClasses((string) $block['type'], (array) ($block['settings'] ?? []));
    // The frame is also where the element's public identity lives, so the id
    // and the custom classes behave exactly like on the published page.
    $identity = \Elearnac\PageBuilder\Support\ElementAttributes::of((array) ($block['settings'] ?? []));
    $identityAttrs = \Elearnac\PageBuilder\Support\ElementAttributes::attributes((array) ($block['settings'] ?? []));
    // Grid parents (rows, slotted columns) hang their insert strips on the
    // frame edges instead of laying out drop zones as extra grid cells.
    $edgeAfter = $parentIsGrid ?? false ? $index + 1 : null;
    $edgeBefore = $parentIsGrid ?? false ? $edgeBeforeIndex ?? null : null;
@endphp
<div class="pb-block group pb-grid-frame {{ $gridZone ? 'pb-grid-child' : '' }} {{ is_array($canvasPosition) ? 'pb-free-item' : '' }} {{ $visible ? '' : 'pb-block-hidden' }} {{ $structural }} {{ $identity['class'] }}"{!! $identityAttrs !!}
     x-data="{ selected: {{ $isSelected ? 'true' : 'false' }} }"
     :class="selected && 'pb-block-selected'"
     @pb-select.window="selected = $event.detail.path === '{{ $path }}'"
     @pb-selected.window="selected = $event.detail.path === '{{ $path }}'"
     data-pb-path="{{ $path }}"
     @if (is_array($canvasPosition))
         data-pb-canvas-unit="{{ $canvasPosition['unit'] }}"
         data-pb-canvas-x="{{ $canvasPosition['x'] }}"
         data-pb-canvas-y="{{ $canvasPosition['y'] }}"
         data-pb-canvas-w="{{ $canvasPosition['width'] }}"
         data-pb-canvas-h="{{ $canvasPosition['height'] }}"
         draggable="false"
     @else
         draggable="true"
         ondragstart="event.stopPropagation();event.dataTransfer.setData('text/plain','move:{{ $path }}');event.dataTransfer.effectAllowed='move'"
     @endif
     style="{{ trim($gridStyle.' '.$canvasStyle) }}"
     @click.stop="window.dispatchEvent(new CustomEvent('pb-select',{detail:{path:'{{ $path }}'}}))">
    @if ($edgeBefore !== null)
        @include('page-builder::builder.partials.drop-zone', ['parent' => $parent, 'index' => $edgeBefore, 'edge' => true, 'edgeStart' => true, 'compact' => false, 'gridZone' => false])
    @endif
    @if ($edgeAfter !== null)
        @include('page-builder::builder.partials.drop-zone', ['parent' => $parent, 'index' => $edgeAfter, 'edge' => true, 'compact' => false, 'gridZone' => false])
    @endif
    @if (is_array($canvasPosition))
        <div class="pb-free-handle" title="برای جابه‌جایی بکشید">
            <i class="far fa-up-down-left-right"></i><span>جابه‌جایی</span>
        </div>
        {{-- Resize grips: the same pointer gesture as the move handle, but it
             changes the child's own box instead of its point. --}}
        <div class="pb-free-resize">
            <span class="pb-free-resize-x" data-pb-resize="w" title="کشیدن برای تغییر عرض"></span>
            <span class="pb-free-resize-y" data-pb-resize="h" title="کشیدن برای تغییر ارتفاع"></span>
            <span class="pb-free-resize-corner" data-pb-resize="both" title="کشیدن برای تغییر عرض و ارتفاع"></span>
        </div>
    @endif
    <div class="pb-block-badge">
        <i class="{{ $icon }}"></i><span>{{ $label }}</span>
    </div>
    <div class="pb-block-tools">
        <button type="button" title="جابهجایی به بالا" onclick="event.stopPropagation();window.dispatchEvent(new CustomEvent('pb-move',{detail:{path:'{{ $path }}',direction:-1}}))"><i class="far fa-arrow-up"></i></button>
        <button type="button" title="جابهجایی به پایین" onclick="event.stopPropagation();window.dispatchEvent(new CustomEvent('pb-move',{detail:{path:'{{ $path }}',direction:1}}))"><i class="far fa-arrow-down"></i></button>
        <button type="button" title="کپی المان" onclick="event.stopPropagation();window.dispatchEvent(new CustomEvent('pb-duplicate',{detail:{path:'{{ $path }}'}}))"><i class="far fa-copy"></i></button>
        <button type="button" title="حذف المان" class="pb-block-delete" onclick="event.stopPropagation();window.dispatchEvent(new CustomEvent('pb-remove',{detail:{path:'{{ $path }}'}}))"><i class="far fa-trash-alt"></i></button>
    </div>
    {{-- The key below is the subtree signature computed above. It must NOT hold
         a save counter: that changed on every keystroke and rebuilt the whole
         preview (every child remounted, every image reloaded), which the owner
         felt as the page refreshing itself on each change. --}}
    @livewire('page-builder.component.'.$block['type'], app(\Elearnac\PageBuilder\ComponentRegistry::class)->mountProps($block['type'], [
        'settings' => array_merge((array) ($block['settings'] ?? []), ['page_id' => $pageId ?? null]),
        'children' => $block['children'] ?? [],
        'editable' => true,
        'path' => $path,
        'selectedPath' => $selected,
        'device' => $device,
    ]), key('pb-'.$path.'-'.$block['type'].'-'.$contentSignature))
</div>
