@php
    // Elementor-style visual styles panel: every Tailwind property is an
    // always-visible, natively-labelled control — no "pick a property" step.
    $catalog = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class);
    // Read path is relative to the document array itself; wire paths (set/clear
    // calls) stay component-relative and are built inside the controls.
    $stylesPath = $selected.'.settings.styles';
    $styles = array_values((array) data_get($document, $stylesPath, []));
    $device = $designDevice ?? 'desktop';
    $deviceBreakpoint = \Elearnac\PageBuilder\Support\TailwindTables::DEVICE_BREAKPOINTS[$device] ?? '';
    $deviceLabel = ['mobile' => 'موبایل', 'tablet' => 'تبلت', 'desktop' => 'دسکتاپ', 'wide' => 'نمایش عریض'][$device] ?? $device;

    $find = function (string $property, bool $dark) use ($styles, $deviceBreakpoint): ?array {
        foreach ($styles as $item) {
            if (($item['property'] ?? '') === $property
                && ($item['breakpoint'] ?? '') === $deviceBreakpoint
                && (bool) ($item['dark'] ?? false) === $dark) {
                return $item;
            }
        }
        return null;
    };
    $unitOptions = ['' => 'توکن', 'px' => 'px', 'rem' => 'rem', 'em' => 'em', '%' => '%', 'vw' => 'vw', 'vh' => 'vh'];
    $scaleUnit = fn (array $definition): string => match ($definition['scale'] ?? '') {
        'opacity', 'filter_percent' => '%',
        'rotate', 'skew', 'hue' => 'deg',
        'font_weight', 'z_index', 'order', 'line', 'scale', 'line_height' => '',
        default => 'px',
    };
    // Declarations stored with breakpoints outside the four device targets
    // (older documents) stay editable as a plain list at the bottom.
    $knownBreakpoints = array_values(\Elearnac\PageBuilder\Support\TailwindTables::DEVICE_BREAKPOINTS);
    $legacy = array_filter($styles, fn (array $item): bool => ($item['breakpoint'] ?? '') !== '' && ! in_array(($item['breakpoint'] ?? ''), $knownBreakpoints, true));
@endphp

