@php
    $optionType = $option['type'] ?? 'text';
    $optionValue = data_get($fieldValue, $option['path'], data_get($defaults ?? [], $option['path']));
    $inherit = (bool) ($option['inherit'] ?? false);
    $fallbackPath = $option['fallback'] ?? null;
    $fallbackValue = $fallbackPath === null
        ? ''
        : (string) data_get($fieldValue, $fallbackPath, data_get($defaults ?? [], $fallbackPath, ''));
    $controlClass = 'w-full rounded-lg border border-slate-200 bg-slate-50 px-2 py-1.5 text-xs outline-none focus:border-brand-400 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100';
@endphp
<div class="@if (in_array($optionType, ['switch', 'icon'], true) || ($option['wide'] ?? false)) col-span-2 @endif" data-slider-option="{{ $option['path'] }}">
    @if ($optionType === 'switch')
        <label class="relative flex cursor-pointer items-center justify-between gap-2 rounded-lg bg-slate-50 px-2 py-1.5 dark:bg-slate-900/70">
            <span class="text-[10px] font-bold text-slate-600 dark:text-slate-300">{{ $option['label'] }}</span>
            <span class="inline-flex items-center gap-2">
                <input type="checkbox" role="switch" aria-label="{{ $option['label'] }}" wire:model.live="{{ $optionPath }}" class="peer sr-only">
                <span class="relative h-5 w-9 rounded-full bg-slate-300 transition-colors peer-checked:bg-brand-500 dark:bg-slate-600 after:absolute after:start-0.5 after:top-0.5 after:size-4 after:rounded-full after:bg-white after:shadow after:transition-transform peer-checked:after:translate-x-4 rtl:peer-checked:after:-translate-x-4"></span>
                <span class="w-8 text-[9px] text-slate-400">{{ $optionValue ? 'فعال' : 'خاموش' }}</span>
            </span>
        </label>
    @elseif ($optionType === 'icon')
        <span class="mb-1 block text-[10px] font-bold text-slate-600 dark:text-slate-300">{{ $option['label'] }}</span>
        @include('page-builder::builder.partials.icon-field', [
            'fieldPath' => $optionPath,
            'value' => (string) $optionValue,
        ])
    @else
        <label class="block text-[10px] font-bold text-slate-600 dark:text-slate-300">
            <span class="mb-1 flex items-center justify-between gap-1">
                <span>{{ $option['label'] }}</span>
                @if ($inherit)
                    <button type="button" wire:click="resetSliderAppearanceValue('{{ $option['path'] }}')"
                            title="بازگشت به استایل مشترک هر دو فلش"
                            data-slider-inherit="{{ $option['path'] }}"
                            class="inline-flex items-center gap-0.5 rounded-md bg-slate-100 px-1 py-0.5 text-[9px] font-bold text-slate-500 transition-colors hover:bg-brand-50 hover:text-brand-700 dark:bg-slate-800 dark:text-slate-400 dark:hover:bg-brand-500/15 dark:hover:text-brand-200">
                        <i class="far fa-undo text-[8px]" aria-hidden="true"></i>
                        مشترک
                    </button>
                @endif
            </span>
            @if ($optionType === 'select')
                <select wire:model.live="{{ $optionPath }}" class="{{ $controlClass }}">
                    @foreach ($option['options'] ?? [] as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            @elseif ($optionType === 'number')
                <input type="number" dir="ltr" min="{{ $option['min'] ?? 0 }}" max="{{ $option['max'] ?? 10000 }}" step="{{ $option['step'] ?? 1 }}"
                       @if ($inherit) placeholder="مشترک" @endif
                       wire:model.live.debounce.250ms="{{ $optionPath }}" class="{{ $controlClass }} text-center">
            @elseif ($optionType === 'color')
                <span class="flex items-center gap-2">
                    <input type="color" aria-label="{{ $option['label'] }}" value="{{ $optionValue ?: ($fallbackValue ?: '#ffffff') }}"
                           wire:model.live="{{ $optionPath }}"
                           class="size-8 shrink-0 cursor-pointer rounded-md border border-slate-200 bg-transparent p-0.5 dark:border-slate-700">
                    <input type="text" dir="ltr" placeholder="{{ $fallbackValue !== '' ? $fallbackValue : '#rrggbb' }}"
                           wire:model.live.debounce.250ms="{{ $optionPath }}" class="{{ $controlClass }}">
                </span>
            @else
                <input type="text" wire:model.live.debounce.250ms="{{ $optionPath }}" class="{{ $controlClass }}">
            @endif
        </label>
    @endif
</div>
