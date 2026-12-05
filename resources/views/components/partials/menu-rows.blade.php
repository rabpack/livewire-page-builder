@php
    /**
     * Always-expanded nested rows. Two callers share it:
     *  - the bar's panel, as the fallback when no child element is attached;
     *  - the mega menu, where every depth-0 row is a column's link list.
     * Indentation comes from the scoped CSS, so the recursion carries no
     * level counter.
     */
    $rows = $rows ?? [];
    $showIcons = $showIcons ?? true;
    $href = $href ?? static fn (array $node): string => $editable ? '#' : (string) $node['url'];
@endphp
<ul class="pb-menu-rows">
    @foreach ($rows as $node)
        @php($kids = (array) ($node['children'] ?? []))
        <li class="pb-menu-node">
            <a class="pb-menu-item" href="{{ $href($node) }}">
                @if ($showIcons && $node['icon'] !== '')<i class="{{ $node['icon'] }}"></i>@endif
                <span class="pb-menu-label">{{ $node['label'] }}</span>
            </a>
            @if ($kids !== [])
                @include('page-builder::components.partials.menu-rows', ['rows' => $kids])
            @endif
        </li>
    @endforeach
</ul>
