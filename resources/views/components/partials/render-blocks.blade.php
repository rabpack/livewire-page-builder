@foreach ($blocks as $block)
    @php($blockType = (string) ($block['type'] ?? ''))
    @if ($blockType === '' || $registry->get($blockType) === null)
        {{-- A block whose element no longer exists must not break the whole page. --}}
        @continue
    @endif
    {{-- pb-block carries the shared CSS-variable defaults so helper classes (pb-card,
         pb-title, ...) resolve identically to the builder preview. --}}
    @php($fullWidth = (string) ($block['settings']['width_mode'] ?? 'container') === 'full')
    <div class="pb-block {{ $fullWidth ? 'pb-block-full' : '' }} {{ \Elearnac\PageBuilder\Support\StructuralClasses::itemClasses((string) ($block['type'] ?? ''), (array) ($block['settings'] ?? [])) }}" data-pb-path="{{ (string) $loop->index }}">
        @livewire('page-builder.component.'.$blockType, $registry->mountProps($blockType, [
            'settings' => $block['settings'],
            'children' => $block['children'] ?? [],
            'editable' => false,
            'path' => (string) $loop->index,
        ]), key('render-'.$loop->index.'-'.$blockType))
    </div>
@endforeach
