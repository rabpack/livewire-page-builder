# livewire-page-builder

[![Latest Version on Packagist](https://img.shields.io/packagist/v/rabpack/livewire-page-builder.svg?style=flat-square)](https://packagist.org/packages/rabpack/livewire-page-builder)
[![License](https://img.shields.io/packagist/l/rabpack/livewire-page-builder.svg?style=flat-square)](https://github.com/rabpack/livewire-page-builder/blob/master/LICENSE)

> 🇬🇧 **English** · [📖 مستندات فارسی](README.fa.md)

A **registry-driven, drag-and-drop page builder** for Laravel apps built with **Livewire 3 or 4** and
**Tailwind CSS**. You get an Elementor-style visual editor inside your own admin panel — no iframes, no
external service, no lock-in. Everything (widgets, fields, groups, labels) is declared in plain PHP config
files, so adding a new element is a two-file job, not a framework patch.

---

## Table of contents

1. [What you get](#1-what-you-get)
2. [Requirements](#2-requirements)
3. [Installation](#3-installation)
4. [Wiring it into your app](#4-wiring-it-into-your-app)
5. [Quick start — your first page](#5-quick-start--your-first-page)
6. [The workspace](#6-the-workspace)
7. [Keyboard shortcuts](#7-keyboard-shortcuts)
8. [The elements](#8-the-elements)
9. [Dynamic (data-driven) elements](#9-dynamic-data-driven-elements)
10. [Forms and submissions](#10-forms-and-submissions)
11. [Menus](#11-menus)
12. [The login gate](#12-the-login-gate)
13. [Dark mode and the light/dark colour rule](#13-dark-mode-and-the-lightdark-colour-rule)
14. [Configuration reference](#14-configuration-reference)
15. [Adding your own element](#15-adding-your-own-element)
16. [Testing](#16-testing)
17. [Troubleshooting](#17-troubleshooting)

---

## 1. What you get

- **40 ready-made elements** in 7 groups (structure, general, media, data, forms, menus, advanced).
- **Elementor-style workspace**: element palette on the right, live canvas in the middle, five sidebar tabs
  (elements / settings / layers / page / history), device switcher, dark-mode toggle.
- **Nested everything** — containers, grids, free canvas, menus and tabs all hold child elements, and children can
  hold children.
- **Design controls on every element**: colours, typography, spacing, radius, border, shadow, background, entrance
  animation, hover state and custom CSS — with per-device (wide / desktop / tablet / mobile) overrides.
- **Undo / redo** (30 steps, stored server-side) plus named **revisions** you can restore or delete.
- **Live preview** with real site header/footer, at four device widths, with drag-and-drop drop zones.
- **Data-driven content** — card lists and sliders that read your own Eloquent models and categories.
- **Forms** with 28 field types, validation, file uploads, spam protection, and a submissions screen with CSV/Excel export.
- **Responsive by construction**: nothing overflows at 390 px, and every interactive target is thumb-sized.
- **Self-contained**: the package never references app modules, helpers, layouts or specific models — every
  integration point is a config value with a safe fallback.

---

## 2. Requirements

| | Supported versions |
|---|---|
| PHP | `^8.1` |
| Laravel | `^10.0`, `^11.0`, `^12.0`, `^13.0` |
| Livewire | `^3.0` or `^4.0` |
| CSS | Tailwind by default (`PAGE_BUILDER_FRAMEWORK=bootstrap` also works) |

Optional integrations — the package runs without any of them:

| Package / extension | What it enables | Without it |
|---|---|---|
| `ext-zip` | Excel (`.xlsx`) form exports | CSV export still works |
| `masmerise/livewire-toaster` | Toast notifications in the builder | Falls back to a session flash notice |
| `mews/purifier` | HTML sanitisation for rich-text blocks | Falls back to `strip_tags` |
| `hekmatinasser/verta` | Jalali date formatting and parsing | Falls back to Gregorian formatting |
| `spatie/livewire-filepond` | FilePond upload widget for a file-manager picker | Only needed if you configure `file_manager.component` |

---

## 3. Installation

```bash
composer require rabpack/livewire-page-builder
php artisan migrate
```

That is the whole core install. The service provider is auto-discovered, migrations and views are loaded
automatically, and the package routes (`/page-builder/preview`, `/page-builder/submissions`, form export)
register themselves.

> **Package defaults are generic and safe.** `front_layout`, `file_model`, `file_manager.component`,
> `catalog.*_model`, `menu.category_model`, `conditions.enrollment_model` and similar keys default to `null`
> (or a package-native fallback). The package renders with its built-in layout when `front_layout` is `null`,
> and simply hides integrations whose model/component is not configured. You wire it to your app in the next
> section.

### Publish the config (optional, recommended)

You do not have to publish it — on boot the provider merges your `config/page-builder.php` on top of the
package defaults with `array_replace_recursive`, so overriding one key is enough. To get a fully commented
starting file:

```bash
php artisan vendor:publish --tag=page-builder-config
```

```php
// config/page-builder.php (app side) — only the keys you care about
return [
    'front_layout' => 'layouts.app',
    'site_width'   => 1440,
];
```

### What the migrations create

| Table | Purpose |
|---|---|
| `builder_pages` | The package's own page table (used when you don't point `model` at your own). |
| `page_builder_form_submissions` | Everything submitted through a form element. |
| `page_builder_revisions` | Undo history and named snapshots. |

Migrations are idempotent (they check `Schema::hasTable` / `Schema::hasColumn`). If you already have a pages
table, point `model` at your own and `builder_pages` simply stays unused — see the next section.

---

## 4. Wiring it into your app

The package ships the **editor component**, the **renderer** and the preview/submissions/export routes. It
deliberately does **not** decide where your pages live or how they are routed — that is your app's call.

### 4.1 Point it at your page model

```php
// config/page-builder.php (app side)
return [
    'model'            => \App\Models\Page::class,   // default: BuilderPage
    'document_column'  => 'builder_document',        // default: 'document'
    'settings_column'  => 'settings',                // default: 'settings'
];
```

Your model needs, at minimum:

- a `slug` column (the renderer looks pages up by slug),
- the document column (a JSON array of blocks) cast to `array`,
- the settings column cast to `array`.

### 4.2 Add the editor route

```php
use Elearnac\PageBuilder\Livewire\Builder as PageBuilder;

Route::get('/panel/page/builder/{slug}', PageBuilder::class)
    ->name('panel.page.builder')
    ->middleware('auth', 'permission:page update');
```

Always put an authorisation middleware in front of it — the builder can rewrite an entire page. You can also
set `update_permission` in the config; when it is set the Livewire component enforces it on every save:
saving then requires `auth()->user()?->can($permission)`. When `update_permission` is `null`/empty the
component leaves authorisation to your route middleware.

`back_route`, `edit_route` and `view_route` are optional named routes used by the builder's links. When they
are `null` the links are skipped gracefully (the back button falls back to `/`).

### 4.3 Add the public route

```php
use Elearnac\PageBuilder\Livewire\Renderer;

Route::get('/page/{slug}', Renderer::class)->name('page.show');
```

`Renderer` mounts by slug, prunes deleted blocks, runs the **login gate** filter *before* any child component
is mounted (so gated content never reaches a guest's DOM), and renders inside the layout configured as
`front_layout`.

> The package's own `page-builder.preview` route is a *draft* preview: it renders whatever the app has put in
> `session('page-builder.draft')`, with the login gate applied exactly as on the real page. Use `Renderer` for
> the public page itself.

### 4.4 Layouts and site chrome

```php
'front_layout'  => 'layouts.app',                 // null → package fallback layout
'site_width'    => 1440,
'site_chrome'   => ['header' => 'body > header', 'footer' => 'body > footer'],
'preview_partials' => [
    'header' => 'partials.header',                // null → preview has no injected header
    'footer' => 'partials.footer',
],
```

- When `front_layout` is `null` the package renders inside its own minimal `page-builder::layouts.preview`
  layout (RTL, fonts partial, `@stack('styles')` / `@stack('scripts')`). Set it to your app layout to wrap
  public pages with your chrome.
- `preview_partials` are the Blade partials shown around the builder preview. They are nullable; only
  partials that actually exist are included.
- `site_chrome` selectors tell the builder where your header/footer live inside the preview.

### 4.5 Builder assets

The editor UI is asset-agnostic. Every path is optional and resolved with `asset()`; `null`/empty skips the
tag entirely:

```php
'assets' => [
    'styles'      => [],                                     // extra CSS files for the editor
    'scripts'     => [],                                     // extra JS files for the editor
    'swiper_css'  => 'assets/css/swiper-bundle.min.css',     // used by sliders
    'swiper_js'   => 'assets/js/swiper-bundle.min.js',
    'icons_css'   => 'assets/css/fontIcon/all.min.css',      // Font Awesome 5 icon font
    'hls_js'      => 'assets/js/hls.js',                     // HLS streams in the video player
    'editor_css'  => 'assets/ckeditor/ckeditor5/ckeditor5.css',
    'filepond_css'=> 'vendor/livewire-filepond/filepond.css',
    'filepond_js' => 'vendor/livewire-filepond/filepond.js',
    'vite'        => ['resources/css/app.css', 'resources/js/app.js'], // @vite() entries (Tailwind only)
],
```

`vite` is passed to `@vite()` only when `framework` is `tailwind` and the list is non-empty. The filepond
script block only renders when `filepond_js` is set. If your JS/CSS entry already loads Swiper, HLS, icons or
the editor, leave the matching key `null` to avoid duplicate tags.

### 4.6 Rich text, file manager and other optional features

```php
'editor' => [
    'component' => null,  // e.g. 'my-custom-editor-component' (rendered with x-dynamic-component)
    'sanitizer' => null,  // e.g. \Mews\Purifier\Facades\Purifier::class
],
'file_model' => null,     // Eloquent model resolved for file ids
'file_manager' => [
    'component' => null,  // Livewire alias; null hides the file-manager bootstrap
    'name' => 'pb-file',
    'file_types' => ['image/png', 'image/jpeg', 'image/webp', 'image/svg+xml'],
],
```

When `editor.sanitizer` is not configured rich-text fallback uses `strip_tags`. When `file_model` is not
configured the package still resolves file ids through your app's `getFile()` / `filePayload()` helpers if
they exist, and otherwise returns an empty payload instead of crashing.

---

## 5. Quick start — your first page

1. Create a page row (title + slug) through your own admin, or with Tinker:
   ```php
   Page::create(['title' => 'Home', 'slug' => 'home', 'builder_document' => [], 'settings' => []]);
   ```
2. Open `/panel/page/builder/home` (or whatever route you chose).
3. In the **elements** tab, drag a **container** onto the canvas (or click it — both work).
4. Inside it, drop a **grid row**, then a **column**, then a **heading**.
5. Click any element on the canvas → its settings appear in the **settings** tab.
6. Switch to the **design** tab of that element to change colours, radius, spacing, animation…
7. Hit **Ctrl/Cmd + S** to save, then open `/page/home` in another tab to see the public result.

Nothing is hardcoded: every colour, size, label and behaviour you see in the sidebar is a control.

---

## 6. The workspace

```
┌──────────────────────────────────────────────────────────────┐
│  ← back   page title   [device widths]   preview   save  🌙  │  ← top bar
├──────────────────────────────────────────────────────────────┤
│                              │  elements │ settings │ layers │
│                              │           │ page     │ history│
│        live canvas           ├───────────┴──────────┤
│      (site header +          │  palette / settings  │
│       page + site footer)    │  / layer tree /      │
│                              │  revisions           │
└──────────────────────────────────────────────────────────────┘
```

**Sidebar tabs**

| Tab | What it does |
|---|---|
| **elements** | The draggable palette, grouped and searchable. |
| **settings** | Content / style / advanced fields of the selected element, plus the universal **design** panel. |
| **layers** | A recursive tree of every block — select, rename, drag to reorder, toggle visibility. |
| **page** | Page-level background (light + dark), text colour, header/footer visibility, clear draft. |
| **history** | Server-side undo stack plus named revisions you can restore. |

**Canvas**: click to select, drag to move, right-click for the context menu (duplicate / delete / copy style …),
double-click text elements to edit them inline.

**Device switcher**: `wide` → `desktop` → `tablet` → `mobile` for *editing* (per-device design values), while the
preview toolbar switches the *viewport width* so you can see the real result.

---

## 7. Keyboard shortcuts

| Shortcut | Action |
|---|---|
| `Ctrl / Cmd + S` | Save the page |
| `Ctrl / Cmd + Z` | Undo |
| `Ctrl / Cmd + Shift + Z` or `Ctrl / Cmd + Y` | Redo |
| `Ctrl / Cmd + K` | Jump to the element search box |
| `Ctrl / Cmd + D` | Duplicate the selected element |
| `Delete` / `Backspace` | Delete the selected element |
| `Escape` | Deselect (or close an open overlay) |
| `↑` / `↓` | Move the selection through the layer tree |

Shortcuts are ignored while you're typing in an input, textarea, select or `contenteditable`.

---

## 8. The elements

40 elements, in the seven element groups below — the palette shows them as **eight sections**, because it also
adds a *form fields* section with the 27 standalone field types you can drop inside a form:

| Group | Elements |
|---|---|
| **Structure** (8) | Container · Free canvas · Grid row · Grid column · Login gate · Divider · Spacer · Accordion |
| **General** (17) | Heading · Text · Rich text · Button · Alert · Star rating · Counter · Social · Table · Countdown · Ticker · Team card · Logo cloud · Filter tabs · Sticky section · Back to top · Floating action |
| **Media** (6) | Image · Video player · Audio player · Icon · Story · Image hotspot |
| **Data** (3) | Dynamic cards · Advanced dynamic slider · Special slider |
| **Forms** (2) | Advanced form · Form field (standalone) |
| **Menus** (3) | Menu bar · Vertical menu · Mega menu |
| **Advanced** (1) | Custom code |

Every element automatically gains three extra controls from the registry — **HTML id**, **custom class** and
**interactions** (show/hide/navigate on click or hover) — so you never need custom code for the common cases.

### The four standing rules for every element

1. **Every colour is a light/dark pair.** A field ending in `_dark` is the dark-theme twin; both are always exposed.
2. **Nothing is hardcoded.** Sizes, labels, behaviour, visibility per device — all controls with sensible defaults.
3. **Mobile-optimised.** No horizontal overflow at 390 px, touch targets ≥ 40 px, RTL-safe logical properties.
4. **Generic wording.** No project-specific copy baked in; the same element serves any site.

### Element names follow your app language

The name you see for every element (palette tile, layer, settings header, search) comes from
`config('app.locale')`:

- **`fa` (or any locale without a translation file)** — names come straight from the component config, so you
  can edit them in `config/components/*.php`.
- **`en`** — names come from `resources/lang/en/elements.php` (labels) and `resources/lang/en/form-fields.php`
  (form-field groups and types). Nothing falls back to English from a Persian app, and nothing falls back to
  Persian from an English one — a locale without a file simply keeps the config values.

To add another language, copy `resources/lang/en/elements.php` to `resources/lang/<locale>/elements.php`,
translate the values (keep the keys) and set `APP_LOCALE=<locale>`. Element **type keys** (`heading`,
`video-player`, …) never change — they are what your documents and validation are built on.

---

## 9. Dynamic (data-driven) elements

**Dynamic cards** and the **advanced slider** can read your own models instead of hand-typed items:

```php
// config/page-builder.php
'catalog' => [
    'category_model' => \App\Models\Category::class,
    'item_model'     => \App\Models\Course::class,
    'item_label'     => 'title',
    'item_image'     => 'poster_id',
    'category_key'   => 'category_id',
],
```

- **Source** = manual items, images, or a model (the model list comes from `data_sources`).
- **Category filter** = a dropdown fed by `category_model`; a card list shows only that category's items.
- **Text is sanitised**: rich-HTML columns (course descriptions, blog bodies) are stripped to plain prose before
  rendering, so `<p style=…>` never shows up as literal text.
- **Images** resolve through your file model (`file_model` + `file_manager` config) — paste a file id or pick one
  in the file manager; the package never hardcodes a disk.

When `catalog.item_model` / `category_model` are `null` the model pickers simply show no options; manual
items and image sources still work. The same applies to `menu.category_model`, `conditions.enrollment_model`
and `rating.score_model`: an unconfigured integration degrades to its safe no-op state.

---

## 10. Forms and submissions

- **28 field types**: text family, choice family (select / multiselect / radio / checkbox / switch), dates
  (Jalali, Hijri or Gregorian pickers, single/range/multiple), sliders and dual sliders, file + image uploads,
  heading / divider / honeypot / reCAPTCHA.
- **Standalone form fields** can be dropped anywhere inside a form (even nested in a container) and join the same
  single submission.
- **Layout and anti-spam fields never become payload columns** — heading, divider, honeypot and reCAPTCHA are skipped
  by validation, labels and exports.
- **Wildcard `accept`** (`image/*`, `video/*`, `audio/*`) is expanded to concrete MIME types, and the stored MIME
  comes from the file's *content*, not from the client's claim.
- **Submissions** are scoped per page + block + form, listed at `/page-builder/submissions`, and exportable as
  **CSV** (UTF-8 BOM) or **Excel** (`.xlsx`, requires `ext-zip`).

Right-click a form in the builder → *«پیام‌های این فرم»* for that form's own inbox.

The submissions screen uses `submissions.permission` (Spatie permission name or `null`) and
`submissions.middleware` (default `['web', 'auth']`). Set `submissions.component` if you want your own host
Livewire component instead of the package default.

---

## 11. Menus

Three shapes, all folding into a hamburger drawer below 768 px:

- **Menu bar** — horizontal, with optional per-item submenu children.
- **Vertical menu** — accordion with unlimited nesting.
- **Mega menu** — multi-column panel.

Submenus are **separate child elements** you drag inside the menu and then pick per top-level item (a stale pick
degrades gracefully to the item's own nested rows). Manual items are a flat list with a `depth` of 0–2 — the tree is
rebuilt at render time, so it can never drift out of sync.

Every colour has a light/dark twin (`hover_color_dark`, `panel_border_dark`, `burger_bg_dark`, …), and the open/close
animation is a preset: `fade · soft · zoom · slide · hard · none`.

---

## 12. The login gate

Drop a **login gate** around any content:

- **hide** (default, secure) — children are stripped **server-side** before any component mounts, so a guest never
  receives them in the DOM or in a `wire:snapshot`.
- **blur** — children stay in the DOM (they're what gets blurred), wrapped in `inert` + `aria-hidden` +
  `pointer-events:none` + `filter: blur(Npx)`, with an overlay message and an inline tamper guard that re-applies
  the lock if someone edits it in DevTools.

Honest limitation: only **hide** keeps content out of the browser entirely. Blur needs the markup to blur it.

---

## 13. Dark mode and the light/dark colour rule

The builder itself follows the site's `.dark` class. For the **content** you build:

- Every colour control comes in a pair — `background` / `background_dark`, `header_text` / `header_text_dark`, …
- Write both. A page that only sets the light value will look wrong the moment the site switches to dark.
- Numeric/typical values (`radius`, `gap`, `font_size`, …) are shared across themes — they don't need a twin.

---

## 14. Configuration reference

Top-level keys of `config/page-builder.php` (package defaults shown):

| Key | Default | What it controls |
|---|---|---|
| `framework` | `tailwind` (`env(PAGE_BUILDER_FRAMEWORK)`) | Which `framework_classes` set is used. |
| `fonts.default` / `fonts.display` | `system` / `system` | Default font key and the font used for headings/display. |
| `front_layout` | `null` | Layout for public pages; `null` uses the package fallback layout. |
| `site_width` | `1200` | Page width mode `site` follows this; `custom` uses the per-device setting. |
| `site_chrome` / `preview_partials` | header/footer selectors + nullable partials | Real site chrome shown around the preview. |
| `model` / `document_column` / `settings_column` | `BuilderPage` / `document` / `settings` | Where pages are stored. |
| `back_route` / `edit_route` / `view_route` | `null` | Optional named routes the builder links to. |
| `update_permission` | `null` | Permission required on save; `null` leaves it to route middleware. |
| `file_model` / `file_manager` | `null` / `component => null` | How image/video/file fields resolve ids to URLs. |
| `uploads` | `page-builder/{videos,images,subtitles,audio,stories}` | Disk, extensions, MIMEs and size limits for the built-in uploaders. |
| `conditions` | `enrollment_model => null` + user/course keys | Entitlement checks used by gated content. |
| `catalog` | `category_model/item_model => null` + labels | The model + category used by cards, sliders and galleries. |
| `menu` | category tree keys, `category_model => null` | How a menu reads your category tree (source = categories). |
| `rating` | `score_model => null` + targets | Which models the star-rating element integrates with. |
| `components` | component registry files | **The registry** — see next section. |
| `icons` / `fonts` | icon library + font picker entries | Options offered in the icon and font fields. |
| `data_sources` | model definitions | Which models a dynamic element may read. |
| `dynamic_slider_sources` | `[]` | Allowlisted sources for the advanced dynamic slider. |
| `editor` (`component`, `sanitizer`, `toolbar`) | `null` / `null` / default toolbar | Rich-text editor integration and HTML sanitiser. |
| `submissions` (`component`, `permission`, `middleware`) | package component / `null` / `['web','auth']` | Submissions screen host, permission and middleware. |
| `assets` | all `null` / `[]` | Swiper, HLS, icon font, editor CSS, FilePond and Vite entries for the editor. |
| `forms` | disk `public`, directory `form-uploads` | Where form uploads are stored. |
| `templates` | `[]` | Pre-saved page templates offered in the page tab. |
| `code_element` | Tailwind CDN URL + config | Runtime shipped by the *custom code* element. |

Every key is merged over the package defaults with `array_replace_recursive`, so you only need to publish or
declare the keys you change.

---

## 15. Adding your own element

This is the part people expect to be hard. It isn't: **one config file + one Blade view**.

### Step 1 — create the blueprint

`config/components/quote.php`:

```php
<?php

use Elearnac\PageBuilder\Support\ComponentBlueprint;
use Elearnac\PageBuilder\Support\Fields;

/**
 * Quote — a large pull quote with an attribution line.
 */
$fields = [
    'text'  => Fields::textarea('متن نقل‌قول', 'متن نقل‌قول را اینجا بنویسید.'),
    'by'    => Fields::text('نام گوینده', ''),
    'role'  => Fields::text('سمت گوینده', ''),
    'size'  => Fields::select('اندازه', ['sm' => 'کوچک', 'md' => 'متوسط', 'lg' => 'بزرگ'], 'md', 'style'),
    'align' => Fields::alignment('راست‌چین'),
    'quote_color'      => Fields::color('رنگ نقل‌قول', '#0f172a', 'style'),
    'quote_color_dark' => Fields::color('رنگ نقل‌قول (تیره)', '#f1f5f9', 'style'),
    'accent'      => Fields::color('رنگ خط کناری', '#18b7a5', 'style'),
    'accent_dark' => Fields::color('رنگ خط کناری (تیره)', '#22d3ee', 'style'),
    'styles' => Fields::styles(),   // ← the universal design panel
];

return [
    'quote' => ComponentBlueprint::make(
        'نقل‌قول',        // label shown in the palette
        'عمومی',          // group  → becomes a palette section
        'fas fa-quote-right', // icon (Font Awesome class)
        'quote',          // view  → resources/views/components/universal/quote.blade.php
        $fields
    ),
];
```

`ComponentBlueprint::make($label, $group, $icon, $view, $fields, $extra = [])` — the class defaults to
`UniversalBlock`, so you almost never pass `$extra`. Pass it only when you need a dedicated Livewire class.

### Step 2 — register it

Add one `require` line to the `components` array in `config/page-builder.php`:

```php
'components' => array_replace_recursive(
    require __DIR__.'/components/container.php',
    require __DIR__.'/components/structure.php',
    require __DIR__.'/components/quote.php',   // ← yours
    require __DIR__.'/components/basic.php',
    // …
),
```

(Each entry must `return` an array keyed by the element type. A shared file like
`components/form-fields.php` isn't listed here — the component files that need it require it themselves.)

A **new group name** automatically becomes a new palette section — no other registration, no service provider edit.

### Step 3 — write the view

`resources/views/components/universal/quote.blade.php`:

```blade
@php
    $text  = (string) ($settings['text'] ?? '');
    $by    = (string) ($settings['by'] ?? '');
    $role  = (string) ($settings['role'] ?? '');
    $size  = ['sm' => 'text-base', 'md' => 'text-xl', 'lg' => 'text-3xl'][$settings['size'] ?? 'md'] ?? 'text-xl';
    $align = ($settings['align'] ?? 'right') === 'left' ? 'text-left' : 'text-right';

    // Every colour is read as a light/dark pair, with a safe fallback.
    $light = [
        'text'   => $settings['quote_color'] ?? '#0f172a',
        'accent' => $settings['accent'] ?? '#18b7a5',
    ];
    $dark = [
        'text'   => $settings['quote_color_dark'] ?? $light['text'],
        'accent' => $settings['accent_dark'] ?? $light['accent'],
    ];
@endphp

<style>
    .pb-quote { --q-text: {{ $light['text'] }}; --q-accent: {{ $light['accent'] }}; }
    .dark .pb-quote { --q-text: {{ $dark['text'] }}; --q-accent: {{ $dark['accent'] }}; }
</style>

<blockquote {{ $attributes->merge(['class' => 'pb-quote my-6 border-s-4 ps-4']) }}
            style="border-color: var(--q-accent)">
    <p class="{{ $size }} {{ $align }} leading-relaxed" style="color: var(--q-text)">{{ $text }}</p>

    @if ($by !== '')
        <footer class="mt-3 text-sm {{ $align }} text-slate-500 dark:text-slate-400">
            {{ $by }}@if ($role !== '') — {{ $role }}@endif
        </footer>
    @endif
</blockquote>
```

That is exactly the pattern every built-in element uses: **one CSS variable, two values** (a `.dark` override rule
per colour pair), `border-s-4` / `ps-4` instead of `border-l-4` / `pl-4` so RTL mirrors for free, and `??` defaults on
every read so pages saved before the field existed still render.

### Rules that keep your element consistent

- **Read settings with `??` defaults** — an old page saved before you added a field must still render.
- **Use `{{ }}` for output**, never `{!! !!}` for user-supplied text.
- **RTL-safe**: prefer logical properties (`ms-`, `me-`, `text-start`, `border-s`) over `left/right`.
- **No `Modules\…` or app-specific classes** — take models and URLs from config.
- **Add `Fields::styles()`** so the element joins the universal design panel (per-device overrides come free).
- **Text fields that may contain HTML** must be reduced to plain prose before display.
- **Write a test**: render the element on a page and assert its label/behaviour — see below.

### Optional extras

| Need | Do this |
|---|---|
| Its own Livewire logic | Pass `'class' => YourBlock::class` as the 6th `make()` argument and add `'inputs' => [...]` if it owns state. |
| A palette icon group | Add entries to `config/icons.php`. |
| A field type the built-ins don't have | Add it to `Fields` (one static method) and render it in `builder/partials/field.blade.php`. |
| Repeating sub-rows | `Fields::repeater($label, $subfields, $default, $section)`. |
| A pickable model dropdown | `Fields::model($label)` (uses `catalog`) or `Fields::source()` (uses `data_sources`). |

---

## 16. Testing

The package is a library, so it is tested through the host app's PHPUnit suite:

```bash
vendor/bin/phpunit
```

Useful patterns when you add an element:

```php
public function test_the_quote_element_renders_its_text(): void
{
    $page = $this->pageWithBlocks([
        ['type' => 'quote', 'settings' => ['text' => 'یک نقل‌قول آزمایشی'], 'children' => []],
    ]);

    $html = $this->get(route('page.show', $page->slug))->getContent();

    $this->assertStringContainsString('یک نقل‌قول آزمایشی', $html);
}
```

Strip `<style>`, `<script>` and `wire:snapshot` before asserting on markup, and use `Livewire::test()` for the
builder component itself (remember to `actingAs()` — otherwise `authorizeUpdate()` returns a silent 403).

---

## 17. Troubleshooting

| Symptom | Likely cause / fix |
|---|---|
| `MultipleRootElementsDetectedException` | Your element's Blade has more than one root node. Wrap everything in one element. |
| The palette doesn't show your element | The `require` line is missing from `components`, or the file doesn't `return` an array keyed by the element type. |
| Settings fields don't appear | Your field array uses a key that isn't a `Fields::*` shape, or the field is `visible_when`-gated behind another control. |
| A colour reverts after saving | Two fields share a key, or the value fails sanitisation (non-hex for `color`, non-numeric for `number`). Half-typed values are deliberately left alone. |
| Old pages crash after you add a field | You read `$settings['x']` without `??` — always default. |
| Nested drop inserts twice | You registered both an Alpine `@…window` listener and an `#[On(...)]` handler for the same event. Keep one. |
| Preview looks unstyled | `front_layout` / `preview_partials` point at a layout/partial that doesn't exist, or `assets.vite`/`assets.styles` is not configured. |
| Builder assets missing | Fill `assets` (`swiper_js`, `icons_css`, `hls_js`, `editor_css`, `filepond_*`, `vite`) with your public-relative paths. |
| Toast does nothing | Install `masmerise/livewire-toaster` or listen for the flashed `page-builder.notice` session key. |
| Jalali dates show Gregorian | Install `hekmatinasser/verta`. |
| Excel export fails | enable `ext-zip`; CSV export works without it. |
| Guests see gated content | You rendered through your own Blade instead of `Renderer` — the gate filter runs in `Renderer::render()`. |

---

## License

MIT © Elearnac
