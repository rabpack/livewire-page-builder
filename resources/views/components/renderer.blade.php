@include('page-builder::partials.fonts')
@include('page-builder::partials.style')
@include('page-builder::partials.page-style')
@include('page-builder::partials.block-style')
@if (($settings['bare'] ?? false) === true)
    <div class="pb-page-bare pb-page-body">
        @include('page-builder::components.partials.render-blocks')
    </div>
@else
    <div class="pb-page min-h-screen" style="{{ app(\Elearnac\PageBuilder\Services\StyleCompiler::class)->pageVariables($settings) }}">
        <h1 class="sr-only">{{ $page->title }}</h1>
        <div class="{{ app(\Elearnac\PageBuilder\ComponentRegistry::class)->classes('container') }} pb-page-body py-8">
            @include('page-builder::components.partials.render-blocks')
        </div>
    </div>
@endif
