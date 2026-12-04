@php
    $source = (string) data_get($document, $selected.'.settings.source', 'manual');
    $fields = app(\Elearnac\PageBuilder\Services\SliderSourceCatalog::class)->fields($source);
    $moneyOptions = ['' => 'بدون مقدار'];
    foreach ($fields as $key => $field) {
        if (in_array($field['type'], ['money', 'number'], true)) {
            $moneyOptions[$key] = $field['label'];
        }
    }
    $pricing = (array) $fieldValue;
    $input = 'w-full rounded-lg border border-slate-200 bg-slate-50 px-2 py-1.5 text-xs outline-none focus:border-brand-400 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100';
@endphp
<div class="space-y-2" data-testid="slider-pricing-settings">
    <p class="rounded-lg bg-slate-50 p-2 text-[10px] leading-5 text-slate-500 dark:bg-slate-900 dark:text-slate-400">فیلدها فقط از فهرست مجاز همین منبع انتخاب می‌شوند. هر نقش قیمت را می‌توانید با المان «قیمت» در جای دلخواه کارت قرار دهید.</p>
    <label class="block text-[10px] font-bold text-slate-600 dark:text-slate-300">فیلد قیمت
        <select wire:model.live="{{ $fieldPath }}.price_field" class="{{ $input }} mt-1">
            @foreach ($moneyOptions as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach
        </select>
    </label>
    <label class="block text-[10px] font-bold text-slate-600 dark:text-slate-300">فیلد تخفیف
        <select wire:model.live="{{ $fieldPath }}.discount_field" class="{{ $input }} mt-1">
            @foreach ($moneyOptions as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach
        </select>
    </label>
    <div class="grid grid-cols-2 gap-2">
        <label class="text-[10px] font-bold text-slate-600 dark:text-slate-300">نوع تخفیف
            <select wire:model.live="{{ $fieldPath }}.discount_type" class="{{ $input }} mt-1">
                <option value="amount">مبلغ ثابت</option><option value="percent">درصد</option>
            </select>
        </label>
        <label class="text-[10px] font-bold text-slate-600 dark:text-slate-300">قیمت ذخیره‌شده
            <select wire:model.live="{{ $fieldPath }}.price_representation" class="{{ $input }} mt-1">
                <option value="base">قبل از تخفیف است</option><option value="final">بعد از تخفیف است</option>
            </select>
        </label>
    </div>
    <p class="rounded-lg bg-brand-50 px-2 py-1.5 text-[10px] leading-5 text-brand-800 dark:bg-brand-500/10 dark:text-brand-200">
        {{ ($pricing['price_representation'] ?? 'base') === 'final'
            ? 'قیمت فیلد، مبلغ نهایی است؛ قیمت قبل از تخفیف با معکوس‌کردن تخفیف محاسبه می‌شود.'
            : 'قیمت فیلد، مبلغ اصلی است؛ قیمت نهایی با کم‌کردن تخفیف محاسبه می‌شود.' }}
    </p>
    <div class="grid grid-cols-2 gap-2">
        <label class="text-[10px] font-bold text-slate-600 dark:text-slate-300">واحد پول
            <input type="text" wire:model.live.debounce.300ms="{{ $fieldPath }}.currency" class="{{ $input }} mt-1">
        </label>
        <label class="text-[10px] font-bold text-slate-600 dark:text-slate-300">اعشار (۰ تا ۴)
            <input type="number" min="0" max="4" wire:model.live="{{ $fieldPath }}.decimals" class="{{ $input }} mt-1">
        </label>
    </div>
    <label class="block text-[10px] font-bold text-slate-600 dark:text-slate-300">متن قیمت صفر
        <input type="text" wire:model.live.debounce.300ms="{{ $fieldPath }}.free_label" class="{{ $input }} mt-1">
    </label>
</div>
