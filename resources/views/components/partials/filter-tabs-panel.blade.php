@php
    /**
     * پنل محتوای یک تب — the children of ONE tab, in the builder as editable
     * frames with their own drop strips, on the published page as plain
     * blocks. A child belongs to this panel through its own `settings.tab`,
     * so the grouping is derived here and never stored twice.
     *
     * The insert point of a new child is the slot right after this panel's
     * last child (or the end of the whole list when the panel is empty):
     * position only decides the order inside the panel, `settings.tab` is
     * what actually places it.
     */
    $group = [];
    $last = null;
    foreach ($children as $childIndex => $child) {
        if (! is_array($child) || ! isset($child['type'])) {
            continue;
        }
        if ((int) data_get($child, 'settings.tab', 0) !== $tabIndex) {
            continue;
        }
        $group[] = $childIndex;
        $last = $childIndex;
    }

    $insertAt = $last === null ? count($children) : $last + 1;
    $childrenPath = $path === '' ? '' : $path.'.children';
@endphp
@if ($editable)
    @include('page-builder::builder.partials.drop-zone', [
        'parent' => $path,
        'index' => $insertAt,
        'compact' => false,
        'tab' => $tabIndex,
        'hint' => 'المانهای تب «'.$label.'» را اینجا رها کنید',
    ])
@endif
@foreach ($group as $childIndex)
    @php $childPath = $childrenPath.'.'.$childIndex; @endphp
    @if ($editable)
        @include('page-builder::builder.partials.block-frame', [
            'block' => $children[$childIndex],
            'path' => $childPath,
            'parent' => $path,
            'index' => $childIndex,
            'parentIsGrid' => false,
            'edgeBeforeIndex' => null,
        ])
        @include('page-builder::builder.partials.drop-zone', [
            'parent' => $path,
            'index' => $childIndex + 1,
            'compact' => true,
            'tab' => $tabIndex,
        ])
    @else
        @php
            $childIdentity = \Elearnac\PageBuilder\Support\ElementAttributes::of((array) ($children[$childIndex]['settings'] ?? []));
            $childAttrs = \Elearnac\PageBuilder\Support\ElementAttributes::attributes((array) ($children[$childIndex]['settings'] ?? []));
        @endphp
        <div class="pb-block {{ $childIdentity['class'] }}"{!! $childAttrs !!} data-pb-path="{{ $childPath }}">
            @livewire('page-builder.component.'.$children[$childIndex]['type'], app(\Elearnac\PageBuilder\ComponentRegistry::class)->mountProps($children[$childIndex]['type'], [
                'settings' => $children[$childIndex]['settings'],
                'children' => $children[$childIndex]['children'] ?? [],
                'editable' => false,
                'path' => $childPath,
                'device' => $device ?? 'desktop',
            ]), key($childPath.'-'.$children[$childIndex]['type']))
        </div>
    @endif
@endforeach
