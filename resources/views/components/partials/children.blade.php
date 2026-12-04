@php
    $childrenPath = $path === '' ? '' : $path.'.children';
    $gridZone = $gridZone ?? false;
    // A free canvas places every child absolutely: its board owns the geometry,
    // so no inter-item drop strip may be rendered in the flow.
    $freeBoard = $freeBoard ?? false;
    // A column configured with several side-by-side slots advertises at least
    // that many drop areas so the empty state already shows the layout.
    $minSlots = max(1, min(12, (int) ($minSlots ?? 1)));
    $parentIsGrid = $parentIsGrid ?? false;
    $emptyDropZones = count($children) === 0 ? $minSlots : 1;
    $freeCanvas = app(\Elearnac\PageBuilder\Support\FreeCanvas::class);
    $fa = fn (int $n): string => strtr((string) $n, ['0' => '\u{06F0}', '1' => '\u{06F1}', '2' => '\u{06F2}', '3' => '\u{06F3}', '4' => '\u{06F4}', '5' => '\u{06F5}', '6' => '\u{06F6}', '7' => '\u{06F7}', '8' => '\u{06F8}', '9' => '\u{06F9}']);
@endphp
@if ($editable && ! $freeBoard)
    @if (count($children) === 0)
        @foreach (range(0, $emptyDropZones - 1) as $slotIndex)
            @if ($emptyDropZones > 1)
                <div class="pb-slot min-w-0">
                    @include('page-builder::builder.partials.drop-zone', [
                        'parent' => $path,
                        'index' => $slotIndex,
                        'compact' => false,
                        'gridZone' => $gridZone,
                        'hint' => 'جایگاه '.$fa($slotIndex + 1),
                    ])
                </div>
            @else
                @include('page-builder::builder.partials.drop-zone', [
                    'parent' => $path,
                    'index' => 0,
                    'compact' => false,
                    'gridZone' => $gridZone,
                    'hint' => 'المان را داخل این المان بکشید',
                ])
            @endif
        @endforeach
    @elseif (! $parentIsGrid)
        @include('page-builder::builder.partials.drop-zone', [
            'parent' => $path,
            'index' => 0,
            'compact' => true,
            'gridZone' => $gridZone,
        ])
    @endif
@endif
@foreach ($children as $index => $child)
    @if (is_array($child) && isset($child['type']) && app(\Elearnac\PageBuilder\ComponentRegistry::class)->get((string) $child['type']) !== null)
        @php
            $childPath = $childrenPath.'.'.$index;
            // Free canvas children carry their own absolute point/layer.
            $canvasStyle = $freeBoard ? $freeCanvas::style((array) ($child['settings'] ?? [])) : '';
            $canvasPosition = $freeBoard ? $freeCanvas::position((array) ($child['settings'] ?? [])) : null;
        @endphp
        @if ($editable)
            @include('page-builder::builder.partials.block-frame', [
                'block' => $child,
                'path' => $childPath,
                'parent' => $path,
                'index' => $index,
                'gridZone' => $gridZone,
                'parentIsGrid' => $parentIsGrid,
                'edgeBeforeIndex' => $index === 0 ? 0 : null,
                'canvasStyle' => $canvasStyle,
                'canvasPosition' => $canvasPosition,
            ])
        @else
            @php
                $childGridStyle = $gridZone ? app(\Elearnac\PageBuilder\Services\ResponsiveSettings::class)->childVariables($child['settings']) : '';
                $childIdentity = \Elearnac\PageBuilder\Support\ElementAttributes::of((array) ($child['settings'] ?? []));
                $childAttrs = \Elearnac\PageBuilder\Support\ElementAttributes::attributes((array) ($child['settings'] ?? []));
            @endphp
    <div class="pb-block {{ $gridZone ? 'pb-grid-child' : '' }} {{ $freeBoard ? 'pb-free-item' : '' }} {{ \Elearnac\PageBuilder\Support\StructuralClasses::itemClasses((string) ($child['type'] ?? ''), (array) ($child['settings'] ?? [])) }} {{ $childIdentity['class'] }}"{!! $childAttrs !!} data-pb-path="{{ $childPath }}" style="{{ trim($childGridStyle.' '.$canvasStyle) }}">
                @livewire('page-builder.component.'.$child['type'], app(\Elearnac\PageBuilder\ComponentRegistry::class)->mountProps($child['type'], [
                    'settings' => $child['settings'],
                    'children' => $child['children'] ?? [],
                    'editable' => false,
                    'path' => $childPath,
                    'device' => $device ?? 'desktop',
                ]), key($childPath.'-'.$child['type']))
            </div>
        @endif
    @endif
    @if ($editable && ! $parentIsGrid && ! $freeBoard)
        @include('page-builder::builder.partials.drop-zone', [
            'parent' => $path,
            'index' => $index + 1,
            'compact' => true,
            'gridZone' => $gridZone,
        ])
    @endif
@endforeach
@if ($editable && ! $freeBoard && count($children) > 0 && count($children) < $minSlots)
    @for ($slotIndex = count($children) + 1; $slotIndex <= $minSlots; $slotIndex++)
        <div class="pb-slot min-w-0">
            @include('page-builder::builder.partials.drop-zone', [
                'parent' => $path,
                'index' => $slotIndex - 1,
                'compact' => false,
                'gridZone' => $gridZone,
                'hint' => 'جایگاه '.$fa($slotIndex),
            ])
        </div>
    @endfor
@endif
