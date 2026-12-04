@php
    $cardPath = $selected.'.settings.card';
    $cardBlocks = (array) $fieldValue;
@endphp
<div class="space-y-3" data-testid="slider-card-designer">
    <div class="rounded-lg bg-brand-50 p-2 text-[10px] leading-5 text-brand-800 dark:bg-brand-500/10 dark:text-brand-200">
        یکی از قالبهای آماده را انتخاب کنید یا کارت را المان‌به‌المان بسازید. روی هر بخش کارت در پیشنمایش هم می‌توانید کلیک کنید. تغییر قالب آماده، کارت فعلی را جایگزین می‌کند و با Undo قابل بازگشت است.
    </div>
    <div class="grid grid-cols-2 gap-1.5">
        @foreach (\Elearnac\PageBuilder\Support\SliderCardPresets::options() as $preset => $label)
            <button type="button" wire:click="applySliderCardPreset('{{ $preset }}')" data-preset="{{ $preset }}"
                    class="rounded-lg border border-slate-200 bg-slate-50 px-2 py-2 text-[10px] font-bold text-slate-600 hover:border-brand-400 hover:text-brand-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300">
                {{ $label }}
            </button>
        @endforeach
    </div>

    <div class="rounded-lg border border-slate-200 dark:border-slate-700">
        <p class="border-b border-slate-100 px-2.5 py-2 text-[11px] font-extrabold text-slate-700 dark:border-slate-700 dark:text-slate-200">المانهای داخل کارت</p>
        <div class="space-y-1 p-2">
            @forelse ($cardBlocks as $index => $block)
                @include('page-builder::builder.partials.slider-card-tree', [
                    'block' => $block, 'path' => $cardPath.'.'.$index, 'depth' => 0,
                ])
            @empty
                <p class="py-4 text-center text-[10px] text-slate-400">کارت خالی است؛ از دکمه‌های پایین یک المان اضافه کنید.</p>
            @endforelse
        </div>
    </div>

    <details class="rounded-lg border border-dashed border-brand-300 bg-brand-50/40 dark:border-brand-500/30 dark:bg-brand-500/10"
             @if ($cardBlocks === []) open @endif
             x-data="{ open: @js($cardBlocks === []) }"
             x-bind:open="open"
             x-on:toggle="open = $el.open">
        <summary class="cursor-pointer px-2.5 py-2 text-[11px] font-extrabold text-brand-700 dark:text-brand-200">افزودن المان به کارت</summary>
        <div class="grid grid-cols-3 gap-1.5 p-2 pt-0">
            @foreach (\Elearnac\PageBuilder\Support\SliderCardElements::options() as $cardType => $cardElement)
                <button type="button" wire:click="addSliderCardElement('{{ $cardType }}', '{{ $cardPath }}')" data-card-element="{{ $cardType }}"
                        class="flex min-h-14 flex-col items-center justify-center gap-1 rounded-lg bg-white px-1 py-2 text-[10px] font-bold text-slate-600 hover:text-brand-600 dark:bg-slate-800 dark:text-slate-300">
                    <i class="{{ $cardElement['icon'] }} text-brand-500"></i>{{ $cardElement['label'] }}
                </button>
            @endforeach
        </div>
    </details>
</div>
