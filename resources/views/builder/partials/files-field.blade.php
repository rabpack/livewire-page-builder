<div class="space-y-2" @click.capture="$wire.setFileKey('{{ $key }}')">
    @forelse ($images as $imageIndex => $imageId)
        <div class="flex items-center gap-2 rounded-lg border border-slate-200 bg-white p-1.5 dark:border-slate-700 dark:bg-slate-800">
            <img src="{{ app(\Elearnac\PageBuilder\Services\MediaResolver::class)->url($imageId) }}"
                 class="size-11 rounded-md object-cover" alt="{{ $field['label'] }}">
            <span class="flex-1 truncate text-[10px] text-slate-500">#{{ $imageId }}</span>
            <button type="button" wire:click="removeImage({{ $imageIndex }}, '{{ $key }}')"
                    class="grid size-6 place-items-center rounded-md bg-rose-50 text-xs text-rose-600 hover:bg-rose-100 dark:bg-rose-500/10"
                    aria-label="حذف تصویر">×</button>
        </div>
    @empty
        <p class="rounded-lg border border-dashed border-slate-300 p-2 text-center text-[10px] text-slate-400">هنوز تصویری انتخاب نشده است.</p>
    @endforelse

    @if (config('page-builder.file_manager.component'))
        <button type="button"
                @click.stop="$wire.setFileKey('{{ $key }}').then(() => window.dispatchEvent(new CustomEvent('pb-open-file-manager')))"
                class="flex w-full items-center justify-center gap-2 rounded-lg border border-dashed border-slate-300 bg-white px-3 py-2 text-[11px] font-bold text-slate-600 transition hover:border-brand-400 hover:text-brand-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300"
                aria-label="انتخاب تصویر از مدارک سایت">
            <i class="far fa-images" aria-hidden="true"></i>
            <span>انتخاب تصویر از مدارک سایت</span>
        </button>
    @endif
</div>
