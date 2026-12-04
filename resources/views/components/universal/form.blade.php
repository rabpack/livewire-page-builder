{{-- Page-builder form: one Livewire root, one server-side submission path. --}}
@php
    $formErrors = $errors ?? collect();
@endphp
<div class="pb-form {{ $classes }}" style="{{ $style }}"
     x-data="{ menu: false, menuX: 0, menuY: 0 }"
     data-pb-editable="{{ $editable ? '1' : '0' }}"
     @contextmenu.prevent="if ($el.dataset.pbEditable === '1') { menu = true; menuX = $event.clientX; menuY = $event.clientY; }"
     data-pb-form="{{ $formId }}"
>
    @include('page-builder::partials.form-style')

    @if ($editable)
        <div class="rounded-xl border border-dashed border-[color:var(--pb-border,#cbd5e1)] p-5">
            <div class="mb-4 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2 font-bold">
                    <i class="far fa-window-restore" aria-hidden="true"></i>
                    <span>فرم پیشرفته</span>
                </div>
                <span class="rounded-full bg-[color:var(--pb-accent,#18b7a5)]/12 px-2.5 py-1 text-[11px] font-bold text-[color:var(--pb-accent,#18b7a5)]">
                    {{ $fieldCount }} فیلد
                </span>
            </div>

            <div class="pb-form-fields">
                @forelse ($fields as $index => $field)
                    @if (! in_array($field['type'], ['hidden', 'honeypot'], true))
                        @include('page-builder::components.partials.form-field', [
                            'field' => $field,
                            'fieldId' => $formId.'-preview-'.$index,
                            'fieldName' => $field['name'] ?? ('field_'.$index),
                            'index' => $index,
                            'preview' => true,
                        ])
                    @endif
                @empty
                    <p class="pb-help">هنوز فیلدی اضافه نشده است.</p>
                @endforelse
            </div>

            @include('page-builder::components.partials.children', [
                'path' => $path,
                'children' => $children,
                'editable' => $editable,
                'device' => $device,
            ])

            <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-[color:var(--pb-border,#e2e8f0)] pt-3">
                <button type="button" class="pb-submit" disabled>{{ $settings['submit_label'] ?? 'ارسال' }}</button>

                @if ($this->canManageSubmissions())
                    <button type="button" class="rounded-lg border border-[color:var(--pb-border,#cbd5e1)] px-3 py-2 text-xs"
                            wire:click="openSubmissions">مشاهده پیام‌ها</button>
                @endif
            </div>
        </div>

        <div x-cloak x-show="menu" :style="`position:fixed;inset-inline-start:${menuX}px;top:${menuY}px`"
             class="z-[99999] min-w-44 rounded-xl border border-[color:var(--pb-border,#e2e8f0)] bg-white p-1 text-xs shadow-xl dark:bg-slate-900"
             @click.outside="menu = false" @keydown.escape.window="menu = false">
            <button type="button" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 hover:bg-black/5 dark:hover:bg-white/10"
                    @click="menu = false; $wire.openSubmissions()">
                <i class="far fa-inbox" aria-hidden="true"></i> پیام‌های این فرم
            </button>
            @if ($exportUrl)
                <a href="{{ $exportUrl }}" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 hover:bg-black/5 dark:hover:bg-white/10">
                    <i class="far fa-file-csv" aria-hidden="true"></i> خروجی CSV
                </a>
            @endif
            @if ($exportExcelUrl)
                <a href="{{ $exportExcelUrl }}" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 hover:bg-black/5 dark:hover:bg-white/10">
                    <i class="far fa-file-excel" aria-hidden="true"></i> خروجی اکسل
                </a>
            @endif
            <button type="button" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 hover:bg-black/5 dark:hover:bg-white/10"
                    @click="menu = false; window.dispatchEvent(new CustomEvent('pb-duplicate', {detail:{path:'{{ $path }}'}}))">
                <i class="far fa-copy" aria-hidden="true"></i> کپی فرم
            </button>
        </div>
    @endif

    @if (! $editable)
        <form class="space-y-4" x-data="pbFormCollector()" @submit.prevent="submit()" novalidate>
            @if ((bool) ($settings['honeypot_enabled'] ?? true))
                @foreach ($fields as $field)
                    @if ($field['type'] === 'honeypot')
                        @include('page-builder::components.partials.form-field', [
                            'field' => $field, 'fieldId' => $formId.'-'.$field['name'],
                            'fieldName' => $field['name'], 'index' => $loop->index,
                        ])
                    @endif
                @endforeach
            @endif

            @if ($submittedSuccessfully && $statusMessage)
                <div class="pb-form-alert pb-form-alert-success" role="status" data-testid="form-success">
                    <i class="far fa-circle-check" aria-hidden="true"></i>
                    <span>{{ $statusMessage }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="pb-form-alert pb-form-alert-danger" role="alert" data-testid="form-errors">
                    <i class="far fa-circle-exclamation" aria-hidden="true"></i>
                    <div>
                        <p class="font-bold">{{ $settings['error_message'] ?? 'خطایی رخ داد.' }}</p>
                        <ul class="mt-1 list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <div class="pb-form-fields">
                @foreach ($fields as $field)
                    @if ($field['type'] === 'hidden')
                        <input type="hidden" wire:model="formData.{{ $field['name'] }}" data-field-type="hidden" data-field-name="{{ $field['name'] }}">
                    @endif
                @endforeach

                @foreach ($fields as $index => $field)
                    @if (! in_array($field['type'], ['hidden', 'honeypot'], true))
                        @include('page-builder::components.partials.form-field', [
                            'field' => $field,
                            'fieldId' => $formId.'-'.$field['name'],
                            'fieldName' => $field['name'],
                            'index' => $index,
                        ])
                    @endif
                @endforeach
            </div>

            @include('page-builder::components.partials.children', [
                'path' => $path,
                'children' => $children,
                'editable' => $editable,
                'device' => $device,
            ])

            @if ($settings['show_recaptcha'] ?? false)
                <div class="pb-form-field" data-field-type="recaptcha">
                    <input type="hidden" wire:model="recaptchaToken" data-pb-recaptcha-token>
                    <div class="g-recaptcha" data-sitekey="{{ $settings['recaptcha_site_key'] }}"
                         data-callback="pbRecaptchaCallback" data-pb-recaptcha></div>
                </div>
            @endif

            <div class="{{ ($settings['submit_width'] ?? 'auto') === 'full' ? 'w-full' : '' }}">
                <button type="submit" class="pb-submit {{ ($settings['submit_width'] ?? 'auto') === 'full' ? 'w-full' : '' }}"
                        wire:loading.attr="disabled" wire:target="submit" data-testid="form-submit">
                    @if ($settings['submit_icon'] ?? false)
                        <i class="{{ $settings['submit_icon'] }}" aria-hidden="true"></i>
                    @endif
                    <span wire:loading.remove wire:target="submit">{{ $settings['submit_label'] ?? 'ارسال' }}</span>
                    <span wire:loading wire:target="submit">{{ $settings['submit_loading_text'] ?? 'در حال ارسال...' }}</span>
                </button>
            </div>
        </form>
    @endif

    @if ($showSubmissions)
        <div class="fixed inset-0 z-[99998] bg-black/45 p-4 backdrop-blur-sm" role="dialog" aria-modal="true">
            <div class="mx-auto mt-10 max-h-[80vh] w-full max-w-3xl overflow-y-auto rounded-2xl border border-[color:var(--pb-border,#e2e8f0)] bg-white p-5 shadow-2xl dark:bg-slate-900"
                 data-testid="form-submissions-modal">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <h3 class="text-base font-extrabold">پیام‌های {{ $formId }}</h3>
                    <button type="button" class="rounded-lg border border-[color:var(--pb-border,#cbd5e1)] px-3 py-1.5 text-xs"
                            wire:click="closeSubmissions">بستن</button>
                </div>

                @forelse ($submissions as $submission)
                    <article class="mb-3 rounded-xl border border-[color:var(--pb-border,#e2e8f0)] p-3 text-xs">
                        <div class="flex items-center justify-between text-[11px] opacity-70">
                            <span>#{{ $submission['id'] }} · {{ $submission['created_at'] }}</span>
                            <button type="button" class="rounded-md px-2 py-1 text-rose-600 hover:bg-rose-500/10"
                                    wire:click="deleteSubmission({{ $submission['id'] }})"
                                    wire:confirm="این پیام حذف شود؟">حذف</button>
                        </div>
                        <dl class="mt-2 grid gap-2 sm:grid-cols-2">
                            @foreach ($submission['payload'] as $key => $value)
                                <div class="rounded-lg bg-black/[.04] p-2 dark:bg-white/[.05]">
                                    <dt class="font-bold opacity-70">{{ $key }}</dt>
                                    <dd class="mt-1 whitespace-pre-wrap">{{ is_array($value) ? implode(' | ', array_map(fn ($item) => is_array($item) ? ($item['name'] ?? json_encode($item, JSON_UNESCAPED_UNICODE)) : (string) $item, $value)) : $value }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </article>
                @empty
                    <p class="rounded-xl border border-dashed p-8 text-center text-xs opacity-70">پیامی ثبت نشده است.</p>
                @endforelse

                @if ($submissionTotal > 10)
                    <div class="mt-3 flex items-center justify-center gap-2 text-xs">
                        <button type="button" class="rounded-lg border px-3 py-1.5 disabled:opacity-40"
                                wire:click="gotoSubmissionPage({{ max(1, $submissionPage - 1) }})"
                                {{ $submissionPage <= 1 ? 'disabled' : '' }}>قبلی</button>
                        <span>صفحه {{ $submissionPage }} از {{ (int) ceil($submissionTotal / 10) }}</span>
                        <button type="button" class="rounded-lg border px-3 py-1.5 disabled:opacity-40"
                                wire:click="gotoSubmissionPage({{ $submissionPage + 1 }})"
                                {{ $submissionPage >= (int) ceil($submissionTotal / 10) ? 'disabled' : '' }}>بعدی</button>
                    </div>
                @endif
            </div>
        </div>
    @endif

    @once
        <script>
            window.pbRecaptchaCallback = (token) => {
                document.querySelectorAll('[data-pb-recaptcha-token]').forEach((input) => {
                    input.value = token;
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                });
            };
        </script>
    @endonce

    @once
        @assets
            <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        @endassets
    @endonce
</div>
