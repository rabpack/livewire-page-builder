@php
    $catalog = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class);
    // $settingsPath is a Livewire binding path like `document.0.settings.styles`.
    $relativePath = str_starts_with($settingsPath, 'document.') ? substr($settingsPath, 9) : $settingsPath;
    $items = (array) (
        data_get($document, $relativePath)
        ?? data_get(['document' => $document], $settingsPath)
        ?? data_get($document, $settingsPath)
        ?? []
    );

    // flat Persian options for every select
    $propertyOptions = [];
    foreach ($catalog->properties() as $propertyKey => $property) {
        $propertyOptions[] = ['value' => $propertyKey, 'label' => $property['label'], 'group' => $property['group']];
    }

    $breakpointOptions = [
        ['value' => '', 'label' => 'همه اندازهها', 'group' => ''],
        ['value' => 'sm', 'label' => 'موبایل (۶۴۰)', 'group' => ''],
        ['value' => 'md', 'label' => 'تبلت (۷۶۸)', 'group' => ''],
        ['value' => 'lg', 'label' => 'دسکتاپ (۱۰۲۴)', 'group' => ''],
        ['value' => 'xl', 'label' => 'بزرگ (۱۲۸۰)', 'group' => ''],
        ['value' => '2xl', 'label' => 'خیلی بزرگ (۱۵۳۶)', 'group' => ''],
    ];

    $unitOptions = [['value' => '', 'label' => 'واحد', 'group' => '']];
    foreach ($catalog->units() as $unit) {
        $unitOptions[] = ['value' => $unit, 'label' => $unit, 'group' => ''];
    }
@endphp

