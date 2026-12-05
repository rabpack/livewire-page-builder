@php
    $catalog = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class);
    $tree = app(\Elearnac\PageBuilder\Services\MenuSource::class)->tree($settings);
    $showIcons = (bool) $setting('show_icons', true);
    $scopeClass = 'pb-menu-blade-'.substr(md5((string) $path), 0, 10);
    $css = app(\Elearnac\PageBuilder\Services\MenuStyle::class)->css('.'.$scopeClass, $settings, 'mega');
    $classes = trim('pb-menu pb-menu-mega '.$catalog->classes($settings));
    $href = static fn (array $node): string => $editable ? '#' : (string) $node['url'];
@endphp
<div class="{{ $classes }} {{ $scopeClass }}" style="{{ $style }}" data-pb-menu="mega">
    <style>{!! $css !!}</style>

    @if ($tree === [])
        @if ($editable)
            <p class="pb-menu-empty">منویی ساخته نشده است. «منبع آیتمها» را روی دستهبندیها بگذارید یا آیتم دستی بسازید؛ هر آیتم بالایی یک ستون میشود.</p>
        @endif
    @else
        <div class="pb-mega-cols">
            @foreach ($tree as $node)
                @php($kids = (array) ($node['children'] ?? []))
                <div class="pb-mega-col">
                    <a class="pb-menu-item pb-mega-heading" href="{{ $href($node) }}">
                        @if ($showIcons && $node['icon'] !== '')<i class="{{ $node['icon'] }}"></i>@endif
                        <span class="pb-menu-label">{{ $node['label'] }}</span>
                    </a>
                    @if ($kids !== [])
                        @include('page-builder::components.partials.menu-rows', ['rows' => $kids, 'showIcons' => $showIcons])
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
