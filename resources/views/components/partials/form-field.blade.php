{{-- Live rendering for one form field. --}}
@php
    // $childMode = the field is rendered by its own InputBlock component, so the
    // value lives on that component (wire:model="value") instead of formData.
    $childMode = (bool) ($childMode ?? false);
    $type = $field['type'];
    $name = $field['name'];
    $binding = $childMode ? 'value' : 'formData.'.$name;
    $value = $childMode ? ($childValue ?? null) : ($formData[$name] ?? null);
    $upload = $uploads[$name] ?? null;
    $uploadFiles = is_array($upload) ? array_filter($upload) : array_filter([$upload]);
    $error = $childMode
        ? ($fieldErrors[$name] ?? null)
        : ($errors->first('formData.'.$name) ?: $errors->first('uploads.'.$name));
    $pickedSource = $childMode
        ? "this.\$wire['value']"
        : "(this.\$wire['formData'] ? this.\$wire['formData'][".json_encode($name)."] : null)";
    $safeColor = fn ($color) => preg_replace('/[^#a-zA-Z0-9%,().\s\-]/', '', (string) $color);
    $dateConfig = [
        'calendar' => $field['date_type'],
        'mode' => $type === 'daterange' ? 'range' : $field['date_mode'],
        'locale' => $field['locale'],
        'showTime' => $field['show_time'] || $type === 'datetimelocal',
        'timeStep' => (int) $field['time_step'],
        'minDate' => $field['min_date'],
        'maxDate' => $field['max_date'],
        'disabledDates' => $field['disabled_dates'],
        'disabledDays' => $field['disabled_days'],
        'firstDay' => (int) $field['first_day_of_week'],
        'digits' => (bool) $field['show_persian_digits'],
        'rangeSeparator' => $field['range_separator'],
        'todayButton' => (bool) $field['today_button'],
        'clearButton' => (bool) $field['clear_button'],
    ];
    $positivePx = fn ($value) => (int) $value > 0 ? (int) $value.'px' : null;
    $styleVars = collect([
        '--pb-control-bg' => $field['control_background'] ?? null,
        '--pb-control-text' => $field['control_text_color'] ?? null,
        '--pb-control-border' => $field['control_border_color'] ?? null,
        '--pb-control-radius' => $positivePx($field['control_radius'] ?? 0),
        '--pb-control-border-w' => (int) ($field['control_border_width'] ?? 1) !== 1 ? (int) $field['control_border_width'].'px' : null,
        '--pb-control-font' => $positivePx($field['control_font_size'] ?? 0),
        '--pb-accent' => $field['control_color'] ?? null,
        '--pb-dd-bg' => $field['dropdown_background'] ?? null,
        '--pb-dd-text' => $field['dropdown_text_color'] ?? null,
        '--pb-dd-hover' => $field['dropdown_hover_color'] ?? null,
        '--pb-switch-color' => $field['switch_color'] ?? null,
        '--pb-switch-track' => $field['switch_track_color'] ?? null,
        '--pb-switch-thumb' => $field['switch_thumb_color'] ?? null,
        '--pb-switch-label' => $field['switch_label_color'] ?? null,
        '--pb-slider-color' => $field['slider_color'] ?? null,
        '--pb-slider-track' => $field['slider_track_color'] ?? null,
        '--pb-slider-height' => $positivePx($field['slider_height'] ?? 0),
        '--pb-slider-thumb' => $positivePx($field['slider_thumb_size'] ?? 0),
        '--pb-slider-thumb-border' => $positivePx($field['slider_thumb_border'] ?? 0),
        '--pb-slider-thumb-color' => $field['slider_thumb_color'] ?? null,
        '--pb-slider-thumb-border-color' => $field['slider_thumb_border_color'] ?? null,
        '--pb-slider-label-color' => $field['slider_label_color'] ?? null,
        '--pb-slider-label-size' => $positivePx($field['slider_label_size'] ?? 0),
        '--pb-slider-value-color' => $field['slider_value_color'] ?? null,
        '--pb-slider-value-size' => $positivePx($field['slider_value_size'] ?? 0),
        '--pb-dp-bg' => $field['dp_background'] ?? null,
        '--pb-dp-text' => $field['dp_text'] ?? null,
        '--pb-dp-border' => $field['dp_border'] ?? null,
        '--pb-dp-radius' => $positivePx($field['dp_radius'] ?? 0),
        '--pb-dp-header-bg' => $field['dp_header_bg'] ?? null,
        '--pb-dp-header-text' => $field['dp_header_text'] ?? null,
        '--pb-dp-weekday' => $field['dp_weekday_color'] ?? null,
        '--pb-dp-selected-bg' => $field['dp_selected_bg'] ?? null,
        '--pb-dp-selected-text' => $field['dp_selected_text'] ?? null,
        '--pb-dp-hover-bg' => $field['dp_hover_bg'] ?? null,
        '--pb-dp-today-bg' => $field['dp_today_bg'] ?? null,
        '--pb-dp-disabled' => $field['dp_disabled_text'] ?? null,
        '--pb-dp-nav' => $field['dp_nav_color'] ?? null,
        '--pb-time-bg' => $field['time_background'] ?? null,
        '--pb-time-text' => $field['time_text'] ?? null,
        '--pb-time-border' => $field['time_border'] ?? null,
        '--pb-time-input-bg' => $field['time_input_bg'] ?? null,
        '--pb-time-input-text' => $field['time_input_text'] ?? null,
        '--pb-time-btn-bg' => $field['time_btn_bg'] ?? null,
        '--pb-time-btn-text' => $field['time_btn_text'] ?? null,
    ])->filter(fn ($value) => trim((string) $value) !== '')
        ->map(fn ($value, $key) => $key.':'.$safeColor($value))
        ->implode(';');
    // The date panel is portaled to <body>, so it cannot inherit the field's
    // custom properties: they travel with the config and are copied over.
    $dateConfig['vars'] = collect([
        '--pb-dp-bg' => $field['dp_background'] ?? null,
        '--pb-dp-text' => $field['dp_text'] ?? null,
        '--pb-dp-border' => $field['dp_border'] ?? null,
        '--pb-dp-radius' => $positivePx($field['dp_radius'] ?? 0),
        '--pb-dp-header-bg' => $field['dp_header_bg'] ?? null,
        '--pb-dp-header-text' => $field['dp_header_text'] ?? null,
        '--pb-dp-weekday' => $field['dp_weekday_color'] ?? null,
        '--pb-dp-selected-bg' => $field['dp_selected_bg'] ?? null,
        '--pb-dp-selected-text' => $field['dp_selected_text'] ?? null,
        '--pb-dp-hover-bg' => $field['dp_hover_bg'] ?? null,
        '--pb-dp-today-bg' => $field['dp_today_bg'] ?? null,
        '--pb-dp-disabled' => $field['dp_disabled_text'] ?? null,
        '--pb-dp-nav' => $field['dp_nav_color'] ?? null,
        '--pb-time-bg' => $field['time_background'] ?? null,
        '--pb-time-text' => $field['time_text'] ?? null,
        '--pb-time-border' => $field['time_border'] ?? null,
        '--pb-time-input-bg' => $field['time_input_bg'] ?? null,
        '--pb-time-input-text' => $field['time_input_text'] ?? null,
        '--pb-time-btn-bg' => $field['time_btn_bg'] ?? null,
        '--pb-time-btn-text' => $field['time_btn_text'] ?? null,
    ])->filter(fn ($value) => trim((string) $value) !== '')->all();
    $isPreview = (bool) ($preview ?? false);
    $dateMode = $type === 'daterange' ? 'range' : ($field['date_mode'] ?? 'single');
    $dateValueString = is_array($value) ? '' : (string) $value;
    if (is_array($value)) {
        $dateValueString = match ($dateMode) {
            'range' => implode('..', array_slice(array_values($value), 0, 2)),
            'multiple_range' => implode(';', array_map(
                fn ($pair) => implode('..', array_slice(array_values((array) $pair), 0, 2)),
                array_chunk(array_values($value), 2)
            )),
            default => implode(',', array_values($value)),
        };
    }