<div class="space-y-2">
    <p class="rounded-lg bg-brand-50 px-2.5 py-2 text-[11px] leading-5 text-brand-800 dark:bg-brand-500/10 dark:text-brand-200">
        <i class="far fa-magic me-1"></i>
        بدون نیاز به برنامه‌نویسی هستید. در هر فهرست <b>جستجو</b> کنید، از گزینهها انتخاب کنید یا عدد دلخواه وارد کنید؛ اندازه صفحه و حالت تاریک را جداگانه تنظیم کنید. هیچ کلاسی لازم نیست.
    </p>

    @forelse ($items as $index => $item)
        @php
            $itemPath = $settingsPath.'.'.$index;
            $propertyKey = (string) ($item['property'] ?? '');
            $property = $propertyKey === '' ? null : $catalog->property($propertyKey);
            $kind = $property['kind'] ?? 'scale';
            $options = $propertyKey === '' ? [] : $catalog->options($propertyKey);
            $currentValue = (string) ($item['value'] ?? '');
            $valueIsPreset = (string) ($item['unit'] ?? '') === '' && collect($options)->contains(fn ($o) => (string) $o['value'] === $currentValue);
        @endphp

        <div class="space-y-1.5 rounded-xl border border-slate-200 bg-slate-50 p-2.5 dark:border-slate-700 dark:bg-slate-900/60">
            {{-- ویژگی --}}
            <div class="flex items-start gap-1.5">
                <div class="min-w-0 flex-1">
                    @include('page-builder::builder.partials.pb-searchable-select', [
                        'wireChange' => "setStyleProperty('".$selected."', ".$index.", \$event.target.value)",
                        'value' => $propertyKey,
                        'options' => $propertyOptions,
                        'placeholder' => '— انتخاب ویژگی —',
                        'searchPlaceholder' => 'جستجو در ویژگیها...',
                    ])
                </div>
                <button type="button" wire:click="removeStyleItem('{{ $selected }}', {{ $index }})"
                        title="حذف این ویژگی" aria-label="حذف این ویگی"
                        class="mt-1 grid size-8 shrink-0 place-items-center rounded-lg border border-slate-200 bg-white text-rose-500 hover:border-rose-300 hover:text-rose-600 dark:border-slate-700 dark:bg-slate-950">
                    <i class="far fa-trash-alt text-[11px]"></i>
                </button>
            </div>

            @if ($propertyKey !== '')
                {{-- مقدار بصری --}}
                @if ($kind === 'keyword')
                    @include('page-builder::builder.partials.pb-searchable-select', [
                        'wireChange' => "setStylePreset('".$selected."', ".$index.", \$event.target.value)",
                        'value' => $currentValue,
                        'options' => $options,
                        'placeholder' => '— انتخاب —',
                        'searchPlaceholder' => 'جستجو...',
                    ])

                @elseif ($kind === 'color')
                    <div class="flex items-center gap-1.5">
                        <input type="color" title="انتخاب رنگ" aria-label="انتخاب رنگ"
                               value="{{ $currentValue !== '' ? $currentValue : '#000000' }}"
                               wire:change="setStylePreset('{{ $selected }}', {{ $index }}, $event.target.value)"
                               class="size-9 cursor-pointer rounded-md border border-slate-200 bg-transparent p-0.5 dark:border-slate-700">
                        <div class="min-w-0 flex-1">
                            @include('page-builder::builder.partials.pb-searchable-select', [
                                'wireChange' => "setStylePreset('".$selected."', ".$index.", \$event.target.value)",
                                'value' => $currentValue,
                                'options' => $options,
                                'placeholder' => '— انتخاب رنگ —',
                                'searchPlaceholder' => 'جستجو در رنگها...',
                            ])
                        </div>
                    </div>

                @else
                    @include('page-builder::builder.partials.pb-searchable-select', [
                        'wireChange' => "setStylePreset('".$selected."', ".$index.", \$event.target.value)",
                        'value' => $valueIsPreset ? $currentValue : '',
                        'options' => $options,
                        'placeholder' => '— مقدار دلخواه (عدد + واحد) —',
                        'searchPlaceholder' => 'جستجو...',
                    ])

                    @unless ($valueIsPreset)
                        <div class="flex items-center gap-1.5">
                            <input type="number" step="any" placeholder="مقدار، مثلاً 1200" title="مقدار دلخواه"
                                   value="{{ is_numeric($currentValue) ? $currentValue : '' }}"
                                   wire:model.live="{{ $itemPath }}.value"
                                   class="min-w-0 flex-1 rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-xs outline-none focus:border-brand-400 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                            @include('page-builder::builder.partials.pb-searchable-select', [
                                'wireModel' => $itemPath.'.unit',
                                'value' => (string) ($item['unit'] ?? ''),
                                'options' => $unitOptions,
                                'placeholder' => 'واحد',
                                'searchPlaceholder' => 'جستجو...',
                                'inputClass' => 'rounded-lg border border-slate-200 bg-white px-1.5 py-1.5 text-xs outline-none focus:border-brand-400 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100',
                            ])
                        </div>
                    @endunless
                @endif

                <div class="flex items-start gap-1.5">
                    <div class="min-w-0 flex-1">
                        @include('page-builder::builder.partials.pb-searchable-select', [
                            'wireModel' => $itemPath.'.breakpoint',
                            'value' => (string) ($item['breakpoint'] ?? ''),
                            'options' => $breakpointOptions,
                            'placeholder' => 'همه اندازهها',
                            'searchPlaceholder' => 'جستجو...',
                        ])
                    </div>
                    <label class="flex shrink-0 cursor-pointer items-center gap-1 rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-[11px] text-slate-600 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-300" title="این تنظیم فقط در حالت تاریک اعمال شود">
                        <input type="checkbox" wire:model.live="{{ $itemPath }}.dark" class="accent-brand-500">
                        حالت تاریک
                    </label>
                </div>
            @endif
        </div>
    @empty
        <p class="rounded-lg border border-dashed border-slate-200 px-2 py-3 text-center text-[11px] text-slate-400 dark:border-slate-700">هنوز تنظیمی اضافه نشده است.</p>
    @endforelse

    <button type="button" wire:click="addStyleItem('{{ $selected }}')"
            class="w-full rounded-lg border border-brand-300 bg-brand-50 px-2 py-2 text-[11px] font-bold text-brand-700 hover:bg-brand-100 dark:border-brand-500/40 dark:bg-brand-500/10 dark:text-brand-300">
        <i class="far fa-plus ms-1"></i>افزودن تنظیم
    </button>
</div>
