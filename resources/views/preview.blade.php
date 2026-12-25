@extends(config('page-builder.front_layout') ?: 'page-builder::layouts.preview')

@section('content')
    @include('page-builder::partials.fonts')
    @include('page-builder::partials.style')
    @include('page-builder::partials.page-style')
    @include('page-builder::partials.block-style')
    @php($registry = app(\Elearnac\PageBuilder\ComponentRegistry::class))
    <div class="pb-page pb-page-public min-h-screen py-8" style="{{ app(\Elearnac\PageBuilder\Services\StyleCompiler::class)->pageVariables($settings) }}">
        <h1 class="sr-only">{{ $title }}</h1>
        <div class="pb-page-body">
            @include('page-builder::components.partials.render-blocks')
        </div>
    </div>
@endsection
