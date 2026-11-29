@php
    $multiple = $multiple ?? true;
    $selectedFiles = collect($images)
        ->filter()
        ->map(fn ($id) => getFile($id))
        ->values()
        ->all();
@endphp

<div class="space-y-2" @click.capture="$wire.setFileKey('{{ $key }}')">
    @if (config('page-builder.file_manager.component'))
        <div class="overflow-hidden rounded-lg border border-slate-200 dark:border-slate-700">
            <livewire:dynamic-component :is="config('page-builder.file_manager.component')"
                :name="config('page-builder.file_manager.name')"
                title="انتخاب تصویر از مدارک سایت"
                :file="$selectedFiles"
                :multipleSelect="$multiple"
                :showModal="false"
                :externalModal="true"
                :streamUpload="false"
                :fileTypes="config('page-builder.file_manager.file_types')" />
        </div>
    @endif
</div>
