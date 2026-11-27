{{--
    Searchable dropdown. The search input lives INSIDE the dropdown panel and
    filters instantly. NOT a native <select>. Keeps Livewire binding intact via
    a hidden input. No classes/coding needed for the end user.

    @include('page-builder::builder.partials.pb-searchable-select', [
        'wireModel' => null, 'wireChange' => null, 'value' => '',
        'options' => [ ['value'=>..,'label'=>..,'group'=>..], ... ],
        'placeholder' => '— انتخاب —', 'searchPlaceholder' => 'جستجو...',
    ])
--}}
@php
    $wireModel = $wireModel ?? null;
    $wireChange = $wireChange ?? null;
    $value = (string) ($value ?? '');
    $options = array_values($options ?? []);
    $placeholder = $placeholder ?? '— انتخاب —';
    $searchPlaceholder = $searchPlaceholder ?? 'جستجو...';
    $inputClass = $inputClass ?? 'flex w-full items-center justify-between gap-2 rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-xs outline-none focus:border-brand-400 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100';
    $wireChangeJs = $wireChange ? htmlspecialchars($wireChange, ENT_QUOTES, 'UTF-8') : '';
@endphp

<div class="relative"
     x-data="pbSelect(@js($value), @js($options), @js($placeholder))"
     @click.away="open=false">
    {{-- Livewire-bound hidden input; $event.target.value == chosen value --}}
    <input type="hidden" x-ref="hidden"
           @if ($wireModel) wire:model.live="{{ $wireModel }}" @endif
           @if ($wireChange) wire:change="{{ $wireChange }}" @endif
           value="{{ $value }}">

    <button type="button" class="{{ $inputClass }}" @click="open=!open" x-bind:aria-expanded="open" aria-haspopup="listbox">
        <span class="min-w-0 truncate" x-text="selectedLabel"></span>
        <i class="far fa-chevron-down shrink-0 text-[10px] text-slate-400"></i>
    </button>

    <div x-show="open" x-cloak class="absolute inset-x-0 z-50 mt-1 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl dark:border-slate-700 dark:bg-slate-900" @click.stop>
        <div class="border-b border-slate-100 p-1.5 dark:border-slate-800">
            <input type="search" x-model="q" x-ref="search" placeholder="{{ $searchPlaceholder }}" title="{{ $searchPlaceholder }}"
                   class="w-full rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-[11px] outline-none focus:border-brand-400 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
                   @click.stop @keydown.escape="open=false">
        </div>
        <div class="max-h-56 overflow-y-auto p-1" role="listbox">
            <button type="button" class="w-full rounded-lg px-2 py-1.5 text-right text-xs text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800"
                    @click="choose({value:'',label:placeholder})" x-show="filtered.some(o=>o.value==='') || true">
                {{ $placeholder }}
            </button>
            <template x-for="opt in filtered" :key="opt.group + '::' + opt.value">
                <button type="button" role="option"
                        class="w-full rounded-lg px-2 py-1.5 text-right text-xs hover:bg-brand-50 hover:text-brand-700 dark:hover:bg-slate-800 dark:hover:text-brand-200"
                        :class="opt.value===value ? 'bg-brand-50 font-bold text-brand-700 dark:bg-slate-800 dark:text-brand-200' : 'text-slate-700 dark:text-slate-200'"
                        @click="choose(opt)">
                    <span x-text="opt.group ? opt.group + ' — ' + opt.label : opt.label"></span>
                </button>
            </template>
            <p x-show="filtered.length===0" class="px-2 py-2 text-center text-[11px] text-slate-400">نتیجهای یافت نشد</p>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        window.Alpine.data('pbSelect', (initial, options, placeholder) => ({
            open: false,
            q: '',
            value: initial,
            options: options,
            placeholder: placeholder,
            get selectedLabel() {
                const f = this.options.find(o => o.value === this.value);
                return f ? (f.group ? f.group + ' — ' + f.label : f.label) : (this.value || this.placeholder);
            },
            get filtered() {
                const t = (this.q || '').toLowerCase().trim();
                const opts = this.options.filter(o => o.value !== '');
                if (t === '') return opts;
                return opts.filter(o => ((o.label || '') + ' ' + (o.group || '') + ' ' + (o.value || '')).toLowerCase().includes(t));
            },
            choose(opt) {
                this.value = opt.value;
                this.open = false;
                this.q = '';
                const hidden = this.$refs.hidden;
                hidden.value = opt.value;
                hidden.dispatchEvent(new Event('change', { bubbles: true }));
                hidden.dispatchEvent(new Event('input', { bubbles: true }));
            },
            init() {},
        }));
    });
</script>