@endphp

<div class="pb-form-field" data-width="{{ $field['width'] }}" data-field-name="{{ $name }}" data-field-type="{{ $type }}"
     data-size="{{ $field['control_size'] }}" data-shape="{{ $field['control_shape'] }}"
     @if ((int) ($field['control_radius'] ?? 0) > 0) data-radius-set @endif
     @if ((int) ($field['control_font_size'] ?? 0) > 0) data-font-set @endif
     @if ((int) ($field['control_border_width'] ?? 1) !== 1) data-border-set @endif
     @if ($type === 'switch') data-switch-size="{{ $field['switch_size'] }}" data-switch-shape="{{ $field['switch_shape'] }}" @endif
     @if (in_array($type, ['radio', 'checkbox'], true)) data-choice-shape="{{ $field['choice_shape'] }}" data-choice-size="{{ $field['choice_size'] }}" @endif
     @if ($styleVars !== '') style="{{ $styleVars }}" @endif>
    @if (! in_array($type, ['switch', 'heading', 'divider', 'recaptcha', 'honeypot'], true))
        <label class="pb-form-label" for="{{ $fieldId }}">
            {{ $field['label'] }}
            @if ($field['required'])
                <span class="pb-required" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    @switch($type)
        @case('text')
        @case('email')
        @case('password')
        @case('tel')
        @case('url')
        @case('search')
            <input type="{{ $type }}" id="{{ $fieldId }}" class="pb-input" wire:model="{{ $binding }}"
                   placeholder="{{ $field['placeholder'] }}" autocomplete="{{ $type === 'password' ? 'current-password' : 'off' }}"
                   @if($field['min_length'] > 0) minlength="{{ $field['min_length'] }}" @endif
                   @if($field['max_length'] > 0) maxlength="{{ $field['max_length'] }}" @endif
                   {{ $field['disabled'] ? 'disabled' : '' }} {{ $field['readonly'] ? 'readonly' : '' }}>
            @break

        @case('textarea')
            <textarea id="{{ $fieldId }}" class="pb-textarea" wire:model="{{ $binding }}"
                      placeholder="{{ $field['placeholder'] }}"
                      @if($field['min_length'] > 0) minlength="{{ $field['min_length'] }}" @endif
                      @if($field['max_length'] > 0) maxlength="{{ $field['max_length'] }}" @endif
                      {{ $field['disabled'] ? 'disabled' : '' }} {{ $field['readonly'] ? 'readonly' : '' }}>{{ $value }}</textarea>
            @break

        @case('number')
            <input type="number" id="{{ $fieldId }}" class="pb-input" wire:model="{{ $binding }}"
                   placeholder="{{ $field['placeholder'] }}" min="{{ $field['min_value'] }}" max="{{ $field['max_value'] }}"
                   step="{{ $field['step'] }}" {{ $field['disabled'] ? 'disabled' : '' }} {{ $field['readonly'] ? 'readonly' : '' }}>
            @if ($field['prefix'] || $field['suffix'])
                <p class="pb-help">{{ trim($field['prefix'].' '.$field['suffix']) }}</p>
            @endif
            @break

        @case('slider')
            @php
                $sliderMin = (float) $field['min_value'];
                $sliderMax = (float) $field['max_value'];
                $sliderSpan = $sliderMax - $sliderMin ?: 1;
                $sliderFill = max(0, min(100, ((float) $value - $sliderMin) / $sliderSpan * 100));
            @endphp
            <div class="pb-slider" data-pb-slider
                 x-data="{
                     val: {{ (float) $value }},
                     min: {{ $sliderMin }},
                     span: {{ $sliderSpan }},
                     get fill() { return Math.max(0, Math.min(100, ((this.val - this.min) / this.span) * 100)) }
                 }">
                <div class="pb-slider-head">
                    <span class="pb-slider-bound">{{ $field['min_value'] }}</span>
                    <span class="pb-slider-value" data-pb-slider-value x-text="val"></span>
                    <span class="pb-slider-bound">{{ $field['max_value'] }}</span>
                </div>
                <div class="pb-range" data-pb-range style="--pb-fill: {{ $sliderFill }}%" :style="{ '--pb-fill': fill + '%' }">
                    <span class="pb-range-rail"></span>
                    <span class="pb-range-fill"></span>
                    <input type="range" id="{{ $fieldId }}" class="pb-range-input is-solo" wire:model="{{ $binding }}"
                           min="{{ $field['min_value'] }}" max="{{ $field['max_value'] }}" step="{{ $field['step'] }}"
                           value="{{ $value !== null && $value !== '' ? $value : $field['min_value'] }}"
                           x-on:input="val = +$event.target.value"
                           {{ $field['disabled'] ? 'disabled' : '' }}>
                </div>
            </div>
            @break

        @case('dualslider')
            @php
                $dualMin = (float) $field['min_value'];
                $dualMax = (float) $field['max_value'];
                $dualLow = (float) ($value['min'] ?? $field['min_value']);
                $dualHigh = (float) ($value['max'] ?? $field['max_value']);
                $dualSpan = $dualMax - $dualMin ?: 1;
                $dualLowPct = max(0, min(100, ($dualLow - $dualMin) / $dualSpan * 100));
                $dualHighPct = max(0, min(100, ($dualHigh - $dualMin) / $dualSpan * 100));
            @endphp
            <div class="pb-slider pb-dual" data-pb-dual
                 x-data="{
                     lo: {{ $dualLow }},
                     hi: {{ $dualHigh }},
                     min: {{ $dualMin }},
                     max: {{ $dualMax }},
                     step: {{ $field['step'] }},
                     get span() { return (this.max - this.min) || 1 },
                     pct(v) { return Math.max(0, Math.min(100, ((v - this.min) / this.span) * 100)) },
                     get left() { return this.pct(this.lo) },
                     get width() { return Math.max(0, this.pct(this.hi) - this.pct(this.lo)) },
                     sync(which, el) {
                         const step = this.step || 1;
                         let v = Math.round((+el.value - this.min) / step) * step + this.min;
                         v = Math.max(this.min, Math.min(this.max, v));
                         if (which === 'lo') { if (v > this.hi) { v = this.hi; el.value = v } this.lo = v }
                         else { if (v < this.lo) { v = this.lo; el.value = v } this.hi = v }
                     },
                     jump(e) {
                         if (e.target.classList.contains('pb-range-input')) return;
                         const rect = e.currentTarget.getBoundingClientRect();
                         if (!rect.width) return;
                         const step = this.step || 1;
                         const p = Math.max(0, Math.min(100, ((e.clientX - rect.left) / rect.width) * 100));
                         let v = Math.round((p / 100 * this.span) / step) * step + this.min;
                         v = Math.max(this.min, Math.min(this.max, v));
                         const el = Math.abs(v - this.lo) <= Math.abs(v - this.hi) ? this.$refs.loInput : this.$refs.hiInput;
                         el.value = v;
                         el.dispatchEvent(new Event('input', { bubbles: true }));
                     }
                 }">
                <div class="pb-slider-head">
                    <span class="pb-slider-chip"><span class="pb-slider-chip-label">{{ $field['dual_min_label'] }}</span> <b x-text="lo"></b></span>
                    <span class="pb-slider-chip"><span class="pb-slider-chip-label">{{ $field['dual_max_label'] }}</span> <b x-text="hi"></b></span>
                </div>
                <div class="pb-range" data-pb-range x-on:click="jump($event)" style="--pb-left: {{ $dualLowPct }}%; --pb-width: {{ max(0, $dualHighPct - $dualLowPct) }}%">
                    <span class="pb-range-rail"></span>
                    <span class="pb-range-fill" :style="{ insetInlineStart: left + '%', width: width + '%' }"></span>
                    <input type="range" class="pb-range-input" aria-label="{{ $field['dual_min_label'] }}"
                           x-ref="loInput"
                           wire:model="{{ $binding }}.min"
                           min="{{ $field['min_value'] }}" max="{{ $field['max_value'] }}" step="{{ $field['step'] }}"
                           value="{{ $dualLow }}"
                           x-on:input="sync('lo', $event.target)"
                           :style="{ zIndex: left > 50 ? 6 : 4 }"
                           {{ $field['disabled'] ? 'disabled' : '' }}>
                    <input type="range" class="pb-range-input" aria-label="{{ $field['dual_max_label'] }}"
                           x-ref="hiInput"
                           wire:model="{{ $binding }}.max"
                           min="{{ $field['min_value'] }}" max="{{ $field['max_value'] }}" step="{{ $field['step'] }}"
                           value="{{ $dualHigh }}"
                           x-on:input="sync('hi', $event.target)"
                           :style="{ zIndex: left > 50 ? 4 : 6 }"
                           {{ $field['disabled'] ? 'disabled' : '' }}>
                </div>
            </div>
            @break

        @case('select')
            <select id="{{ $fieldId }}" class="pb-select" wire:model="{{ $binding }}" {{ $field['disabled'] ? 'disabled' : '' }}>
                @if ($field['allow_clear'])
                    <option value="">{{ $field['placeholder'] ?: 'انتخاب کنید' }}</option>
                @endif
                @foreach ($field['options'] as $option)
                    <option value="{{ $option['value'] }}" {{ (string) $value === (string) $option['value'] ? 'selected' : '' }} {{ $option['disabled'] ? 'disabled' : '' }}>
                        {{ $option['label'] }}
                    </option>
                @endforeach
            </select>
            @break

        @case('multiselect')
            @php
                $multiLabels = [];
                $multiLocked = [];
                foreach ($field['options'] as $multiIndex => $option) {
                    $multiLabels[(string) $option['value']] = (string) $option['label'];
                    $multiLocked[$multiIndex] = (bool) ($option['disabled'] || $field['disabled']);
                }
                $multiDisabled = (bool) $field['disabled'];
                $multiMax = (int) $field['max_selections'];
            @endphp
            <div class="pb-multi" data-pb-multiselect :data-pb-overlay="open ? '1' : null"
                 x-data="{
                     open: false,
                     query: '',
                     labels: {{ Illuminate\Support\Js::from($multiLabels) }},
                     keys: {{ Illuminate\Support\Js::from(array_keys($multiLabels)) }},
                     locked: {{ Illuminate\Support\Js::from($multiLocked) }},
                     max: {{ $multiMax }},
                     get picked() {
                         const value = {{ $pickedSource }};
                         if (Array.isArray(value)) return value;
                         return (value === null || value === undefined || value === '') ? [] : [value];
                     },
                     get summary() { return this.picked.map(value => this.labelOf(value)).join('، ') },
                     get visible() {
                         const query = this.query.trim().toLowerCase();
                         return Object.values(this.labels).filter(label => query === '' || label.toLowerCase().includes(query));
                     },
                     get isEmpty() { return this.visible.length === 0 },
                     labelOf(value) { return this.labels[String(value)] ?? value },
                     isPicked(index) { return this.picked.some(value => String(value) === String(this.keys[index])) },
                     isBlocked(index) {
                         return !! this.locked[index] || (this.max > 0 && this.picked.length >= this.max && ! this.isPicked(index));
                     },
                     clear() { this.$wire.set('{{ $binding }}', []) }
                 }"
                 x-init="$watch('open', value => value && $nextTick(() => { query = ''; if ($refs.multiSearch) $refs.multiSearch.focus() }))"
                 @click.outside="open = false" @keydown.escape.window="open = false">
                <button type="button" id="{{ $fieldId }}" class="pb-multi-trigger" data-pb-multiselect-trigger
                        :class="{ 'is-open': open }" @click="open = ! open"
                        aria-haspopup="listbox" :aria-expanded="open ? 'true' : 'false'"
                        {{ $multiDisabled ? 'disabled' : '' }}>
                    <span class="pb-multi-summary">
                        <span class="pb-multi-placeholder" x-show="picked.length === 0">{{ $field['placeholder'] ?: 'انتخاب کنید' }}</span>
                        <span class="pb-multi-labels" x-show="picked.length > 0" x-text="summary"></span>
                    </span>
                    @if ($multiMax > 0)
                        <span class="pb-multi-count" x-text="picked.length + '/{{ $multiMax }}'"></span>
                    @endif
                    <i class="far fa-angle-down pb-multi-caret" aria-hidden="true" :class="{ 'is-open': open }"></i>
                </button>

                <div class="pb-multi-panel" data-pb-multiselect-panel x-show="open" x-cloak
                     x-transition.opacity.duration.150ms
                     role="listbox" aria-multiselectable="true">
                    @if ($field['searchable'])
                        <div class="pb-multi-search">
                            <i class="far fa-search" aria-hidden="true"></i>
                            <input type="text" x-ref="multiSearch" x-model="query"
                                   placeholder="{{ $field['placeholder'] ?: 'جستجو…' }}" autocomplete="off">
                        </div>
                    @endif
                    <div class="pb-multi-options">
                        @foreach ($field['options'] as $multiIndex => $option)
                            <label class="pb-multi-option" x-show="visible.includes({{ Illuminate\Support\Js::from((string) $option['label']) }})"
                                   :class="{ 'is-blocked': isBlocked({{ $multiIndex }}) }">
                                <input type="checkbox" wire:model="{{ $binding }}" value="{{ $option['value'] }}"
                                       :disabled="isBlocked({{ $multiIndex }})">
                                <span class="pb-multi-option-label">{{ $option['label'] }}</span>
                                <i class="far fa-check pb-multi-option-check" aria-hidden="true"></i>
                            </label>
                        @endforeach
                        <p class="pb-multi-empty" x-show="isEmpty">موردی پیدا نشد</p>
                    </div>
                    @if ($field['allow_clear'])
                        <button type="button" class="pb-multi-clear" x-show="picked.length > 0"
                                @click="clear(); open = false">پاک کردن انتخاب</button>
                    @endif
                </div>
            </div>
            @break

        @case('radio')
        @case('checkbox')
            <div class="{{ $field['option_layout'] === 'horizontal' ? 'pb-choice-horizontal' : '' }} {{ $field['option_layout'] === 'grid' ? 'pb-choice-grid' : '' }}"
                 @if ($field['option_layout'] === 'grid') style="--pb-choice-columns: {{ max(1, (int) ($field['option_columns'] ?? 3)) }}" @endif
                 role="group" aria-label="{{ $field['label'] }}">
                @foreach ($field['options'] as $optionIndex => $option)
                    <label class="pb-choice pb-choice-{{ $type }}" for="{{ $fieldId }}-{{ $optionIndex }}">
                        <input type="{{ $type }}" id="{{ $fieldId }}-{{ $optionIndex }}" value="{{ $option['value'] }}"
                               wire:model="{{ $binding }}" {{ $option['disabled'] ? 'disabled' : '' }} {{ $field['disabled'] ? 'disabled' : '' }}>
                        <span>{{ $option['label'] }}</span>
                    </label>
                @endforeach
            </div>
            @break

        @case('switch')
            <div class="flex items-center justify-between gap-3">
                <label class="pb-form-label pb-switch-label mb-0" for="{{ $fieldId }}">
                    {{ $field['label'] }}
                    @if ($field['required'])
                        <span class="pb-required" aria-hidden="true">*</span>
                    @endif
                </label>
                <span class="pb-switch" style="--pb-switch-color: {{ $safeColor($field['switch_color']) }}">
                    <input type="checkbox" id="{{ $fieldId }}" value="1" wire:model="{{ $binding }}" {{ $field['disabled'] ? 'disabled' : '' }}>
                    <span class="pb-switch-track"></span>
                    <span class="pb-switch-thumb"></span>
                </span>
            </div>
            <p class="pb-help">{{ $value ? $field['on_label'] : $field['off_label'] }}</p>
            @break

        @case('date')
        @case('daterange')
        @case('datetimelocal')
        @case('time')
        @case('month')
        @case('week')
            <div class="pb-date" data-pb-date="{{ json_encode($dateConfig, JSON_UNESCAPED_UNICODE) }}">
                <input type="text" id="{{ $fieldId }}" class="pb-input pb-date-display" data-pb-date-display
                       placeholder="{{ $field['placeholder'] }}" autocomplete="off" readonly
                       {{ $field['disabled'] ? 'disabled' : '' }}>
                <input type="hidden" wire:model="{{ $binding }}" data-pb-date-value value="{{ $dateValueString }}">
                <i class="far fa-calendar pb-date-icon" aria-hidden="true"></i>
            </div>
            @break

        @case('file')
        @case('image')
            <div class="pb-file-zone">
                <i class="far fa-{{ $type === 'image' ? 'image' : 'file' }} text-xl opacity-60" aria-hidden="true"></i>
                <span>{{ $field['placeholder'] ?: ($type === 'image' ? 'تصویر را انتخاب کنید' : 'فایل را انتخاب کنید') }}</span>
                <span class="text-[11px] opacity-70">حداکثر {{ $field['max_file_size'] }} مگابایت</span>
                <input type="file" id="{{ $fieldId }}" wire:model="uploads.{{ $name }}" accept="{{ $field['accept'] }}"
                       {{ $field['multiple_files'] ? 'multiple' : '' }} {{ $field['disabled'] ? 'disabled' : '' }}>
            </div>
            @foreach ($uploadFiles as $file)
                <div class="pb-file-item">
                    <i class="far fa-paperclip" aria-hidden="true"></i>
                    <span class="truncate">{{ $file->getClientOriginalName() }}</span>
                    <span class="ms-auto opacity-70">{{ number_format($file->getSize() / 1024, 1) }}KB</span>
                </div>
            @endforeach
            @break

        @case('hidden')
            <input type="hidden" wire:model="{{ $binding }}" value="{{ $value }}">
            @break

        @case('heading')
            @php($level = in_array($field['heading_level'], ['h1','h2','h3','h4','h5','h6','p'], true) ? $field['heading_level'] : 'h3')
            <{{ $level }} class="font-bold">{{ $field['label'] }}</{{ $level }}>
            @break

        @case('divider')
            <hr class="border-0"
                style="height: {{ (int) $field['divider_thickness'] }}px;background: {{ $safeColor($field['divider_color']) }};{{ $field['divider_style'] === 'dashed' ? 'background: repeating-linear-gradient(90deg, '.$safeColor($field['divider_color']).' 0 8px, transparent 8px 14px);' : '' }}">
            @break

        @case('recaptcha')
            @if ($isPreview)
                <div class="pb-file-zone"><i class="far fa-shield-check text-xl opacity-60" aria-hidden="true"></i><span>reCAPTCHA (در صفحه اصلی نمایش داده می‌شود)</span></div>
            @else
                <input type="hidden" wire:model="recaptchaToken" data-pb-recaptcha-token>
                <div class="g-recaptcha" data-sitekey="{{ $settings['recaptcha_site_key'] ?? '' }}" data-callback="pbRecaptchaCallback" data-pb-recaptcha></div>
            @endif
            @break

        @case('honeypot')
            <input type="text" id="{{ $fieldId }}" class="sr-only" tabindex="-1" autocomplete="off" wire:model="{{ $binding }}">
            @break

        @default
            <p class="pb-help">نوع فیلد پشتیبانی نمیشود.</p>
    @endswitch

    @if ($field['help_text'] && ! in_array($type, ['heading', 'divider', 'honeypot'], true))
        <p class="pb-help">{{ $field['help_text'] }}</p>
    @endif

    @if ($error)
        <p class="pb-field-error">{{ $error }}</p>
    @endif
</div>
