{{--
    A code editor box for the «کد سفارشی» element — modelled on editors like
    VSCode:

    - `dir="ltr"` + `text-left`: code stays left-to-right inside the RTL panel.
    - Word autocomplete (`data-pb-code-complete`): while typing, the matching
      words of the field's catalog pop up **right at the caret** (a mirror div
      measures the caret's x/y, the list flips above when there is no room
      below). ↑/↓ pick, Enter/Tab accepts, Esc closes the list first — the
      `data-pb-overlay` flag keeps the builder from deselecting the block.
    - HTML tags close themselves: typing `>` after `<div` writes `</div>` and
      leaves the caret between the tags (void elements like `<img>` are left
      alone). Programmatic writes (snippets, completions) never trigger it.
    - The «پیشنهاد کد» picker (`data-pb-code-suggest`) inserts a Persian-
      labelled snippet at the caret through the shared `write()`, so the
      debounced `wire:model` picks it up.
    - «تمام‌صفحه» (`data-pb-code-full`): the box takes over the viewport so
      long code can be written comfortably; Esc leaves it again.
    - `resize` + `max-w-full`: the box can be enlarged, but never wider than
      the sidebar, so the panel can not overflow.
--}}
@php
    $catalog = app(\Elearnac\PageBuilder\Support\CodeSuggestions::class);
    $snippets = $catalog->for((string) $key);
    $words = $catalog->wordsFor((string) $key);
