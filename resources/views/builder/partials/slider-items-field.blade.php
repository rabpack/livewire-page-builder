@php
    $items = array_values((array) $fieldValue);
@endphp
<div class="space-y-2" data-testid="slider-manual-items">
    @foreach ($items as $index => $item)
        <div class="rounded-lg border border-slate-200 bg-slate-50/60 p-2 dark:border-slate-700 dark:bg-slate-900/50">
            <div class="mb-2 flex items-center justify-between">
                <span class="text-[10px] font-extrabold text-slate-600 dark:text-slate-300">اسلاید {{ $index + 1 }}</span>
                <button type="button" wire:click="removeRepeaterItem('items', {{ $index }})" class="text-[10px] font-bold text-rose-500">حذف</button>
            </div>
            <div class="space-y-2">
                <input type="text" wire:model.live.debounce.300ms="{{ $fieldPath }}.{{ $index }}.title" placeholder="عنوان" class="w-full rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-800">
                <textarea rows="2" wire:model.live.debounce.300ms="{{ $fieldPath }}.{{ $index }}.text" placeholder="متن کوتاه" class="w-full rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-800"></textarea>
                <input type="text" dir="ltr" wire:model.live.debounce.300ms="{{ $fieldPath }}.{{ $index }}.url" placeholder="https://... یا /page" class="w-full rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-800">
                <div class="grid grid-cols-2 gap-2">
                    <input type="number" wire:model.live.debounce.300ms="{{ $fieldPath }}.{{ $index }}.price" placeholder="قیمت" class="w-full rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-800">
                    <input type="number" wire:model.live.debounce.300ms="{{ $fieldPath }}.{{ $index }}.discount" placeholder="تخفیف" class="w-full rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-800">
                </div>
                @php
                    $imageId = data_get($item, 'image');
                    $imageUrl = app(\Elearnac\PageBuilder\Services\MediaResolver::class)->url(is_array($imageId) ? reset($imageId) : $imageId);
                @endphp
                <div class="flex items-center gap-2">
                    @if ($imageUrl)
                        <img src="{{ $imageUrl }}" alt="تصویر اسلاید" class="size-10 rounded-md object-cover">
                    @endif
                    <button type="button" wire:click="setSliderItemImage({{ $index }})" class="flex-1 rounded-lg border border-brand-300 px-2 py-1.5 text-[10px] font-bold text-brand-600 dark:border-brand-500/40 dark:text-brand-300">
                        <i class="far fa-image me-1"></i>{{ $imageUrl ? 'تغییر تصویر' : 'انتخاب تصویر از مدارک' }}
                    </button>
                    @if ($imageId)
                        <button type="button" wire:click="removeSliderItemImage({{ $index }})" title="حذف تصویر" class="grid size-8 place-items-center text-rose-500"><i class="far fa-times"></i></button>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
    <button type="button" wire:click="addRepeaterItem('items')" class="w-full rounded-lg border border-dashed border-brand-400 py-2 text-[11px] font-bold text-brand-600 dark:text-brand-300">
        <i class="far fa-plus me-1"></i>افزودن اسلاید
    </button>
</div>
