@php
    $compact ??= false;
    $gridZone ??= false;
    $edge ??= false;
    $edgeStart ??= false;
    $hint ??= 'المان را اینجا رها کنید';
    // A free-canvas zone may pass the point the dropped element should take.
    $position ??= null;
    // A tab panel passes the panel index: the child stores it as its own
    // `settings.tab`, which is what keeps it in that panel forever.
    $tab ??= null;
    $tabJson = $tab === null ? '' : ',tab:'.(int) $tab;
    $positionJson = is_array($position)
        ? e(json_encode([
            'unit' => (string) ($position['unit'] ?? '%'),
            'x' => (float) ($position['x'] ?? 0),
            'y' => (float) ($position['y'] ?? 0),
        ], JSON_UNESCAPED_UNICODE))
        : '';
@endphp
<div class="pb-dropzone {{ $edge ? 'pb-dropzone-edge' : '' }} {{ $edgeStart ? 'pb-dropzone-edge-start' : '' }} @if (! $edge) {{ $compact ? 'pb-dropzone-compact' : 'pb-dropzone-large' }} {{ $gridZone ? 'pb-dropzone-grid' : '' }} @endif"
     data-dropzone
     data-path="{{ $parent }}"
     data-index="{{ $index }}"
     ondragover="event.preventDefault();event.stopPropagation()"
     ondragenter="event.stopPropagation();event.currentTarget.classList.add('pb-drop-active')"
     ondragleave="event.stopPropagation();event.currentTarget.classList.remove('pb-drop-active')"
     ondrop="event.preventDefault();event.stopPropagation();event.currentTarget.classList.remove('pb-drop-active');window.dispatchEvent(new CustomEvent('pb-drop',{detail:{type:event.dataTransfer.getData('text/plain'),index:{{ $index }},parent:'{{ $parent }}'@if ($positionJson !== ''),position:{{ $positionJson }}@endif{!! $tabJson !!}}}))"
     {{-- Inside a tab panel the click must not reach the frame's own select
         handler: that would flip the sidebar back to the settings tab and
         close the palette we just opened. Any other drop zone keeps bubbling,
         so clicking an empty column still selects that column. --}}
     @click="{{ $tab !== null ? 'event.stopPropagation();' : '' }}window.dispatchEvent(new CustomEvent('pb-open-add',{detail:{path:'{{ $parent }}',tab:{{ $tab === null ? 'null' : (int) $tab }}}} ))">
    @if ($edge)
        <i class="far fa-grip-lines-vertical text-[9px] text-brand-500 opacity-0 transition-opacity hover:opacity-100"></i>
    @elseif ($compact)
        <span class="pb-dropzone-line"><i class="far fa-plus text-[9px]"></i>{{ $hint }}</span>
    @else
        <span class="pb-dropzone-icon"><i class="far fa-square-plus"></i></span>
        <span class="pb-dropzone-title">{{ $hint }}</span>
        <span class="pb-dropzone-help">المانها را از پنل سمت راست بکشید و اینجا رها کنید</span>
    @endif
</div>