@endphp
<div class="space-y-1.5"
     :class="full ? 'fixed inset-0 z-[80] m-0 overflow-y-auto bg-white p-4 shadow-2xl dark:bg-slate-900' : ''"
     :data-pb-overlay="(suggest || open || full) ? '1' : null"
     @keydown.escape.window="dismiss()"
     x-data="{
        open: false,
        full: false,
        suggest: false,
        writing: false,
        q: '',
        caret: null,
        active: 0,
        matches: [],
        pop: { top: 0, left: 0, width: 260, line: 0, caretTop: 0 },
        snippets: {{ json_encode($snippets, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }},
        words: {{ json_encode($words, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }},
        voidTags: ['br','hr','img','input','meta','link','source','area','base','col','embed','param','track','wbr'],
        filtered() {
            const query = this.q.trim().toLowerCase();
            if (query === '') return this.snippets;
            return this.snippets.filter(s =>
                s.label.toLowerCase().includes(query) || s.code.toLowerCase().includes(query)
            );
        },
        /* The word sitting right before the caret (the completion prefix). */
        wordBefore() {
            const el = this.$refs.editor;
            const end = this.caret ?? el.selectionStart ?? el.value.length;
            const found = /([A-Za-z0-9_.:@-]+)$/.exec(el.value.slice(0, end));
            return { prefix: found ? found[1] : '', end: end, length: found ? found[1].length : 0 };
        },
        onInput() {
            const el = this.$refs.editor;
            this.caret = el.selectionStart ?? 0;
            const needle = this.wordBefore().prefix.toLowerCase();
            if (needle === '') {
                this.suggest = false;
                this.matches = [];
            } else {
                const starts = this.words.filter(w => {
                    const word = w.toLowerCase();
                    return word.startsWith(needle) && word !== needle;
                });
                const inside = this.words.filter(w => {
                    const word = w.toLowerCase();
                    return ! word.startsWith(needle) && word !== needle && word.includes(needle);
                });
                this.matches = starts.concat(inside).slice(0, 12);
                this.active = 0;
                this.suggest = this.matches.length > 0;
                if (this.suggest) { this.open = false; this.q = ''; }
            }
            if (this.suggest) this.placePopup();
            if (! this.writing) this.closeTag();
        },
        track() {
            this.caret = this.$refs.editor.selectionStart ?? this.caret;
            if (this.suggest) this.placePopup();
        },
        /* Mirror-div measurement: where exactly is the caret inside the box? */
        caretCoords() {
            const el = this.$refs.editor;
            const caret = this.caret ?? el.selectionStart ?? 0;
            const style = window.getComputedStyle(el);
            const mirror = document.createElement('div');
            ['fontFamily','fontSize','fontWeight','fontStyle','lineHeight','letterSpacing',
             'textTransform','textIndent','paddingTop','paddingLeft','paddingRight',
             'paddingBottom','direction','tabSize'].forEach(name => { mirror.style[name] = style[name]; });
            mirror.style.position = 'absolute';
            mirror.style.visibility = 'hidden';
            mirror.style.pointerEvents = 'none';
            mirror.style.overflow = 'hidden';
            mirror.style.boxSizing = 'content-box';
            mirror.style.whiteSpace = 'pre-wrap';
            mirror.style.wordWrap = 'break-word';
            mirror.style.top = '0';
            mirror.style.left = '-10000px';
            mirror.style.width = Math.max(40, el.clientWidth
                - parseFloat(style.paddingLeft) - parseFloat(style.paddingRight)) + 'px';
            const before = document.createElement('span');
            before.textContent = el.value.slice(0, caret);
            mirror.appendChild(before);
            const marker = document.createElement('span');
            marker.textContent = '\u200b';
            mirror.appendChild(marker);
            document.body.appendChild(mirror);
            const coords = {
                top: marker.offsetTop,
                left: marker.offsetLeft,
                height: marker.offsetHeight || parseFloat(style.lineHeight) || 18,
            };
            document.body.removeChild(mirror);

            return coords;
        },
        /* Pin the list right at the caret: right under the line being typed,
           flipped above it when there is no room below — the caret line is
           never covered. Measured again with the real height once rendered. */
        placePopup() {
            const el = this.$refs.editor;
            const box = this.$refs.box;
            if (! el || ! box) return;
            const coords = this.caretCoords();
            const area = box.getBoundingClientRect();
            const field = el.getBoundingClientRect();
            const caretTop = coords.top + (field.top - area.top);
            const caretLeft = coords.left + (field.left - area.left);
            const line = caretTop + coords.height;
            const peek = 140;
            const width = Math.max(200, Math.min(el.clientWidth, 340));
            const roomBelow = area.height - line;
            let top = (roomBelow >= peek || roomBelow >= caretTop) ? line + 6 : Math.max(0, caretTop - 240 - 6);
            let left = caretLeft;
            if (left + width > area.width) left = area.width - width;
            if (left < 0) left = 0;
            this.pop = { top: top, left: left, width: width, line: line, caretTop: caretTop };
            this.$nextTick(() => {
                const list = this.$refs.complete;
                if (! list) return;
                const height = list.offsetHeight;
                const need = Math.min(height, peek);
                const below = area.height - this.pop.line;
                const above = this.pop.caretTop;
                let next;
                if (below >= need) next = this.pop.line + 6;
                else if (above >= need) next = Math.max(0, this.pop.caretTop - height - 6);
                else next = this.pop.line + 6;
                if (next !== this.pop.top) this.pop = Object.assign({}, this.pop, { top: next });
            });
        },
        onKey(event) {
            if (! this.suggest) return;
            if (event.key === 'ArrowDown') {
                event.preventDefault();
                this.active = Math.min(this.active + 1, this.matches.length - 1);
                this.placePopup();
                return;
            }
            if (event.key === 'ArrowUp') {
                event.preventDefault();
                this.active = Math.max(this.active - 1, 0);
                this.placePopup();
                return;
            }
            if (event.key === 'Enter' || event.key === 'Tab') {
                event.preventDefault();
                this.accept();
            }
        },
        /* Replace the partial word before the caret with the chosen word. */
        accept() {
            const word = this.matches[this.active];
            if (word === undefined) return;
            const el = this.$refs.editor;
            const state = this.wordBefore();
            const start = state.end - state.length;
            this.suggest = false;
            this.matches = [];
            this.write(el.value.slice(0, start) + word + el.value.slice(state.end), start + word.length);
        },
        /* One write path: set the value, notify Livewire, restore the caret.
           `writing` tells onInput() this is not a keystroke, so the HTML tag
           closer never fires on a snippet or a completion. */
        write(value, caret) {
            const el = this.$refs.editor;
            this.writing = true;
            el.value = value;
            this.caret = caret;
            try { el.setSelectionRange(caret, caret); } catch (e) {}
            el.dispatchEvent(new Event('input', { bubbles: true }));
            this.writing = false;
            this.$nextTick(() => {
                el.focus();
                try { el.setSelectionRange(caret, caret); } catch (e) {}
            });
        },
        insert(code) {
            const el = this.$refs.editor;
            const start = el.selectionStart ?? el.value.length;
            const end = el.selectionEnd ?? start;
            this.open = false;
            this.q = '';
            this.write(el.value.slice(0, start) + code + el.value.slice(end), start + code.length);
        },
        /* Typing `>` after `<div` closes the tag and keeps the caret inside.
           The write is deferred one turn: doing it while the `input` event is
           still being handled would re-dispatch `input` from inside its own
           listener, which confuses Livewire's morph (a real `Block.appendChild`
           crash). */
        closeTag() {
            setTimeout(() => this.insertClosingTag(), 0);
        },
        insertClosingTag() {
            const el = this.$refs.editor;
            if (! el || this.writing) return;
            const caret = el.selectionStart ?? 0;
            if (caret < 1) return;
            const before = el.value.slice(0, caret);
            if (! before.endsWith('>')) return;
            const found = /<([A-Za-z][A-Za-z0-9-]*)([^<>]*)>$/.exec(before);
            if (! found) return;
            const tag = found[1].toLowerCase();
            if (this.voidTags.includes(tag)) return;
            if (found[2].trim().endsWith('/')) return;
            if (el.value.slice(caret).startsWith('</' + tag + '>')) return;
            this.write(before + '</' + tag + '>' + el.value.slice(caret), caret);
        },
        /* Esc order: completion list → snippet picker → fullscreen. */
        dismiss() {
            if (this.suggest) { this.suggest = false; this.matches = []; return; }
            if (this.open) { this.open = false; this.q = ''; return; }
            if (this.full) this.full = false;
        },
     }">
    <div class="flex items-center justify-between gap-2">
        <p class="text-[11px] text-slate-400 dark:text-slate-500"
           x-show="full"
           x-cloak>ویرایشگر تمام‌صفحه — برای خروج کلید Esc را بزنید.</p>

        <button type="button"
                data-pb-code-full
                @click="full = ! full"
                :aria-pressed="full"
                class="ms-auto inline-flex shrink-0 items-center gap-1.5 rounded-md border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] text-slate-600 transition hover:border-brand-400 hover:text-brand-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-brand-500 dark:hover:text-brand-400">
            <i class="far" :class="full ? 'fa-compress' : 'fa-expand'" aria-hidden="true"></i>
            <span x-text="full ? 'خروج از تمام‌صفحه' : 'تمام‌صفحه'"></span>
        </button>
    </div>

    <div class="relative" x-ref="box">
        <textarea x-ref="editor"
                  rows="{{ $field['rows'] ?? 3 }}"
                  dir="ltr"
                  wire:model.live.debounce.300ms="{{ $fieldPath }}"
                  @input="onInput()"
                  @keyup="track()"
                  @click="track()"
                  @keydown="onKey($event)"
                  :class="full ? 'h-[calc(100vh_-_16rem)] min-h-[320px]' : ''"
                  class="w-full max-w-full resize rounded-lg border border-slate-200 bg-slate-50 px-2 py-1.5 text-left font-mono text-xs outline-none focus:border-brand-400 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100"></textarea>

        {{-- Completion list — pinned at the caret's x/y, keyboard driven. --}}
        <div x-show="suggest"
             x-cloak
             x-ref="complete"
             data-pb-code-complete
             :style="{ top: pop.top + 'px', left: pop.left + 'px', width: pop.width + 'px' }"
             class="absolute z-40 overflow-hidden rounded-lg border border-slate-200 bg-white shadow-xl dark:border-slate-700 dark:bg-slate-950">
            <ul class="max-h-56 overflow-y-auto py-1" role="listbox" aria-label="پیشنهاد کلمات">
                <template x-for="(word, i) in matches" :key="word">
                    <li>
                        <button type="button"
                                @mousedown.prevent="active = i; accept()"
                                @mouseenter="active = i"
                                :class="active === i ? 'bg-brand-50 dark:bg-brand-500/15' : ''"
                                class="flex w-full items-center justify-between gap-3 px-2.5 py-1.5"
                                dir="ltr">
                            <code class="truncate font-mono text-[11px] text-slate-700 dark:text-slate-200"
                                  x-text="word"></code>
                            <span class="shrink-0 text-[10px] text-slate-400 dark:text-slate-500"
                                  x-show="active === i"
                                  dir="rtl">Enter</span>
                        </button>
                    </li>
                </template>
            </ul>
        </div>
    </div>

    @if (count($snippets))
        <button type="button"
                data-pb-code-suggest
                @click="open = ! open; suggest = false; if (open) { $nextTick(() => $refs.filter.focus()); }"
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
