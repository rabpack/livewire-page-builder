@php
    $classes = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class)->classes($settings);
    $variant = \Elearnac\PageBuilder\Support\AlertVariant::normalize($setting('variant'));
    $icon = \Elearnac\PageBuilder\Support\AlertVariant::icon($variant);
    $showIcon = (bool) $setting('show_icon', true);
    $title = trim((string) $setting('title', ''));
    $body = (string) $setting('body', '');
    $hasContent = $title !== '' || trim($body) !== '';
@endphp
<div class="pb-alert pb-alert-{{ $variant }}@if ($classes !== '') {{ $classes }}@endif @if (! $hasContent && ! $editable) hidden @endif" role="alert">
    @if ($showIcon)
        <span class="pb-alert-icon" aria-hidden="true"><i class="{{ $icon }}"></i></span>
    @endif
    <div class="pb-alert-content">
        @if ($title !== '')
            <div class="pb-alert-title" @include('page-builder::components.partials.inline-attrs', ['path' => $path, 'key' => 'title', 'editable' => $editable])>{{ $title }}</div>
        @endif
        @if (trim($body) !== '')
            <div class="pb-alert-body" @include('page-builder::components.partials.inline-attrs', ['path' => $path, 'key' => 'body', 'editable' => $editable])>{!! nl2br(e($body)) !!}</div>
        @elseif ($editable)
            <div class="pb-alert-body">{{ $title === '' ? 'عنوان و متن پیام را وارد کنید.' : 'متن پیام را وارد کنید.' }}</div>
        @endif
    </div>
</div>
