@php
    // One visual control for a single (property, device, light|dark) value.
    // Native elements only — accessible, fast, and readable by screen readers.
    $wireCall = $call($mode); // "setStyleValue('0', 'width', 'desktop', 'light', "
    $value = (string) $value;
    $fallback = (string) ($fallback ?? '');
    $unit = (string) $unit;
    $isColor = $kind === 'color';
    $isKeyword = $kind === 'keyword';
    $isScale = $kind === 'scale';
    $valueIsPreset = $isScale && $unit === '' && collect($options)->contains(fn (array $option): bool => (string) $option['value'] === $value);
    $displayValue = $isColor && $value === '' ? $fallback : $value;
    $hex = ($isColor && $displayValue !== '' && preg_match('/^#[0-9a-fA-F]{3,8}$/', $displayValue)) ? $displayValue : '';
    $numeric = ($isScale && $value !== '' && ! $valueIsPreset && is_numeric($value)) ? $value : '';
@endphp
<div class="grid grid-cols-[minmax(0,1fr)_auto] gap-1">
    <div class="min-w-0">
        @if ($isKeyword)
            <select wire:change="{{ $wireCall }}$event.target.value, '')"
                    class="w-full rounded-lg border border-slate-200 bg-white px-1.5 py-1 text-[11px] outline-none focus:border-brand-400 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                <option value="">—</option>
                @foreach ($options as $option)
                    <option value="{{ $option['value'] }}" {{ $value === (string) $option['value'] ? 'selected' : '' }}>{{ $option['label'] }}</option>
                @endforeach
            </select>
        @elseif ($isColor)
            <div class="flex items-center gap-1">
                <input type="color" value="{{ $hex !== '' ? $hex : '#ffffff' }}" aria-label="{{ $definition['label'] }} — انتخاب رنگ"
                       wire:change="{{ $wireCall }}$event.target.value, '')"
                       class="size-7 shrink-0 cursor-pointer rounded-md border border-slate-200 bg-transparent p-0.5 dark:border-slate-700">
                <input type="text" dir="ltr" value="{{ $value }}" placeholder="{{ $value === '' && $fallback !== '' ? 'خالی = '.$fallback : 'کد رنگ یا نام (slate-900)' }}"
                       wire:input.debounce.400ms="{{ $wireCall }}$event.target.value, '')"
                       class="min-w-0 flex-1 rounded-lg border border-slate-200 bg-white px-1.5 py-1 text-[11px] outline-none focus:border-brand-400 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
            </div>
        @elseif ($isScale)
            <select wire:change="{{ $wireCall }}\$event.target.value, '')"
                    title="مقادیر آماده"
                    class="w-full rounded-lg border border-slate-200 bg-white px-1.5 py-1 text-[11px] outline-none focus:border-brand-400 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                <option value="" {{ $value === '' || ! $valueIsPreset ? 'selected' : '' }}>مقدار دلخواه…</option>
                @foreach ($options as $option)
                    <option value="{{ $option['value'] }}" {{ $valueIsPreset && $value === $option['value'] ? 'selected' : '' }}>{{ $option['label'] }}</option>
                @endforeach
            </select>
        @else
            <input type="text" dir="ltr" value="{{ $value }}" wire:input.debounce.400ms="{{ $wireCall }}$event.target.value, '')"
                   class="w-full rounded-lg border border-slate-200 bg-white px-1.5 py-1 text-[11px] outline-none focus:border-brand-400 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
        @endif
    </div>

    @if ($isScale)
        <div class="flex items-center gap-1">
            <input type="number" step="any" value="{{ $numeric }}" aria-label="{{ $definition['label'] }} — مقدار عددی"
                   wire:input.debounce.400ms="{{ $wireCall }}$event.target.value, $el.nextElementSibling.value)"
                   class="w-16 rounded-lg border border-slate-200 bg-white px-1 py-1 text-center text-xs outline-none focus:border-brand-400 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
            <select aria-label="واحد" title="واحد مقدار"
                    wire:change="if ($el.previousElementSibling.value !== '') {{ $wireCall }}$el.previousElementSibling.value, $event.target.value)"
                    class="rounded-lg border border-slate-200 bg-white px-1.5 py-1 text-xs font-bold outline-none focus:border-brand-400 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                @foreach ($unitOptions as $unitValue => $unitLabel)
                    @if ($unitValue !== '' || $defaultUnit === '')
                        <option value="{{ $unitValue }}" {{ ($unit !== '' ? $unit : $defaultUnit) === $unitValue ? 'selected' : '' }}>{{ $unitValue === '' ? 'توکن' : $unitLabel }}</option>
                    @endif
                @endforeach
            </select>
        </div>
    @endif
</div>
