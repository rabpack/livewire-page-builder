@foreach ($blocks as $block)
    @php($blockType = (string) ($block['type'] ?? ''))
    @if ($blockType === '' || $registry->get($blockType) === null)
        {{-- A block whose element no longer exists must not break the whole page. --}}
        @continue
    @endif
    <div data-pb-path="{{ (string) $loop->index }}">
        @livewire('page-builder.component.'.$blockType, $registry->mountProps($blockType, [
            'settings' => $block['settings'],
            'children' => $block['children'] ?? [],
            'editable' => false,
            'path' => (string) $loop->index,
        ]), key('render-'.$loop->index.'-'.$blockType))
    </div>
@endforeach
