@extends(config('page-builder.front_layout', 'general::layouts.layout'))

@section('content')
    @include('page-builder::partials.fonts')
    @include('page-builder::partials.style')
    @include('page-builder::partials.page-style')
    <div class="pb-page min-h-screen py-8" style="{{ app(\Elearnac\PageBuilder\Services\StyleCompiler::class)->pageVariables($settings) }}">
        <h1 class="sr-only">{{ $title }}</h1>
        <div class="{{ app(\Elearnac\PageBuilder\ComponentRegistry::class)->classes('container') }} pb-page-body">
            @foreach ($blocks as $block)
                @livewire('page-builder.component.'.$block['type'], app(\Elearnac\PageBuilder\ComponentRegistry::class)->mountProps($block['type'], [
                    'settings' => $block['settings'],
                    'children' => $block['children'] ?? [],
                    'editable' => false,
                    'path' => (string) $loop->index,
                ]), key('preview-'.$loop->index.'-'.$block['type']))
            @endforeach
        </div>
    </div>
@endsection