<div class="space-y-2">
    <p class="rounded-lg bg-brand-50 px-2.5 py-2 text-[11px] leading-5 text-brand-800 dark:bg-brand-500/10 dark:text-brand-200">
        <i class="far fa-magic me-1"></i>
        تمام تنظیمهای ظاهری همین المان، دسته‌بندی‌شده. مقادیر «{{ $deviceLabel }}» عمداً جدا از اندازههای دیگر ذخیره میشوند و رنگ ماه نشان میدهد کدام تنظیم در حالت تاریک مقدار جداگانه دارد.
    </p>

    @foreach ($catalog->groups() as $group)
        @php
            $groupProperties = collect($catalog->properties())->filter(fn (array $definition): bool => $definition['group'] === $group);
            $activeInGroup = $groupProperties->filter(fn (array $definition, string $key): bool => $find($key, false) !== null || $find($key, true) !== null)->count();
        @endphp
        <details class="group rounded-xl border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-800/60" @if ($activeInGroup > 0) open @endif>
            <summary class="flex cursor-pointer list-none items-center gap-2 px-2.5 py-2 text-[11px] font-extrabold text-slate-700 dark:text-slate-200">
                <i class="far fa-chevron-down text-[9px] text-slate-400 transition-transform group-open:rotate-180"></i>
                {{ $group }}
                @if ($activeInGroup > 0)
                    <span class="rounded-full bg-brand-500 px-1.5 text-[10px] font-bold text-white">{{ $activeInGroup }}</span>
                @endif
            </summary>
            <div class="space-y-1 border-t border-slate-100 p-2 dark:border-slate-700/60">
                @foreach ($groupProperties as $key => $definition)
                    @php
                        $kind = $definition['kind'];
                        $light = $find($key, false);
                        $darkValue = $find($key, true);
                        $lightValue = (string) ($light['value'] ?? '');
                        $darkCurrentValue = (string) ($darkValue['value'] ?? '');
                        $hasAny = $light !== null || $darkValue !== null;
                        $defaultUnit = $scaleUnit($definition);
                        $lightUnit = (string) ($light['unit'] ?? '');
                        $options = $kind !== 'color' ? $catalog->options($key) : [];
                        $call = fn (string $mode): string => "setStyleValue('".$selected."', '".$key."', '".$device."', '".$mode."', ";
                    @endphp
                    <div class="rounded-lg border border-slate-100 bg-slate-50/60 p-1.5 dark:border-slate-700/60 dark:bg-slate-900/40 {{ $hasAny ? 'ring-1 ring-brand-200 dark:ring-brand-500/30' : '' }}">
                        <input type="checkbox" id="dark-{{ $selected }}-{{ $key }}" class="peer sr-only" aria-label="مقدار جداگانه برای حالت تاریک {{ $definition['label'] }}" {{ $darkValue !== null ? 'checked' : '' }}>
                        <div class="flex items-center gap-1.5 peer-checked:text-brand-600 dark:peer-checked:text-brand-300">
                            <span class="min-w-0 flex-1 truncate text-[11px] font-bold text-slate-600 dark:text-slate-300" title="{{ $definition['label'] }}">{{ $definition['label'] }}</span>
                            @if ($hasAny)
                                <span class="size-1.5 rounded-full bg-brand-500"></span>
                            @endif
                            <label for="dark-{{ $selected }}-{{ $key }}"
                                   class="grid size-6 cursor-pointer place-items-center rounded text-slate-400 hover:text-brand-600 peer-checked:[&_.moon]:hidden peer-checked:[&_.sun]:inline-block peer-checked:text-brand-500 dark:hover:text-brand-300"
                                   title="مقدار جداگانه برای حالت تاریک">
                                <i class="moon far fa-moon text-[10px]"></i>
                                <i class="sun far fa-sun text-[10px] hidden"></i>
                            </label>
                            @if ($hasAny)
                                <button type="button" wire:click="clearStyleValue('{{ $selected }}', '{{ $key }}', '{{ $device }}')"
                                        class="grid size-6 cursor-pointer place-items-center rounded text-slate-400 hover:text-rose-600" title="حذف این تنظیم از {{ $deviceLabel }}">
                                    <i class="far fa-undo text-[10px]"></i>
                                </button>
                            @endif
                        </div>

                        {{-- light-mode control --}}
                        <div class="{{ $darkValue !== null ? 'hidden' : '' }} peer-checked:hidden mt-1">
                            @include('page-builder::builder.partials.style-control', [
                                'kind' => $kind, 'definition' => $definition, 'key' => $key,
                                'value' => $lightValue, 'unit' => $lightUnit, 'defaultUnit' => $defaultUnit,
                                'options' => $options, 'mode' => 'light', 'call' => $call,
                                'selected' => $selected, 'device' => $device, 'catalog' => $catalog,
                                'unitOptions' => $unitOptions,
                            ])
                        </div>
                        {{-- dark-mode control --}}
                        <div class="{{ $darkValue !== null ? '' : 'hidden' }} peer-checked:block mt-1 rounded-md bg-slate-950/5 p-1 dark:bg-slate-950/30">
                            @include('page-builder::builder.partials.style-control', [
                                'kind' => $kind, 'definition' => $definition, 'key' => $key,
                                'value' => $darkCurrentValue, 'unit' => (string) ($darkValue['unit'] ?? ''), 'defaultUnit' => $defaultUnit,
                                'options' => $options, 'mode' => 'dark', 'call' => $call,
                                'selected' => $selected, 'device' => $device, 'catalog' => $catalog,
                                'unitOptions' => $unitOptions,
                            ])
                        </div>
                    </div>
                @endforeach
            </div>
        </details>
    @endforeach

    @if (count($legacy) > 0)
        <details class="rounded-xl border border-amber-200 bg-amber-50/60 dark:border-amber-500/30 dark:bg-amber-500/10">
            <summary class="cursor-pointer list-none px-2.5 py-2 text-[11px] font-extrabold text-amber-700 dark:text-amber-300">
                تنظیمهای اندازههای دیگر ({{ count($legacy) }})
            </summary>
            <div class="space-y-1 p-2">
                @foreach ($legacy as $index => $item)
                    @php($realIndex = array_search($item, $styles, true))
                    <div class="flex items-center justify-between gap-2 rounded-md bg-white px-2 py-1 text-[10px] text-slate-600 dark:bg-slate-900 dark:text-slate-300">
                        <span class="truncate">{{ data_get($catalog->property($item['property'] ?? ''), 'label', $item['property']) }} — {{ $item['value'] }}{{ $item['unit'] }} ({{ $item['breakpoint'] }})</span>
                        <button type="button" wire:click="removeStyleItem('{{ $selected }}', {{ $realIndex }})" class="text-rose-500" aria-label="حذف">×</button>
                    </div>
                @endforeach
            </div>
        </details>
    @endif
</div>
