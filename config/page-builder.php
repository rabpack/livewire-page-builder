<?php

return [
    'framework' => env('PAGE_BUILDER_FRAMEWORK', 'tailwind'),

    'front_layout' => null,
    // The site's own content width. Page width mode "site" follows this value
    // while the "custom" mode uses the per-device page setting instead.
    'site_width' => 1200,
    'site_chrome' => [
        'header' => 'body > header',
        'footer' => 'body > footer',
    ],
    'preview_partials' => [
        'header' => null,
        'footer' => null,
    ],

    'framework_classes' => [
        'tailwind' => [
            'container' => 'mx-auto w-full max-w-6xl px-4',
            'section' => 'py-10',
            'card' => 'rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900',
        ],
        'bootstrap' => [
            'container' => 'container mx-auto',
            'section' => 'py-5',
            'card' => 'card',
        ],
    ],

    'model' => \Elearnac\PageBuilder\Models\BuilderPage::class,
    'document_column' => 'document',
    'settings_column' => 'settings',
    'back_route' => null,
    'edit_route' => null,
    'view_route' => null,
    'update_permission' => null,

    'file_model' => null,

    // Package-native uploads (video/audio players, poster images): files the
    // builder user picks from their own machine, stored without any site
    // integration.
    'uploads' => [
        'disk' => env('PAGE_BUILDER_UPLOAD_DISK', 'public'),
        'video' => [
            'directory' => 'page-builder/videos',
            'extensions' => ['mp4', 'webm', 'ogv', 'ogg', 'm4v', 'mov'],
            'mimes' => ['mp4', 'webm', 'ogv', 'ogg', 'm4v', 'mov'],
            'max_kb' => 512000,
        ],
        'image' => [
            'directory' => 'page-builder/images',
            'extensions' => ['jpg', 'jpeg', 'png', 'webp', 'gif'],
            'mimes' => ['jpg', 'jpeg', 'png', 'webp', 'gif'],
            'max_kb' => 8192,
        ],
        'subtitle' => [
            'directory' => 'page-builder/subtitles',
            'extensions' => ['vtt'],
            'mimes' => ['vtt'],
            'max_kb' => 1024,
        ],
        'audio' => [
            'directory' => 'page-builder/audio',
            'extensions' => ['mp3', 'm4a', 'aac', 'ogg', 'oga', 'opus', 'wav', 'flac', 'webm'],
            'mimes' => ['mp3', 'm4a', 'aac', 'ogg', 'oga', 'opus', 'wav', 'flac', 'webm', 'mp4'],
            'max_kb' => 204800,
        ],
        // The story element takes a picture or a clip in one picker.
        'media' => [
            'directory' => 'page-builder/stories',
            'extensions' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'mp4', 'webm', 'ogv', 'm4v', 'mov'],
            'mimes' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'mp4', 'webm', 'ogv', 'm4v', 'mov'],
            'max_kb' => 512000,
        ],
    ],
    'file_manager' => [
        'component' => null,
        'name' => 'pb-file',
        'file_types' => ['image/png', 'image/jpeg', 'image/webp', 'image/svg+xml'],
    ],

    'conditions' => [
        'enrollment_model' => null,
        'user_key' => 'user_id',
        'course_key' => 'course_id',
    ],

    'catalog' => [
        'category_model' => null,
        'category_label' => 'title',
        'item_model' => null,
        'item_label' => 'title',
        'item_image' => 'poster_id',
        'category_key' => 'category_id',
    ],

    /*
    |--------------------------------------------------------------------------
    | Menus
    |--------------------------------------------------------------------------
    |
    | How the menu widgets read the category tree when a menu's source is
    | "categories". Every key is overridable from the app config so the
    | package stays free of module references.
    |
    */

    'menu' => [
        'category_model' => null,
        'parent_key' => 'parent_id',
        'status_key' => 'status',
        'status_value' => 1,
        'order_key' => 'number',
        'slug_key' => 'slug',
        'icon_key' => null,
        'label_key' => null,
        'url_pattern' => '/{slug}',
        'limit' => 500,
    ],

    /*
    |--------------------------------------------------------------------------
    | Star Rating
    |
    | The rating element either shows a fixed value or lets a signed-in
    | visitor record their own score. The site declares, in these two keys,
    | which models the element integrates with and where a score is stored;
    | the package itself never references a site module.
    |
    | - score_model: the Eloquent model behind the score table. It must expose
    |   `user_id`, `star_scorable_id`, `star_scorable_type` and `score`.
    |   Without it the element silently falls back to display mode.
    | - targets: config key => ['label' => Persian name, 'model' => FQCN].
    |   The keys are what the owner picks in the "what is this score for?" dropdown.
    |   The `page` target additionally falls back to the id of the page being
    |   rendered, so it needs no id typed by hand.
    |
    */

    'rating' => [
        'score_model' => null,
        'targets' => [
            'page' => ['label' => 'همین صفحه', 'model' => null],
        ],
    ],

    'components' => array_replace_recursive(
        require __DIR__.'/components/container.php',
        require __DIR__.'/components/structure.php',
        require __DIR__.'/components/basic.php',
        require __DIR__.'/components/dynamic.php',
        require __DIR__.'/components/dynamic-slider.php',
        require __DIR__.'/components/special-slider.php',
        require __DIR__.'/components/form.php',
        require __DIR__.'/components/input.php',
        require __DIR__.'/components/menu.php',
        require __DIR__.'/components/accordion.php',
        require __DIR__.'/components/rating.php',
        require __DIR__.'/components/counter.php',
        require __DIR__.'/components/social.php',
        require __DIR__.'/components/table.php',
        require __DIR__.'/components/code.php',
        require __DIR__.'/components/story.php',
        require __DIR__.'/components/countdown.php',
        require __DIR__.'/components/ticker.php',
        require __DIR__.'/components/team.php',
        require __DIR__.'/components/logo-cloud.php',
        require __DIR__.'/components/filter-tabs.php',
        require __DIR__.'/components/sticky-section.php',
        require __DIR__.'/components/back-to-top.php',
        require __DIR__.'/components/floating-action.php',
        require __DIR__.'/components/hotspot.php',
    ),

    /*
    | The custom-code element lets the owner type Tailwind classes that the
    | compiled build cannot know about (they only exist in the document), so
    | it ships the Tailwind browser runtime — configured to follow the site's
    | `.dark` class and never to reset the site's own styles.
    */
    'code_element' => [
        'tailwind_cdn' => 'https://cdn.tailwindcss.com',
        'tailwind_config' => [
            'darkMode' => 'class',
            'corePlugins' => ['preflight' => false],
        ],
    ],

    'icons' => require __DIR__.'/icons.php',

    'fonts' => [
        'default' => 'system',
        'display' => 'system',
        'stylesheets' => [],
        'families' => [
            'system' => ['label' => 'سیستمی', 'family' => 'system-ui, sans-serif'],
        ],
    ],

    'data_sources' => [
        'course' => ['model' => \Elearnac\PageBuilder\Models\BuilderPage::class, 'title' => 'title', 'text' => 'description', 'image' => 'poster_id', 'category_key' => 'category_id', 'route' => 'page-builder.preview'],
        'post' => ['model' => \Elearnac\PageBuilder\Models\BuilderPage::class, 'title' => 'title', 'text' => 'description', 'image' => 'poster_id'],
        'product' => ['model' => \Elearnac\PageBuilder\Models\BuilderPage::class, 'title' => 'title', 'text' => 'description', 'image' => 'poster_id'],
        'page' => ['model' => \Elearnac\PageBuilder\Models\BuilderPage::class, 'title' => 'title', 'text' => 'description'],
        'category' => ['model' => \Elearnac\PageBuilder\Models\BuilderPage::class, 'title' => 'title'],
        'user' => ['model' => null, 'title' => 'name', 'text' => 'email'],
        'comment' => ['model' => \Elearnac\PageBuilder\Models\BuilderPage::class, 'title' => 'title', 'text' => 'body'],
        'lesson' => ['model' => \Elearnac\PageBuilder\Models\BuilderPage::class, 'title' => 'title'],
        'exam' => ['model' => \Elearnac\PageBuilder\Models\BuilderPage::class, 'title' => 'title'],
        'order' => ['model' => \Elearnac\PageBuilder\Models\BuilderPage::class, 'title' => 'id'],
    ],

    'dynamic_slider_sources' => [],

    'editor' => [
        'component' => null,
        'sanitizer' => null,
        'toolbar' => ['bold', 'italic', '|', 'link', 'bulletedList', 'numberedList', '|', 'sourceEditing'],
    ],

    'submissions' => [
        'component' => \Elearnac\PageBuilder\Livewire\Submissions::class,
        'permission' => null,
        'middleware' => ['web', 'auth'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Builder assets
    |--------------------------------------------------------------------------
    |
    | Public-relative paths (resolved through asset()) for the libraries the
    | editor UI uses. Everything is optional: leave a key null and its tag is
    | skipped. `vite` is the entry list passed to @vite() when the app uses
    | Tailwind; leave it empty to skip the directive.
    |
    */

    'assets' => [
        'styles' => [],
        'scripts' => [],
        'swiper_css' => null,
        'swiper_js' => null,
        'icons_css' => null,
        'hls_js' => null,
        'editor_css' => null,
        'filepond_css' => null,
        'filepond_js' => null,
        'vite' => [],
    ],

    'forms' => [
        'disk' => env('PAGE_BUILDER_FORM_DISK', 'public'),
        'directory' => env('PAGE_BUILDER_FORM_DIRECTORY', 'form-uploads'),
    ],

    'templates' => [],

];
