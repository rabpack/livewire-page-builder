# Changelog

All notable changes to `rabpack/livewire-page-builder` are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.1] - 2026-12-26

### Changed

- Refactored the `Builder` Livewire component from a monolithic class into a thin bridge.
  All document, persistence, history, revision, media, menu, form, slider and style logic now lives
  in dedicated single-responsibility services under `src/Services/Builder/`, bound in the package
  service provider, with domain-specific Livewire action traits under `src/Livewire/Concerns/`.
- No public Livewire API, event, validation rule or stored document format changed.

## [1.0.0] - 2026-12-25

First public release as `rabpack/livewire-page-builder` (previously developed in-tree as `Elearnac\PageBuilder`).

### Added

- Registry-driven drag-and-drop page builder for Laravel with Livewire 3 and 4 support.
- 40 ready-made elements across structure, general, media, data, forms, menus and advanced groups.
- Elementor-style workspace with element palette, live preview, five sidebar tabs, layer navigator,
  inline editing, undo/redo history and named revisions.
- Global design controls, design tokens, element presets, responsive per-device settings and
  per-device part visibility for the video and audio players.
- Dynamic data sliders, course/product catalog blocks, testimonials, articles and category feeds.
- Full form system: all input types, select-like searchable multiselect, Jalali/Hijri/Gregorian
  date pickers, sliders, uploads, reCAPTCHA/honeypot anti-spam, scoped submissions and CSV/XLSX export.
- Standalone input blocks that submit together with their parent form.
- Free canvas element with arbitrary child positioning and mouse resizing.
- Horizontal, vertical and mega menus with per-item submenu children, mobile drawers, light/dark
  colours, icon/text toggles and open/close animations.
- Login gate element with hide and blur modes (secure server-side filtering in hide mode).
- Bundled video player (HLS, pre/mid-roll ads, quality variants, subtitles, theater mode, PiP,
  keyboard shortcuts, moving watermark) and podcast-style audio player.
- Interaction system (show/hide/toggle on click/hover/focus with optional URL navigation).
- Universal HTML `id`, custom CSS class and `aria-label` on every element.
- Configurable assets, fonts, models and optional integrations through `config/page-builder.php`.
- MIT `LICENSE`, English and Persian documentation.

### Changed

- Package metadata: `rabpack/livewire-page-builder`, `php ^8.1`,
  `illuminate/support ^10.0|^11.0|^12.0|^13.0`, `livewire/livewire ^3.0|^4.0`.
- Package config defaults are now generic (`null` / `'system'` / empty) and the host application
  supplies site-specific models, layouts, assets and permissions.
- Toaster, Verta, Purifier, file-manager helpers and the site preview layout are optional with safe
  fallbacks, so the package can be installed in a plain Laravel application.
- Builder routes and update permission are null-safe and fall back to `/` when not configured.

### Fixed

- Long Persian filenames no longer break Livewire uploads.
- Upload widget is contained inside its scrollable sidebar panel and can no longer blank the builder.
- Undo history moved server-side so large documents no longer travel in every Livewire snapshot.
- Self-healing script rebuilds the canvas if the DOM is damaged after a morph.
- Menu submenu indexes are remapped when child elements are inserted, moved, duplicated or removed.
- Numbers and colours in builder settings are validated by field type so a colour cannot land in a
  size field.
- Slider external arrows work with duplicate HTML ids and inside the builder preview.
- Layered/mobile builder layout, touch-accessible layer actions and no horizontal overflow on phones.
- `Fields::number()` accepts `int|float` for PHP 8.4 compatibility.

[1.0.0]: https://github.com/rabpack/livewire-page-builder/releases/tag/v1.0.0
