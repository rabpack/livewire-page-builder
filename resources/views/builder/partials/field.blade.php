@php
    $designDevice = $designDevice ?? 'desktop';
    $basePath = $selected.'.settings.'.$key;
    // Tailwind declarations carry their own breakpoint per row, so they are
    // never duplicated into the per-device override tree.
    $dataPath = ($designDevice === 'desktop' || ($field['type'] ?? '') === 'styles' || ($field['base_only'] ?? false))
        ? $basePath
        : $selected.'.settings.responsive.'.$designDevice.'.'.$key;
    $fieldPath = 'document.'.$dataPath;
    $fieldValue = data_get($document, $dataPath, data_get($document, $basePath, $field['default'] ?? null));
    $visibleWhen = $field['visible_when'] ?? null;
    $fieldVisible = true;
    if (is_array($visibleWhen) && isset($visibleWhen['key'])) {
        $conditionPath = $selected.'.settings.'.$visibleWhen['key'];
        $conditionValue = (string) data_get($document, $conditionPath, $visibleWhen['default'] ?? '');
        $fieldVisible = isset($visibleWhen['in'])
            ? in_array($conditionValue, array_map('strval', (array) $visibleWhen['in']), true)
            : $conditionValue === (string) ($visibleWhen['value'] ?? '');
    }
@endphp
@php($hint = $fieldPresentation->hint($key, (string) ($field['type'] ?? 'text')))
@if ($fieldVisible)
{{-- The key is what stops Livewire matching a stale input to a new field:
     the rendered field list changes (visible_when toggles, new settings,
     another element selected) and without it morph pairs the nodes by
     position, so a colour control can end up bound to a size setting. --}}
