@php($layerCount = count($layers))
<div class="mb-3 flex items-center justify-between">
    <h3 class="flex items-center gap-1.5 text-xs font-extrabold text-slate-700 dark:text-slate-200">
        <i class="far fa-sitemap text-brand-500"></i>ساختار صفحه
    </h3>
    <span class="rounded-md bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-500 dark:bg-slate-800 dark:text-slate-400">{{ $layerCount }} لایه</span>
</div>
<p class="mb-3 rounded-lg bg-slate-50 p-2 text-[10px] leading-4 text-slate-500 dark:bg-slate-800/60 dark:text-slate-400">
    با کلیک روی هر لایه آنرا انتخاب کنید؛ با دوبار کلیک نام آنرا تغییر دهید و با دکمه چشم آنرا پنهان یا نمایان کنید.
</p>

<div class="overflow-hidden rounded-xl border border-slate-200 dark:border-slate-700">
    <div class="flex items-center gap-2 border-b border-slate-200 bg-slate-50 px-2.5 py-2 text-[11px] font-extrabold text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">
        <i class="far fa-file text-brand-500"></i><span class="flex-1">صفحه</span>
        <span class="text-[9px] font-bold text-slate-400">ریشه</span>
    </div>
    @forelse ($layers as $layer)
        @include('page-builder::builder.partials.layer-item', ['layer' => $layer, 'depth' => 0])
    @empty
        <div class="p-6 text-center text-[11px] text-slate-400">هیچ المانی روی صفحه نیست.</div>
    @endforelse
    @include('page-builder::builder.partials.layer-drop', ['parent' => ''])
</div>
