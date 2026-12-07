@php
    // wire:model paths are component-relative ("document.…") while $document is
    // the raw block array — strip the prefix for the read, keep it for binds.
    $settingsPath = $settingsPath ?? 'document.'.$selected.'.settings.'.$key;
    $readPath = str_starts_with($settingsPath, 'document.') ? substr($settingsPath, 9) : $settingsPath;
    $data = \Elearnac\PageBuilder\Support\TableData::normalize(data_get($document, $readPath, []));
    $columns = $data['columns'];
    $rows = $data['rows'];
    $columnCount = count($columns);
    // One grid for every row: the cells first, then the 76px action cluster.
    $track = 'grid-template-columns: repeat('.$columnCount.', minmax(0, 1fr)) 76px';
    $minWidth = 'min-width: '.($columnCount * 96 + 80).'px';
    $control = 'grid size-6 place-items-center rounded border border-slate-200 text-slate-500 enabled:hover:bg-slate-50 disabled:opacity-30 dark:border-slate-700';
    $remove = 'grid size-6 place-items-center rounded text-rose-600 hover:bg-rose-50 disabled:opacity-30 dark:hover:bg-rose-500/10';
    $input = 'w-full min-w-0 rounded-md border border-slate-200 bg-slate-50 px-1.5 py-1.5 text-[11px] outline-none focus:border-brand-400 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100';
    $addButton = 'flex items-center justify-center gap-1 rounded-md bg-brand-500 px-2 py-1 text-[10px] font-bold text-white hover:bg-brand-600';
@endphp
<div class="space-y-2.5" data-pb-table-editor>
    {{-- ── ستون‌ها ── --}}
    <div class="rounded-lg border border-slate-200 bg-white p-2 dark:border-slate-700 dark:bg-slate-800">
        <div class="mb-2 flex items-center justify-between gap-2">
            <span class="text-[10px] font-bold text-slate-500 dark:text-slate-400">ستون‌ها ({{ $columnCount }})</span>
            <button type="button" wire:click="tableAction('add-column', 0)" class="{{ $addButton }}">
                <i class="far fa-plus text-[9px]"></i> افزودن ستون
            </button>
        </div>

        <div class="space-y-1.5">
            @foreach ($columns as $i => $column)
                <div class="flex items-center gap-1" data-pb-table-column="{{ $i }}" wire:key="pb-table-col-{{ $i }}">
                    <span class="grid size-5 shrink-0 place-items-center rounded bg-slate-100 text-[9px] font-bold text-slate-500 dark:bg-slate-700 dark:text-slate-300">{{ $i + 1 }}</span>
                    <input type="text" dir="auto" wire:model.live.debounce.300ms="{{ $settingsPath }}.columns.{{ $i }}.title"
                           placeholder="عنوان ستون"
                           class="min-w-0 flex-1 rounded-md border border-slate-200 bg-slate-50 px-2 py-1.5 text-[11px] outline-none focus:border-brand-400 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                    <span class="flex shrink-0 items-center gap-0.5">
                        <button type="button" wire:click="tableAction('move-column-up', {{ $i }})" @disabled($i === 0)
                                title="بالا بردن ستون" class="{{ $control }}">
                            <i class="far fa-arrow-up text-[10px]"></i>
                        </button>
                        <button type="button" wire:click="tableAction('move-column-down', {{ $i }})" @disabled($i === $columnCount - 1)
                                title="پایین بردن ستون" class="{{ $control }}">
                            <i class="far fa-arrow-down text-[10px]"></i>
                        </button>
                        <button type="button" wire:click="tableAction('remove-column', {{ $i }})" @disabled($columnCount <= 1)
                                title="حذف این ستون" class="{{ $remove }}">
                            <i class="far fa-trash-alt text-[10px]"></i>
                        </button>
                    </span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ── سطرها ── --}}
    <div class="rounded-lg border border-slate-200 bg-white p-2 dark:border-slate-700 dark:bg-slate-800">
        <div class="mb-2 flex items-center justify-between gap-2">
            <span class="text-[10px] font-bold text-slate-500 dark:text-slate-400">سطرها ({{ count($rows) }})</span>
            <span class="text-[9px] text-slate-400">از چپ به راست: {{ $columnCount }} سلول در هر سطر</span>
        </div>

        @if (count($rows) === 0)
            <p class="rounded-lg border border-dashed border-slate-300 p-3 text-center text-[10px] text-slate-400 dark:border-slate-600">
                هنوز سطری ندارید؛ با دکمه زیر اولین سطر را بسازید.
            </p>
        @else
            <div class="-mx-1 overflow-x-auto px-1 pb-1">
                <div class="space-y-1.5" style="{{ $minWidth }}" data-pb-table-rows>
                    <div class="grid gap-1" style="{{ $track }}">
                        @foreach ($columns as $i => $column)
                            <span dir="auto" class="truncate rounded bg-slate-100 px-1.5 py-1 text-center text-[9px] font-bold text-slate-500 dark:bg-slate-700 dark:text-slate-300"
                                  title="{{ $column['title'] }}">{{ $column['title'] !== '' ? $column['title'] : 'ستون '.($i + 1) }}</span>
                        @endforeach
                        <span class="text-center text-[9px] font-bold text-slate-400">عملیات</span>
                    </div>

                    @foreach ($rows as $r => $row)
                        <div class="grid gap-1" style="{{ $track }}" data-pb-table-row="{{ $r }}" wire:key="pb-table-row-{{ $r }}">
                            @for ($c = 0; $c < $columnCount; $c++)
                                <input type="text" dir="auto" wire:model.live.debounce.300ms="{{ $settingsPath }}.rows.{{ $r }}.cells.{{ $c }}"
                                       aria-label="سلول {{ $r + 1 }} ستون {{ $c + 1 }}" class="{{ $input }}">
                            @endfor
                            <span class="flex items-center justify-end gap-0.5">
                                <button type="button" wire:click="tableAction('move-row-up', {{ $r }})" @disabled($r === 0)
                                        title="بالا بردن سطر" class="{{ $control }}">
                                    <i class="far fa-arrow-up text-[10px]"></i>
                                </button>
                                <button type="button" wire:click="tableAction('move-row-down', {{ $r }})" @disabled($r === count($rows) - 1)
                                        title="پایین بردن سطر" class="{{ $control }}">
                                    <i class="far fa-arrow-down text-[10px]"></i>
                                </button>
                                <button type="button" wire:click="tableAction('remove-row', {{ $r }})"
                                        title="حذف این سطر" class="{{ $remove }}">
                                    <i class="far fa-trash-alt text-[10px]"></i>
                                </button>
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <button type="button" wire:click="tableAction('add-row', -1)"
                class="mt-2 flex w-full items-center justify-center gap-1.5 rounded-lg border border-dashed border-brand-400 py-2 text-[11px] font-bold text-brand-600 hover:bg-brand-50 dark:text-brand-300 dark:hover:bg-brand-500/10">
            <i class="far fa-plus text-[10px]"></i> افزودن سطر
        </button>
    </div>
</div>
