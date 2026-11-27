@php
    $catalog = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class);
    $classes = $catalog->classes($settings);
    $allowedLevels = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'];
    $level = in_array((string) $setting('level', 'h2'), $allowedLevels, true) ? (string) $setting('level') : 'h2';
    // In the builder the click must never navigate away from the canvas.
    $link = (! $editable && trim((string) $setting('link', '')) !== '') ? trim((string) $setting('link')) : '';
@endphp
<div>
    <{{ $level }} @if ($classes !== '') class="{{ $classes }}" @endif>
        @if ($link !== '')
            <a href="{{ $link }}" @include('page-builder::components.partials.inline-attrs', ['path' => $path, 'key' => 'title', 'editable' => $editable])>{{ $setting('title', 'عنوان بخش') }}</a>
        @else
            <span @include('page-builder::components.partials.inline-attrs', ['path' => $path, 'key' => 'title', 'editable' => $editable])>{{ $setting('title', 'عنوان بخش') }}</span>
        @endif
    </{{ $level }}>
    @if (trim((string) $setting('subtitle', '')) !== '')
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $setting('subtitle') }}</p>
    @endif
</div>
