@php
    $position = \Elearnac\PageBuilder\Support\FreeCanvas::position((array) data_get($document, $selected.'.settings', []));
    $base = 'document.'.$selected.'.settings.';
    $fieldClass = 'w-full rounded-lg border border-slate-200 bg-slate-50 px-2 py-1.5 text-xs outline-none focus:border-brand-400 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100';
    $labelClass = 'mb-1 block text-[10px] font-bold text-slate-500 dark:text-slate-400';
@endphp
<div class="rounded-xl border border-brand-200 bg-brand-50/60 p-2.5 dark:border-brand-500/30 dark:bg-brand-500/10"
     data-pb-canvas-position>
    <div class="mb-1.5 flex items-center gap-1.5">
        <span class="grid size-5 shrink-0 place-items-center rounded bg-brand-500 text-white"><i class="far fa-arrows text-[10px]"></i></span>
        <p class="text-[11px] font-extrabold text-brand-700 dark:text-brand-200">موقعیت در بوم آزاد</p>
    </div>
    <p class="mb-2 text-[10px] leading-5 text-slate-500 dark:text-slate-400">
        المان را در پیش‌نمایش بگیرید و هر جا رها کنید؛ یا با اعداد زیر دقیق تنظیمش کنید. برای تغییر عرض و ارتفاع، لبه یا گوشه‌ی المان را با موس بکشید. مقدار منفی یا بیشتر از ۱۰۰٪ المان را بیرون از بوم (بالا، پایین و دو طرف) قرار می‌دهد.
    </p>

    <label class="{{ $labelClass }}">واحد موقعیت</label>
    <select wire:model.live="{{ $base }}canvas_unit" data-pb-canvas-field="canvas_unit" class="{{ $fieldClass }} mb-2">
        <option value="%">درصد نسبت به بوم</option>
        <option value="px">پیکسل</option>
    </select>

    <div class="mb-2 grid grid-cols-2 gap-1.5">
        <div>
            <label class="{{ $labelClass }}">افقی (X)</label>
            <input type="number" step="any" min="-5000" max="5000" value="{{ $position['x'] }}"
                   wire:model.live="{{ $base }}canvas_x" data-pb-canvas-field="canvas_x" class="{{ $fieldClass }}">
        </div>
        <div>
            <label class="{{ $labelClass }}">عمودی (Y)</label>
            <input type="number" step="any" min="-5000" max="5000" value="{{ $position['y'] }}"
                   wire:model.live="{{ $base }}canvas_y" data-pb-canvas-field="canvas_y" class="{{ $fieldClass }}">
        </div>
        <div>
            <label class="{{ $labelClass }}">عرض (۰ = خودکار)</label>
            <input type="number" step="any" min="0" max="5000" value="{{ $position['width'] }}"
                   wire:model.live="{{ $base }}canvas_w" data-pb-canvas-field="canvas_w" class="{{ $fieldClass }}">
        </div>
        <div>
            <label class="{{ $labelClass }}">ارتفاع (۰ = خودکار)</label>
            <input type="number" step="any" min="0" max="5000" value="{{ $position['height'] }}"
                   wire:model.live="{{ $base }}canvas_h" data-pb-canvas-field="canvas_h" class="{{ $fieldClass }}">
        </div>
        <div class="col-span-2">
            <label class="{{ $labelClass }}">ترتیب لایه</label>
            <input type="number" step="1" min="-50" max="99" value="{{ $position['z'] }}"
                   wire:model.live="{{ $base }}canvas_z" data-pb-canvas-field="canvas_z" class="{{ $fieldClass }}">
        </div>
    </div>

    <div class="mb-2 grid grid-cols-4 gap-1">
        <button type="button" title="چپ (سمت پایان)" wire:click="nudgeCanvasPosition('x', 1)"
                class="rounded-lg bg-white px-1 py-1.5 text-[11px] font-bold text-slate-600 shadow-sm hover:text-brand-600 dark:bg-slate-800 dark:text-slate-300"><i class="far fa-arrow-left"></i></button>
        <button type="button" title="راست (سمت شروع)" wire:click="nudgeCanvasPosition('x', -1)"
                class="rounded-lg bg-white px-1 py-1.5 text-[11px] font-bold text-slate-600 shadow-sm hover:text-brand-600 dark:bg-slate-800 dark:text-slate-300"><i class="far fa-arrow-right"></i></button>
        <button type="button" title="بالا" wire:click="nudgeCanvasPosition('y', -1)"
                class="rounded-lg bg-white px-1 py-1.5 text-[11px] font-bold text-slate-600 shadow-sm hover:text-brand-600 dark:bg-slate-800 dark:text-slate-300"><i class="far fa-arrow-up"></i></button>
        <button type="button" title="پایین" wire:click="nudgeCanvasPosition('y', 1)"
                class="rounded-lg bg-white px-1 py-1.5 text-[11px] font-bold text-slate-600 shadow-sm hover:text-brand-600 dark:bg-slate-800 dark:text-slate-300"><i class="far fa-arrow-down"></i></button>
    </div>

    <div class="flex flex-wrap items-center gap-1">
        <button type="button" wire:click="setCanvasPlacement('above')"
                class="rounded-md bg-white px-2 py-1 text-[10px] font-bold text-slate-600 shadow-sm hover:text-brand-600 dark:bg-slate-800 dark:text-slate-300">بالای بوم</button>
        <button type="button" wire:click="setCanvasPlacement('below')"
                class="rounded-md bg-white px-2 py-1 text-[10px] font-bold text-slate-600 shadow-sm hover:text-brand-600 dark:bg-slate-800 dark:text-slate-300">پایین بوم</button>
        <button type="button" wire:click="setCanvasPlacement('start')"
                class="rounded-md bg-white px-2 py-1 text-[10px] font-bold text-slate-600 shadow-sm hover:text-brand-600 dark:bg-slate-800 dark:text-slate-300">کنار بوم (شروع)</button>
        <button type="button" wire:click="setCanvasPlacement('end')"
                class="rounded-md bg-white px-2 py-1 text-[10px] font-bold text-slate-600 shadow-sm hover:text-brand-600 dark:bg-slate-800 dark:text-slate-300">کنار بوم (پایان)</button>
        <button type="button" wire:click="resetCanvasPosition"
                class="rounded-md bg-slate-900 px-2 py-1 text-[10px] font-bold text-white hover:bg-slate-700 dark:bg-brand-500">بازنشانی</button>
    </div>
</div>
