@php
    $groupLabels = ['all' => 'همه', 'solid' => 'توپر', 'regular' => 'خطی', 'brands' => 'برندها'];
    $iconGroups = collect(config('page-builder.icons', []))
        ->map(fn (array $icons, string $style): array => collect($icons)
            ->map(fn (array $icon): array => $icon + ['style' => $style])
            ->all())
        ->all();
    $current = \Elearnac\PageBuilder\Support\FontAwesomeIcon::normalize($value);
@endphp

<div class="space-y-2" x-data="{
    query: '',
    style: 'all',
    current: @js($current),
    icons: @js($iconGroups),
    get filteredIcons() {
        const query = this.query.trim().toLowerCase();
        return Object.values(this.icons).flat().filter((icon) =>
            (this.style === 'all' || icon.style === this.style)
            && (query === '' || icon.label.toLowerCase().includes(query) || icon.class.toLowerCase().includes(query))
        );
    }
}">
    <div class="flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-900">
        <span class="grid size-10 shrink-0 place-items-center rounded-lg bg-white text-brand-600 shadow-sm dark:bg-slate-800 dark:text-brand-300">
            <i :class="current" class="text-lg" aria-hidden="true"></i>
        </span>
        <div class="min-w-0 flex-1">
            <input type="text" dir="ltr" value="{{ $current }}"
                   wire:model.live.debounce.300ms="{{ $fieldPath }}"
                   x-model="current"
                   autocomplete="off" spellcheck="false"
                   placeholder="fas fa-graduation-cap"
                   class="w-full rounded-lg border border-slate-200 bg-white px-2 py-1.5 font-mono text-[11px] outline-none focus:border-brand-400 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
            <p class="mt-1 text-[10px] leading-4 text-slate-400">کلاس Font Awesome را می‌توانید دستی هم وارد کنید.</p>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-2 dark:border-slate-700 dark:bg-slate-800/60">
        <div class="mb-2 flex flex-wrap items-center justify-between gap-1.5">
            <p class="text-[11px] font-extrabold text-slate-700 dark:text-slate-200">
                <i class="far fa-th text-[10px] text-brand-500"></i>کتابخانه آیکون‌ها
            </p>
            <div class="flex flex-wrap gap-1" role="group" aria-label="فیلتر سبک آیکون">
                @foreach ($groupLabels as $style => $label)
                    <button type="button" @click="style = @js($style)"
                            :aria-pressed="style === @js($style)"
                            :class="style === @js($style)
                                ? 'bg-brand-500 text-white shadow-sm'
                                : 'bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300'"
                            class="rounded-md px-1.5 py-1 text-[9px] font-bold transition-colors">{{ $label }}</button>
                @endforeach
            </div>
        </div>

        <div class="relative mb-2">
            <i class="far fa-search pointer-events-none absolute inset-y-0 start-2 my-auto text-[10px] text-slate-400"></i>
            <input type="search" x-model.debounce.150ms="query" placeholder="جستجوی آیکون..."
                   autocomplete="off" aria-label="جستجوی آیکون Font Awesome"
                   class="w-full rounded-lg border border-slate-200 bg-slate-50 py-1.5 pe-2 ps-7 text-[11px] outline-none focus:border-brand-400 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
        </div>

        <div wire:ignore class="grid max-h-56 grid-cols-6 gap-1 overflow-y-auto pe-1 sm:grid-cols-8">
            <template x-for="icon in filteredIcons" :key="icon.class">
                <button type="button" @click="current = icon.class; $wire.set('{{ $fieldPath }}', icon.class)"
                        :title="icon.label + ' — ' + icon.class"
                        :aria-label="icon.label"
                        :class="current === icon.class
                            ? 'bg-brand-500 text-white shadow-sm'
                            : 'bg-slate-100 text-slate-600 hover:bg-brand-50 hover:text-brand-600 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600'"
                        class="grid aspect-square place-items-center rounded-md transition-colors">
                    <i :class="icon.class" class="text-sm" aria-hidden="true"></i>
                </button>
            </template>
        </div>

        <p x-show="filteredIcons.length === 0" x-cloak class="py-3 text-center text-[10px] text-slate-400">
            آیکونی با این عبارت پیدا نشد؛ کلاس را دستی وارد کنید.
        </p>
    </div>
</div>
