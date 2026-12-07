{{--
    A code textarea for the «کد سفارشی» element.

    - `dir="ltr"` + `text-left`: code stays left-to-right even inside the
      RTL builder panel.
    - `resize` (both) + `max-w-full`: the owner can enlarge every box, but
      never wider than the sidebar, so the panel can not overflow.
    - The suggestion picker inserts a Persian-labelled snippet at the caret
      and pushes it into Livewire through a synthetic `input` event, so the
      debounced `wire:model` picks the new value up.
--}}
@php
    $snippets = app(\Elearnac\PageBuilder\Support\CodeSuggestions::class)->for((string) $key);
@endphp
<div class="space-y-1.5"
     x-data="{
        open: false,
        q: '',
        snippets: {{ json_encode($snippets, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }},
        filtered() {
            const query = this.q.trim().toLowerCase();
            if (query === '') return this.snippets;
            return this.snippets.filter(s =>
                s.label.toLowerCase().includes(query) || s.code.toLowerCase().includes(query)
            );
        },
        insert(code) {
            const el = this.$refs.editor;
            const start = el.selectionStart ?? el.value.length;
            const end = el.selectionEnd ?? start;
            el.value = el.value.slice(0, start) + code + el.value.slice(end);
            el.dispatchEvent(new Event('input', { bubbles: true }));
            el.focus();
            const caret = start + code.length;
            try { el.setSelectionRange(caret, caret); } catch (e) {}
            this.open = false;
            this.q = '';
        },
     }">
    <textarea x-ref="editor"
              rows="{{ $field['rows'] ?? 3 }}"
              dir="ltr"
              wire:model.live.debounce.300ms="{{ $fieldPath }}"
              class="w-full max-w-full resize rounded-lg border border-slate-200 bg-slate-50 px-2 py-1.5 text-left font-mono text-xs outline-none focus:border-brand-400 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100"></textarea>

    @if (count($snippets))
        <button type="button"
                data-pb-code-suggest
                @click="open = !open; if (open) { $nextTick(() => $refs.filter.focus()); }"
                :aria-expanded="open"
                :aria-controls="'pb-suggest-{{ $key }}'"
                class="inline-flex items-center gap-1.5 rounded-md border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] text-slate-600 transition hover:border-brand-400 hover:text-brand-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-brand-500 dark:hover:text-brand-400">
            <i class="far fa-lightbulb" aria-hidden="true"></i>
            پیشنهاد کد
            <i class="far text-[9px]" :class="open ? 'fa-chevron-up' : 'fa-chevron-down'" aria-hidden="true"></i>
        </button>

        <div x-show="open"
             x-cloak
             id="pb-suggest-{{ $key }}"
             data-pb-code-suggest-panel
             class="rounded-lg border border-slate-200 bg-white p-2 dark:border-slate-700 dark:bg-slate-950">
            <input x-ref="filter"
                   type="search"
                   x-model="q"
                   placeholder="جستجو در پیشنهادها…"
                   class="mb-2 w-full rounded-md border border-slate-200 bg-slate-50 px-2 py-1.5 text-xs outline-none focus:border-brand-400 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            <ul class="max-h-52 space-y-1 overflow-y-auto" role="listbox">
                <template x-for="(s, i) in filtered()" :key="i">
                    <li>
                        <button type="button"
                                @click="insert(s.code)"
                                class="w-full rounded-md px-2 py-1.5 text-right transition hover:bg-brand-50 dark:hover:bg-brand-500/10">
                            <span class="block text-[11px] font-medium text-slate-700 dark:text-slate-200" x-text="s.label"></span>
                            <code class="mt-0.5 block truncate text-[10px] text-slate-400 dark:text-slate-500"
                                  dir="ltr"
                                  x-text="s.code.replace(/\s+/g, ' ')"></code>
                        </button>
                    </li>
                </template>
                <li x-show="filtered().length === 0"
                    class="px-2 py-3 text-center text-[11px] text-slate-400">پیشنهادی پیدا نشد.</li>
            </ul>
        </div>
    @endif
</div>
