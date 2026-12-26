<?php

namespace Elearnac\PageBuilder;

use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class PageBuilderServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $defaults = require __DIR__.'/../config/page-builder.php';
        config()->set('page-builder', array_replace_recursive($defaults, config('page-builder', [])));
        $this->app->singleton(ComponentRegistry::class);
        $this->app->singleton(\Elearnac\PageBuilder\Services\RichText::class);
        $this->app->singleton(\Elearnac\PageBuilder\Services\FontRegistry::class);
        $this->app->singleton(\Elearnac\PageBuilder\Services\FieldPresentation::class);
        $this->app->singleton(\Elearnac\PageBuilder\Services\StyleCompiler::class);
        $this->app->singleton(\Elearnac\PageBuilder\Services\DynamicData::class);
        $this->app->singleton(\Elearnac\PageBuilder\Services\AccessGate::class);

        foreach ([
            \Elearnac\PageBuilder\Services\Builder\BuilderHistory::class,
            \Elearnac\PageBuilder\Services\Builder\PagePersistence::class,
            \Elearnac\PageBuilder\Services\Builder\PageSettingsManager::class,
            \Elearnac\PageBuilder\Services\Builder\RevisionManager::class,
            \Elearnac\PageBuilder\Services\Builder\BlockFactory::class,
            \Elearnac\PageBuilder\Services\Builder\BlockOperations::class,
            \Elearnac\PageBuilder\Services\Builder\BlockTransfer::class,
            \Elearnac\PageBuilder\Services\Builder\CanvasManager::class,
            \Elearnac\PageBuilder\Services\Builder\DeviceManager::class,
            \Elearnac\PageBuilder\Services\Builder\DocumentGrid::class,
            \Elearnac\PageBuilder\Services\Builder\FormFieldManager::class,
            \Elearnac\PageBuilder\Services\Builder\MediaManager::class,
            \Elearnac\PageBuilder\Services\Builder\MenuManager::class,
            \Elearnac\PageBuilder\Services\Builder\SelectionPresenter::class,
            \Elearnac\PageBuilder\Services\Builder\SliderAppearanceManager::class,
            \Elearnac\PageBuilder\Services\Builder\SliderPaths::class,
            \Elearnac\PageBuilder\Services\Builder\StyleManager::class,
        ] as $builderService) {
            $this->app->singleton($builderService);
        }
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/page-builder.php' => config_path('page-builder.php'),
        ], 'page-builder-config');

        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'page-builder');
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'page-builder');

        Livewire::component('page-builder.builder', \Elearnac\PageBuilder\Livewire\Builder::class);
        Livewire::component('elearnac.page-builder.livewire.builder', \Elearnac\PageBuilder\Livewire\Builder::class);
        Livewire::component('page-builder.renderer', \Elearnac\PageBuilder\Livewire\Renderer::class);
        Livewire::component('elearnac.page-builder.livewire.renderer', \Elearnac\PageBuilder\Livewire\Renderer::class);
        Livewire::component('page-builder.submissions', \Elearnac\PageBuilder\Livewire\Submissions::class);
        Livewire::component('page-builder.component.form', \Elearnac\PageBuilder\Livewire\Components\FormBlock::class);
        Livewire::component('page-builder.upload', \Elearnac\PageBuilder\Livewire\Components\UploadField::class);

        foreach (config('page-builder.components', []) as $key => $component) {
            Livewire::component('page-builder.component.'.$key, $component['class']);
        }
    }
}
