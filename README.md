# livewire-page-builder

[![Latest Version on Packagist](https://img.shields.io/packagist/v/elearnac/page-builder.svg?style=flat-square)](https://packagist.org/packages/elearnac/page-builder)
[![Total Downloads](https://img.shields.io/packagist/dt/elearnac/page-builder.svg?style=flat-square)](https://packagist.org/packages/elearnac/page-builder)
[![License](https://img.shields.io/packagist/l/elearnac/page-builder.svg?style=flat-square)](https://github.com/elearnac/livewire-page-builder/blob/main/LICENSE)

---

## 📖 Table of Contents

- [English Documentation](#english-documentation)
- [مستندات فارسی](#مستندات-فارسی)

---

# English Documentation

## 🚀 Overview

**livewire-page-builder** is a registry-driven, drag-and-drop page builder for Laravel applications built with **Livewire 3** and **Tailwind CSS**. It provides an Elementor-style visual editing experience directly in your Laravel application — no external services, no iframes, no vendor lock-in.

### Key Features

- **Registry-driven architecture** — all components (widgets) defined in config files
- **19+ built-in widgets**: container, row/column grid, heading, text, rich-text, button, image, icon, alert, divider, spacer, dynamic cards, dynamic slider (advanced), form, login gate, breadcrumb, gallery, accordion, tabs, pricing table, progress bar, counter
- **Elementor-style workspace**: right sidebar with grouped tools, search, content/style/advanced tabs, page settings
- **Live preview** with device switcher (desktop/tablet/mobile/wide)
- **Responsive design controls** per breakpoint
- **Undo/redo history** (30 steps)
- **Nested containers/grids** with drag-and-drop
- **Layer navigator** with visibility toggles, rename, and drag-to-reorder
- **Inline editing** for headings, text, and buttons
- **Global design tokens & presets** (CSS custom properties)
- **Design controls panel** (120+ controls in 10 groups)
- **Revisions/history panel** with restore and delete
- **Keyboard shortcuts** (Cmd/Ctrl+S, Z, Y, K, D, Del, Esc, arrows)
- **Page templates** (landing, course, FAQ)
- **Copy/paste blocks** and JSON import/export
- **Rich text editing** with CKEditor 5 (sanitized via HTML Purifier)
- **Form submissions** stored in database with admin review page
- **Font Awesome icon picker** with image/SVG fallback
- **File manager integration** for media selection
- **Dynamic data sources** (courses, posts, products, pages, categories, users, comments, lessons, exams, orders)
- **Advanced dynamic slider** with Swiper.js, card presets, pricing, RTL support
- **RTL-first** Persian/Arabic support
- **Dark mode** support via Tailwind `dark:` variant

---

## 📋 Requirements

| Requirement | Version |
|-------------|---------|
| PHP | ^8.2 |
| Laravel | ^11.0 |
| Livewire | ^3.0 |
| Tailwind CSS | ^3.4 (recommended) |
| Alpine.js | ^3.13 (included with Livewire) |
| Font Awesome 6 | (via CDN or local) |
| Swiper.js | ^11.0 (for sliders) |
| CKEditor 5 | (for rich text, optional) |
| HTML Purifier | `mews/purifier` (for sanitizing rich text) |

---

## 📦 Installation

### 1. Install via Composer

```bash
composer require elearnac/page-builder
```

### 2. Publish Configuration and Assets

```bash
php artisan vendor:publish --provider="Elearnac\PageBuilder\PageBuilderServiceProvider" --tag=config
php artisan vendor:publish --provider="Elearnac\PageBuilder\PageBuilderServiceProvider" --tag=views
php artisan vendor:publish --provider="Elearnac\PageBuilder\PageBuilderServiceProvider" --tag=migrations
php artisan vendor:publish --provider="Elearnac\PageBuilder\PageBuilderServiceProvider" --tag=assets
```

### 3. Run Migrations

```bash
php artisan migrate
```

This creates:
- `builder_pages` — pages with document and settings JSON columns
- `page_builder_form_submissions` — form submissions storage
- `page_builder_revisions` — revision history

### 4. Configure the Package

Edit `config/page-builder.php` to match your application:

```php
// Required: Your page model (must have document_column and settings_column as array casts)
'model' => \App\Models\Page::class,
'document_column' => 'builder_document',
'settings_column' => 'settings',

// Required: File manager component for media selection
'file_manager' => [
    'component' => 'file::file-manager.file-manager', // Your Livewire file manager
    'name' => 'pb-file',
],

// Optional: Rich text editor and sanitizer
'editor' => [
    'component' => 'general::form.editor', // Your CKEditor component
    'sanitizer' => \Mews\Purifier\Facades\Purifier::class,
],

// Optional: Catalog models for gallery/dynamic sources
'catalog' => [
    'category_model' => \App\Models\Category::class,
    'item_model' => \App\Models\Course::class,
    'category_key' => 'category_id',
],

// Optional: Dynamic slider sources (server-owned allowlist)
'dynamic_slider_sources' => [
    'course' => [
        'label' => 'Courses',
        'model' => \App\Models\Course::class,
        'title' => 'title',
        'route' => '/course/{slug}',
        'route_parameters' => ['slug' => 'slug'],
        'where' => ['status' => 1, 'is_draft' => 0],
        'category_relation' => 'categories',
        'category_relation_key' => 'category_id',
        'fields' => [
            'id' => ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
            'title' => ['label' => 'Title', 'path' => 'title', 'type' => 'text'],
            // ... more fields
        ],
    ],
    // Add more sources: product, post, page, category, comment, lesson
],

// Optional: Front-end routes
'view_route' => 'page.show',
'edit_route' => 'panel.page.edit',
'back_route' => 'panel.page.index',
```

### 5. Add Frontend Dependencies

**Tailwind CSS** (required for default styling):
```bash
npm install -D tailwindcss@latest postcss autoprefixer
npx tailwindcss init -p
```

Add to `tailwind.config.js`:
```js
module.exports = {
  content: [
    './resources/views/**/*.blade.php',
    './vendor/elearnac/page-builder/resources/views/**/*.blade.php',
  ],
  darkMode: 'class',
  // ... your config
}
```

**Font Awesome 6** (for icons):
```html
<!-- In your layout head -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
```

**Swiper.js** (for sliders):
```bash
npm install swiper@11
```
```js
// In your app.js
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import 'swiper/css/scrollbar';
```

**CKEditor 5** (optional, for rich text):
```bash
npm install @ckeditor/ckeditor5-build-classic
```

### 6. Build Assets

```bash
npm run build
# or for development
npm run dev
```

---

## 🎯 Usage

### Creating a Page

```php
use Elearnac\PageBuilder\Models\BuilderPage;

$page = BuilderPage::create([
    'title' => 'Landing Page',
    'slug' => 'landing',
    'document' => [], // empty = blank page
    'settings' => [
        'width_mode' => 'site',
        'background_color' => '#ffffff',
        'text_color' => '#0f172a',
        'show_header' => true,
        'show_footer' => true,
    ],
]);
```

### Accessing the Builder

Navigate to the edit route configured in `config/page-builder.php`:
```
/panel/page/edit/landing
```

Or if you don't have an admin panel, create a route:
```php
Route::get('/builder/{page:slug}', function (\App\Models\Page $page) {
    return view('page-builder::builder', ['page' => $page]);
})->middleware(['web', 'auth'])->name('page.builder');
```

### Rendering a Page on Frontend

In your controller:
```php
public function show(string $slug)
{
    $page = BuilderPage::where('slug', $slug)->firstOrFail();
    
    return view('page-builder::preview', [
        'page' => $page,
        'document' => $page->document,
        'settings' => $page->settings,
    ]);
}
```

Or use the included `Renderer` Livewire component:
```blade
<livewire:page-builder.renderer :page="$page" />
```

---

## 🧩 Adding Custom Widgets (Components)

All widgets are defined in `config/page-builder.php` under the `components` key. The package merges multiple component files:

```php
'components' => array_replace_recursive(
    require __DIR__.'/components/container.php',
    require __DIR__.'/components/structure.php',
    require __DIR__.'/components/basic.php',
    require __DIR__.'/components/dynamic.php',
    require __DIR__.'/components/dynamic-slider.php',
    // Add your custom file here:
    require __DIR__.'/components/custom.php',
),
```

### Component Definition Structure

Create `config/components/custom.php`:

```php
<?php

use Elearnac\PageBuilder\Support\ComponentBlueprint;
use Elearnac\PageBuilder\Support\Fields;

$myWidgetFields = Fields::merge([
    'title' => Fields::text('Title', 'Default Title'),
    'description' => Fields::textarea('Description', ''),
    'link' => Fields::text('Link', '/'),
    'image' => Fields::files('Image', []),
], [
    'styles' => Fields::styles(), // Adds 120+ visual Tailwind controls
]);

return [
    'my-widget' => ComponentBlueprint::make(
        'My Widget',           // Label (shown in sidebar)
        'Custom',              // Group (sidebar category)
        'far fa-star',         // Font Awesome icon
        'my-widget',           // View name (resources/views/components/custom/my-widget.blade.php)
        $myWidgetFields,       // Settings fields
        [
            'variant' => 'my-widget',
            'description' => 'Description shown in tooltip',
            'children' => false, // true if it can contain other blocks
        ]
    ),
];
```

### Available Field Types (via `Fields` helper)

| Method | Description |
|--------|-------------|
| `Fields::text($label, $default)` | Single-line text input |
| `Fields::textarea($label, $default)` | Multi-line text area |
| `Fields::number($label, $default, $section, $min, $max)` | Number input with min/max |
| `Fields::select($label, $options, $default, $section)` | Dropdown select |
| `Fields::switch($label, $default)` | Toggle switch |
| `Fields::files($label, $default)` | File manager multi-select |
| `Fields::image($label, $default)` | Single image picker |
| `Fields::editor($label, $default)` | Rich text (CKEditor) |
| `Fields::model($label)` | Model picker (category, course, etc.) |
| `Fields::source($default)` | Dynamic data source selector |
| `Fields::icon($label, $default)` | Font Awesome icon picker |
| `Fields::iconSource()` | Icon source selector (fontawesome/image/svg) |
| `Fields::styles()` | **All 120+ visual design controls** |
| `Fields::widthMode()` | Width mode selector (site/custom/full) |
| `Fields::merge($contentFields, $styleFields)` | Merge content + style fields |

### Section Keys

Fields support a `section` key to organize settings tabs:
- `'content'` — Content tab
- `'style'` — Style tab (design controls)
- `'advanced'` — Advanced tab
- `'settings'` — Page settings (for page-level fields)

### Creating the View

Create `resources/views/components/custom/my-widget.blade.php`:

```blade
<div {{ $attributes->merge(['class' => '']) }}>
    @if(!empty($settings['image']))
        <img src="{{ $settings['image'][0]['url'] ?? '' }}" alt="{{ $settings['alt'] ?? '' }}" class="w-full h-auto rounded-lg">
    @endif
    
    <h3 class="text-xl font-bold">{{ $settings['title'] ?? '' }}</h3>
    <p>{{ $settings['description'] ?? '' }}</p>
    
    @if(!empty($settings['link']))
        <a href="{{ $settings['link'] }}" class="inline-block mt-4 px-6 py-2 bg-brand-500 text-white rounded-lg">
            Read More
        </a>
    @endif
</div>
```

### Registering the View

In your `AppServiceProvider` or a dedicated provider:

```php
use Illuminate\Support\Facades\Blade;

Blade::component('components.custom.my-widget', \Elearnac\PageBuilder\Livewire\Components\UniversalBlock::class);
// OR if using a custom component class:
Blade::component('my-widget', \App\View\Components\MyWidget::class);
```

**Tip**: Use the `UniversalBlock` component for simple widgets — it automatically renders the view matching the `view` setting.

---

## 🎨 Design System & Visual Controls

The package includes a comprehensive design control system (`Fields::styles()`) with 120+ controls in 10 groups:

1. **Layout** — display, position, overflow, z-index, width, height, min/max dimensions
2. **Spacing** — margin, padding, gap (all sides + responsive)
3. **Typography** — font family, size, weight, color, line height, letter spacing, alignment, decoration, transform
4. **Background** — color, image, gradient, position, size, repeat, attachment, clip, origin
5. **Border** — width, color, radius (per corner), style
6. **Shadow** — box shadow repeater (multiple layers), presets
7. **Effects** — opacity, filter, backdrop-filter, blend mode, transform (translate/scale/rotate), transition
8. **Flex/Grid** — flex direction, wrap, justify, align, gap, grid template columns/rows
9. **Interactivity** — cursor, pointer events, user select, hover/focus/active states
10. **Advanced** — custom CSS, ARIA label, custom attributes

All controls support **responsive variants** (mobile, tablet, desktop, wide) and **hover/focus/active states**.

### Global Design Tokens

Define tokens in page settings → "Design Tokens" tab:
- Colors, spacing, typography, border radius, shadows, transitions
- Accessible via CSS custom properties: `var(--pb-token-color-primary-500)`
- Usable in any design control via token picker

### Element Presets

Save and apply reusable style presets:
- Built-in: Elevated Card, Brand Gradient, Outline Chip, Soft Panel, Fade In Up
- Custom: create, save, apply, copy/paste styles between elements

---

## 🌐 Dynamic Data Sources

### Legacy Data Sources (`data_sources`)

Simple key-value mapping for existing widgets:

```php
'data_sources' => [
    'course' => [
        'model' => \App\Models\Course::class,
        'title' => 'title',
        'text' => 'description',
        'image' => 'poster_id',
        'category_key' => 'category_id',
        'route' => '/course/{slug}',
        'route_parameters' => ['slug' => 'slug'],
    ],
    // ... post, product, page, category, user, comment, lesson, exam, order
],
```

### Advanced Dynamic Slider Sources (`dynamic_slider_sources`)

Server-owned allowlist with full query control:

```php
'dynamic_slider_sources' => [
    'course' => [
        'label' => 'Courses',
        'model' => \App\Models\Course::class,
        'title' => 'title',
        'route' => '/course/{slug}',
        'route_parameters' => ['slug' => 'slug'],
        'where' => ['status' => 1, 'is_draft' => 0],
        'where_has' => ['categories' => ['status' => 1]],
        'category_relation' => 'categories',
        'category_relation_key' => 'category_id',
        'featured_key' => 'is_featured',
        'order_fields' => ['created_at', 'title', 'view_count'],
        'fields' => [
            'title' => ['label' => 'Title', 'path' => 'title', 'type' => 'text'],
            'price' => ['label' => 'Price', 'path' => 'price', 'type' => 'money'],
            'image' => ['label' => 'Image', 'path' => 'poster_id', 'type' => 'image', 'relation' => 'poster'],
            'url' => ['label' => 'Link', 'path' => '', 'type' => 'url'],
        ],
    ],
],
```

**Key differences from legacy sources:**
- `where` / `where_has` — publication constraints (server-enforced)
- `category_relation` / `category_relation_key` — relation-based filtering
- `featured_key` — boolean column for featured-only switch
- `order_fields` — safe columns for ORDER BY
- `fields` — explicit field map with types (text, money, image, url, date, boolean, number)
- `relations` — additional eager loading paths

---

## 🎠 Dynamic Slider (Advanced)

The `dynamic-slider` widget is a powerful Swiper-based slider with:

- **Multiple sources**: courses, products, posts, pages, categories, comments, lessons, manual items, images
- **Card presets**: course, product, minimal, image-only, content-focused, testimonial
- **Pricing engine**: base price, discount (amount/percent), currency, free label
- **Full Swiper config**: effect (slide/fade/cube/coverflow/flip/cards/creative), loop, autoplay, speed, breakpoints
- **RTL-aware navigation**: previous/next icons swapped automatically
- **Arrow placement**: inside, header, below, free (absolute coordinates)
- **Custom icons**: Font Awesome picker for prev/next arrows
- **Hover styling**: independent hover colors for arrows
- **Pagination**: bullets, fraction, progress; position below/inside/outside
- **Responsive breakpoints**: per-device slides per view, space between

### Card Presets

```php
use Elearnac\PageBuilder\Support\SliderCardPresets;

$preset = SliderCardPresets::make('course'); // or 'product', 'minimal', 'image', 'content', 'testimonial'
```

Each preset defines which fields to show and their layout.

### Custom Card Templates

Create `resources/views/components/partials/slider-card-custom.blade.php` and reference it in the card settings.

---

## 📝 Rich Text & Sanitization

The rich text widget uses your configured CKEditor component. All HTML is sanitized via the configured sanitizer (default: HTML Purifier) before rendering.

```php
'editor' => [
    'component' => 'general::form.editor', // Your CKEditor Blade component
    'sanitizer' => \Mews\Purifier\Facades\Purifier::class,
    'toolbar' => ['bold', 'italic', '|', 'link', 'bulletedList', 'numberedList', '|', 'sourceEditing'],
],
```

---

## 📋 Form Builder & Submissions

The `form` widget includes a structured field repeater:
- Field types: text, email, textarea, select, checkbox, radio, file, number, date, hidden
- Each field: name, label, type, required, options (for select/radio/checkbox), validation rules
- Submissions stored in `page_builder_form_submissions` table
- Review at `/page-builder/submissions` (configured via `submissions` config)

---

## 🔧 Advanced Features

### Page Templates

```php
'templates' => [
    'landing' => [
        'label' => 'Landing Page',
        'description' => 'Hero, features, testimonials, CTA',
        'document' => [...], // Block array
        'settings' => [...],
    ],
    'course' => [...],
    'faq' => [...],
],
```

### Revisions/History

Every save creates a revision (configurable). Access via the "History" sidebar tab:
- View revision label, date, block count
- Restore any revision (replaces current document)
- Delete unwanted revisions

### Keyboard Shortcuts

| Shortcut | Action |
|----------|--------|
| `Ctrl/Cmd + S` | Save |
| `Ctrl/Cmd + Z` | Undo |
| `Ctrl/Cmd + Shift + Z` / `Ctrl/Cmd + Y` | Redo |
| `Ctrl/Cmd + K` | Open elements search |
| `Ctrl/Cmd + D` | Duplicate selected block |
| `Delete` / `Backspace` | Delete selected block |
| `Escape` | Deselect |
| `Arrow Up/Down` | Select previous/next block |

### Layer Navigator

Fourth sidebar tab showing hierarchical tree of all blocks:
- Nested paths: `0.children.1.children.0`
- Eye icon → toggle visibility
- Pencil → rename
- Drag → reorder/move between containers
- Guard: cannot move parent into descendant

### Inline Editing

Double-click headings, text blocks, or buttons to edit directly on canvas:
- Changes persist on blur
- Undo/redo supported
- Not rendered on public pages (contenteditable removed)

### Import/Export

- **JSON Export** — full page document + settings
- **JSON Import** — replace or merge
- **Copy/Paste** — selected block(s) via clipboard

---

## 🌍 RTL & Persian Support

The package is built **RTL-first**:
- All layouts use logical properties (`start`/`end`, `ms`/`me`, `ps`/`pe`)
- Swiper navigation icons auto-swapped for RTL (`fa-chevron-right` = previous)
- Persian fonts configurable via `fonts.families`
- Jalali date picker component included
- All UI strings in Persian (admin), English (code/comments)

---

## 🧪 Testing

```bash
# Run package tests
./vendor/bin/phpunit --configuration phpunit.xml

# Or from host application
php artisan test --filter=PageBuilder
```

---

## 📄 License

MIT License. See [LICENSE](LICENSE) for details.

---

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Open a Pull Request

---

# مستندات فارسی

## 🚀 معرفی

**livewire-page-builder** یک پیج‌بیلدرِ رجیستری-محور، کشیدن-و-رها کردن برای برنامه‌های لاراول است که با **Livewire 3** و **Tailwind CSS** ساخته شده. این پکیج تجربه ویرایش بصری شبیه Elementor را مستقیماً در برنامه لاراول شما فراهم می‌کند — بدون سرویس‌های خارجی، بدون ای‌فریم، بدون وابستگی به فروشنده.

### ویژگی‌های اصلی

- **معماری رجیستری-محور** — تمام کامپوننت‌ها (ویجت‌ها) در فایل‌های کانفیگ تعریف شده‌اند
- **۱۹+ ویجت داخلی**: کانتینر، ردیف/ستون گرید، عنوان، متن، متن غنی، دکمه، تصویر، آیکون، پیام هشدار، جداکننده، فاصله، کارتهای داینامیک، اسلایدر پیشرفته داینامیک، فرم، دروازه ورود، بریدکرامب، گالری، آکاردئون، تب‌ها، جدول قیمت، نوار پیشرفت، شمارنده
- **فضای کاری شبیه Elementor**: سایدبار راست با ابزارهای گروه‌بندی شده، جستجو، تب‌های محتوا/استایل/پیشرفته، تنظیمات صفحه
- **پیش‌نمایش زنده** با سوییچر دستگاه (دسکتوب/تبلت/موبایل/نمایش عریض)
- **کنترل‌های ریسپانسیو** برای هر بریک‌پوینت
- **تاریخچه بازنویسی/بازگشت** (۳۰ مرحله)
- **کانتینر/گریدهای تو در تو** با کشیدن-و-رها
- **ناوigator لایه‌ها** با تغییر دیدن، تغییر نام، و کشیدن-برای-جابجایی
- **ویرایش درجا** برای عناوین، متن‌ها، و دکمه‌ها
- **توکن‌های طراحی و پیش‌تنظیمات سراسری** (مشخصه‌های CSS سفارشی)
- **پنل کنترل‌های طراحی** (۱۲۰+ کنترل در ۱۰ گروه)
- **پنل تاریخچه/نسخه‌ها** با بازگشت و حذف
- **کوتاه‌مسیرهای کیبورد** (Cmd/Ctrl+S, Z, Y, K, D, Del, Esc, فلش‌ها)
- **قالب‌های صفحه** (لندینگ، دوره، سوالات متداول)
- **کپی/پیست بلوک‌ها** و Import/Export JSON
- **ویرایش متن غنی** با CKEditor 5 (پاک‌سازی با HTML Purifier)
- **فرم‌ساز و ذخیره ارسال‌ها** در دیتابیس با صفحه مدیریت
- **انتخاب‌کننده آیکون Font Awesome** با پشتیبانی تصویر/SVG
- **یکپارچگی با مدیریت فایل** برای انتخاب مدیا
- **منابع داده داینامیک** (دوره‌ها، مقاله‌ها، محصولات، صفحات، دسته‌بندی‌ها، کاربران، نظرات، دروس، آزمون‌ها، سفارش‌ها)
- **اسلایدر پیشرفته داینامیک** با Swiper.js، پیش‌تنظیمات کارت، قیمت‌گذاری، پشتیبانی RTL
- **پشتیبانی RTL-first** برای فارسی/عربی
- **حالت تیره** با واریانت `dark:` تیلویند

---

## 📋 پیش‌نیازها

| پیش‌نیاز | نسخه |
|-----------|-------|
| PHP | ^8.2 |
| Laravel | ^11.0 |
| Livewire | ^3.0 |
| Tailwind CSS | ^3.4 (پیشنهادی) |
| Alpine.js | ^3.13 (با Livewire_INCLUDED) |
| Font Awesome 6 | (از CDN یا لوکال) |
| Swiper.js | ^11.0 (برای اسلایدرها) |
| CKEditor 5 | (برای متن غنی، اختیاری) |
| HTML Purifier | `mews/purifier` (پاک‌سازی متن غنی) |

---

## 📦 نصب

### ۱. نصب از طریق Composer

```bash
composer require elearnac/page-builder
```

### ۲. انتشار کانفیگ و دارایی‌ها

```bash
php artisan vendor:publish --provider="Elearnac\PageBuilder\PageBuilderServiceProvider" --tag=config
php artisan vendor:publish --provider="Elearnac\PageBuilder\PageBuilderServiceProvider" --tag=views
php artisan vendor:publish --provider="Elearnac\PageBuilder\PageBuilderServiceProvider" --tag=migrations
php artisan vendor:publish --provider="Elearnac\PageBuilder\PageBuilderServiceProvider" --tag=assets
```

### ۳. اجرای میگریشن‌ها

```bash
php artisan migrate
```

این جداول را می‌سازد:
- `builder_pages` — صفحات با ستون‌های JSON document و settings
- `page_builder_form_submissions` — ذخیره ارسال‌های فرم
- `page_builder_revisions` — تاریخچه نسخه‌ها

### ۴. پیکربندی پکیج

فایل `config/page-builder.php` را برای برنامه خود ویرایش کنید:

```php
// الزامی: مدل صفحه شما (باید document_column و settings_column را به عنوان array cast داشته باشد)
'model' => \App\Models\Page::class,
'document_column' => 'builder_document',
'settings_column' => 'settings',

// الزامی: کامپوننت مدیریت فایل برای انتخاب مدیا
'file_manager' => [
    'component' => 'file::file-manager.file-manager', // کامپوننت Livewire مدیریت فایل شما
    'name' => 'pb-file',
],

// اختیاری: ویرایشگر متن غنی و پاک‌ساز
'editor' => [
    'component' => 'general::form.editor', // کامپوننت CKEditor شما
    'sanitizer' => \Mews\Purifier\Facades\Purifier::class,
],

// اختیاری: مدل‌های کاتالوگ برای گالری/منابع داینامیک
'catalog' => [
    'category_model' => \App\Models\Category::class,
    'item_model' => \App\Models\Course::class,
    'category_key' => 'category_id',
],

// اختیاری: منابع اسلایدر داینامیک (allowlist مالک سرور)
'dynamic_slider_sources' => [
    'course' => [
        'label' => 'دوره‌ها',
        'model' => \App\Models\Course::class,
        'title' => 'title',
        'route' => '/course/{slug}',
        'route_parameters' => ['slug' => 'slug'],
        'where' => ['status' => 1, 'is_draft' => 0],
        'category_relation' => 'categories',
        'category_relation_key' => 'category_id',
        'fields' => [
            'id' => ['label' => 'شناسه', 'path' => 'id', 'type' => 'number'],
            'title' => ['label' => 'عنوان', 'path' => 'title', 'type' => 'text'],
            // ... فیلدهای بیشتر
        ],
    ],
    // منابع بیشتر اضافه کنید: product, post, page, category, comment, lesson
],

// اختیاری: روت‌های فرانت‌اند
'view_route' => 'page.show',
'edit_route' => 'panel.page.edit',
'back_route' => 'panel.page.index',
```

### ۵. اضافه کردن وابستگی‌های فرانت‌اند

**Tailwind CSS** (برای استایل‌دهی پیش‌فرض الزامی):
```bash
npm install -D tailwindcss@latest postcss autoprefixer
npx tailwindcss init -p
```

به `tailwind.config.js` اضافه کنید:
```js
module.exports = {
  content: [
    './resources/views/**/*.blade.php',
    './vendor/elearnac/page-builder/resources/views/**/*.blade.php',
  ],
  darkMode: 'class',
  // ... کانفیگ شما
}
```

**Font Awesome 6** (برای آیکون‌ها):
```html
<!-- در head لایه‌اوت -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
```

**Swiper.js** (برای اسلایدرها):
```bash
npm install swiper@11
```
```js
// در app.js
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import 'swiper/css/scrollbar';
```

**CKEditor 5** (اختیاری، برای متن غنی):
```bash
npm install @ckeditor/ckeditor5-build-classic
```

### ۶. بیلد دارایی‌ها

```bash
npm run build
# یا برای توسعه
npm run dev
```

---

## 🎯 استفاده

### ساخت یک صفحه

```php
use Elearnac\PageBuilder\Models\BuilderPage;

$page = BuilderPage::create([
    'title' => 'صفحه فرود',
    'slug' => 'landing',
    'document' => [], // خالی = صفحه خالی
    'settings' => [
        'width_mode' => 'site',
        'background_color' => '#ffffff',
        'text_color' => '#0f172a',
        'show_header' => true,
        'show_footer' => true,
    ],
]);
```

### دسترسی به بیلدر

به روت ویرایش پیکربندی شده در `config/page-builder.php` بروید:
```
/panel/page/edit/landing
```

یا اگر پنل ادمین ندارید، یک روت بسازید:
```php
Route::get('/builder/{page:slug}', function (\App\Models\Page $page) {
    return view('page-builder::builder', ['page' => $page]);
})->middleware(['web', 'auth'])->name('page.builder');
```

### رندر کردن صفحه در فرانت‌اند

در کنترلر:
```php
public function show(string $slug)
{
    $page = BuilderPage::where('slug', $slug)->firstOrFail();
    
    return view('page-builder::preview', [
        'page' => $page,
        'document' => $page->document,
        'settings' => $page->settings,
    ]);
}
```

یا از کامپوننت Livewire `Renderer` استفاده کنید:
```blade
<livewire:page-builder.renderer :page="$page" />
```

---

## 🧩 اضافه کردن ویجت‌های سفارشی (کامپوننت‌ها)

تمام ویجت‌ها در `config/page-builder.php` تحت کلید `components` تعریف شده‌اند. پکیج چند فایل کامپوننت را ادغام می‌کند:

```php
'components' => array_replace_recursive(
    require __DIR__.'/components/container.php',
    require __DIR__.'/components/structure.php',
    require __DIR__.'/components/basic.php',
    require __DIR__.'/components/dynamic.php',
    require __DIR__.'/components/dynamic-slider.php',
    // فایل سفارشی خود را اینجا اضافه کنید:
    require __DIR__.'/components/custom.php',
),
```

### ساختار تعریف کامپوننت

فایل `config/components/custom.php` بسازید:

```php
<?php

use Elearnac\PageBuilder\Support\ComponentBlueprint;
use Elearnac\PageBuilder\Support\Fields;

$myWidgetFields = Fields::merge([
    'title' => Fields::text('عنوان', 'عنوان پیش‌فرض'),
    'description' => Fields::textarea('توضیحات', ''),
    'link' => Fields::text('لینک', '/'),
    'image' => Fields::files('تصویر', []),
], [
    'styles' => Fields::styles(), // اضافه کردن ۱۲۰+ کنترل طراحی بصری
]);

return [
    'my-widget' => ComponentBlueprint::make(
        'ویجت من',              // برچسب (نمایش در سایدبار)
        'سفارشی',               // گروه (دسته‌بندی سایدبار)
        'far fa-star',          // آیکون Font Awesome
        'my-widget',            // نام ویو (resources/views/components/custom/my-widget.blade.php)
        $myWidgetFields,        // فیلدهای تنظیمات
        [
            'variant' => 'my-widget',
            'description' => 'توضیح در تولتیپ',
            'children' => false, // true اگر بتواند بلوک‌های دیگر داشته باشد
        ]
    ),
];
```

### انواع فیلدهای موجود (از طریق Helper `Fields`)

| متد | توضیح |
|------|--------|
| `Fields::text($label, $default)` | ورودی متن تک‌خطی |
| `Fields::textarea($label, $default)` | ناحیه متن چندخطی |
| `Fields::number($label, $default, $section, $min, $max)` | ورودی عددی با min/max |
| `Fields::select($label, $options, $default, $section)` | انتخاب لیست بازشو |
| `Fields::switch($label, $default)` | سوئیچ روشن/خاموش |
| `Fields::files($label, $default)` | انتخاب چندفایلی مدیریت فایل |
| `Fields::image($label, $default)` | انتخاب تصویر تکی |
| `Fields::editor($label, $default)` | متن غنی (CKEditor) |
| `Fields::model($label)` | انتخاب‌گر مدل (دسته‌بندی، دوره، و...) |
| `Fields::source($default)` | انتخاب‌کننده منبع داده داینامیک |
| `Fields::icon($label, $default)` | انتخاب‌کننده آیکون Font Awesome |
| `Fields::iconSource()` | انتخابگر منبع آیکون (fontawesome/image/svg) |
| `Fields::styles()` | **همه ۱۲۰+ کنترل طراحی بصری** |
| `Fields::widthMode()` | انتخابگر chếبه عرض (site/custom/full) |
| `Fields::merge($contentFields, $styleFields)` | ادغام فیلدهای محتوا + استایل |

### کلیدهای بخش (Section)

فیلدها از کلید `section` برای سازماندهی تب‌های تنظیمات پشتیبانی می‌کنند:
- `'content'` — تب محتوا
- `'style'` — تب استایل (کنترل‌های طراحی)
- `'advanced'` — تب پیشرفته
- `'settings'` — تنظیمات صفحه (برای فیلدهای سطح صفحه)

### ساخت ویو

فایل `resources/views/components/custom/my-widget.blade.php` بسازید:

```blade
<div {{ $attributes->merge(['class' => '']) }}>
    @if(!empty($settings['image']))
        <img src="{{ $settings['image'][0]['url'] ?? '' }}" alt="{{ $settings['alt'] ?? '' }}" class="w-full h-auto rounded-lg">
    @endif
    
    <h3 class="text-xl font-bold">{{ $settings['title'] ?? '' }}</h3>
    <p>{{ $settings['description'] ?? '' }}</p>
    
    @if(!empty($settings['link']))
        <a href="{{ $settings['link'] }}" class="inline-block mt-4 px-6 py-2 bg-brand-500 text-white rounded-lg">
            مطالعه بیشتر
        </a>
    @endif
</div>
```

### ثبت ویو

در `AppServiceProvider` یا یک پروایدر اختصاصی:

```php
use Illuminate\Support\Facades\Blade;

// برای ویجت‌های ساده از UniversalBlock استفاده کنید
Blade::component('components.custom.my-widget', \Elearnac\PageBuilder\Livewire\Components\UniversalBlock::class);
// یا اگر کلاس کامپوننت سفارشی دارید:
Blade::component('my-widget', \App\View\Components\MyWidget::class);
```

**نکته**: از کامپوننت `UniversalBlock` برای ویجت‌های ساده استفاده کنید — به طور خودکار ویویی که با تنظیم `view` تطابق دارد را رندر می‌کند.

---

## 🎨 سیستم طراحی و کنترل‌های بصری

پکیج یک سیستم جامع کنترل طراحی دارد (`Fields::styles()`) با ۱۲۰+ کنترل در ۱۰ گروه:

۱. **چیدمان** — display, position, overflow, z-index, width, height, min/max dimensions
۲. **فاصله** — margin, padding, gap (همه طرف‌ها + ریسپانسیو)
۳. **تایپوگرافی** — font family, size, weight, color, line height, letter spacing, alignment, decoration, transform
۴. **پس‌زمینه** — color, image, gradient, position, size, repeat, attachment, clip, origin
۵. **مرز** — width, color, radius (هر گوشه)، style
۶. **سایه** — تکرارکننده box-shadow (چند لایه)، پیش‌تنظیم‌ها
۷. **افکت‌ها** — opacity, filter, backdrop-filter, blend mode, transform (translate/scale/rotate), transition
۸. **Flex/Grid** — flex direction, wrap, justify, align, gap, grid template columns/rows
۹. **تعاملی** — cursor, pointer events, user select, حالت‌های hover/focus/active
۱۰. **پیشرفته** — CSS سفارشی، ARIA label، ویژگی‌های سفارشی

تمام کنترل‌ها از **واریانت‌های ریسپانسیو** (موبایل، تبلت، دسکتوب، عریض) و **حالت‌های hover/focus/active** پشتیبانی می‌کنند.

### توکن‌های طراحی سراسری

توکن‌ها را در تنظیمات صفحه ← تب "Design Tokens" تعریف کنید:
- رنگ‌ها، فاصله، تایپوگرافی، شعاع مرز، سایه‌ها، ترنزیشن‌ها
- در دسترس از طریق مشخصه‌های CSS: `var(--pb-token-color-primary-500)`
- قابل استفاده در هر کنترل طراحی از طریق انتخاب‌گر توکن

### پیش‌تنظیمات المان

پیش‌تنیم‌های استایل قابل ذخیره و اعمال:
- داخلی: Elevated Card, Brand Gradient, Outline Chip, Soft Panel, Fade In Up
- سفارشی: بسازید، ذخیره کنید، اعمال کنید، کپی/پیست استایل بین المان‌ها

---

## 🌐 منابع داده داینامیک

### منابع داده قدیمی (`data_sources`)

مپینگ ساده کلید-مقدار برای ویجت‌های موجود:

```php
'data_sources' => [
    'course' => [
        'model' => \App\Models\Course::class,
        'title' => 'title',
        'text' => 'description',
        'image' => 'poster_id',
        'category_key' => 'category_id',
        'route' => '/course/{slug}',
        'route_parameters' => ['slug' => 'slug'],
    ],
    // ... post, product, page, category, user, comment, lesson, exam, order
],
```

### منابع اسلایدر داینامیک پیشرفته (`dynamic_slider_sources`)

Allowlist مالک سرور با کنترل کامل کوئری:

```php
'dynamic_slider_sources' => [
    'course' => [
        'label' => 'دوره‌ها',
        'model' => \App\Models\Course::class,
        'title' => 'title',
        'route' => '/course/{slug}',
        'route_parameters' => ['slug' => 'slug'],
        'where' => ['status' => 1, 'is_draft' => 0],
        'where_has' => ['categories' => ['status' => 1]],
        'category_relation' => 'categories',
        'category_relation_key' => 'category_id',
        'featured_key' => 'is_featured',
        'order_fields' => ['created_at', 'title', 'view_count'],
        'fields' => [
            'title' => ['label' => 'عنوان', 'path' => 'title', 'type' => 'text'],
            'price' => ['label' => 'قیمت', 'path' => 'price', 'type' => 'money'],
            'image' => ['label' => 'تصویر', 'path' => 'poster_id', 'type' => 'image', 'relation' => 'poster'],
            'url' => ['label' => 'لینک', 'path' => '', 'type' => 'url'],
        ],
    ],
],
```

**تفاوت‌های کلیدی با منابع قدیمی:**
- `where` / `where_has` — محدودیت‌های انتشار (اجرا شده در سرور)
- `category_relation` / `category_relation_key` — فیلتر مبتنی بر رابطه
- `featured_key` — ستون بولی برای سوئیچ فقط-ویژه
- `order_fields` — ستون‌های امن برای ORDER BY
- `fields` — مپ فیلد صریح با نوع‌ها (text, money, image, url, date, boolean, number)
- `relations` — مسیرهای اضافه eager loading

---

## 🎠 اسلایدر داینامیک (پیشرفته)

ویجت `dynamic-slider` یک اسلایدر قدرتمند مبتنی بر Swiper است با:

- **منابع چندگانه**: دوره‌ها، محصولات، مقاله‌ها، صفحات، دسته‌بندی‌ها، نظرات، دروس، آیتم‌های دستی، تصاویر
- **پیش‌تنظیمات کارت**: course, product, minimal, image-only, content-focused, testimonial
- **موتور قیمت‌گذاری**: قیمت پایه، تخفیف (مبلغ/درصد)، ارز، برچسب رایگان
- **کانفیگ کامل Swiper**: effect (slide/fade/cube/coverflow/flip/cards/creative), loop, autoplay, speed, breakpoints
- **ناوبری آگاه از RTL**: آیکون‌های قبلی/بعدی به طور خودکار جابجا می‌شوند
- **مکان‌گذاری فلش‌ها**: inside, header, below, free (مختصات مطلق)
- **آیکون‌های سفارشی**: انتخاب‌کننده Font Awesome برای فلش‌های قبلی/بعدی
- **استایل هاور**: رنگ‌های هاور مستقل برای فلش‌ها
- **پیجینیشن**: بله‌ها، frac، progress؛ موقعیت below/inside/outside
- **بریک‌پوینت‌های ریسپانسیو**: slides per view، space between برای هر دستگاه

### پیش‌تنظیمات کارت

```php
use Elearnac\PageBuilder\Support\SliderCardPresets;

$preset = SliderCardPresets::make('course'); // یا 'product', 'minimal', 'image', 'content', 'testimonial'
```

هر پیش‌تنظیم مشخص می‌کند کدام فیلدها نمایش داده شوند و چیدمان‌شان چگونه است.

### قالب‌های کارت سفارشی

فایل `resources/views/components/partials/slider-card-custom.blade.php` بسازید و در تنظیمات کارت ارجاع دهید.

---

## 📝 متن غنی و پاک‌سازی

ویجت متن غنی از کامپوننت CKEditor پیکربندی شده شما استفاده می‌کند. تمام HTML قبل از رندر با پاک‌ساز پیکربندی شده (پیش‌فرض: HTML Purifier) پاک‌سازی می‌شود.

```php
'editor' => [
    'component' => 'general::form.editor', // کامپوننت Blade CKEditor شما
    'sanitizer' => \Mews\Purifier\Facades\Purifier::class,
    'toolbar' => ['bold', 'italic', '|', 'link', 'bulletedList', 'numberedList', '|', 'sourceEditing'],
],
```

---

## 📋 فرم‌ساز و ارسال‌ها

ویجت `form` شامل یک تکرارکننده فیلد ساختاریافته است:
- انواع فیلد: text, email, textarea, select, checkbox, radio, file, number, date, hidden
- هر فیلد: name, label, type, required, options (برای select/radio/checkbox), validation rules
- ارسال‌ها در جدول `page_builder_form_submissions` ذخیره می‌شوند
- بازبینی در `/page-builder/submissions` (پیکربندی از طریق config `submissions`)

---

## 🔧 ویژگی‌های پیشرفته

### قالب‌های صفحه

```php
'templates' => [
    'landing' => [
        'label' => 'صفحه فرود',
        'description' => 'بطل، ویژگی‌ها، نظرات، دعوت به اقدام',
        'document' => [...], // آرایه بلوک‌ها
        'settings' => [...],
    ],
    'course' => [...],
    'faq' => [...],
],
```

### تاریخچه/نسخه‌ها

هر ذخیره یک نسخه می‌سازد (قابل پیکربندی). از طریق تب "History" در سایدبار دسترسی دارید:
- دیدن برچسب نسخه، تاریخ، تعداد بلوک‌ها
- بازگردانی هر نسخه (جایگزینی سند فعلی)
- حذف نسخه‌های ناخواسته

### کوتاه‌مسیرهای کیبورد

| کوتاه‌مسیر | عملیات |
|------------|---------|
| `Ctrl/Cmd + S` | ذخیره |
| `Ctrl/Cmd + Z` | لغو (Undo) |
| `Ctrl/Cmd + Shift + Z` / `Ctrl/Cmd + Y` | بازگردانی (Redo) |
| `Ctrl/Cmd + K` | باز کردن جستجوی المان‌ها |
| `Ctrl/Cmd + D` | کپی بلوک انتخاب شده |
| `Delete` / `Backspace` | حذف بلوک انتخاب شده |
| `Escape` | لغو انتخاب |
| `Arrow Up/Down` | انتخاب بلوک قبلی/بعدی |

### ناوigator لایه‌ها

تب چهارم سایدبار که درخت سلسله‌مراتبی همه بلوک‌ها را نشان می‌دهد:
- مسیرهای تو در تو: `0.children.1.children.0`
- آیکون چشم → تغییر دیدن
- مداد → تغییر نام
- کشیدن → جابجایی/انتقال بین کانتینرها
- محافظت: نمی‌توان والد را در علىذة خود جابجا کرد

### ویرایش درجا (Inline Editing)

دابل‌کلیک روی عناوین، بلوک‌های متن، یا دکمه‌ها برای ویرایش مستقیماً روی کانواس:
- تغییرات در blur ذخیره می‌شوند
- Undo/redo پشتیبانی می‌شود
- در صفحات عمومی رندر نمی‌شود (contenteditable حذف می‌شود)

### Import/Export

- **Export JSON** — سند کامل صفحه + تنظیمات
- **Import JSON** — جایگزینی یا ادغام
- **Copy/Paste** — بلوک(های) انتخاب شده از طریق کلیپ‌بورد

---

## 🌍 پشتیبانی RTL و فارسی

پکیج **RTL-first** ساخته شده:
- تمام چیدمان‌ها از خواص منطقی استفاده می‌کنند (`start`/`end`, `ms`/`me`, `ps`/`pe`)
- آیکون‌های ناوبری Swiper برای RTL به طور خودکار جابجا می‌شوند (`fa-chevron-right` = قبلی)
- فونت‌های فارسی از طریق `fonts.families` قابل پیکربندی
- کامپوننت انتخاب‌کننده تاریخ جلالی_INCLUDED
- تمام رشته‌های UI به فارسی (ادمین)، انگلیسی (کد/کامنت‌ها)

---

## 🧪 تست

```bash
# اجرای تست‌های پکیج
./vendor/bin/phpunit --configuration phpunit.xml

# یا از برنامه میزبان
php artisan test --filter=PageBuilder
```

---

## 📄 مجوز

مجوز MIT. برای جزئیات فایل [LICENSE](LICENSE) را ببینید.

---

## 🤝 مشارکت

۱. مخزن را فورک کنید
۲. یک شاخه ویژگی بسازید
۳. تغییرات را کامیت کنید
۴. به شاخه Push کنید
۵. یک Pull Request باز کنید