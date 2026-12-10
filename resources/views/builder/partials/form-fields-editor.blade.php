@php
    $catalogClass = \Elearnac\PageBuilder\Support\FormFieldCatalog::class;
    $formFieldsPath = $selected.'.settings.fields';
    $fields = array_values((array) data_get($document, $formFieldsPath, []));
    $catalog = $catalogClass::groups();
    $bind = 'document.'.$formFieldsPath;

    $input = 'w-full rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-[11px] text-slate-700 outline-none focus:border-brand-400 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100';
    $label = 'mb-1 block text-[10px] font-bold text-slate-500 dark:text-slate-400';
    $toggle = 'inline-flex cursor-pointer items-center gap-1.5 text-[11px] text-slate-600 dark:text-slate-300';
    $action = 'grid size-6 place-items-center rounded-md border border-slate-200 bg-white text-slate-500 transition-colors hover:border-brand-300 hover:text-brand-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300';
@endphp

<div x-data="{ open: null }" @pb-form-field-added.window="open = $event.detail.index" class="space-y-2" data-pb-form-editor>
    <div class="flex items-center justify-between rounded-lg bg-slate-100 px-2.5 py-2 dark:bg-slate-800">
        <span class="text-[11px] font-extrabold text-slate-700 dark:text-slate-200">
            <i class="far fa-stream me-1 text-brand-500"></i>{{ \Elearnac\PageBuilder\Support\LocalizedText::get('page-builder::form-fields.palette_group', 'فیلدهای فرم') }}
        </span>
        <span class="rounded-md bg-white px-2 py-0.5 text-[10px] font-bold text-slate-500 dark:bg-slate-900 dark:text-slate-400">
            {{ \Elearnac\PageBuilder\Support\LocalizedText::get('page-builder::form-fields.fields_count', ':count فیلد', ['count' => number_format(count($fields))]) }}
        </span>
    </div>

    @forelse ($fields as $index => $formField)
        @php
            $type = (string) ($formField['type'] ?? 'text');
            $title = trim((string) ($formField['label'] ?? '')) ?: $catalogClass::label($type);
            $isChoice = in_array($type, ['select', 'multiselect', 'radio', 'checkbox'], true);
            $isText = in_array($type, ['text', 'textarea', 'email', 'password', 'tel', 'url', 'search'], true);
            $isNumber = in_array($type, ['number', 'slider', 'dualslider'], true);
            $isDate = $catalogClass::isDate($type);
            $isUpload = in_array($type, ['file', 'image'], true);
            $isValue = ! in_array($type, ['heading', 'divider', 'honeypot', 'recaptcha'], true);
            $options = array_values((array) ($formField['options'] ?? []));
        @endphp

        <div wire:key="pb-form-field-{{ $index }}" data-pb-form-field="{{ $index }}" data-pb-form-field-type="{{ $type }}" class="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-800/60">
            <div class="flex items-center gap-1.5 px-2 py-1.5">
                <button type="button" @click="open = (open === {{ $index }} ? null : {{ $index }})"
                        class="flex min-w-0 flex-1 items-center gap-1.5 text-start">
                    <span class="grid size-5 shrink-0 place-items-center rounded bg-brand-50 text-[9px] font-bold text-brand-600 dark:bg-brand-500/10 dark:text-brand-300">{{ $index + 1 }}</span>
                    <span class="min-w-0 flex-1 truncate text-[11px] font-bold text-slate-700 dark:text-slate-100">{{ $title }}</span>
                    <span class="shrink-0 rounded bg-slate-100 px-1.5 py-0.5 text-[9px] text-slate-500 dark:bg-slate-900 dark:text-slate-400">{{ $catalogClass::label($type) }}</span>
                    @if (! empty($formField['required']))
                        <span class="shrink-0 text-[10px] font-bold text-rose-500">*</span>
                    @endif
                    <i class="far fa-chevron-down shrink-0 text-[9px] text-slate-400" :class="open === {{ $index }} && 'rotate-180'"></i>
                </button>
                <div class="flex shrink-0 items-center gap-1">
                    <button type="button" wire:click="moveFormField({{ $index }}, -1)" title="بالا" class="{{ $action }}"><i class="far fa-arrow-up text-[9px]"></i></button>
                    <button type="button" wire:click="moveFormField({{ $index }}, 1)" title="پایین" class="{{ $action }}"><i class="far fa-arrow-down text-[9px]"></i></button>
                    <button type="button" wire:click="duplicateFormField({{ $index }})" title="کپی" class="{{ $action }}"><i class="far fa-copy text-[9px]"></i></button>
                    <button type="button" wire:click="removeFormField({{ $index }})" title="حذف" class="grid size-6 place-items-center rounded-md border border-rose-200 bg-rose-50 text-rose-600 transition-colors hover:bg-rose-100 dark:border-rose-500/30 dark:bg-rose-500/10"><i class="far fa-trash-alt text-[9px]"></i></button>
                </div>
            </div>

            <div x-show="open === {{ $index }}" x-cloak class="space-y-2 border-t border-slate-100 p-2 dark:border-slate-700">
                <div class="grid grid-cols-2 gap-2">
                    <div class="col-span-2">
                        <label class="{{ $label }}">نوع فیلد</label>
                        <select data-pb-form-type="{{ $index }}" wire:change="changeFormFieldType({{ $index }}, $event.target.value)" class="{{ $input }}">
                            @foreach ($catalog as $group)
                                <optgroup label="{{ $group['label'] }}">
                                    @foreach ($group['types'] as $typeKey => $typeLabel)
                                        <option value="{{ $typeKey }}" @selected($type === $typeKey)>{{ $typeLabel }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="{{ $label }}">برچسب</label>
                        <input type="text" id="pb-ff-{{ $index }}-label" data-pb-form-label="{{ $index }}" wire:model.live.debounce.400ms="{{ $bind }}.{{ $index }}.label" class="{{ $input }}">
                    </div>
                    <div>
                        <label class="{{ $label }}">نام (کلید داده)</label>
                        <input type="text" dir="ltr" wire:model.live.debounce.400ms="{{ $bind }}.{{ $index }}.name" class="{{ $input }}">
                    </div>
                    @if ($isValue)
                        <div>
                            <label class="{{ $label }}">متن راهنمای داخل کادر</label>
                            <input type="text" wire:model.live.debounce.400ms="{{ $bind }}.{{ $index }}.placeholder" class="{{ $input }}">
                        </div>
                        <div>
                            <label class="{{ $label }}">توضیح زیر فیلد</label>
                            <input type="text" wire:model.live.debounce.400ms="{{ $bind }}.{{ $index }}.help_text" class="{{ $input }}">
                        </div>
                    @endif
                    <div>
                        <label class="{{ $label }}">عرض فیلد</label>
                        <select wire:model.live="{{ $bind }}.{{ $index }}.width" class="{{ $input }}">
                            <option value="full">تمام عرض</option>
                            <option value="half">نصف</option>
                            <option value="third">یک سوم</option>
                            <option value="quarter">یک چهارم</option>
                        </select>
                    </div>
                    @if ($isValue)
                        <div>
                            <label class="{{ $label }}">مقدار پیش‌فرض</label>
                            <input type="text" wire:model.live.debounce.400ms="{{ $bind }}.{{ $index }}.default_value" class="{{ $input }}">
                        </div>
                    @endif
                </div>

                @if ($isValue)
                    <div class="flex flex-wrap gap-x-4 gap-y-1.5">
                        <label class="{{ $toggle }}"><input type="checkbox" wire:model.live="{{ $bind }}.{{ $index }}.required" class="size-3.5 rounded border-slate-300 text-brand-500">اجباری</label>
                        <label class="{{ $toggle }}"><input type="checkbox" wire:model.live="{{ $bind }}.{{ $index }}.disabled" class="size-3.5 rounded border-slate-300 text-brand-500">غیرفعال</label>
                        <label class="{{ $toggle }}"><input type="checkbox" wire:model.live="{{ $bind }}.{{ $index }}.readonly" class="size-3.5 rounded border-slate-300 text-brand-500">فقط خواندنی</label>
                    </div>
                @endif

                @if ($isText)
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="{{ $label }}">حداقل کاراکتر</label>
                            <input type="number" min="0" wire:model.live="{{ $bind }}.{{ $index }}.min_length" class="{{ $input }}">
                        </div>
                        <div>
                            <label class="{{ $label }}">حداکثر کاراکتر</label>
                            <input type="number" min="0" wire:model.live="{{ $bind }}.{{ $index }}.max_length" class="{{ $input }}">
                        </div>
                    </div>
                @endif

                @if ($isNumber)
                    <div class="grid grid-cols-3 gap-2">
                        <div>
                            <label class="{{ $label }}">حداقل مقدار</label>
                            <input type="number" step="any" wire:model.live="{{ $bind }}.{{ $index }}.min_value" class="{{ $input }}">
                        </div>
                        <div>
                            <label class="{{ $label }}">حداکثر مقدار</label>
                            <input type="number" step="any" wire:model.live="{{ $bind }}.{{ $index }}.max_value" class="{{ $input }}">
                        </div>
                        <div>
                            <label class="{{ $label }}">گام (Step)</label>
                            <input type="number" step="any" min="0" wire:model.live="{{ $bind }}.{{ $index }}.step" class="{{ $input }}">
                        </div>
                        <div>
                            <label class="{{ $label }}">پیشوند</label>
                            <input type="text" wire:model.live.debounce.400ms="{{ $bind }}.{{ $index }}.prefix" class="{{ $input }}">
                        </div>
                        <div>
                            <label class="{{ $label }}">پسوند</label>
                            <input type="text" wire:model.live.debounce.400ms="{{ $bind }}.{{ $index }}.suffix" class="{{ $input }}">
                        </div>
                    </div>
                    @if ($type === 'dualslider')
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="{{ $label }}">برچسب حداقل</label>
                                <input type="text" wire:model.live.debounce.400ms="{{ $bind }}.{{ $index }}.dual_min_label" class="{{ $input }}">
                            </div>
                            <div>
                                <label class="{{ $label }}">برچسب حداکثر</label>
                                <input type="text" wire:model.live.debounce.400ms="{{ $bind }}.{{ $index }}.dual_max_label" class="{{ $input }}">
                            </div>
                        </div>
                    @endif
                    @if (in_array($type, ['slider', 'dualslider'], true))
                        <div class="rounded-lg bg-slate-50 p-2 dark:bg-slate-900/40">
                            <p class="mb-1.5 text-[10px] font-extrabold text-slate-600 dark:text-slate-300">ظاهر اسلایدر</p>
                            <div class="grid grid-cols-3 gap-2">
                                <div>
                                    <label class="{{ $label }}">رنگ پر شده</label>
                                    <input type="color" data-pb-form-slider-color="{{ $index }}" wire:model.live="{{ $bind }}.{{ $index }}.slider_color" class="h-8 w-full cursor-pointer rounded-lg border border-slate-200 bg-white p-0.5 dark:border-slate-700 dark:bg-slate-900">
                                </div>
                                <div>
                                    <label class="{{ $label }}">رنگ تراک</label>
                                    <input type="color" wire:model.live="{{ $bind }}.{{ $index }}.slider_track_color" class="h-8 w-full cursor-pointer rounded-lg border border-slate-200 bg-white p-0.5 dark:border-slate-700 dark:bg-slate-900">
                                </div>
                                <div>
                                    <label class="{{ $label }}">ضخامت تراک (px)</label>
                                    <input type="number" min="1" max="30" wire:model.live="{{ $bind }}.{{ $index }}.slider_height" class="{{ $input }}">
                                </div>
                                <div>
                                    <label class="{{ $label }}">اندازه دستگیره (px)</label>
                                    <input type="number" min="6" max="60" wire:model.live="{{ $bind }}.{{ $index }}.slider_thumb_size" class="{{ $input }}">
                                </div>
                                <div>
                                    <label class="{{ $label }}">کادر دستگیره (px)</label>
                                    <input type="number" min="0" max="10" wire:model.live="{{ $bind }}.{{ $index }}.slider_thumb_border" class="{{ $input }}">
                                </div>
                            </div>
                        </div>
                    @endif
                @endif

                @if ($isChoice)
                    <div class="rounded-lg border border-slate-200 p-2 dark:border-slate-700">
                        <div class="mb-1.5 flex items-center justify-between">
                            <span class="text-[10px] font-extrabold text-slate-600 dark:text-slate-300">گزینه‌ها ({{ count($options) }})</span>
                            <button type="button" wire:click="addFormOption({{ $index }})"
                                    class="rounded-md bg-brand-50 px-2 py-1 text-[10px] font-bold text-brand-700 hover:bg-brand-100 dark:bg-brand-500/10 dark:text-brand-300">
                                <i class="far fa-plus me-1 text-[9px]"></i>افزودن گزینه
                            </button>
                        </div>
                        <div class="space-y-1">
                            @foreach ($options as $optionIndex => $option)
                                <div wire:key="pb-form-option-{{ $index }}-{{ $optionIndex }}" data-pb-form-option="{{ $index }}-{{ $optionIndex }}" class="flex items-center gap-1">
                                    <input type="text" wire:model.live.debounce.500ms="{{ $bind }}.{{ $index }}.options.{{ $optionIndex }}.label"
                                           placeholder="نمایش" class="{{ $input }} flex-1">
                                    <input type="text" dir="ltr" wire:model.live.debounce.500ms="{{ $bind }}.{{ $index }}.options.{{ $optionIndex }}.value"
                                           placeholder="value" class="{{ $input }} w-24">
                                    <label class="flex shrink-0 items-center gap-1 text-[9px] text-slate-500" title="پیش‌فرض انتخاب شود">
                                        <input type="checkbox" wire:model.live="{{ $bind }}.{{ $index }}.options.{{ $optionIndex }}.selected" class="size-3 rounded border-slate-300 text-brand-500">
                                    </label>
                                    <button type="button" wire:click="removeFormOption({{ $index }}, {{ $optionIndex }})"
                                            class="grid size-6 shrink-0 place-items-center rounded-md text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-500/10">
                                        <i class="far fa-times text-[9px]"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        @if (in_array($type, ['select', 'multiselect'], true))
                            <label class="{{ $toggle }}"><input type="checkbox" wire:model.live="{{ $bind }}.{{ $index }}.searchable" class="size-3.5 rounded border-slate-300 text-brand-500">قابل جستجو</label>
                            <label class="{{ $toggle }}"><input type="checkbox" wire:model.live="{{ $bind }}.{{ $index }}.allow_clear" class="size-3.5 rounded border-slate-300 text-brand-500">امکان پاک کردن</label>
                        @endif
                        @if ($type === 'multiselect')
                            <div>
                                <label class="{{ $label }}">رنگ پس‌زمینه منو</label>
                                <input type="color" data-pb-form-dropdown-color="{{ $index }}" wire:model.live="{{ $bind }}.{{ $index }}.dropdown_background" class="h-8 w-full cursor-pointer rounded-lg border border-slate-200 bg-white p-0.5 dark:border-slate-700 dark:bg-slate-900">
                            </div>
                            <div>
                                <label class="{{ $label }}">رنگ متن منو</label>
                                <input type="color" wire:model.live="{{ $bind }}.{{ $index }}.dropdown_text_color" class="h-8 w-full cursor-pointer rounded-lg border border-slate-200 bg-white p-0.5 dark:border-slate-700 dark:bg-slate-900">
                            </div>
                            <div>
                                <label class="{{ $label }}">رنگ هاور منو</label>
                                <input type="color" wire:model.live="{{ $bind }}.{{ $index }}.dropdown_hover_color" class="h-8 w-full cursor-pointer rounded-lg border border-slate-200 bg-white p-0.5 dark:border-slate-700 dark:bg-slate-900">
                            </div>
                            <div>
                                <label class="{{ $label }}">حداکثر انتخاب (۰ = بی‌نهایت)</label>
                                <input type="number" min="0" wire:model.live="{{ $bind }}.{{ $index }}.max_selections" class="{{ $input }}">
                            </div>
                        @endif
                        @if (in_array($type, ['radio', 'checkbox'], true))
                            <div>
                                <label class="{{ $label }}">چیدمان گزینه‌ها</label>
                                <select wire:model.live="{{ $bind }}.{{ $index }}.option_layout" class="{{ $input }}">
                                    <option value="vertical">عمودی</option>
                                    <option value="horizontal">افقی</option>
                                    <option value="grid">شبکه‌ای</option>
                                </select>
                            </div>
                            <div>
                                <label class="{{ $label }}">تعداد ستون (شبکه‌ای)</label>
                                <input type="number" min="1" max="6" wire:model.live="{{ $bind }}.{{ $index }}.option_columns" class="{{ $input }}">
                            </div>
                            <div>
                                <label class="{{ $label }}">شکل علامت انتخاب</label>
                                <select wire:model.live="{{ $bind }}.{{ $index }}.choice_shape" class="{{ $input }}">
                                    <option value="native">پیش‌فرض مرورگر</option>
                                    <option value="round">گرد</option>
                                    <option value="square">مربعی</option>
                                </select>
                            </div>
                            <div>
                                <label class="{{ $label }}">اندازه علامت انتخاب</label>
                                <select wire:model.live="{{ $bind }}.{{ $index }}.choice_size" class="{{ $input }}">
                                    <option value="sm">کوچک</option>
                                    <option value="md">متوسط</option>
                                    <option value="lg">بزرگ</option>
                                </select>
                            </div>
                        @endif
                    </div>
                @endif

                @if ($type === 'switch')
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="{{ $label }}">متن حالت روشن</label>
                            <input type="text" wire:model.live.debounce.400ms="{{ $bind }}.{{ $index }}.on_label" class="{{ $input }}">
                        </div>
                        <div>
                            <label class="{{ $label }}">متن حالت خاموش</label>
                            <input type="text" wire:model.live.debounce.400ms="{{ $bind }}.{{ $index }}.off_label" class="{{ $input }}">
                        </div>
                        <div>
                            <label class="{{ $label }}">اندازه</label>
                            <select wire:model.live="{{ $bind }}.{{ $index }}.switch_size" class="{{ $input }}">
                                <option value="sm">کوچک</option>
                                <option value="md">متوسط</option>
                                <option value="lg">بزرگ</option>
                            </select>
                        </div>
                        <div>
                            <label class="{{ $label }}">شکل</label>
                            <select wire:model.live="{{ $bind }}.{{ $index }}.switch_shape" class="{{ $input }}">
                                <option value="pill">قرصی</option>
                                <option value="square">مربعی</option>
                            </select>
                        </div>
                        <div>
                            <label class="{{ $label }}">رنگ فعال</label>
                            <input type="color" wire:model.live="{{ $bind }}.{{ $index }}.switch_color" class="h-8 w-full cursor-pointer rounded-lg border border-slate-200 bg-white p-0.5 dark:border-slate-700 dark:bg-slate-900">
                        </div>
                        <div>
                            <label class="{{ $label }}">رنگ تراک غیرفعال</label>
                            <input type="color" wire:model.live="{{ $bind }}.{{ $index }}.switch_track_color" class="h-8 w-full cursor-pointer rounded-lg border border-slate-200 bg-white p-0.5 dark:border-slate-700 dark:bg-slate-900">
                        </div>
                    </div>
                @endif

                @if ($isDate)
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="{{ $label }}">تقویم</label>
                            <select wire:model.live="{{ $bind }}.{{ $index }}.date_type" class="{{ $input }}">
                                <option value="jalali">شمسی (جلالی)</option>
                                <option value="gregorian">میلادی</option>
                                <option value="hijri">قمری (هجری)</option>
                            </select>
                        </div>
                        <div>
                            <label class="{{ $label }}">حالت انتخاب</label>
                            <select wire:model.live="{{ $bind }}.{{ $index }}.date_mode" class="{{ $input }}">
                                <option value="single">یک تاریخ</option>
                                <option value="range">بازه پیوسته</option>
                                <option value="multiple">چند تاریخ غیرپیوسته</option>
                                <option value="multiple_range">چند بازه</option>
                            </select>
                        </div>
                        <div>
                            <label class="{{ $label }}">از تاریخ</label>
                            <input type="text" dir="ltr" placeholder="2026-01-01" wire:model.live.debounce.500ms="{{ $bind }}.{{ $index }}.min_date" class="{{ $input }}">
                        </div>
                        <div>
                            <label class="{{ $label }}">تا تاریخ</label>
                            <input type="text" dir="ltr" placeholder="2026-12-31" wire:model.live.debounce.500ms="{{ $bind }}.{{ $index }}.max_date" class="{{ $input }}">
                        </div>
                        <div>
                            <label class="{{ $label }}">روزهای غیرفعال (۰=یکشنبه)</label>
                            <input type="text" dir="ltr" placeholder="5,6" wire:model.live.debounce.500ms="{{ $bind }}.{{ $index }}.disabled_days" class="{{ $input }}">
                        </div>
                        <div>
                            <label class="{{ $label }}">فاصله زمانی (دقیقه)</label>
                            <input type="number" min="5" step="5" wire:model.live="{{ $bind }}.{{ $index }}.time_step" class="{{ $input }}">
                        </div>
                        <div>
                            <label class="{{ $label }}">اول هفته</label>
                            <select wire:model.live="{{ $bind }}.{{ $index }}.first_day_of_week" class="{{ $input }}">
                                <option value="6">شنبه</option>
                                <option value="0">یکشنبه</option>
                                <option value="1">دوشنبه</option>
                            </select>
                        </div>
                        <div>
                            <label class="{{ $label }}">جداکننده بازه</label>
                            <input type="text" wire:model.live.debounce.500ms="{{ $bind }}.{{ $index }}.range_separator" class="{{ $input }}">
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-x-4 gap-y-1.5">
                        <label class="{{ $toggle }}"><input type="checkbox" wire:model.live="{{ $bind }}.{{ $index }}.show_time" class="size-3.5 rounded border-slate-300 text-brand-500">انتخاب ساعت</label>
                        <label class="{{ $toggle }}"><input type="checkbox" wire:model.live="{{ $bind }}.{{ $index }}.today_button" class="size-3.5 rounded border-slate-300 text-brand-500">دکمه «امروز»</label>
                        <label class="{{ $toggle }}"><input type="checkbox" wire:model.live="{{ $bind }}.{{ $index }}.clear_button" class="size-3.5 rounded border-slate-300 text-brand-500">دکمه «پاک کردن»</label>
                        <label class="{{ $toggle }}"><input type="checkbox" wire:model.live="{{ $bind }}.{{ $index }}.show_persian_digits" class="size-3.5 rounded border-slate-300 text-brand-500">ارقام فارسی</label>
                    </div>
                @endif

                @if ($isUpload)
                    <div class="grid grid-cols-2 gap-2">
                        <div class="col-span-2">
                            <label class="{{ $label }}">پسوندهای مجاز (MIME)</label>
                            <input type="text" dir="ltr" wire:model.live.debounce.500ms="{{ $bind }}.{{ $index }}.accept" class="{{ $input }}">
                        </div>
                        <div>
                            <label class="{{ $label }}">حداکثر حجم (مگابایت)</label>
                            <input type="number" min="1" wire:model.live="{{ $bind }}.{{ $index }}.max_file_size" class="{{ $input }}">
                        </div>
                        <div>
                            <label class="{{ $label }}">پوشه ذخیره</label>
                            <input type="text" dir="ltr" wire:model.live.debounce.500ms="{{ $bind }}.{{ $index }}.upload_dir" class="{{ $input }}">
                        </div>
                        <div>
                            <label class="{{ $label }}">حداکثر تعداد فایل</label>
                            <input type="number" min="1" wire:model.live="{{ $bind }}.{{ $index }}.max_files" class="{{ $input }}">
                        </div>
                        <label class="{{ $toggle }} self-end"><input type="checkbox" wire:model.live="{{ $bind }}.{{ $index }}.multiple_files" class="size-3.5 rounded border-slate-300 text-brand-500">چند فایل</label>
                    </div>
                @endif

                @if ($type === 'heading')
                    <div>
                        <label class="{{ $label }}">سطح تیتر</label>
                        <select wire:model.live="{{ $bind }}.{{ $index }}.heading_level" class="{{ $input }}">
                            <option value="h2">H2</option>
                            <option value="h3">H3</option>
                            <option value="h4">H4</option>
                            <option value="h5">H5</option>
                        </select>
                    </div>
                @endif

                @if ($type === 'divider')
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="{{ $label }}">سبک خط</label>
                            <select wire:model.live="{{ $bind }}.{{ $index }}.divider_style" class="{{ $input }}">
                                <option value="solid">یکدست</option>
                                <option value="dashed">خط‌چین</option>
                                <option value="dotted">نقطه‌چین</option>
                            </select>
                        </div>
                        <div>
                            <label class="{{ $label }}">رنگ خط</label>
                            <input type="color" wire:model.live="{{ $bind }}.{{ $index }}.divider_color" class="h-8 w-full cursor-pointer rounded-lg border border-slate-200 bg-white p-0.5 dark:border-slate-700 dark:bg-slate-900">
                        </div>
                    </div>
                @endif

                @if ($isValue)
                    <div class="rounded-lg bg-slate-50 p-2 dark:bg-slate-900/40">
                        <div class="mb-1.5 flex items-center justify-between">
                            <span class="text-[10px] font-extrabold text-slate-600 dark:text-slate-300">ظاهر کنترل</span>
                            <button type="button" wire:click="resetFormFieldStyles({{ $index }})"
                                    class="rounded px-1.5 py-0.5 text-[9px] text-slate-500 hover:bg-white hover:text-brand-600 dark:hover:bg-slate-800">
                                بازنشانی ظاهر
                            </button>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="{{ $label }}">اندازه کنترل</label>
                                <select id="pb-ff-{{ $index }}-size" data-pb-form-size="{{ $index }}" wire:model.live="{{ $bind }}.{{ $index }}.control_size" class="{{ $input }}">
                                    <option value="sm">کوچک</option>
                                    <option value="md">متوسط</option>
                                    <option value="lg">بزرگ</option>
                                </select>
                            </div>
                            <div>
                                <label class="{{ $label }}">شکل گوشه‌ها</label>
                                <select wire:model.live="{{ $bind }}.{{ $index }}.control_shape" class="{{ $input }}">
                                    <option value="rounded">گرد</option>
                                    <option value="pill">قرصی</option>
                                    <option value="square">مربعی</option>
                                </select>
                            </div>
                            <div>
                                <label class="{{ $label }}">رنگ پس‌زمینه</label>
                                <input type="color" wire:model.live="{{ $bind }}.{{ $index }}.control_background" class="h-8 w-full cursor-pointer rounded-lg border border-slate-200 bg-white p-0.5 dark:border-slate-700 dark:bg-slate-900">
                            </div>
                            <div>
                                <label class="{{ $label }}">رنگ متن</label>
                                <input type="color" wire:model.live="{{ $bind }}.{{ $index }}.control_text_color" class="h-8 w-full cursor-pointer rounded-lg border border-slate-200 bg-white p-0.5 dark:border-slate-700 dark:bg-slate-900">
                            </div>
                            <div>
                                <label class="{{ $label }}">رنگ حاشیه</label>
                                <input type="color" wire:model.live="{{ $bind }}.{{ $index }}.control_border_color" class="h-8 w-full cursor-pointer rounded-lg border border-slate-200 bg-white p-0.5 dark:border-slate-700 dark:bg-slate-900">
                            </div>
                            <div>
                                <label class="{{ $label }}">رنگ تاکید (فوکوس)</label>
                                <input type="color" wire:model.live="{{ $bind }}.{{ $index }}.control_color" class="h-8 w-full cursor-pointer rounded-lg border border-slate-200 bg-white p-0.5 dark:border-slate-700 dark:bg-slate-900">
                            </div>
                            <div>
                                <label class="{{ $label }}">گردی سفارشی (px، ۰ = خودکار)</label>
                                <input type="number" min="0" max="60" wire:model.live="{{ $bind }}.{{ $index }}.control_radius" class="{{ $input }}">
                            </div>
                            <div>
                                <label class="{{ $label }}">ضخامت حاشیه (px)</label>
                                <input type="number" min="0" max="8" wire:model.live="{{ $bind }}.{{ $index }}.control_border_width" class="{{ $input }}">
                            </div>
                            <div>
                                <label class="{{ $label }}">اندازه فونت (px، ۰ = خودکار)</label>
                                <input type="number" min="0" max="40" wire:model.live="{{ $bind }}.{{ $index }}.control_font_size" class="{{ $input }}">
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @empty
        <div class="rounded-xl border border-dashed border-slate-300 p-6 text-center text-[11px] text-slate-400">
            هنوز فیلدی اضافه نشده است. از پالت زیر یک نوع فیلد انتخاب کنید.
        </div>
    @endforelse

    <div class="rounded-xl border border-brand-200 bg-brand-50/50 p-2 dark:border-brand-500/20 dark:bg-brand-500/5">
        <p class="mb-2 text-[10px] font-extrabold text-brand-700 dark:text-brand-300"><i class="far fa-plus-circle me-1"></i>افزودن فیلد جدید</p>
        <div class="space-y-2">
            @foreach ($catalog as $group)
                <div data-pb-form-group="{{ $group['label'] }}">
                    <p class="mb-1 flex items-center gap-1 text-[9px] font-bold text-slate-500 dark:text-slate-400">
                        <i class="{{ $group['icon'] }}"></i>{{ $group['label'] }}
                    </p>
                    <div class="grid grid-cols-2 gap-1">
                        @foreach ($group['types'] as $typeKey => $typeLabel)
                            <button type="button" data-pb-form-add="{{ $typeKey }}" wire:click="addFormField('{{ $typeKey }}')"
                                    class="rounded-md border border-slate-200 bg-white px-1.5 py-1 text-[9px] font-bold text-slate-600 transition-colors hover:border-brand-400 hover:text-brand-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300">
                                {{ $typeLabel }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
