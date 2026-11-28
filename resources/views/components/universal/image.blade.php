@php
    $catalog = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class);
    $classes = $catalog->classes($settings);
    $url = $image;
    $alt = trim((string) $setting('alt', ''));
    $link = trim((string) $setting('link', ''));
@endphp
<div style="display: contents">
@if ($url !== null)
    @if ($link !== '' && ! $editable)
        <a href="{{ $link }}">
            <img src="{{ $url }}" @if ($alt !== '') alt="{{ $alt }}" @endif @if ($classes !== '') class="{{ $classes }}" @endif loading="lazy">
        </a>
    @else
        <img src="{{ $url }}" @if ($alt !== '') alt="{{ $alt }}" @endif @if ($classes !== '') class="{{ $classes }}" @endif loading="lazy">
    @endif
@elseif ($editable)
    <div class="grid place-items-center rounded-lg border border-dashed border-brand-300 bg-brand-50/50 px-4 py-10 text-center text-[11px] font-bold text-brand-700 dark:border-brand-500/40 dark:bg-brand-500/10 dark:text-brand-300">
        <span><i class="far fa-image mb-1 block text-lg"></i>تصویر انتخاب نشده — از بخش محتوا، تصویر را از مدارک سایت انتخاب کنید.</span>
    </div>
@endif
</div>
