<div class="space-y-3">
    <div class="rounded-xl border border-brand-200 bg-brand-50/60 p-3 dark:border-brand-500/30 dark:bg-brand-500/10">
        <p class="mb-2 text-[11px] font-extrabold text-brand-800 dark:text-brand-200">ذخیره نسخه جدید</p>
        <div class="flex gap-2">
            <input type="text" wire:model="revisionLabel" maxlength="120" placeholder="نام نسخه (اختیاری)"
                   class="min-w-0 flex-1 rounded-lg border border-slate-200 bg-white px-2 py-2 text-[11px] dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            <button type="button" wire:click="saveRevision"
                    class="shrink-0 rounded-lg bg-brand-500 px-3 py-2 text-[11px] font-extrabold text-white hover:bg-brand-600">
                <i class="far fa-save me-1"></i>ذخیره نسخه
            </button>
        </div>
        <p class="mt-2 text-[9px] leading-relaxed text-slate-500 dark:text-slate-400">
            هر بار که صفحه را ذخیره میکنید میتوانید یک نسخه قابل بازیابی ثبت کنید. بازیابی نسخه، طراحی فعلی را با نسخه انتخابی جایگزین میکند.
        </p>
    </div>

    @forelse ($this->revisions as $revision)
        <div class="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-700 dark:bg-slate-800/60">
            <div class="mb-2 flex items-start gap-2">
                <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-brand-50 text-brand-500 dark:bg-brand-500/10">
                    <i class="far fa-history"></i>
                </span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-[11px] font-extrabold text-slate-700 dark:text-slate-100" title="{{ $revision->label }}">{{ $revision->label }}</p>
                    <p class="text-[9px] text-slate-400">{{ \Elearnac\PageBuilder\Support\JalaliDate::format($revision->created_at, 'Y/m/d H:i') }} — {{ $revision->block_count }} المان</p>
                </div>
                @if ((string) $revision->user_id === (string) auth()->id())
                    <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[8px] font-bold text-slate-500 dark:bg-slate-700 dark:text-slate-300">شما</span>
                @endif
            </div>
            <div class="flex gap-1.5">
                <button type="button" wire:click="restoreRevision({{ $revision->id }})"
                        wire:confirm="نسخه «{{ $revision->label }}» جایگزین طراحی فعلی شود؟"
                        class="flex-1 rounded-lg border border-brand-300 px-2 py-1.5 text-[10px] font-extrabold text-brand-700 hover:bg-brand-50 dark:border-brand-500/40 dark:text-brand-300 dark:hover:bg-brand-500/10">
                    <i class="far fa-undo me-1"></i>بازیابی
                </button>
                <button type="button" wire:click="deleteRevision({{ $revision->id }})"
                        wire:confirm="این نسخه برای همیشه حذف شود؟"
                        class="rounded-lg border border-rose-200 px-2 py-1.5 text-[10px] font-extrabold text-rose-600 hover:bg-rose-50 dark:border-rose-500/30 dark:text-rose-300 dark:hover:bg-rose-500/10">
                    <i class="far fa-trash-alt"></i>
                </button>
            </div>
        </div>
    @empty
        <div class="rounded-xl border border-dashed border-slate-200 p-6 text-center dark:border-slate-700">
            <i class="far fa-history text-2xl text-slate-300"></i>
            <p class="mt-2 text-[11px] font-bold text-slate-500">هنوز نسخهای ذخیره نشده است.</p>
        </div>
    @endforelse
</div>
