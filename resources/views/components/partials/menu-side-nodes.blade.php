@foreach ($nodes as $index => $node)
    @php
        // A stable key per node, e.g. "0-2-1", so Alpine can tell which
        // submenu is open without the markup carrying indexes twice.
        $key = $keyPrefix === '' ? (string) $index : $keyPrefix.'-'.$index;
        $kids = (array) ($node['children'] ?? []);
        $isOpen = $accordion
            ? "openKeys.includes('".$key."')"
            : "! closedKeys.includes('".$key."')";
        $toggle = $accordion
            ? "openKeys = openKeys[0] === '{$key}' ? [] : ['{$key}']"
            : "closedKeys = closedKeys.includes('{$key}') ? closedKeys.filter(k => k !== '{$key}') : closedKeys.concat('{$key}')";
    @endphp
    <li class="pb-menu-node" :aria-expanded="{{ $isOpen }} ? 'true' : 'false'">
        <a class="pb-menu-item"
           href="{{ $editable ? '#' : $node['url'] }}"
           @if ($kids !== [])
               @click.prevent="{{ $toggle }}"
           @elseif ($editable)
               @click.prevent="void 0"
           @endif>
            @if ($showIcons && $node['icon'] !== '')<i class="{{ $node['icon'] }}"></i>@endif
            {{ $node['label'] }}
            @if ($kids !== [])<i class="far fa-chevron-left pb-menu-chevron"></i>@endif
        </a>

        @if ($kids !== [])
            {{-- A real <ul>, not a <div>: nested <li> only stay valid inside a
                 list, and browsers otherwise re-parent them out of the menu. --}}
            <ul class="pb-menu-children" x-show="{{ $isOpen }}" x-cloak>
                @include('page-builder::components.partials.menu-side-nodes', [
                    'nodes' => $kids,
                    'keyPrefix' => $key,
                    'accordion' => $accordion,
                    'showIcons' => $showIcons,
                    'editable' => $editable,
                ])
            </ul>
        @endif
    </li>
@endforeach
