@php
    $catalog = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class);
    $classes = $catalog->classes($settings);
@endphp
<p @if ($classes !== '') class="{{ $classes }}" @endif @include('page-builder::components.partials.inline-attrs', ['path' => $path, 'key' => 'body', 'editable' => $editable])>{{ $setting('body', 'متن خود را اینجا بنویسید.') }}</p>
