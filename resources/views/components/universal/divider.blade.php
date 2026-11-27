@php
    $catalog = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class);
    $classes = $catalog->classes($settings);
@endphp
<hr @if ($classes !== '') class="{{ $classes }}" @else class="border-slate-200 dark:border-slate-700" @endif>
