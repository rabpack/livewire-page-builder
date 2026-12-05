@php
    // wire:model paths are component-relative ("document.…") while $document is
    // the raw block array — strip the prefix for the read, keep it for binds.
    $settingsPath = $settingsPath ?? 'document.'.$selected.'.settings.'.$key;
    $readPath = str_starts_with($settingsPath, 'document.') ? substr($settingsPath, 9) : $settingsPath;
    $items = (array) data_get($document, $readPath, []);
    $canIndent = [\Elearnac\PageBuilder\Support\MenuItems::class, 'canIndent'];
    $canOutdent = [\Elearnac\PageBuilder\Support\MenuItems::class, 'canOutdent'];

    // Only the horizontal bar hangs child elements under its top items, so the
    // per-row picker is offered there and nowhere else.
    $menuItems = \Elearnac\PageBuilder\Support\MenuItems::class;
    $isBar = (string) data_get($document, (string) $selected.'.type') === 'menu';
    $menuChildren = (array) data_get($document, (string) $selected.'.children', []);
    $submenuOptions = $isBar ? $menuItems::submenuOptions($menuChildren) : [];
    $layerNames = app(\Elearnac\PageBuilder\Services\LayerNavigator::class);
    $submenuLabels = [];
    foreach (array_keys($submenuOptions) as $childIndex) {
        $submenuLabels[$childIndex] = $layerNames->labelOf((array) $menuChildren[$childIndex]);
    }
    $submenuKind = ['mega-menu' => 'مگا منو', 'vertical-menu' => 'منوی عمودی'];
    $submenuChoices = [];
    foreach ($submenuOptions as $childIndex => $childType) {
        $childLabel = $submenuLabels[$childIndex];
        $childKind = $submenuKind[$childType] ?? $childType;
        $submenuChoices[] = [
            'value' => $childIndex,
            'text' => ($childIndex + 1).'. '.($childLabel === $childKind ? $childLabel : $childLabel.' — '.$childKind),
        ];
    }
@endphp
<div class="space-y-2" data-pb-menu-items>
    @forelse ($items as $index => $item)
        @php
            $rowIndex = (int) $index;
            $row = is_array($item) ? $item : [];
            $depth = (int) ($row['depth'] ?? 0);
            $indent = $canIndent($items, $rowIndex);
            $outdent = $canOutdent($items, $rowIndex);
        @endphp
        <div class="rounded-lg border border-slate-200 bg-white p-2 dark:border-slate-700 dark:bg-slate-800"
             style="margin-inline-start: {{ $depth * 14 }}px" data-pb-menu-item-row data-depth="{{ $depth }}">
            <div class="mb-2 flex items-center justify-between gap-1">
                <span class="text-[10px] font-bold text-slate-500">آیتم {{ $rowIndex + 1 }}{{ $depth > 0 ? ' — زیرمنوی سطح '.$depth : '' }}</span>
                <span class="flex items-center gap-1">
                    <button type="button" wire:click="outdentMenuItem({{ $rowIndex }})" @disabled(! $outdent)
                            title="برداشتن تورفتگی"
                            class="grid size-6 place-items-center rounded border border-slate-200 text-slate-500 enabled:hover:bg-slate-50 disabled:opacity-30 dark:border-slate-700">
                        <i class="far fa-outdent text-[10px]"></i>
                    </button>
                    <button type="button" wire:click="indentMenuItem({{ $rowIndex }})" @disabled(! $indent)
                            title="تورفتگی — ساخت زیرمنو"
                            class="grid size-6 place-items-center rounded border border-slate-200 text-slate-500 enabled:hover:bg-slate-50 disabled:opacity-30 dark:border-slate-700">
                        <i class="far fa-indent text-[10px]"></i>
                    </button>
                    <button type="button" wire:click="removeMenuItem({{ $rowIndex }})"
                            title="حذف این آیتم"
                            class="grid size-6 place-items-center rounded text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-500/10">
                        <i class="far fa-trash-alt text-[10px]"></i>
                    </button>
                </span>
            </div>

            <label class="mb-1 block text-[10px] font-bold text-slate-500 dark:text-slate-400">عنوان آیتم</label>
            <input type="text" wire:model.live.debounce.300ms="{{ $settingsPath }}.{{ $rowIndex }}.label"
                   placeholder="مثلاً دورههای آموزشی"
                   class="mb-1.5 w-full rounded-md border border-slate-200 bg-white px-2 py-1.5 text-[11px] dark:border-slate-700 dark:bg-slate-900">

            <div class="grid grid-cols-2 gap-1.5">
                <div>
                    <label class="mb-1 block text-[10px] font-bold text-slate-500 dark:text-slate-400">آدرس لینک</label>
                    <input type="text" dir="ltr" wire:model.live.debounce.300ms="{{ $settingsPath }}.{{ $rowIndex }}.url"
                           placeholder="/courses"
                           class="w-full rounded-md border border-slate-200 bg-white px-2 py-1.5 text-[11px] ltr:text-left dark:border-slate-700 dark:bg-slate-900">
                </div>
                <div>
                    <label class="mb-1 block text-[10px] font-bold text-slate-500 dark:text-slate-400">آیکون (اختیاری)</label>
                    <input type="text" dir="ltr" wire:model.live.debounce.300ms="{{ $settingsPath }}.{{ $rowIndex }}.icon"
                           placeholder="far fa-rocket"
                           class="w-full rounded-md border border-slate-200 bg-white px-2 py-1.5 text-[11px] ltr:text-left dark:border-slate-700 dark:bg-slate-900">
                </div>
            </div>

            @if ($isBar && $depth === 0)
                <label class="mb-1 mt-1.5 block text-[10px] font-bold text-slate-500 dark:text-slate-400">زیرمنوی این آیتم</label>
                <select wire:model.live="{{ $settingsPath }}.{{ $rowIndex }}.submenu" data-pb-menu-submenu
                        class="w-full rounded-md border border-slate-200 bg-white px-2 py-1.5 text-[11px] dark:border-slate-700 dark:bg-slate-900">
                    <option value="">بدون زیرمنو — از ردیفهای تورفتار زیر همین آیتم</option>
                    @foreach ($submenuChoices as $choice)
                        <option value="{{ $choice['value'] }}">{{ $choice['text'] }}</option>
                    @endforeach
                </select>
                @if ($submenuOptions === [])
                    <p class="mt-1 text-[10px] leading-5 text-slate-400">برای انتخاب زیرمنو، ابتدا یک «منوی عمودی» یا «مگا منو» را داخل این المان منو بکشید.</p>
                @endif
            @endif
        </div>
    @empty
        <p class="rounded-lg border border-dashed border-slate-300 p-3 text-center text-[10px] text-slate-400">
            هنوز آیتمی ندارید. با دکمه زیر اولین آیتم را بسازید.
        </p>
    @endforelse

    <button type="button" wire:click="addMenuItem"
            class="flex w-full items-center justify-center gap-1.5 rounded-lg border border-dashed border-brand-400 py-2 text-[11px] font-bold text-brand-600 hover:bg-brand-50 dark:text-brand-300 dark:hover:bg-brand-500/10">
        <i class="far fa-plus text-[10px]"></i> افزودن آیتم منو
    </button>
</div>