<div wire:key="pb-field-{{ $selected }}-{{ $key }}" class="rounded-xl border border-slate-200 bg-white p-2.5 dark:border-slate-700 dark:bg-slate-800/60">
    <div class="mb-1.5 flex items-center gap-1.5">
        <span class="grid size-5 shrink-0 place-items-center rounded bg-brand-50 text-[10px] text-brand-600 dark:bg-brand-500/10 dark:text-brand-300">
            <i class="{{ $fieldPresentation->icon((string) ($field['type'] ?? 'text')) }}"></i>
        </span>
        <label class="text-[11px] font-bold text-slate-700 dark:text-slate-200">{{ $field['label'] }}</label>
    </div>

    @switch($field['type'] ?? 'text')
        @case('switch')
            <label class="relative inline-flex cursor-pointer items-center gap-2" role="switch">
                <input type="checkbox" class="peer sr-only" wire:model.live="{{ $fieldPath }}">
                <span class="relative h-5 w-9 rounded-full bg-slate-300 transition-colors peer-checked:bg-brand-500 dark:bg-slate-600 after:absolute after:start-0.5 after:top-0.5 after:size-4 after:rounded-full after:bg-white after:shadow after:transition-transform peer-checked:after:translate-x-4 rtl:peer-checked:after:-translate-x-4"></span>
                <span class="text-[10px] text-slate-500">{{ $fieldValue ? 'فعال' : 'غیرفعال' }}</span>
            </label>
            @break

        @case('font')
        @case('select')
        @case('model')
            <div class="relative">
                <select wire:model.live="{{ $fieldPath }}" class="w-full appearance-none rounded-lg border border-slate-200 bg-slate-50 py-1.5 pe-8 ps-2 text-xs outline-none focus:border-brand-400 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                    @if (($field['type'] ?? '') === 'model')<option value="">همه دستهبندیها</option>@endif
                    @foreach (($field['type'] ?? '') === 'font' ? $fonts : (($field['type'] ?? '') === 'model' ? $categories : ($field['options'] ?? [])) as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
                <i class="far fa-chevron-down pointer-events-none absolute inset-y-0 end-2 my-auto text-[10px] text-slate-400"></i>
            </div>
            @if (! empty($field['ready_columns']))
                <button type="button" wire:click="addReadyColumns('{{ $selected }}')"
                        class="mt-1 w-full rounded-lg bg-brand-50 px-2 py-1.5 text-[11px] font-bold text-brand-700 transition-colors hover:bg-brand-100 dark:bg-brand-500/10 dark:text-brand-300 dark:hover:bg-brand-500/20">
                    <i class="far fa-plus me-1"></i>ایجاد ستونهای آماده با همین تعداد
                </button>
            @endif
            @break

        @case('number')
            <div class="flex items-center gap-2">
                <input type="range" min="{{ $field['min'] ?? 0 }}" max="{{ $field['max'] ?? 10000 }}" step="{{ $field['step'] ?? 1 }}"
                       wire:model.live="{{ $fieldPath }}" class="h-1.5 flex-1 accent-brand-500">
                <input type="number" min="{{ $field['min'] ?? 0 }}" max="{{ $field['max'] ?? 10000 }}"
                       wire:model.live="{{ $fieldPath }}" class="w-16 rounded-lg border border-slate-200 bg-slate-50 px-1.5 py-1 text-center text-xs dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            </div>
            @break

        @case('color')
            <div class="flex items-center gap-2">
                <input type="color" wire:model.live="{{ $fieldPath }}" class="size-9 cursor-pointer rounded-md border border-slate-200 bg-transparent p-0.5 dark:border-slate-700">
                <input type="text" dir="ltr" wire:model.live="{{ $fieldPath }}" class="flex-1 rounded-lg border border-slate-200 bg-slate-50 px-2 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            </div>
            @break

        @case('textarea')
            <textarea rows="3" wire:model.live.debounce.300ms="{{ $fieldPath }}" class="w-full rounded-lg border border-slate-200 bg-slate-50 px-2 py-1.5 text-xs outline-none focus:border-brand-400 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100"></textarea>
            @break

        @case('editor')
            @if (config('page-builder.editor.component'))
                <x-dynamic-component :component="config('page-builder.editor.component')"
                    id="pb-editor-{{ str_replace('.', '-', (string) $selected) }}-{{ $key }}"
                    name="{{ $fieldPath }}"
                    :defaultValue="$fieldValue"
                    :isFileUpload="false" :menuBar="false" :toolbar="config('page-builder.editor.toolbar')" />
            @else
                <textarea rows="5" wire:model.live.debounce.300ms="{{ $fieldPath }}" class="w-full rounded-lg border border-slate-200 bg-slate-50 px-2 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900"></textarea>
            @endif
            @break

        @case('icon')
            @include('page-builder::builder.partials.icon-field', [
                'fieldPath' => $fieldPath,
                'value' => (string) $fieldValue,
            ])
            @break

        @case('files')
            @include('page-builder::builder.partials.files-field', [
                'images' => (array) $fieldValue,
                'multiple' => (bool) ($field['multiple'] ?? true),
            ])
            @break

        @case('upload')
            {{-- The value is part of the key, so a changed path (upload, undo)
                 re-keys the child and it remounts with a fresh `current`. --}}
            @php($uploadKind = (string) ($field['kind'] ?? \Elearnac\PageBuilder\Services\AssetStorage::KIND_VIDEO))
            <livewire:page-builder.upload
                wire:key="pb-upload-{{ $selected }}-{{ $key }}-{{ md5((string) $fieldValue) }}"
                :block="(string) $selected"
                :field-key="$key"
                :kind="$uploadKind"
                :current="(string) $fieldValue"
            />
            @break

        @case('slider_items')
            @include('page-builder::builder.partials.slider-items-field')
            @break

        @case('menu_items')
            @include('page-builder::builder.partials.menu-items-field', ['settingsPath' => $fieldPath])
            @break

        @case('interactions')
            @include('page-builder::builder.partials.interactions-field', ['settingsPath' => $fieldPath])
            @break

        @case('slider_card')
            @include('page-builder::builder.partials.slider-card-field')
            @break

        @case('slider_pricing')
            @include('page-builder::builder.partials.slider-pricing-field')
            @break

        @case('swiper')
            @include('page-builder::builder.partials.slider-swiper-field')
            @break

        @case('slider_appearance')
            @include('page-builder::builder.partials.slider-appearance-field')
            @break

        @case('repeater')
            @if (($field['editor'] ?? '') === 'form_fields')
                @include('page-builder::builder.partials.form-fields-editor')
            @else
                @include('page-builder::builder.partials.repeater-field', ['settingsPath' => $fieldPath])
            @endif
            @break

        @case('styles')
            @include('page-builder::builder.partials.styles-panel', ['settingsPath' => $fieldPath])
            @break

        @default
            <input type="text" wire:model.live.debounce.300ms="{{ $fieldPath }}" class="w-full rounded-lg border border-slate-200 bg-slate-50 px-2 py-1.5 text-xs outline-none focus:border-brand-400 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            @break
    @endswitch

    @if ($hint !== '')
        <p class="mt-1.5 text-[10px] leading-4 text-slate-400">{{ $hint }}</p>
    @endif
</div>
@endif
