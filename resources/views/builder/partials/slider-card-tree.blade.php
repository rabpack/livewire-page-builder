@php
    $settings = (array) ($block['settings'] ?? []);
    $type = (string) ($block['type'] ?? '');
    $label = \Elearnac\PageBuilder\Support\SliderCardElements::label($type, $settings);
    $icon = \Elearnac\PageBuilder\Support\SliderCardElements::icon($type, $settings);
@endphp
<div class="rounded-lg border border-slate-100 bg-slate-50/70 dark:border-slate-700 dark:bg-slate-900/50" data-card-path="{{ $path }}">
    <div class="flex items-center gap-1 px-1.5 py-1" style="margin-inline-start: {{ $depth * 10 }}px">
        <button type="button" wire:click="selectBlock('{{ $path }}')" class="flex min-w-0 flex-1 items-center gap-1.5 rounded px-1 py-1 text-start hover:bg-brand-50 dark:hover:bg-brand-500/10">
            <i class="{{ $icon }} shrink-0 text-[10px] text-brand-500"></i>
            <span class="truncate text-[10px] font-bold text-slate-600 dark:text-slate-300">{{ $label }}</span>
        </button>
        <button type="button" wire:click="moveBlock('{{ $path }}', -1)" title="بالا" class="grid size-6 place-items-center rounded text-slate-400 hover:bg-white hover:text-brand-600 dark:hover:bg-slate-800"><i class="far fa-arrow-up text-[9px]"></i></button>
        <button type="button" wire:click="moveBlock('{{ $path }}', 1)" title="پایین" class="grid size-6 place-items-center rounded text-slate-400 hover:bg-white hover:text-brand-600 dark:hover:bg-slate-800"><i class="far fa-arrow-down text-[9px]"></i></button>
        <button type="button" wire:click="duplicateBlock('{{ $path }}')" title="کپی" class="grid size-6 place-items-center rounded text-slate-400 hover:bg-white hover:text-brand-600 dark:hover:bg-slate-800"><i class="far fa-copy text-[9px]"></i></button>
        <button type="button" wire:click="removeBlock('{{ $path }}')" title="حذف" class="grid size-6 place-items-center rounded text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-500/10"><i class="far fa-trash-alt text-[9px]"></i></button>
    </div>
    @if ($type === 'container' && count((array) ($block['children'] ?? [])) > 0)
        <div class="space-y-1 px-1 pb-1">
            @foreach ($block['children'] as $index => $child)
                @include('page-builder::builder.partials.slider-card-tree', [
                    'block' => $child, 'path' => $path.'.children.'.$index, 'depth' => $depth + 1,
                ])
            @endforeach
        </div>
    @endif
</div>
