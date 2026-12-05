@php
    $isSelected = $selected === $layer['path'];
    $indent = 8 + ($depth * 14);
@endphp
<div class="pb-layer-group" data-pb-layer="{{ $layer['path'] }}">
    <div x-data="{ editing: false, draft: @js($layer['label']), selectTimer: null }"
         draggable="true"
         ondragstart="event.stopPropagation();event.dataTransfer.setData('text/plain','layer:{{ $layer['path'] }}');event.dataTransfer.effectAllowed='move'"
         ondragover="event.preventDefault();event.stopPropagation()"
         ondrop="event.preventDefault();event.stopPropagation();window.dispatchEvent(new CustomEvent('pb-layer-drop',{detail:{from:event.dataTransfer.getData('text/plain').replace('layer:',''),to:@js($layer['path']),place:'before'}}))"
         class="pb-layer-row group/layer flex items-center gap-1 border-b border-slate-100 px-2 py-1.5 text-[11px] transition-colors last:border-b-0 dark:border-slate-800 {{ $isSelected ? 'pb-layer-active bg-brand-50 text-brand-700 dark:bg-brand-500/15 dark:text-brand-300' : 'text-slate-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-800/70' }} {{ $layer['hidden'] ? 'opacity-50' : '' }}"
         style="padding-inline-start: {{ $indent }}px">
        <i class="{{ $layer['icon'] }} size-3.5 shrink-0 text-brand-500"></i>

        <template x-if="editing">
            <input type="text" x-model="draft" x-ref="rename"
                   @keydown.enter.prevent="$wire.renameBlock('{{ $layer['path'] }}', draft); editing=false"
                   @keydown.escape.prevent="editing=false"
                   @blur="if (draft !== @js($layer['label'])) $wire.renameBlock('{{ $layer['path'] }}', draft); editing=false"
                   class="min-w-0 flex-1 rounded border border-brand-300 bg-white px-1 py-0.5 text-[11px] dark:border-brand-500/40 dark:bg-slate-900">
        </template>
        <template x-if="!editing">
            <button type="button"
                    @click="clearTimeout(selectTimer); selectTimer=setTimeout(() => window.dispatchEvent(new CustomEvent('pb-select',{detail:{path:'{{ $layer['path'] }}'}})), 220)"
                    @dblclick="clearTimeout(selectTimer); editing=true; $nextTick(() => $refs.rename && $refs.rename.focus())"
                    title="انتخاب — دوبار کلیک برای تغییر نام"
                    class="min-w-0 flex-1 truncate text-right font-bold">
                {{ $layer['label'] }}
            </button>
        </template>

        {{-- Action buttons: `pb-layer-action` is hidden until the row is hovered
             OR selected, but a touch device has no hover — the media query in
             the builder layout forces them visible there (owner report: layer
             controls «مخفی» on a phone). --}}
        <button type="button" @click="editing=true; $nextTick(() => $refs.rename && $refs.rename.focus())"
                title="تغییر نام لایه"
                class="pb-layer-action grid size-5 shrink-0 place-items-center rounded hover:bg-slate-200 dark:hover:bg-slate-700"><i class="far fa-pencil text-[9px]"></i></button>
        <button type="button" wire:click="toggleBlockVisibility('{{ $layer['path'] }}')"
                title="{{ $layer['hidden'] ? 'نمایش لایه' : 'پنهان کردن لایه' }}"
                class="grid size-5 shrink-0 place-items-center rounded hover:bg-slate-200 dark:hover:bg-slate-700">
            <i class="{{ $layer['hidden'] ? 'far fa-eye-slash' : 'far fa-eye' }} text-[10px]"></i>
        </button>
        <button type="button" title="جابهجایی به بالا"
                onclick="event.stopPropagation();window.dispatchEvent(new CustomEvent('pb-move',{detail:{path:'{{ $layer['path'] }}',direction:-1}}))"
                class="pb-layer-action grid size-5 shrink-0 place-items-center rounded hover:bg-slate-200 dark:hover:bg-slate-700"><i class="far fa-arrow-up text-[9px]"></i></button>
        <button type="button" title="جابهجایی به پایین"
                onclick="event.stopPropagation();window.dispatchEvent(new CustomEvent('pb-move',{detail:{path:'{{ $layer['path'] }}',direction:1}}))"
                class="pb-layer-action grid size-5 shrink-0 place-items-center rounded hover:bg-slate-200 dark:hover:bg-slate-700"><i class="far fa-arrow-down text-[9px]"></i></button>
        <button type="button" wire:click="duplicateBlock('{{ $layer['path'] }}')" title="کپی لایه"
                class="pb-layer-action grid size-5 shrink-0 place-items-center rounded hover:bg-slate-200 dark:hover:bg-slate-700"><i class="far fa-copy text-[9px]"></i></button>
        <button type="button" wire:click="removeBlock('{{ $layer['path'] }}')" title="حذف لایه"
                class="pb-layer-action grid size-5 shrink-0 place-items-center rounded text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-500/10"><i class="far fa-trash-alt text-[9px]"></i></button>
    </div>
    @foreach ($layer['children'] as $child)
        @include('page-builder::builder.partials.layer-item', ['layer' => $child, 'depth' => $depth + 1])
    @endforeach
    @if ($layer['has_children'])
        @include('page-builder::builder.partials.layer-drop', ['parent' => $layer['path']])
    @endif
</div>
