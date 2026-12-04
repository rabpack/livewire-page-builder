@foreach ($blocks as $block)
    @php($blockType = (string) ($block['type'] ?? ''))
    @if ($blockType === '' || $registry->get($blockType) === null)
        {{-- A block whose element no longer exists must not break the whole page. --}}
        @continue
    @endif
    {{-- pb-block carries the shared CSS-variable defaults so helper classes (pb-card,
         pb-title, ...) resolve identically to the builder preview. --}}
    @php($fullWidth = (string) ($block['settings']['width_mode'] ?? 'container') === 'full')
    @php($pageId = isset($page) && is_object($page) ? $page->getKey() : null)
    {{-- The block wrapper is the element's public identity: the id every slider
         arrow can bind to and the extra classes the owner added. --}}
    @php($identity = \Elearnac\PageBuilder\Support\ElementAttributes::of((array) ($block['settings'] ?? [])))
    @php($identityAttrs = \Elearnac\PageBuilder\Support\ElementAttributes::attributes((array) ($block['settings'] ?? [])))
    <div class="pb-block {{ $fullWidth ? 'pb-block-full' : '' }} {{ \Elearnac\PageBuilder\Support\StructuralClasses::itemClasses((string) ($block['type'] ?? ''), (array) ($block['settings'] ?? [])) }} {{ $identity['class'] }}"{!! $identityAttrs !!} data-pb-path="{{ (string) $loop->index }}">
        @livewire('page-builder.component.'.$blockType, $registry->mountProps($blockType, [
            'settings' => array_merge((array) ($block['settings'] ?? []), ['page_id' => $pageId]),
            'children' => $block['children'] ?? [],
            'editable' => false,
            'path' => (string) $loop->index,
        ]), key('render-'.$loop->index.'-'.$blockType))
    </div>
@endforeach
