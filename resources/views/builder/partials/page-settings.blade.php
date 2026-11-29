<div class="space-y-3">
    @include('page-builder::builder.partials.design-device')
    @php($pagePath = fn (string $key): string => ($designDevice ?? 'desktop') === 'desktop' ? 'pageSettings.'.$key : 'pageSettings.responsive.'.($designDevice ?? 'desktop').'.'.$key)
    @php($siteWidth = (int) config('page-builder.site_width', 1200))
    <section class="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-700 dark:bg-slate-800/60">
        <h3 class="mb-2 flex items-center gap-1.5 text-xs font-extrabold text-slate-700 dark:text-slate-200">
            <i class="far fa-layout text-[10px] text-brand-500"></i>الگوهای آماده
        </h3>
        <div class="space-y-2">
            @foreach (config('page-builder.templates', []) as $key => $template)
                <button type="button" wire:click="applyTemplate('{{ $key }}')"
                        class="flex w-full items-center gap-2 rounded-lg border border-slate-200 p-2 text-start transition-colors hover:border-brand-400 hover:bg-brand-50 dark:border-slate-700 dark:hover:bg-brand-500/10">
                    <i class="far fa-th-large text-xs text-brand-500"></i>
                    <span class="min-w-0">
                        <span class="block text-[11px] font-extrabold text-slate-700 dark:text-slate-200">{{ $template['label'] }}</span>
                        <span class="mt-0.5 block text-[10px] text-slate-400">{{ $template['description'] }}</span>
                    </span>
                </button>
            @endforeach
        </div>
        @error('template')<p class="mt-2 text-[10px] text-rose-600">{{ $message }}</p>@enderror
    </section>

    <section class="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-700 dark:bg-slate-800/60">
        <h3 class="mb-2 flex items-center gap-1.5 text-xs font-extrabold text-slate-700 dark:text-slate-200">
            <i class="far fa-copy text-[10px] text-brand-500"></i>کپی و چسباندن المان
        </h3>
        <div class="flex gap-2">
            <button type="button" wire:click="copyBlock" class="flex-1 rounded-lg border border-slate-200 py-2 text-[11px] font-bold hover:border-brand-400 dark:border-slate-700">کپی المان</button>
            <button type="button" wire:click="pasteBlock" class="flex-1 rounded-lg border border-slate-200 py-2 text-[11px] font-bold hover:border-brand-400 dark:border-slate-700">چسباندن</button>
        </div>
        @error('clipboard')<p class="mt-2 text-[10px] text-rose-600">{{ $message }}</p>@enderror
    </section>

    <section class="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-700 dark:bg-slate-800/60">
        <h3 class="mb-2 flex items-center gap-1.5 text-xs font-extrabold text-slate-700 dark:text-slate-200">
            <i class="far fa-file-export text-[10px] text-brand-500"></i>انتقال صفحه
        </h3>
        <div class="flex gap-2">
            <button type="button" wire:click="prepareExport" class="flex-1 rounded-lg border border-slate-200 py-2 text-[11px] font-bold hover:border-brand-400 dark:border-slate-700">صادر کردن JSON</button>
            <button type="button" wire:click="importDocument" class="flex-1 rounded-lg border border-slate-200 py-2 text-[11px] font-bold hover:border-brand-400 dark:border-slate-700">وارد کردن JSON</button>
        </div>
        <p class="mt-1.5 text-[10px] text-slate-400">ساختار صفحه را میتوانید ذخیره یا در صفحه دیگری بازگردانی کنید.</p>
        <textarea wire:model="exportText" rows="3" readonly class="mt-2 w-full rounded-lg border border-slate-200 bg-slate-50 p-2 text-[10px] dark:border-slate-700 dark:bg-slate-950" dir="ltr" placeholder="پس از صادر کردن، محتوای صفحه اینجا نمایش داده میشود."></textarea>
        <textarea wire:model="importText" rows="3" class="mt-2 w-full rounded-lg border border-slate-200 bg-slate-50 p-2 text-[10px] dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100" dir="ltr" placeholder="محتوای JSON صفحه را اینجا بچسبانید."></textarea>
        @error('importText')<p class="mt-2 text-[10px] text-rose-600">{{ $message }}</p>@enderror
    </section>

    <section class="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-700 dark:bg-slate-800/60">
        <h3 class="mb-3 flex items-center gap-1.5 text-xs font-extrabold text-slate-700 dark:text-slate-200">
            <i class="far fa-palette text-[10px] text-brand-500"></i>طرح صفحه
        </h3>
        <div class="space-y-2.5">
            <div>
                <label class="mb-1 flex items-center gap-1.5 text-[11px] font-bold text-slate-600 dark:text-slate-300"><i class="far fa-font text-[10px] text-brand-500"></i>فونت صفحه</label>
                <select wire:model.live="{{ $pagePath('font') }}" class="h-9 w-full rounded-lg border border-slate-200 bg-slate-50 px-2 text-xs dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                    @foreach ($fonts as $fontKey => $fontLabel)<option value="{{ $fontKey }}">{{ $fontLabel }}</option>@endforeach
                </select>
                <p class="mt-1 text-[10px] text-slate-400">فونت پیشفرض تمام المانهایی که فونت جداگانی ندارند.</p>
            </div>

            @foreach ([
                ['background', 'پسزمینه صفحه', 'far fa-fill-drip'],
                ['background_dark', 'پسزمینه حالت تاریک', 'far fa-moon'],
                ['text', 'رنگ متن', 'far fa-text-height'],
                ['text_dark', 'رنگ متن حالت تاریک', 'far fa-font'],
                ['accent', 'رنگ اصلی', 'far fa-highlighter'],
            ] as $colorSetting)
                <div>
                    <label class="mb-1 flex items-center gap-1.5 text-[11px] font-bold text-slate-600 dark:text-slate-300">
                        <i class="{{ $colorSetting[2] }} text-[10px] text-brand-500"></i>{{ $colorSetting[1] }}
                    </label>
                    <div class="flex items-center gap-2">
                        <input type="color" wire:model.live="{{ $pagePath($colorSetting[0]) }}" class="size-9 cursor-pointer rounded-md border border-slate-200 bg-transparent p-0.5 dark:border-slate-700">
                        <input type="text" dir="ltr" wire:model.live="{{ $pagePath($colorSetting[0]) }}" class="h-9 flex-1 rounded-lg border border-slate-200 bg-slate-50 px-2 text-xs dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                    </div>
                </div>
            @endforeach

            <div>
                <label class="mb-1 flex items-center gap-1.5 text-[11px] font-bold text-slate-600 dark:text-slate-300">
                    <i class="far fa-arrows-alt-h text-[10px] text-brand-500"></i>عرض صفحه
                </label>
                <select wire:model.live="pageSettings.container_mode" class="h-9 w-full rounded-lg border border-slate-200 bg-slate-50 px-2 text-xs dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                    <option value="site">عرض پیشفرض سایت ({{ number_format($siteWidth) }} پیکسل)</option>
                    <option value="custom">عرض سفارشی (خودم تعیین می‌کنم)</option>
                </select>
                <p class="mt-1 text-[10px] leading-4 text-slate-400">همه المان‌ها به‌طور پیشفرض از این عرض استفاده می‌کنند؛ برای هر المان می‌توانید «تمام عرض» را انتخاب کنید.</p>
            </div>

            @if (($pageSettings['container_mode'] ?? 'site') === 'custom')
                @php($widthUnitPath = substr($pagePath('container_unit'), strlen('pageSettings.')))
                @php($widthUnits = \Elearnac\PageBuilder\Support\PageWidth::UNITS)
                @php($baseUnit = strtolower(trim((string) data_get($pageSettings, 'container_unit', \Elearnac\PageBuilder\Support\PageWidth::DEFAULT_UNIT))))
                @php($baseUnit = in_array($baseUnit, $widthUnits, true) ? $baseUnit : \Elearnac\PageBuilder\Support\PageWidth::DEFAULT_UNIT)
                @php($widthUnit = strtolower(trim((string) data_get($pageSettings, $widthUnitPath, $baseUnit))))
                @php($widthUnit = in_array($widthUnit, $widthUnits, true) ? $widthUnit : $baseUnit)
                @php($widthPlaceholder = data_get($pageSettings, 'container_width', \Elearnac\PageBuilder\Support\PageWidth::DEFAULT_VALUE))
                @php([$widthMin, $widthMax] = \Elearnac\PageBuilder\Support\PageWidth::limits($widthUnit))
                <div>
                    <label class="mb-1 flex items-center gap-1.5 text-[11px] font-bold text-slate-600 dark:text-slate-300">
                        <i class="far fa-arrows-alt-h text-[10px] text-brand-500"></i>عرض سفارشی این دستگاه
                    </label>
                    <div class="flex items-center gap-1.5">
                        <input type="number" min="{{ $widthMin }}" max="{{ $widthMax }}" step="any" inputmode="decimal" dir="ltr" autocomplete="off" placeholder="{{ $widthPlaceholder }}"
                               aria-label="عرض سفارشی" wire:model.live.debounce.500ms="{{ $pagePath('container_width') }}"
                               class="h-9 min-w-0 flex-1 rounded-lg border border-slate-200 bg-slate-50 px-2 text-start text-xs dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                        <select aria-label="واحد عرض" wire:model.live="{{ $pagePath('container_unit') }}"
                                class="h-9 w-24 shrink-0 rounded-lg border border-slate-200 bg-slate-50 px-1.5 text-xs dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                            @foreach ($widthUnits as $unit)
                                <option value="{{ $unit }}" @selected($widthUnit === $unit)>{{ $unit }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error($pagePath('container_width'))<p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>@enderror
                    @error($pagePath('container_unit'))<p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>@enderror
                    <p class="mt-1 text-[10px] leading-4 text-slate-400">محدوده مجاز برای واحد انتخاب‌شده: {{ $widthMin }} تا {{ $widthMax }}.</p>
                    @if (($designDevice ?? 'desktop') === 'desktop')
                        <p class="mt-1 text-[10px] leading-4 text-slate-400">این عرض برای همه دستگاه‌ها استفاده می‌شود، مگر اینکه برای دستگاهی مقدار جدا بگذارید.</p>
                    @else
                        <p class="mt-1 text-[10px] leading-4 text-slate-400">اگر خالی بماند، عرض صفحه ({{ $widthPlaceholder }}{{ $baseUnit }}) برای این دستگاه استفاده می‌شود.</p>
                    @endif
                </div>
            @endif

            @php($radiusSetting = ['radius', 'گردی پیشفرض (پیکسل)', 'far fa-square', 0, 48])
            <div>
                <label class="mb-1 flex items-center gap-1.5 text-[11px] font-bold text-slate-600 dark:text-slate-300">
                    <i class="{{ $radiusSetting[2] }} text-[10px] text-brand-500"></i>{{ $radiusSetting[1] }}
                </label>
                <div class="flex items-center gap-2">
                    <input type="range" min="{{ $radiusSetting[3] }}" max="{{ $radiusSetting[4] }}" wire:model.live="{{ $pagePath($radiusSetting[0]) }}" class="h-1.5 flex-1 accent-brand-500">
                    <input type="number" min="{{ $radiusSetting[3] }}" max="{{ $radiusSetting[4] }}" wire:model.live="{{ $pagePath($radiusSetting[0]) }}" class="h-8 w-20 rounded-lg border border-slate-200 bg-slate-50 px-1.5 text-center text-xs dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                </div>
            </div>

            <p class="px-1 text-[10px] leading-4 text-slate-400">هدر و فوتر واقعی سایت در این صفحه نمایش داده شوند یا نه.</p>
            @foreach (['site_header' => ['نمایش هدر سایت', 'far fa-window-maximize'], 'site_footer' => ['نمایش فوتر سایت', 'far fa-window-minimize']] as $key => $toggle)
                <label class="flex cursor-pointer items-center justify-between rounded-lg border border-slate-200 px-2 py-1.5 text-[11px] font-bold text-slate-600 dark:border-slate-700 dark:text-slate-300">
                    <span class="flex items-center gap-1.5"><i class="{{ $toggle[1] }} text-[10px] text-brand-500"></i>{{ $toggle[0] }}</span>
                    <input type="checkbox" class="size-4 accent-brand-500" wire:model.live="pageSettings.{{ $key }}">
                </label>
            @endforeach
        </div>
    </section>

    <section class="rounded-xl border border-brand-200 bg-brand-50/40 p-3 dark:border-brand-500/30 dark:bg-brand-500/5">
        <h3 class="mb-2 flex items-center gap-1.5 text-xs font-extrabold text-brand-700 dark:text-brand-300">
            <i class="far fa-palette text-[10px]"></i>توکنهای طراحی سراسری
        </h3>
        <p class="mb-3 text-[10px] leading-4 text-slate-500 dark:text-slate-400">هر توکن را یکبار تعریف کنید؛ تمام المانهایی که از آن استفاده میکنند بهصورت خودکار بروز میشوند.</p>
        @foreach (\Elearnac\PageBuilder\Support\DesignTokens::TYPES as $tokenType => $tokenLabel)
            <div class="mb-3">
                <div class="mb-1.5 flex items-center justify-between">
                    <h4 class="text-[11px] font-extrabold text-slate-700 dark:text-slate-200">{{ $tokenLabel }}</h4>
                    <button type="button" wire:click="addToken('{{ $tokenType }}')" class="rounded border border-brand-300 bg-white px-1.5 py-0.5 text-[9px] font-bold text-brand-600 hover:bg-brand-50 dark:border-brand-500/40 dark:bg-slate-800 dark:text-brand-300">+ توکن</button>
                </div>
                <div class="space-y-1">
                    @forelse ($designTokens[$tokenType] ?? [] as $tokenId => $token)
                        <div class="flex items-center gap-1 rounded-lg border border-slate-200 bg-white p-1 dark:border-slate-700 dark:bg-slate-800">
                            @if ($tokenType === 'color')
                                <input type="color" value="{{ preg_match('/^#[0-9a-fA-F]{3,8}$/', $token['value']) ? $token['value'] : '#000000' }}"
                                       wire:change="setTokenValue('{{ $tokenType }}', '{{ $tokenId }}', 'value', $event.target.value)"
                                       class="size-6 shrink-0 cursor-pointer rounded border border-slate-200 p-0.5 dark:border-slate-700">
                            @endif
                            <input type="text" value="{{ $token['label'] }}"
                                   wire:input.debounce.300ms="setTokenValue('{{ $tokenType }}', '{{ $tokenId }}', 'label', $event.target.value)"
                                   class="min-w-0 flex-1 rounded border border-slate-200 px-1.5 py-1 text-[10px] dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                            <input type="text" dir="ltr" value="{{ $token['value'] }}"
                                   wire:input.debounce.300ms="setTokenValue('{{ $tokenType }}', '{{ $tokenId }}', 'value', $event.target.value)"
                                   class="w-20 rounded border border-slate-200 px-1.5 py-1 text-[10px] dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                            <button type="button" wire:click="removeToken('{{ $tokenType }}', '{{ $tokenId }}')" title="حذف توکن"
                                    class="shrink-0 px-1 text-xs text-rose-500 hover:text-rose-700">×</button>
                        </div>
                    @empty
                        <p class="rounded border border-dashed border-slate-300 p-2 text-center text-[9px] text-slate-400">توکنی تعریف نشده است.</p>
                    @endforelse
                </div>
            </div>
        @endforeach
        <code class="block rounded bg-slate-900 p-2 text-[9px] leading-4 text-emerald-300" dir="ltr">var(--pb-token-color-brand)</code>
    </section>

    <a href="{{ route('page-builder.submissions') }}" class="flex items-center justify-center gap-1.5 rounded-lg border border-brand-200 bg-brand-50 px-3 py-2 text-[11px] font-bold text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/10 dark:text-brand-300">
        <i class="far fa-inbox text-[10px]"></i>مشاهده پیامهای فرمها
    </a>
    <button type="button" wire:click="clearPage" class="flex w-full items-center justify-center gap-1.5 rounded-lg border border-rose-200 px-3 py-2 text-xs font-bold text-rose-600 hover:bg-rose-50 dark:border-rose-500/30">
        <i class="far fa-trash-alt text-[10px]"></i>پاک کردن پیشنویس
    </button>
</div>
