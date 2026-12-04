@php
    $settingsPath = $settingsPath ?? 'document.'.$selected.'.settings.'.$key;
    $readPath = str_starts_with($settingsPath, 'document.') ? substr($settingsPath, 9) : $settingsPath;
    $rules = (array) data_get($document, $readPath, []);

    // The layer navigator already knows how to name every block of this page
    // (custom label → title/heading → element name), so the target list reuses
    // it instead of inventing a second naming scheme.
    $targets = [];
    $collectTargets = function (array $nodes) use (&$collectTargets, &$targets, $document): void {
        foreach ($nodes as $node) {
            $block = (array) data_get($document, (string) $node['path'], []);
            $id = \Elearnac\PageBuilder\Support\ElementAttributes::id((array) ($block['settings'] ?? []));
            $value = $id !== '' ? '#'.$id : (string) $node['path'];
            $targets[$value] = $node['label'].($id !== '' ? ' (#'.$id.')' : ' — '.$node['path']);

            $collectTargets((array) ($node['children'] ?? []));
        }
    };
    $collectTargets(app(\Elearnac\PageBuilder\Services\LayerNavigator::class)->tree((array) $document));

    $triggers = ['click' => 'با کلیک', 'hover' => 'با هاور ماوس', 'focus' => 'هنگام فوکوس'];
    $actions = [
        'toggle' => 'نمایش / مخفی سازی',
        'show' => 'نمایش دادن',
        'hide' => 'مخفی کردن',
        'toggle-class' => 'افزودن/حذف یک کلاس',
        'scroll' => 'اسکرول تا المان',
        'navigate' => 'رفتن به آدرس',
    ];
@endphp
<div class="space-y-2" data-pb-interactions-editor>
    @forelse ($rules as $index => $rule)
        @php
            $rowIndex = (int) $index;
            $row = is_array($rule) ? $rule : [];
            $trigger = (string) ($row['trigger'] ?? 'click');
            $action = (string) ($row['action'] ?? 'toggle');
            $target = (string) ($row['target'] ?? '');
            if ($action !== 'navigate' && $target !== '' && ! array_key_exists($target, $targets)) {
                $targets[$target] = 'المان حذفشده — '.$target;
            }
        @endphp
        <div class="rounded-lg border border-slate-200 bg-white p-2 dark:border-slate-700 dark:bg-slate-800" data-pb-interaction-row>
            <div class="mb-2 flex items-center justify-between">
                <span class="text-[10px] font-bold text-slate-500">قانون {{ $rowIndex + 1 }}</span>
                <button type="button" wire:click="removeInteraction({{ $rowIndex }})"
                        class="rounded px-1.5 py-0.5 text-[10px] text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-500/10">حذف</button>
            </div>

            <div class="grid grid-cols-2 gap-1.5">
                <div>
                    <label class="mb-1 block text-[10px] font-bold text-slate-500 dark:text-slate-400">هنگام</label>
                    <select wire:model.live="{{ $settingsPath }}.{{ $rowIndex }}.trigger"
                            class="w-full rounded-md border border-slate-200 bg-white px-2 py-1.5 text-[11px] dark:border-slate-700 dark:bg-slate-900">
                        @foreach ($triggers as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-[10px] font-bold text-slate-500 dark:text-slate-400">چه اتفاقی بیفتد</label>
                    <select wire:model.live="{{ $settingsPath }}.{{ $rowIndex }}.action"
                            class="w-full rounded-md border border-slate-200 bg-white px-2 py-1.5 text-[11px] dark:border-slate-700 dark:bg-slate-900">
                        @foreach ($actions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-1.5">
                @if ($action === 'navigate')
                    <label class="mb-1 block text-[10px] font-bold text-slate-500 dark:text-slate-400">آدرس مقصد</label>
                    <input type="text" dir="ltr" wire:model.live.debounce.300ms="{{ $settingsPath }}.{{ $rowIndex }}.target"
                           placeholder="/courses"
                           class="w-full rounded-md border border-slate-200 bg-white px-2 py-1.5 text-[11px] ltr:text-left dark:border-slate-700 dark:bg-slate-900">
                @else
                    <label class="mb-1 block text-[10px] font-bold text-slate-500 dark:text-slate-400">المان هدف</label>
                    <select wire:model.live="{{ $settingsPath }}.{{ $rowIndex }}.target"
                            class="w-full rounded-md border border-slate-200 bg-white px-2 py-1.5 text-[11px] dark:border-slate-700 dark:bg-slate-900">
                        <option value="">— انتخاب المان هدف —</option>
                        @foreach ($targets as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                @endif
            </div>

            @if ($action === 'toggle-class')
                <div class="mt-1.5">
                    <label class="mb-1 block text-[10px] font-bold text-slate-500 dark:text-slate-400">کلاس مورد نظر</label>
                    <input type="text" dir="ltr" wire:model.live.debounce.300ms="{{ $settingsPath }}.{{ $rowIndex }}.class"
                           placeholder="ring-2"
                           class="w-full rounded-md border border-slate-200 bg-white px-2 py-1.5 text-[11px] ltr:text-left dark:border-slate-700 dark:bg-slate-900">
                </div>
            @endif
        </div>
    @empty
        <p class="rounded-lg border border-dashed border-slate-300 p-3 text-center text-[10px] text-slate-400">
            هنوز قانونی ندارید. مثلاً: «با کلیک روی این دکمه، المان فرم نمایان شود».
        </p>
    @endforelse

    <button type="button" wire:click="addInteraction"
            class="flex w-full items-center justify-center gap-1.5 rounded-lg border border-dashed border-brand-400 py-2 text-[11px] font-bold text-brand-600 hover:bg-brand-50 dark:text-brand-300 dark:hover:bg-brand-500/10">
        <i class="far fa-plus text-[10px]"></i> افزودن قانون تعامل
    </button>
</div>
