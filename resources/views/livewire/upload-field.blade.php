@php
    $fileName = $current !== '' ? basename($current) : '';
@endphp

{{-- Livewire stores the temporary copy of an upload under a name built from the
     file name the browser sends; past ~255 bytes the filesystem refuses that
     name, the store fails silently and the upload dies. Very long (often
     Persian) names are shortened here, in the capture phase so it happens
     before Livewire reads the file — only the name is trimmed. --}}
{{-- `relative` makes THIS wrapper the containing block of the sr-only file
     input. Without it the input resolves against the transformed <aside>, sits
     thousands of pixels below the fold, and focusing it (clicking the upload
     button) scrolls the whole builder shell out of the viewport — a blank
     screen while the file chooser is open. --}}
<div class="relative space-y-2" data-pb-upload-field
     x-data="{
        uploadRejected: false,
        shortenName(event) {
            const input = event.target;

            if (!input || input.type !== 'file' || !input.files || input.files.length === 0) return;

            const file = input.files[0];
            const encoder = new TextEncoder();
            const LIMIT = 140;

            if (encoder.encode(file.name).length <= LIMIT) return;

            const dot = file.name.lastIndexOf('.');
            const extension = dot > 0 ? file.name.slice(dot) : '';
            let base = dot > 0 ? file.name.slice(0, dot) : file.name;

            while (base.length > 0 && encoder.encode(base + extension).length > LIMIT) {
                base = base.slice(0, -1);
            }

            try {
                const transfer = new DataTransfer();
                transfer.items.add(new File([file], (base || 'upload') + extension, {
                    type: file.type,
                    lastModified: file.lastModified,
                }));
                input.files = transfer.files;
            } catch (error) {
                // A browser that refuses the swap simply uploads the name it has.
            }
        }
     }"
     x-on:change.capture="shortenName($event)"
     x-on:livewire-upload-start="uploadRejected = false"
     x-on:livewire-upload-error="uploadRejected = true">
    @if ($current !== '' && $url !== null)
        <div class="overflow-hidden rounded-lg border border-slate-200 bg-slate-950/5 dark:border-slate-700">
            @if ($kind === \Elearnac\PageBuilder\Services\AssetStorage::KIND_IMAGE)
                <img src="{{ $url }}" alt="پیش‌نمایش فایل انتخابشده" class="max-h-40 w-full object-contain">
            @elseif ($kind === \Elearnac\PageBuilder\Services\AssetStorage::KIND_SUBTITLE)
                <div class="flex items-center gap-2 px-3 py-3 text-[11px] font-bold text-brand-700 dark:text-brand-300">
                    <i class="far fa-closed-captioning"></i>
                    <span>فایل زیرنویس انتخاب شد</span>
                </div>
            @elseif ($kind === \Elearnac\PageBuilder\Services\AssetStorage::KIND_AUDIO)
                <audio src="{{ $url }}" controls preload="metadata" class="w-full bg-slate-950/5"></audio>
            @elseif ($kind === \Elearnac\PageBuilder\Services\AssetStorage::KIND_MEDIA && preg_match('/\.(mp4|webm|ogv|m4v|mov)$/i', $url) === 1)
                <video src="{{ $url }}" controls preload="metadata" playsinline
                       class="max-h-40 w-full bg-black"></video>
            @elseif ($kind === \Elearnac\PageBuilder\Services\AssetStorage::KIND_MEDIA)
                <img src="{{ $url }}" alt="پیش‌نمایش فایل انتخابشده" class="max-h-40 w-full object-contain">
            @else
                <video src="{{ $url }}" controls preload="metadata" playsinline
                       class="max-h-40 w-full bg-black"></video>
            @endif
            <div class="flex items-center justify-between gap-2 bg-white px-2 py-1.5 dark:bg-slate-800">
                <span class="truncate text-[10px] font-bold text-slate-500" dir="ltr">{{ $fileName }}</span>
                <button type="button" wire:click="remove"
                        class="shrink-0 rounded-md bg-rose-50 px-2 py-1 text-[10px] font-bold text-rose-600 transition hover:bg-rose-100 dark:bg-rose-500/10 dark:text-rose-300">
                    <i class="far fa-trash-alt me-1"></i>حذف
                </button>
            </div>
        </div>
    @endif

    <label class="flex cursor-pointer items-center justify-center gap-2 rounded-lg border border-dashed border-brand-300 bg-brand-50/40 px-3 py-2.5 text-[11px] font-bold text-brand-700 transition hover:border-brand-400 hover:bg-brand-50 dark:border-brand-500/40 dark:bg-brand-500/10 dark:text-brand-300">
        <i class="far fa-cloud-arrow-up"></i>
        <span>{{ $current !== '' ? 'تغییر فایل' : match ($kind) {
            \Elearnac\PageBuilder\Services\AssetStorage::KIND_IMAGE => 'انتخاب تصویر',
            \Elearnac\PageBuilder\Services\AssetStorage::KIND_SUBTITLE => 'انتخاب فایل زیرنویس از کامپیوتر',
            \Elearnac\PageBuilder\Services\AssetStorage::KIND_AUDIO => 'انتخاب فایل صوتی از کامپیوتر',
            \Elearnac\PageBuilder\Services\AssetStorage::KIND_MEDIA => 'انتخاب تصویر یا ویدیو از کامپیوتر',
            default => 'انتخاب ویدیو از کامپیوتر',
        } }}</span>
        <input type="file" wire:model="upload" accept="{{ $accept }}" class="sr-only">
    </label>

    <div wire:loading wire:target="upload" class="flex items-center gap-2 text-[10px] font-bold text-brand-600">
        <i class="far fa-spinner-third fa-spin"></i>در حال آپلود فایل…
    </div>
    <progress wire:loading wire:target="upload" max="100" class="h-1 w-full"></progress>

    @error('upload')
        <p class="text-[10px] font-bold leading-4 text-rose-500">{{ $message }}</p>
    @enderror

    <p x-show="uploadRejected" x-cloak class="text-[10px] font-bold leading-4 text-rose-500">
        آپلود فایل ناموفق بود؛ حجم فایل را کم کنید و دوباره تلاش کنید.
    </p>
</div>
