<?php

/*
 * English display names for the builder elements.
 *
 * The Persian names stay in config/page-builder.php — they are the default and
 * remain editable there. This file only overrides them when the application
 * locale is `en` (config('app.locale')). Another language can do the same with
 * resources/lang/<locale>/elements.php; a language without a file simply keeps
 * the config values.
 *
 * Keys: <element type> => ['label' => name in the palette/layers/search,
 *                          'group' => palette section it belongs to].
 */

return [
    'accordion' => ['label' => 'Accordion', 'group' => 'Structure'],
    'alert' => ['label' => 'Alert', 'group' => 'General'],
    'audio-player' => ['label' => 'Audio player', 'group' => 'Media'],
    'back-to-top' => ['label' => 'Back to top', 'group' => 'General'],
    'button' => ['label' => 'Button', 'group' => 'General'],
    'canvas' => ['label' => 'Free canvas', 'group' => 'Structure'],
    'cards' => ['label' => 'Dynamic cards', 'group' => 'Data'],
    'code' => ['label' => 'Custom code', 'group' => 'Advanced'],
    'column' => ['label' => 'Grid column', 'group' => 'Structure'],
    'container' => ['label' => 'Container', 'group' => 'Structure'],
    'countdown' => ['label' => 'Countdown', 'group' => 'General'],
    'counter' => ['label' => 'Counter', 'group' => 'General'],
    'divider' => ['label' => 'Divider', 'group' => 'Structure'],
    'dynamic-slider' => ['label' => 'Advanced dynamic slider', 'group' => 'Data'],
    'filter-tabs' => ['label' => 'Category tabs', 'group' => 'General'],
    'floating-action' => ['label' => 'Floating contact button', 'group' => 'General'],
    'form' => ['label' => 'Advanced form', 'group' => 'Forms'],
    'heading' => ['label' => 'Heading', 'group' => 'General'],
    'icon' => ['label' => 'Icon', 'group' => 'Media'],
    'image' => ['label' => 'Image', 'group' => 'Media'],
    'image-hotspot' => ['label' => 'Image hotspot', 'group' => 'Media'],
    'input' => ['label' => 'Form field', 'group' => 'Forms'],
    'login-gate' => ['label' => 'Login gate', 'group' => 'Structure'],
    'logo-cloud' => ['label' => 'Trust logo cloud', 'group' => 'General'],
    'mega-menu' => ['label' => 'Mega menu', 'group' => 'Menus'],
    'menu' => ['label' => 'Menu', 'group' => 'Menus'],
    'rating' => ['label' => 'Star rating', 'group' => 'General'],
    'rich-text' => ['label' => 'Rich text', 'group' => 'General'],
    'row' => ['label' => 'Grid row', 'group' => 'Structure'],
    'social' => ['label' => 'Social links', 'group' => 'General'],
    'spacer' => ['label' => 'Spacer', 'group' => 'Structure'],
    'special-slider' => ['label' => 'Special slider', 'group' => 'Data'],
    'sticky-section' => ['label' => 'Sticky section', 'group' => 'General'],
    'story' => ['label' => 'Story', 'group' => 'Media'],
    'table' => ['label' => 'Table', 'group' => 'General'],
    'team-card' => ['label' => 'Team / instructor card', 'group' => 'General'],
    'text' => ['label' => 'Plain text', 'group' => 'General'],
    'ticker' => ['label' => 'Moving ticker', 'group' => 'General'],
    'video-player' => ['label' => 'Video player', 'group' => 'Media'],
    'vertical-menu' => ['label' => 'Vertical menu', 'group' => 'Menus'],
];
