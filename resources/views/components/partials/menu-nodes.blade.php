@php
    /**
     * Accordion tree used by «منوی عمودی». One Alpine root on the element
     * owns every key, so opening a branch can close its siblings when the
     * accordion switch is on. Keys are document paths — stable, unique and
     * readable in the generated markup. Indentation comes from the scoped
     * CSS, so only the level counter decides the list class.
     */
    $nodes = $nodes ?? [];
    $level = $level ?? 0;
    $parentKey = $parentKey ?? 'root';
    $showIcons = $showIcons ?? true;
    $href = $href ?? static fn (array $node): string => $editable ? '#' : (string) $node['url'];
    // The open/close animation the owner picked; '' = «بدون انیمیشن».
    $transition = $transition ?? '';
    // The caller decides how the child list starts (the accordion binds its
    // x-show here), so exactly ONE <ul> is rendered per level — a wrapper ul
    // would double the indent of every branch below it.
    $ulAttributes = trim((string) ($ulAttributes ?? ''));
@endphp
<ul class="{{ $level === 0 ? 'pb-menu-list' : 'pb-menu-children' }}"{!! $ulAttributes !!}>
    @foreach ($nodes as $index => $node)
        @php
            $kids = (array) ($node['children'] ?? []);
            $nodeKey = $parentKey.'.'.$index;
        @endphp
        <li class="pb-menu-node">
            <a class="pb-menu-item" href="{{ $href($node) }}"
                @if ($kids !== []) @click.prevent="toggle('{{ $nodeKey }}')" :aria-expanded="isOpen('{{ $nodeKey }}') ? 'true' : 'false'" @endif>
                @if ($showIcons && $node['icon'] !== '')<i class="{{ $node['icon'] }}"></i>@endif
                <span class="pb-menu-label">{{ $node['label'] }}</span>
                @if ($kids !== [])<i class="far fa-chevron-down pb-menu-chevron"></i>@endif
            </a>
            @if ($kids !== [])
                @include('page-builder::components.partials.menu-nodes', [
                    'nodes' => $kids,
                    'level' => $level + 1,
                    'parentKey' => $nodeKey,
                    'ulAttributes' => ' x-show="isOpen(\''.$nodeKey.'\')" x-cloak'.$transition,
                ])
            @endif
        </li>
    @endforeach
</ul>
