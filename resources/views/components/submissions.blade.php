<div class="space-y-4 p-4" dir="rtl">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-extrabold text-slate-800 dark:text-white">
                {{ $pageTitle ? 'پیام‌های فرم‌های '.$pageTitle : 'پیام‌های فرم‌ها' }}
            </h1>
            <p class="mt-1 text-xs text-slate-500">
                @if ($pageTitle)
                    پیام‌های ارسال‌شده از فرم‌های این صفحه، تفکیک‌شده به‌ازای هر فرم.
                @else
                    پیام‌های ارسال‌شده از فرم‌های صفحه‌ساز را بررسی و فیلتر کنید.
                @endif
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if ($pageId)
                <a href="{{ route('page-builder.submissions') }}"
                   class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">
                    همه صفحه‌ها
                </a>
            @endif
            <select wire:model.live="formId" class="rounded-lg border border-slate-200 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-900">
                <option value="">همه فرم‌ها ({{ $formCounts->sum() }})</option>
                @foreach ($formCounts as $form => $total)
                    <option value="{{ $form }}">{{ $form }} ({{ $total }})</option>
                @endforeach
            </select>
        </div>
    </div>

    @forelse ($groups as $form => $rows)
        <section class="space-y-2" wire:key="form-group-{{ $form }}">
            <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 dark:border-slate-700 dark:bg-slate-800">
                <div class="flex items-center gap-2">
                    <span class="grid size-7 place-items-center rounded-lg bg-white text-slate-600 shadow-sm dark:bg-slate-900 dark:text-slate-300">
                        <i class="far fa-window-restore text-xs"></i>
                    </span>
                    <div>
                        <p class="text-xs font-extrabold text-slate-800 dark:text-slate-100">فرم: {{ $form }}</p>
                        <p class="text-[10px] text-slate-500">{{ $formCounts[$form] ?? $rows->count() }} پیام در این فرم</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('page-builder.form-submissions.export', array_filter(['form' => $form, 'page_id' => $pageId])) }}"
                       class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] font-bold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">CSV</a>
                    <a href="{{ route('page-builder.form-submissions.export', array_filter(['form' => $form, 'page_id' => $pageId, 'format' => 'xlsx'])) }}"
                       class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] font-bold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">اکسل</a>
                </div>
            </div>

            <div class="space-y-2">
                @foreach ($rows as $submission)
                    <div wire:key="submission-{{ $submission->id }}"
                         class="rounded-xl border border-slate-200 bg-white p-4 text-xs dark:border-slate-700 dark:bg-slate-900">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-slate-500">
                            <strong class="text-slate-700 dark:text-slate-200">#{{ $submission->id }}</strong>
                            <span>{{ \Elearnac\PageBuilder\Support\JalaliDate::format($submission->created_at, 'Y/m/d H:i') }}</span>
                        </div>
                        <dl class="mt-3 grid gap-2 sm:grid-cols-2">
                            @foreach ((array) $submission->payload as $key => $value)
                                <div class="rounded-lg bg-slate-50 p-2 dark:bg-slate-800">
                                    <dt class="font-bold text-slate-500">{{ $key }}</dt>
                                    <dd class="mt-1 whitespace-pre-wrap text-slate-700 dark:text-slate-200">{{ is_scalar($value) ? $value : json_encode($value, JSON_UNESCAPED_UNICODE) }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                @endforeach
            </div>
        </section>
    @empty
        <div class="rounded-xl border border-dashed border-slate-300 p-12 text-center text-sm text-slate-400">
            پیامی ثبت نشده است.
        </div>
    @endforelse

    {{ $submissions->links() }}
</div>
