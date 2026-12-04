<div @if (($settings['bare'] ?? false) === true)
         class="pb-page-bare pb-page-body"
     @else
         class="pb-page pb-page-public min-h-screen"
         style="{{ app(\Elearnac\PageBuilder\Services\StyleCompiler::class)->pageVariables($settings) }}"
     @endif>
    @include('page-builder::partials.fonts')
    @include('page-builder::partials.style')
    @include('page-builder::partials.page-style')
    @include('page-builder::partials.block-style')

    @if (($settings['bare'] ?? false) === true)
        @include('page-builder::components.partials.render-blocks')
    @else
        <h1 class="sr-only">{{ $page->title }}</h1>
        <div class="pb-page-body py-8">
            @include('page-builder::components.partials.render-blocks')
        </div>
    @endif

    @once
        @include('page-builder::components.partials.product-slider-runtime')
        @include('page-builder::components.partials.interactions-runtime')
    @endonce
</div>
