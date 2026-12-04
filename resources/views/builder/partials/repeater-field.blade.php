@php
    $settingsPath = $settingsPath ?? 'document.'.$selected.'.settings.'.$key;
    // wire:model paths are component-relative ("document.…") while $document
    // is the raw block array — strip the prefix for the read, keep it for binds.
    $readPath = str_starts_with($settingsPath, 'document.') ? substr($settingsPath, 9) : $settingsPath;
    $repeater = (array) data_get($document, $readPath, []);
    // A subfield is either a plain type string (legacy) or a full definition
    // carrying its own Persian label, default and options.
    $itemLabel = (string) ($field['item_label'] ?? 'مورد');
    $addLabel = (string) ($field['add_label'] ?? $field['label']);
@endphp
<div class="space-y-2">
    @forelse ($repeater as $fieldIndex => $formField)
        <div class="rounded-lg border border-slate-200 bg-white p-2 dark:border-slate-700 dark:bg-slate-800">
            <div class="mb-2 flex items-center justify-between">
                <span class="text-[10px] font-bold text-slate-500">{{ $itemLabel }} {{ $fieldIndex + 1 }}</span>
                <button type="button" wire:click="removeRepeaterItem('{{ $key }}', {{ $fieldIndex }})"
                        class="rounded px-1.5 py-0.5 text-[10px] text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-500/10">حذف</button>
            </div>
            @foreach ((array) data_get($field, 'subfields', []) as $subfield => $subfieldType)
                @php
                    $definition = is_array($subfieldType) ? $subfieldType : ['type' => $subfieldType];
                    $subType = (string) ($definition['type'] ?? 'text');
                    $subLabel = (string) ($definition['label'] ?? $subfield);
                    $subPath = $settingsPath.'.'.$fieldIndex.'.'.$subfield;
                    $subId = 'pb-rep-'.$key.'-'.$fieldIndex.'-'.$subfield;
                    $hasLabel = isset($definition['label']) && $subType !== 'switch';
                    // $subPath carries the wire:model "document." prefix while $document
                    // is the raw block array — the stored value must be read with $readPath.
                    $subValue = data_get($document, $readPath.'.'.$fieldIndex.'.'.$subfield, '');
                @endphp
                <div class="mb-1.5">
                    @if ($hasLabel)
                        {{-- The upload widget owns its own button label and its input has
                             no id, so a `for` label would point at nothing and swallow clicks. --}}
                        @if ($subType === 'upload')
                            <span class="mb-1 block text-[10px] font-bold text-slate-500 dark:text-slate-400">{{ $subLabel }}</span>
                        @else
                            <label for="{{ $subId }}" class="mb-1 block text-[10px] font-bold text-slate-500 dark:text-slate-400">{{ $subLabel }}</label>
                        @endif
                    @endif
                    @switch($subType)
                        @case('switch')
                            <label class="flex items-center gap-2 text-[10px] text-slate-600 dark:text-slate-300">
                                <input type="checkbox" id="{{ $subId }}" class="size-3.5 rounded border-slate-300 text-brand-500"
                                       wire:model.live="{{ $subPath }}">
                                {{ $subLabel }}
                            </label>
                            @break

                        @case('select')
                            <select id="{{ $subId }}" wire:model.live="{{ $subPath }}"
                                    class="mb-1.5 w-full rounded-md border border-slate-200 bg-white px-2 py-1 text-[11px] dark:border-slate-700 dark:bg-slate-900">
                                @if ($subfield === 'type')
                                    @foreach (['text' => 'متن', 'email' => 'ایمیل', 'textarea' => 'پیام', 'number' => 'عدد', 'tel' => 'تلفن'] as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                @else
                                    @foreach ((array) ($definition['options'] ?? []) as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                @endif
                            </select>
                            @break

                        @case('number')
                            <input type="number" id="{{ $subId }}"
                                   min="{{ $definition['min'] ?? 0 }}" max="{{ $definition['max'] ?? 100000 }}"
                                   wire:model.live.number="{{ $subPath }}"
                                   class="w-full rounded-md border border-slate-200 bg-white px-2 py-1 text-[11px] dark:border-slate-700 dark:bg-slate-900">
                            @break

                        @case('upload')
                            {{-- The value is part of the key: any change (upload, undo,
                                 removing an earlier item that shifts this index) re-keys
                                 the child so it remounts with a fresh `current`. --}}
                            <livewire:page-builder.upload
                                wire:key="pb-upload-{{ $selected }}-{{ $key }}-{{ $fieldIndex }}-{{ $subfield }}-{{ md5((string) $subValue) }}"
                                :block="(string) $selected"
                                :field-key="$key.'.'.$fieldIndex.'.'.$subfield"
                                :kind="(string) ($definition['kind'] ?? \Elearnac\PageBuilder\Services\AssetStorage::KIND_VIDEO)"
                                :current="(string) $subValue"
                            />
                            @break

                        @case('textarea')
                            <textarea rows="2" id="{{ $subId }}" wire:model.live.debounce.300ms="{{ $subPath }}"
                                      placeholder="{{ $subLabel }}" class="mb-1.5 w-full rounded-md border border-slate-200 bg-white px-2 py-1 text-[11px] dark:border-slate-700 dark:bg-slate-900"></textarea>
                            @break

                        @case('editor')
                            @if (config('page-builder.editor.component'))
                                <x-dynamic-component :component="config('page-builder.editor.component')"
                                    id="pb-editor-{{ $selected }}-{{ $key }}-{{ $fieldIndex }}-{{ $subfield }}"
                                    name="{{ $subPath }}"
                                    :defaultValue="(string) $subValue"
                                    :isFileUpload="false" :menuBar="false" :toolbar="config('page-builder.editor.toolbar')" />
                            @else
                                <textarea rows="2" wire:model.live.debounce.300ms="{{ $subPath }}"
                                          placeholder="{{ $subLabel }}" class="mb-1.5 w-full rounded-md border border-slate-200 bg-white px-2 py-1 text-[11px] dark:border-slate-700 dark:bg-slate-900"></textarea>
                            @endif
                            @break

                        @default
                            <input type="text" id="{{ $subId }}" wire:model.live.debounce.300ms="{{ $subPath }}"
                                   placeholder="{{ $subLabel }}" class="mb-1.5 w-full rounded-md border border-slate-200 bg-white px-2 py-1 text-[11px] dark:border-slate-700 dark:bg-slate-900">
                    @endswitch
                </div>
            @endforeach
        </div>
    @empty
        <p class="text-center text-[10px] text-slate-400">موردی برای نمایش وجود ندارد.</p>
    @endforelse

    <button type="button" wire:click="addRepeaterItem('{{ $key }}')"
            class="flex w-full items-center justify-center gap-1.5 rounded-lg border border-dashed border-brand-400 py-2 text-[11px] font-bold text-brand-600 hover:bg-brand-50 dark:text-brand-300 dark:hover:bg-brand-500/10">
        <i class="far fa-plus text-[10px]"></i> {{ $addLabel }} را اضافه کنید
    </button>
</div>
