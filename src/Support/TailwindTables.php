<?php

namespace Elearnac\PageBuilder\Support;

/**
 * Raw data for every Tailwind class the builder is able to produce.
 *
 * This class (together with TailwindCatalog, the public entry point) is the ONE
 * place in the package that knows Tailwind. No element may hardcode a utility
 * class, a colour, a breakpoint or a scale — it asks TailwindCatalog instead.
 *
 * Data only: no logic lives here.
 */
final class TailwindTables
{
    /** Minimum viewport width of each responsive prefix, in pixels. A negative
     *  value means a max-width query (mobile-first “smaller than” scopes). */
    public const BREAKPOINTS = ['max-sm' => -640, 'sm' => 640, 'md' => 768, 'lg' => 1024, 'xl' => 1280, '2xl' => 1536];

    /** Builder device => Tailwind breakpoint that stores its values.
     *  Mobile-first: mobile is the base declaration, tablet/desktop/wide are
     *  min-width variants that inherit upward — the same mental model as
     *  Elementor's responsive controls, expressed in Tailwind vocabulary. */
    public const DEVICE_BREAKPOINTS = ['mobile' => 'max-sm', 'tablet' => 'md', 'desktop' => 'xl', 'wide' => '2xl'];

    /** Every measurement unit an arbitrary Tailwind value may carry. */
    public const UNITS = ['px', 'rem', 'em', '%', 'vw', 'vh', 'vmin', 'vmax', 'ch', 'ex', 'fr', 'cm', 'mm', 'in', 'pt', 'pc', 'deg', 's', 'ms'];

    /** Non-family colour keywords accepted by Tailwind. */
    public const PALETTE_NAMES = ['transparent', 'current', 'inherit', 'black', 'white'];

    public const PALETTE_FAMILIES = [
        'slate' => ['50' => '#f8fafc', '100' => '#f1f5f9', '200' => '#e2e8f0', '300' => '#cbd5e1', '400' => '#94a3b8', '500' => '#64748b', '600' => '#475569', '700' => '#334155', '800' => '#1e293b', '900' => '#0f172a', '950' => '#020617'],
        'gray' => ['50' => '#f9fafb', '100' => '#f3f4f6', '200' => '#e5e7eb', '300' => '#d1d5db', '400' => '#9ca3af', '500' => '#6b7280', '600' => '#4b5563', '700' => '#374151', '800' => '#1f2937', '900' => '#111827', '950' => '#030712'],
        'zinc' => ['50' => '#fafafa', '100' => '#f4f4f5', '200' => '#e4e4e7', '300' => '#d4d4d8', '400' => '#a1a1aa', '500' => '#71717a', '600' => '#52525b', '700' => '#3f3f46', '800' => '#27272a', '900' => '#18181b', '950' => '#09090b'],
        'neutral' => ['50' => '#fafafa', '100' => '#f5f5f5', '200' => '#e5e5e5', '300' => '#d4d4d4', '400' => '#a3a3a3', '500' => '#737373', '600' => '#525252', '700' => '#404040', '800' => '#262626', '900' => '#171717', '950' => '#0a0a0a'],
        'stone' => ['50' => '#fafaf9', '100' => '#f5f5f4', '200' => '#e7e5e4', '300' => '#d6d3d1', '400' => '#a8a29e', '500' => '#78716c', '600' => '#57534e', '700' => '#44403c', '800' => '#292524', '900' => '#1c1917', '950' => '#0c0a09'],
        'red' => ['50' => '#fef2f2', '100' => '#fee2e2', '200' => '#fecaca', '300' => '#fca5a5', '400' => '#f87171', '500' => '#ef4444', '600' => '#dc2626', '700' => '#b91c1c', '800' => '#991b1b', '900' => '#7f1d1d', '950' => '#450a0a'],
        'orange' => ['50' => '#fff7ed', '100' => '#ffedd5', '200' => '#fed7aa', '300' => '#fdba74', '400' => '#fb923c', '500' => '#f97316', '600' => '#ea580c', '700' => '#c2410c', '800' => '#9a3412', '900' => '#7c2d12', '950' => '#431407'],
        'amber' => ['50' => '#fffbeb', '100' => '#fef3c7', '200' => '#fde68a', '300' => '#fcd34d', '400' => '#fbbf24', '500' => '#f59e0b', '600' => '#d97706', '700' => '#b45309', '800' => '#92400e', '900' => '#78350f', '950' => '#451a03'],
        'yellow' => ['50' => '#fefce8', '100' => '#fef9c3', '200' => '#fef08a', '300' => '#fde047', '400' => '#facc15', '500' => '#eab308', '600' => '#ca8a04', '700' => '#a16207', '800' => '#854d0e', '900' => '#713f12', '950' => '#422006'],
        'lime' => ['50' => '#f7fee7', '100' => '#ecfccb', '200' => '#d9f99d', '300' => '#bef264', '400' => '#a3e635', '500' => '#84cc16', '600' => '#65a30d', '700' => '#4d7c0f', '800' => '#3f6212', '900' => '#365314', '950' => '#1a2e05'],
        'green' => ['50' => '#f0fdf4', '100' => '#dcfce7', '200' => '#bbf7d0', '300' => '#86efac', '400' => '#4ade80', '500' => '#22c55e', '600' => '#16a34a', '700' => '#15803d', '800' => '#166534', '900' => '#14532d', '950' => '#052e16'],
        'emerald' => ['50' => '#ecfdf5', '100' => '#d1fae5', '200' => '#a7f3d0', '300' => '#6ee7b7', '400' => '#34d399', '500' => '#10b981', '600' => '#059669', '700' => '#047857', '800' => '#065f46', '900' => '#064e3b', '950' => '#022c22'],
        'teal' => ['50' => '#f0fdfa', '100' => '#ccfbf1', '200' => '#99f6e4', '300' => '#5eead4', '400' => '#2dd4bf', '500' => '#14b8a6', '600' => '#0d9488', '700' => '#0f766e', '800' => '#115e59', '900' => '#134e4a', '950' => '#042f2e'],
        'cyan' => ['50' => '#ecfeff', '100' => '#cffafe', '200' => '#a5f3fc', '300' => '#67e8f9', '400' => '#22d3ee', '500' => '#06b6d4', '600' => '#0891b2', '700' => '#0e7490', '800' => '#155e75', '900' => '#164e63', '950' => '#083344'],
        'sky' => ['50' => '#f0f9ff', '100' => '#e0f2fe', '200' => '#bae6fd', '300' => '#7dd3fc', '400' => '#38bdf8', '500' => '#0ea5e9', '600' => '#0284c7', '700' => '#0369a1', '800' => '#075985', '900' => '#0c4a6e', '950' => '#082f49'],
        'blue' => ['50' => '#eff6ff', '100' => '#dbeafe', '200' => '#bfdbfe', '300' => '#93c5fd', '400' => '#60a5fa', '500' => '#3b82f6', '600' => '#2563eb', '700' => '#1d4ed8', '800' => '#1e40af', '900' => '#1e3a8a', '950' => '#172554'],
        'indigo' => ['50' => '#eef2ff', '100' => '#e0e7ff', '200' => '#c7d2fe', '300' => '#a5b4fc', '400' => '#818cf8', '500' => '#6366f1', '600' => '#4f46e5', '700' => '#4338ca', '800' => '#3730a3', '900' => '#312e81', '950' => '#1e1b4b'],
        'violet' => ['50' => '#f5f3ff', '100' => '#ede9fe', '200' => '#ddd6fe', '300' => '#c4b5fd', '400' => '#a78bfa', '500' => '#8b5cf6', '600' => '#7c3aed', '700' => '#6d28d9', '800' => '#5b21b6', '900' => '#4c1d95', '950' => '#2e1065'],
        'purple' => ['50' => '#faf5ff', '100' => '#f3e8ff', '200' => '#e9d5ff', '300' => '#d8b4fe', '400' => '#c084fc', '500' => '#a855f7', '600' => '#9333ea', '700' => '#7e22ce', '800' => '#6b21a8', '900' => '#581c87', '950' => '#3b0764'],
        'fuchsia' => ['50' => '#fdf4ff', '100' => '#fae8ff', '200' => '#f5d0fe', '300' => '#f0abfc', '400' => '#e879f9', '500' => '#d946ef', '600' => '#c026d3', '700' => '#a21caf', '800' => '#86198f', '900' => '#701a75', '950' => '#4a044e'],
        'pink' => ['50' => '#fdf2f8', '100' => '#fce7f3', '200' => '#fbcfe8', '300' => '#f9a8d4', '400' => '#f472b6', '500' => '#ec4899', '600' => '#db2777', '700' => '#be185d', '800' => '#9d174d', '900' => '#831843', '950' => '#500724'],
        'rose' => ['50' => '#fff1f2', '100' => '#ffe4e6', '200' => '#fecdd3', '300' => '#fda4af', '400' => '#fb7185', '500' => '#f43f5e', '600' => '#e11d48', '700' => '#be123c', '800' => '#9f1239', '900' => '#881337', '950' => '#4c0519'],
    ];

    /** The Tailwind spacing scale: token => css value. */
    public const SPACING = [
        '0' => '0px', 'px' => '1px', '0.5' => '0.125rem', '1' => '0.25rem', '1.5' => '0.375rem',
        '2' => '0.5rem', '2.5' => '0.625rem', '3' => '0.75rem', '3.5' => '0.875rem', '4' => '1rem',
        '5' => '1.25rem', '6' => '1.5rem', '7' => '1.75rem', '8' => '2rem', '9' => '2.25rem',
        '10' => '2.5rem', '11' => '2.75rem', '12' => '3rem', '14' => '3.5rem', '16' => '4rem',
        '20' => '5rem', '24' => '6rem', '28' => '7rem', '32' => '8rem', '36' => '9rem',
        '40' => '10rem', '44' => '11rem', '48' => '12rem', '52' => '13rem', '56' => '14rem',
        '60' => '15rem', '64' => '16rem', '72' => '18rem', '80' => '20rem', '96' => '24rem',
        '1/2' => '50%', '1/3' => '33.333333%', '2/3' => '66.666667%', '1/4' => '25%', '3/4' => '75%',
        '1/5' => '20%', '2/5' => '40%', '3/5' => '60%', '4/5' => '80%', '1/6' => '16.666667%',
        '5/6' => '83.333333%', '1/12' => '8.333333%', '11/12' => '91.666667%',
        'full' => '100%', 'auto' => 'auto',
    ];

    /** Scales that are not the plain spacing scale. */
    public const SCALES = [
        'opacity' => ['0' => '0', '5' => '.05', '10' => '.1', '15' => '.15', '20' => '.2', '25' => '.25', '30' => '.3', '35' => '.35', '40' => '.4', '45' => '.45', '50' => '.5', '55' => '.55', '60' => '.6', '65' => '.65', '70' => '.7', '75' => '.75', '80' => '.8', '85' => '.85', '90' => '.9', '95' => '.95', '100' => '1'],
        'radius' => ['none' => '0px', 'sm' => '0.125rem', 'DEFAULT' => '0.25rem', 'md' => '0.375rem', 'lg' => '0.5rem', 'xl' => '0.75rem', '2xl' => '1rem', '3xl' => '1.5rem', 'full' => '9999px'],
        'border_width' => ['0' => '0px', '2' => '2px', '4' => '4px', '8' => '8px', 'DEFAULT' => '1px'],
        'shadow' => ['DEFAULT' => '0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1)', 'none' => '0 0 #0000', 'inner' => 'inset 0 2px 4px 0 rgb(0 0 0 / 0.05)', 'sm' => '0 1px 2px 0 rgb(0 0 0 / 0.05)', 'md' => '0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1)', 'lg' => '0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1)', 'xl' => '0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1)', '2xl' => '0 25px 50px -12px rgb(0 0 0 / 0.25)'],
        'blur' => ['none' => '0px', 'sm' => '4px', 'DEFAULT' => '8px', 'md' => '12px', 'lg' => '16px', 'xl' => '24px', '2xl' => '40px', '3xl' => '64px'],
        'filter_percent' => ['0' => '0%', '25' => '25%', '50' => '50%', '75' => '75%', '100' => '100%', '125' => '125%', '150' => '150%', '175' => '175%', '200' => '200%'],
        'hue' => ['0' => '0deg', '15' => '15deg', '30' => '30deg', '45' => '45deg', '60' => '60deg', '90' => '90deg', '180' => '180deg'],
        'rotate' => ['0' => '0deg', '1' => '1deg', '2' => '2deg', '3' => '3deg', '6' => '6deg', '12' => '12deg', '45' => '45deg', '90' => '90deg', '180' => '180deg'],
        'skew' => ['0' => '0deg', '1' => '1deg', '2' => '2deg', '3' => '3deg', '6' => '6deg', '12' => '12deg'],
        'scale' => ['0' => '0', '50' => '.5', '75' => '.75', '90' => '.9', '95' => '.95', '100' => '1', '105' => '1.05', '110' => '1.1', '125' => '1.25', '150' => '1.5', '200' => '2'],
        'z_index' => ['0' => '0', '10' => '10', '20' => '20', '30' => '30', '40' => '40', '50' => '50', 'auto' => 'auto'],
        'order' => ['first' => '-9999', 'last' => '9999', 'none' => '0', '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6', '7' => '7', '8' => '8', '9' => '9', '10' => '10', '11' => '11', '12' => '12'],
        'grow' => ['0' => '0', '1' => '1', 'DEFAULT' => '1'],
        'grid_cols' => ['1' => 'repeat(1,minmax(0,1fr))', '2' => 'repeat(2,minmax(0,1fr))', '3' => 'repeat(3,minmax(0,1fr))', '4' => 'repeat(4,minmax(0,1fr))', '5' => 'repeat(5,minmax(0,1fr))', '6' => 'repeat(6,minmax(0,1fr))', '7' => 'repeat(7,minmax(0,1fr))', '8' => 'repeat(8,minmax(0,1fr))', '9' => 'repeat(9,minmax(0,1fr))', '10' => 'repeat(10,minmax(0,1fr))', '11' => 'repeat(11,minmax(0,1fr))', '12' => 'repeat(12,minmax(0,1fr))', 'none' => 'none'],
        'grid_rows' => ['1' => 'repeat(1,minmax(0,1fr))', '2' => 'repeat(2,minmax(0,1fr))', '3' => 'repeat(3,minmax(0,1fr))', '4' => 'repeat(4,minmax(0,1fr))', '5' => 'repeat(5,minmax(0,1fr))', '6' => 'repeat(6,minmax(0,1fr))', 'none' => 'none'],
        'span' => ['1' => 'span 1 / span 1', '2' => 'span 2 / span 2', '3' => 'span 3 / span 3', '4' => 'span 4 / span 4', '5' => 'span 5 / span 5', '6' => 'span 6 / span 6', '7' => 'span 7 / span 7', '8' => 'span 8 / span 8', '9' => 'span 9 / span 9', '10' => 'span 10 / span 10', '11' => 'span 11 / span 11', '12' => 'span 12 / span 12', 'full' => '1 / -1'],
        'line' => ['1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6', '7' => '7', '8' => '8', '9' => '9', '10' => '10', '11' => '11', '12' => '12', '13' => '13'],
        'font_size' => ['xs' => '0.75rem/1rem', 'sm' => '0.875rem/1.25rem', 'base' => '1rem/1.5rem', 'lg' => '1.125rem/1.75rem', 'xl' => '1.25rem/1.75rem', '2xl' => '1.5rem/2rem', '3xl' => '1.875rem/2.25rem', '4xl' => '2.25rem/2.5rem', '5xl' => '3rem/1', '6xl' => '3.75rem/1', '7xl' => '4.5rem/1', '8xl' => '6rem/1', '9xl' => '8rem/1'],
        'line_height' => ['none' => '1', 'tight' => '1.25', 'snug' => '1.375', 'normal' => '1.5', 'relaxed' => '1.625', 'loose' => '2', 'full' => '1'],
        'tracking' => ['tighter' => '-0.05em', 'tight' => '-0.025em', 'normal' => '0em', 'wide' => '0.025em', 'wider' => '0.05em', 'widest' => '0.1em'],
        'font_weight' => ['thin' => '100', 'extralight' => '200', 'light' => '300', 'normal' => '400', 'medium' => '500', 'semibold' => '600', 'bold' => '700', 'extrabold' => '800', 'black' => '900'],
        'duration' => ['75' => '75ms', '100' => '100ms', '150' => '150ms', '200' => '200ms', '300' => '300ms', '500' => '500ms', '700' => '700ms', '1000' => '1000ms'],
        'ease' => ['linear' => 'linear', 'in' => 'cubic-bezier(0.4,0,1,1)', 'out' => 'cubic-bezier(0,0,0.2,1)', 'in-out' => 'cubic-bezier(0.4,0,0.2,1)'],
        'font_family' => ['sans' => 'ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji"', 'serif' => 'ui-serif, Georgia, Cambria, "Times New Roman", Times, serif', 'mono' => 'ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace'],
        'aspect' => ['auto' => 'auto', 'square' => '1 / 1', 'video' => '16 / 9', '1/1' => '1 / 1', '4/3' => '4 / 3', '3/2' => '3 / 2', '2/3' => '2 / 3', '16/9' => '16 / 9', '9/16' => '9 / 16'],
        'cursor' => ['auto' => 'auto', 'default' => 'default', 'pointer' => 'pointer', 'wait' => 'wait', 'text' => 'text', 'move' => 'move', 'help' => 'help', 'not-allowed' => 'not-allowed', 'none' => 'none', 'progress' => 'progress', 'cell' => 'cell', 'crosshair' => 'crosshair', 'grab' => 'grab', 'grabbing' => 'grabbing', 'copy' => 'copy', 'alias' => 'alias', 'all-scroll' => 'all-scroll', 'col-resize' => 'col-resize', 'row-resize' => 'row-resize', 'n-resize' => 'n-resize', 'e-resize' => 'e-resize', 's-resize' => 's-resize', 'w-resize' => 'w-resize', 'ne-resize' => 'ne-resize', 'nw-resize' => 'nw-resize', 'se-resize' => 'se-resize', 'sw-resize' => 'sw-resize', 'ew-resize' => 'ew-resize', 'ns-resize' => 'ns-resize', 'nesw-resize' => 'nesw-resize', 'nwse-resize' => 'nwse-resize'],
    ];

    /**
     * Every Tailwind utility the builder exposes, keyed by a stable property id.
     *
     * prefix  – Tailwind utility prefix ('' means the value IS the class)
     * css     – CSS property the value maps onto
     * kind    – scale | color | keyword | raw
     * scale   – named scale used by kind=scale (see TailwindCatalog::scale())
     * label   – Persian label shown in the editor
     * group   – Persian group the control is listed under
     * map     – value => Tailwind token (overrides prefix-value)
     * css_map – value => css value (overrides the raw value)
     * extra   – extra value => css value merged on top of the scale
     */
    public const PROPERTIES = [
        // ── چیدمان ──
        'display' => ['prefix' => '', 'css' => 'display', 'kind' => 'keyword', 'label' => 'نوع نمایش', 'group' => 'چیدمان', 'css_map' => ['hidden' => 'none']],
        'position' => ['prefix' => '', 'css' => 'position', 'kind' => 'keyword', 'label' => 'موقعیت', 'group' => 'چیدمان'],
        'inset' => ['prefix' => 'inset', 'css' => 'inset', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'فاصله از چهار طرف', 'group' => 'چیدمان'],
        'top' => ['prefix' => 'top', 'css' => 'top', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'بالا', 'group' => 'چیدمان'],
        'right' => ['prefix' => 'right', 'css' => 'right', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'راست', 'group' => 'چیدمان'],
        'bottom' => ['prefix' => 'bottom', 'css' => 'bottom', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'پایین', 'group' => 'چیدمان'],
        'left' => ['prefix' => 'left', 'css' => 'left', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'چپ', 'group' => 'چیدمان'],
        'z_index' => ['prefix' => 'z', 'css' => 'z-index', 'kind' => 'scale', 'scale' => 'z_index', 'label' => 'اولویت لایه', 'group' => 'چیدمان'],
        'overflow' => ['prefix' => 'overflow', 'css' => 'overflow', 'kind' => 'keyword', 'label' => 'پیش‌ریز', 'group' => 'چیدمان'],
        'overflow_x' => ['prefix' => 'overflow-x', 'css' => 'overflow-x', 'kind' => 'keyword', 'label' => 'پیش‌ریز افقی', 'group' => 'چیدمان'],
        'overflow_y' => ['prefix' => 'overflow-y', 'css' => 'overflow-y', 'kind' => 'keyword', 'label' => 'پیش‌ریز عمودی', 'group' => 'چیدمان'],
        'visibility' => ['prefix' => '', 'css' => 'visibility', 'kind' => 'keyword', 'label' => 'نمایان بودن', 'group' => 'چیدمان', 'map' => ['hidden' => 'invisible']],
        'float' => ['prefix' => 'float', 'css' => 'float', 'kind' => 'keyword', 'label' => 'شناوری', 'group' => 'چیدمان'],
        'clear' => ['prefix' => 'clear', 'css' => 'clear', 'kind' => 'keyword', 'label' => 'پاک‌سازی شناوری', 'group' => 'چیدمان'],
        'isolation' => ['prefix' => '', 'css' => 'isolation', 'kind' => 'keyword', 'label' => 'جداسازی', 'group' => 'چیدمان', 'map' => ['auto' => 'isolation-auto']],
        'aspect_ratio' => ['prefix' => 'aspect', 'css' => 'aspect-ratio', 'kind' => 'scale', 'scale' => 'aspect', 'label' => 'نسبت تصویر', 'group' => 'چیدمان'],

        // ── فلکس‌باکس ──
        'flex_direction' => ['prefix' => 'flex', 'css' => 'flex-direction', 'kind' => 'keyword', 'label' => 'جهت فلکس', 'group' => 'فلکس‌باکس'],
        'flex_wrap' => ['prefix' => 'flex', 'css' => 'flex-wrap', 'kind' => 'keyword', 'label' => 'شکستن سطرها', 'group' => 'فلکس‌باکس'],
        'flex_grow' => ['prefix' => 'grow', 'css' => 'flex-grow', 'kind' => 'scale', 'scale' => 'grow', 'label' => 'بزرگ‌شدن', 'group' => 'فلکس‌باکس'],
        'flex_shrink' => ['prefix' => 'shrink', 'css' => 'flex-shrink', 'kind' => 'scale', 'scale' => 'grow', 'label' => 'کوچک‌شدن', 'group' => 'فلکس‌باکس'],
        'flex_basis' => ['prefix' => 'basis', 'css' => 'flex-basis', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'پایه فلکس', 'group' => 'فلکس‌باکس', 'extra' => ['prose' => '65ch']],
        'order' => ['prefix' => 'order', 'css' => 'order', 'kind' => 'scale', 'scale' => 'order', 'label' => 'ترتیب', 'group' => 'فلکس‌باکس'],
        'justify_content' => ['prefix' => 'justify', 'css' => 'justify-content', 'kind' => 'keyword', 'label' => 'چینش افقی', 'group' => 'فلکس‌باکس', 'map' => ['flex-start' => 'start', 'flex-end' => 'end', 'space-between' => 'between', 'space-around' => 'around', 'space-evenly' => 'evenly']],
        'justify_items' => ['prefix' => 'justify-items', 'css' => 'justify-items', 'kind' => 'keyword', 'label' => 'چینش آیتم‌ها', 'group' => 'فلکس‌باکس'],
        'align_items' => ['prefix' => 'items', 'css' => 'align-items', 'kind' => 'keyword', 'label' => 'چینش عمودی', 'group' => 'فلکس‌باکس', 'map' => ['flex-start' => 'start', 'flex-end' => 'end']],
        'align_self' => ['prefix' => 'self', 'css' => 'align-self', 'kind' => 'keyword', 'label' => 'چینش خود آیتم', 'group' => 'فلکس‌باکس', 'map' => ['flex-start' => 'start', 'flex-end' => 'end']],
        'align_content' => ['prefix' => 'content', 'css' => 'align-content', 'kind' => 'keyword', 'label' => 'چینش محتوا', 'group' => 'فلکس‌باکس', 'map' => ['flex-start' => 'start', 'flex-end' => 'end', 'space-between' => 'between', 'space-around' => 'around', 'space-evenly' => 'evenly']],

        // ── گرید ──
        'grid_columns' => ['prefix' => 'grid-cols', 'css' => 'grid-template-columns', 'kind' => 'scale', 'scale' => 'grid_cols', 'label' => 'ستون‌های گرید', 'group' => 'گرید'],
        'grid_rows' => ['prefix' => 'grid-rows', 'css' => 'grid-template-rows', 'kind' => 'scale', 'scale' => 'grid_rows', 'label' => 'سطرهای گرید', 'group' => 'گرید'],
        'grid_col_span' => ['prefix' => 'col-span', 'css' => 'grid-column', 'kind' => 'scale', 'scale' => 'span', 'label' => 'گستره ستون', 'group' => 'گرید'],
        'grid_col_start' => ['prefix' => 'col-start', 'css' => 'grid-column-start', 'kind' => 'scale', 'scale' => 'line', 'label' => 'شروع ستون', 'group' => 'گرید'],
        'grid_col_end' => ['prefix' => 'col-end', 'css' => 'grid-column-end', 'kind' => 'scale', 'scale' => 'line', 'label' => 'پایان ستون', 'group' => 'گرید'],
        'grid_row_span' => ['prefix' => 'row-span', 'css' => 'grid-row', 'kind' => 'scale', 'scale' => 'span', 'label' => 'گستره سطر', 'group' => 'گرید'],
        'grid_row_start' => ['prefix' => 'row-start', 'css' => 'grid-row-start', 'kind' => 'scale', 'scale' => 'line', 'label' => 'شروع سطر', 'group' => 'گرید'],
        'grid_row_end' => ['prefix' => 'row-end', 'css' => 'grid-row-end', 'kind' => 'scale', 'scale' => 'line', 'label' => 'پایان سطر', 'group' => 'گرید'],
        'grid_auto_flow' => ['prefix' => 'grid-flow', 'css' => 'grid-auto-flow', 'kind' => 'keyword', 'label' => 'جهت جریان گرید', 'group' => 'گرید'],
        'gap' => ['prefix' => 'gap', 'css' => 'gap', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'فاصله بین آیتم‌ها', 'group' => 'گرید'],
        'gap_x' => ['prefix' => 'gap-x', 'css' => 'column-gap', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'فاصله افقی', 'group' => 'گرید'],
        'gap_y' => ['prefix' => 'gap-y', 'css' => 'row-gap', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'فاصله عمودی', 'group' => 'گرید'],

        // ── اندازه ──
        'width' => ['prefix' => 'w', 'css' => 'width', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'عرض', 'group' => 'اندازه', 'extra' => ['screen' => '100vw', 'svw' => '100svw', 'dvw' => '100dvw', 'lvw' => '100lvw', 'min' => 'min-content', 'max' => 'max-content', 'fit' => 'fit-content', 'prose' => '65ch']],
        'min_width' => ['prefix' => 'min-w', 'css' => 'min-width', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حداقل عرض', 'group' => 'اندازه', 'extra' => ['min' => 'min-content', 'max' => 'max-content', 'fit' => 'fit-content']],
        'max_width' => ['prefix' => 'max-w', 'css' => 'max-width', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حداکثر عرض', 'group' => 'اندازه', 'extra' => ['none' => 'none', 'prose' => '65ch', 'min' => 'min-content', 'max' => 'max-content', 'fit' => 'fit-content']],
        'height' => ['prefix' => 'h', 'css' => 'height', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'ارتفاع', 'group' => 'اندازه', 'extra' => ['screen' => '100vh', 'svh' => '100svh', 'dvh' => '100dvh', 'lvh' => '100lvh', 'min' => 'min-content', 'max' => 'max-content', 'fit' => 'fit-content']],
        'min_height' => ['prefix' => 'min-h', 'css' => 'min-height', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حداقل ارتفاع', 'group' => 'اندازه', 'extra' => ['screen' => '100vh', 'svh' => '100svh', 'dvh' => '100dvh', 'lvh' => '100lvh', 'min' => 'min-content', 'max' => 'max-content', 'fit' => 'fit-content']],
        'max_height' => ['prefix' => 'max-h', 'css' => 'max-height', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حداکثر ارتفاع', 'group' => 'اندازه', 'extra' => ['screen' => '100vh', 'svh' => '100svh', 'dvh' => '100dvh', 'lvh' => '100lvh', 'min' => 'min-content', 'max' => 'max-content', 'fit' => 'fit-content']],

        // ── فاصله‌گذاری ──
        'margin' => ['prefix' => 'm', 'css' => 'margin', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حاشیه بیرونی', 'group' => 'فاصله‌گذاری'],
        'margin_x' => ['prefix' => 'mx', 'css' => 'margin-inline', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حاشیه افقی', 'group' => 'فاصله‌گذاری'],
        'margin_y' => ['prefix' => 'my', 'css' => 'margin-block', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حاشیه عمودی', 'group' => 'فاصله‌گذاری'],
        'margin_top' => ['prefix' => 'mt', 'css' => 'margin-top', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حاشیه بالا', 'group' => 'فاصله‌گذاری'],
        'margin_right' => ['prefix' => 'mr', 'css' => 'margin-right', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حاشیه راست', 'group' => 'فاصله‌گذاری'],
        'margin_bottom' => ['prefix' => 'mb', 'css' => 'margin-bottom', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حاشیه پایین', 'group' => 'فاصله‌گذاری'],
        'margin_left' => ['prefix' => 'ml', 'css' => 'margin-left', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حاشیه چپ', 'group' => 'فاصله‌گذاری'],
        'padding' => ['prefix' => 'p', 'css' => 'padding', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حاشیه داخلی', 'group' => 'فاصله‌گذاری'],
        'padding_x' => ['prefix' => 'px', 'css' => 'padding-inline', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حاشیه داخلی افقی', 'group' => 'فاصله‌گذاری'],
        'padding_y' => ['prefix' => 'py', 'css' => 'padding-block', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حاشیه داخلی عمودی', 'group' => 'فاصله‌گذاری'],
        'padding_top' => ['prefix' => 'pt', 'css' => 'padding-top', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حاشیه داخلی بالا', 'group' => 'فاصله‌گذاری'],
        'padding_right' => ['prefix' => 'pr', 'css' => 'padding-right', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حاشیه داخلی راست', 'group' => 'فاصله‌گذاری'],
        'padding_bottom' => ['prefix' => 'pb', 'css' => 'padding-bottom', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حاشیه داخلی پایین', 'group' => 'فاصله‌گذاری'],
        'padding_left' => ['prefix' => 'pl', 'css' => 'padding-left', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حاشیه داخلی چپ', 'group' => 'فاصله‌گذاری'],

        // ── فاصله‌گذاری منطقی (RTL/LTR — برای سایت‌های فارسی) ──
        'margin_start' => ['prefix' => 'ms', 'css' => 'margin-inline-start', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حاشیه سمت شروع', 'group' => 'فاصله‌گذاری'],
        'margin_end' => ['prefix' => 'me', 'css' => 'margin-inline-end', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حاشیه سمت پایان', 'group' => 'فاصله‌گذاری'],
        'padding_start' => ['prefix' => 'ps', 'css' => 'padding-inline-start', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حاشیه داخلی سمت شروع', 'group' => 'فاصله‌گذاری'],
        'padding_end' => ['prefix' => 'pe', 'css' => 'padding-inline-end', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حاشیه داخلی سمت پایان', 'group' => 'فاصله‌گذاری'],
        'inset_start' => ['prefix' => 'start', 'css' => 'inset-inline-start', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'فاصله سمت شروع', 'group' => 'چیدمان'],
        'inset_end' => ['prefix' => 'end', 'css' => 'inset-inline-end', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'فاصله سمت پایان', 'group' => 'چیدمان'],

        // ── تایپوگرافی ──
        'font_family' => ['prefix' => 'font', 'css' => 'font-family', 'kind' => 'scale', 'scale' => 'font_family', 'label' => 'فونت', 'group' => 'تایپوگرافی'],
        'font_size' => ['prefix' => 'text', 'css' => 'font-size', 'kind' => 'scale', 'scale' => 'font_size', 'label' => 'اندازه متن', 'group' => 'تایپوگرافی'],
        'font_weight' => ['prefix' => 'font', 'css' => 'font-weight', 'kind' => 'scale', 'scale' => 'font_weight', 'label' => 'وزن فونت', 'group' => 'تایپوگرافی'],
        'font_style' => ['prefix' => '', 'css' => 'font-style', 'kind' => 'keyword', 'label' => 'شیب فونت', 'group' => 'تایپوگرافی', 'map' => ['normal' => 'not-italic']],
        'line_height' => ['prefix' => 'leading', 'css' => 'line-height', 'kind' => 'scale', 'scale' => 'line_height', 'label' => 'ارتفاع خط', 'group' => 'تایپوگرافی'],
        'letter_spacing' => ['prefix' => 'tracking', 'css' => 'letter-spacing', 'kind' => 'scale', 'scale' => 'tracking', 'label' => 'فاصله حروف', 'group' => 'تایپوگرافی'],
        'text_align' => ['prefix' => 'text', 'css' => 'text-align', 'kind' => 'keyword', 'label' => 'چینش متن', 'group' => 'تایپوگرافی'],
        'text_transform' => ['prefix' => '', 'css' => 'text-transform', 'kind' => 'keyword', 'label' => 'تبدیل حروف', 'group' => 'تایپوگرافی'],
        'text_decoration' => ['prefix' => '', 'css' => 'text-decoration-line', 'kind' => 'keyword', 'label' => 'خط زیر متن', 'group' => 'تایپوگرافی'],
        'text_overflow' => ['prefix' => '', 'css' => 'text-overflow', 'kind' => 'keyword', 'label' => 'سرریز متن', 'group' => 'تایپوگرافی', 'map' => ['ellipsis' => 'text-ellipsis', 'clip' => 'text-clip']],
        'white_space' => ['prefix' => 'whitespace', 'css' => 'white-space', 'kind' => 'keyword', 'label' => 'فاصله کلمات', 'group' => 'تایپوگرافی'],
        'word_break' => ['prefix' => 'break', 'css' => 'overflow-wrap', 'kind' => 'keyword', 'label' => 'شکستن کلمات', 'group' => 'تایپوگرافی', 'map' => ['words' => 'words', 'all' => 'all', 'keep' => 'keep']],
        'list_style' => ['prefix' => 'list', 'css' => 'list-style-type', 'kind' => 'keyword', 'label' => 'نوع لیست', 'group' => 'تایپوگرافی'],

        // ── رنگ‌ها ──
        'text_color' => ['prefix' => 'text', 'css' => 'color', 'kind' => 'color', 'label' => 'رنگ متن', 'group' => 'رنگ‌ها'],
        'outline_color' => ['prefix' => 'outline', 'css' => 'outline-color', 'kind' => 'color', 'label' => 'رنگ خط بیرونی', 'group' => 'رنگ‌ها'],
        'border_color' => ['prefix' => 'border', 'css' => 'border-color', 'kind' => 'color', 'label' => 'رنگ حاشیه', 'group' => 'رنگ‌ها'],
        'border_color_top' => ['prefix' => 'border-t', 'css' => 'border-top-color', 'kind' => 'color', 'label' => 'رنگ حاشیه بالا', 'group' => 'رنگ‌ها'],
        'border_color_right' => ['prefix' => 'border-r', 'css' => 'border-right-color', 'kind' => 'color', 'label' => 'رنگ حاشیه راست', 'group' => 'رنگ‌ها'],
        'border_color_bottom' => ['prefix' => 'border-b', 'css' => 'border-bottom-color', 'kind' => 'color', 'label' => 'رنگ حاشیه پایین', 'group' => 'رنگ‌ها'],
        'border_color_left' => ['prefix' => 'border-l', 'css' => 'border-left-color', 'kind' => 'color', 'label' => 'رنگ حاشیه چپ', 'group' => 'رنگ‌ها'],
        'caret_color' => ['prefix' => 'caret', 'css' => 'caret-color', 'kind' => 'color', 'label' => 'رنگ مکان‌نما', 'group' => 'رنگ‌ها'],
        'accent_color' => ['prefix' => 'accent', 'css' => 'accent-color', 'kind' => 'color', 'label' => 'رنگ تأکید', 'group' => 'رنگ‌ها'],

        // ── پس‌زمینه ──
        'background_color' => ['prefix' => 'bg', 'css' => 'background-color', 'kind' => 'color', 'label' => 'رنگ پس‌زمینه', 'group' => 'پس‌زمینه'],
        'background_size' => ['prefix' => 'bg', 'css' => 'background-size', 'kind' => 'keyword', 'label' => 'اندازه پس‌زمینه', 'group' => 'پس‌زمینه'],
        'background_position' => ['prefix' => 'bg', 'css' => 'background-position', 'kind' => 'keyword', 'label' => 'محل پس‌زمینه', 'group' => 'پس‌زمینه'],
        'background_repeat' => ['prefix' => 'bg', 'css' => 'background-repeat', 'kind' => 'keyword', 'label' => 'تکرار پس‌زمینه', 'group' => 'پس‌زمینه'],
        'background_attachment' => ['prefix' => 'bg', 'css' => 'background-attachment', 'kind' => 'keyword', 'label' => 'چسبندگی پس‌زمینه', 'group' => 'پس‌زمینه'],
        'background_clip' => ['prefix' => 'bg-clip', 'css' => 'background-clip', 'kind' => 'keyword', 'label' => 'برش پس‌زمینه', 'group' => 'پس‌زمینه'],
        'background_origin' => ['prefix' => 'bg-origin', 'css' => 'background-origin', 'kind' => 'keyword', 'label' => 'مبدأ پس‌زمینه', 'group' => 'پس‌زمینه'],
        'background_blend_mode' => ['prefix' => 'bg-blend', 'css' => 'background-blend-mode', 'kind' => 'keyword', 'label' => 'آمیختگی پس‌زمینه', 'group' => 'پس‌زمینه'],
        'mix_blend_mode' => ['prefix' => 'mix-blend', 'css' => 'mix-blend-mode', 'kind' => 'keyword', 'label' => 'آمیختگی کلی', 'group' => 'پس‌زمینه'],

        // ── حاشیه ──
        'border_width' => ['prefix' => 'border', 'css' => 'border-width', 'kind' => 'scale', 'scale' => 'border_width', 'label' => 'ضخامت حاشیه', 'group' => 'حاشیه'],
        'border_width_top' => ['prefix' => 'border-t', 'css' => 'border-top-width', 'kind' => 'scale', 'scale' => 'border_width', 'label' => 'ضخامت حاشیه بالا', 'group' => 'حاشیه'],
        'border_width_right' => ['prefix' => 'border-r', 'css' => 'border-right-width', 'kind' => 'scale', 'scale' => 'border_width', 'label' => 'ضخامت حاشیه راست', 'group' => 'حاشیه'],
        'border_width_bottom' => ['prefix' => 'border-b', 'css' => 'border-bottom-width', 'kind' => 'scale', 'scale' => 'border_width', 'label' => 'ضخامت حاشیه پایین', 'group' => 'حاشیه'],
        'border_width_left' => ['prefix' => 'border-l', 'css' => 'border-left-width', 'kind' => 'scale', 'scale' => 'border_width', 'label' => 'ضخامت حاشیه چپ', 'group' => 'حاشیه'],
        'border_style' => ['prefix' => 'border', 'css' => 'border-style', 'kind' => 'keyword', 'label' => 'نوع حاشیه', 'group' => 'حاشیه'],
        'border_radius' => ['prefix' => 'rounded', 'css' => 'border-radius', 'kind' => 'scale', 'scale' => 'radius', 'label' => 'گردی گوشه‌ها', 'group' => 'حاشیه'],
        'border_radius_top_left' => ['prefix' => 'rounded-tl', 'css' => 'border-top-left-radius', 'kind' => 'scale', 'scale' => 'radius', 'label' => 'گردی بالا-راست', 'group' => 'حاشیه'],
        'border_radius_top_right' => ['prefix' => 'rounded-tr', 'css' => 'border-top-right-radius', 'kind' => 'scale', 'scale' => 'radius', 'label' => 'گردی بالا-چپ', 'group' => 'حاشیه'],
        'border_radius_bottom_right' => ['prefix' => 'rounded-br', 'css' => 'border-bottom-right-radius', 'kind' => 'scale', 'scale' => 'radius', 'label' => 'گردی پایین-راست', 'group' => 'حاشیه'],
        'border_radius_bottom_left' => ['prefix' => 'rounded-bl', 'css' => 'border-bottom-left-radius', 'kind' => 'scale', 'scale' => 'radius', 'label' => 'گردی پایین-چپ', 'group' => 'حاشیه'],
        'border_radius_start' => ['prefix' => 'rounded-s', 'css' => 'border-radius-logical-start', 'kind' => 'scale', 'scale' => 'radius', 'label' => 'گردی سمت شروع', 'group' => 'حاشیه'],
        'border_radius_end' => ['prefix' => 'rounded-e', 'css' => 'border-radius-logical-end', 'kind' => 'scale', 'scale' => 'radius', 'label' => 'گردی سمت پایان', 'group' => 'حاشیه'],
        'border_width_start' => ['prefix' => 'border-s', 'css' => 'border-inline-start-width', 'kind' => 'scale', 'scale' => 'border_width', 'label' => 'ضخامت حاشیه سمت شروع', 'group' => 'حاشیه'],
        'border_width_end' => ['prefix' => 'border-e', 'css' => 'border-inline-end-width', 'kind' => 'scale', 'scale' => 'border_width', 'label' => 'ضخامت حاشیه سمت پایان', 'group' => 'حاشیه'],
        'border_color_start' => ['prefix' => 'border-s', 'css' => 'border-inline-start-color', 'kind' => 'color', 'label' => 'رنگ حاشیه سمت شروع', 'group' => 'رنگ‌ها'],
        'border_color_end' => ['prefix' => 'border-e', 'css' => 'border-inline-end-color', 'kind' => 'color', 'label' => 'رنگ حاشیه سمت پایان', 'group' => 'رنگ‌ها'],
        'outline_width' => ['prefix' => 'outline', 'css' => 'outline-width', 'kind' => 'scale', 'scale' => 'border_width', 'label' => 'ضخامت خط بیرونی', 'group' => 'حاشیه'],
        'outline_offset' => ['prefix' => 'outline-offset', 'css' => 'outline-offset', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'فاصله خط بیرونی', 'group' => 'حاشیه'],
        'outline_style' => ['prefix' => 'outline', 'css' => 'outline-style', 'kind' => 'keyword', 'label' => 'نوع خط بیرونی', 'group' => 'حاشیه'],

        // ── افکت‌ها ──
        'opacity' => ['prefix' => 'opacity', 'css' => 'opacity', 'kind' => 'scale', 'scale' => 'opacity', 'label' => 'شفافیت', 'group' => 'افکت‌ها'],
        'box_shadow' => ['prefix' => 'shadow', 'css' => 'box-shadow', 'kind' => 'scale', 'scale' => 'shadow', 'label' => 'سایه', 'group' => 'افکت‌ها'],
        'filter_blur' => ['prefix' => 'blur', 'css' => 'filter', 'kind' => 'scale', 'scale' => 'blur', 'label' => 'محو', 'group' => 'افکت‌ها'],
        'filter_brightness' => ['prefix' => 'brightness', 'css' => 'filter', 'kind' => 'scale', 'scale' => 'filter_percent', 'label' => 'روشنایی', 'group' => 'افکت‌ها'],
        'filter_contrast' => ['prefix' => 'contrast', 'css' => 'filter', 'kind' => 'scale', 'scale' => 'filter_percent', 'label' => 'کنتراست', 'group' => 'افکت‌ها'],
        'filter_grayscale' => ['prefix' => 'grayscale', 'css' => 'filter', 'kind' => 'scale', 'scale' => 'filter_percent', 'label' => 'خاکستری', 'group' => 'افکت‌ها'],
        'filter_saturate' => ['prefix' => 'saturate', 'css' => 'filter', 'kind' => 'scale', 'scale' => 'filter_percent', 'label' => 'اشباع رنگ', 'group' => 'افکت‌ها'],
        'filter_hue' => ['prefix' => 'hue-rotate', 'css' => 'filter', 'kind' => 'scale', 'scale' => 'hue', 'label' => 'چرخش رنگ', 'group' => 'افکت‌ها'],
        'backdrop_blur' => ['prefix' => 'backdrop-blur', 'css' => 'backdrop-filter', 'kind' => 'scale', 'scale' => 'blur', 'label' => 'محو پس‌زمینه', 'group' => 'افکت‌ها'],

        // ── تبدیل ──
        'translate_x' => ['prefix' => 'translate-x', 'css' => 'translate', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'جابه‌جایی افقی', 'group' => 'تبدیل'],
        'translate_y' => ['prefix' => 'translate-y', 'css' => 'translate', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'جابه‌جایی عمودی', 'group' => 'تبدیل'],
        'rotate' => ['prefix' => 'rotate', 'css' => 'rotate', 'kind' => 'scale', 'scale' => 'rotate', 'label' => 'چرخش', 'group' => 'تبدیل'],
        'scale' => ['prefix' => 'scale', 'css' => 'scale', 'kind' => 'scale', 'scale' => 'scale', 'label' => 'مقیاس', 'group' => 'تبدیل'],
        'scale_x' => ['prefix' => 'scale-x', 'css' => 'scale', 'kind' => 'scale', 'scale' => 'scale', 'label' => 'مقیاس افقی', 'group' => 'تبدیل'],
        'scale_y' => ['prefix' => 'scale-y', 'css' => 'scale', 'kind' => 'scale', 'scale' => 'scale', 'label' => 'مقیاس عمودی', 'group' => 'تبدیل'],
        'skew_x' => ['prefix' => 'skew-x', 'css' => 'transform', 'kind' => 'scale', 'scale' => 'skew', 'label' => 'کجی افقی', 'group' => 'تبدیل'],
        'skew_y' => ['prefix' => 'skew-y', 'css' => 'transform', 'kind' => 'scale', 'scale' => 'skew', 'label' => 'کجی عمودی', 'group' => 'تبدیل'],
        'transform_origin' => ['prefix' => 'origin', 'css' => 'transform-origin', 'kind' => 'keyword', 'label' => 'مبدأ تبدیل', 'group' => 'تبدیل'],
        'perspective' => ['prefix' => 'perspective', 'css' => 'perspective', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'دید پرسپکتیو', 'group' => 'تبدیل'],

        // ── ترنزیشن ──
        'transition_property' => ['prefix' => 'transition', 'css' => 'transition-property', 'kind' => 'keyword', 'label' => 'ویژگی ترنزیشن', 'group' => 'ترنزیشن'],
        'transition_duration' => ['prefix' => 'duration', 'css' => 'transition-duration', 'kind' => 'scale', 'scale' => 'duration', 'label' => 'مدت ترنزیشن', 'group' => 'ترنزیشن'],
        'transition_timing' => ['prefix' => 'ease', 'css' => 'transition-timing-function', 'kind' => 'scale', 'scale' => 'ease', 'label' => 'منحنی ترنزیشن', 'group' => 'ترنزیشن'],
        'transition_delay' => ['prefix' => 'delay', 'css' => 'transition-delay', 'kind' => 'scale', 'scale' => 'duration', 'label' => 'تأخیر ترنزیشن', 'group' => 'ترنزیشن'],

        // ── تعامل ──
        'cursor' => ['prefix' => 'cursor', 'css' => 'cursor', 'kind' => 'scale', 'scale' => 'cursor', 'label' => 'نوع مکان‌نما', 'group' => 'تعامل'],
        'pointer_events' => ['prefix' => 'pointer-events', 'css' => 'pointer-events', 'kind' => 'keyword', 'label' => 'رویداد اشاره‌گر', 'group' => 'تعامل'],
        'user_select' => ['prefix' => 'select', 'css' => 'user-select', 'kind' => 'keyword', 'label' => 'انتخاب متن', 'group' => 'تعامل'],
        'resize' => ['prefix' => 'resize', 'css' => 'resize', 'kind' => 'keyword', 'label' => 'تغییر اندازه', 'group' => 'تعامل', 'map' => ['both' => '']],
        'scroll_behavior' => ['prefix' => 'scroll', 'css' => 'scroll-behavior', 'kind' => 'keyword', 'label' => 'رفتار اسکرول', 'group' => 'تعامل'],
        'touch_action' => ['prefix' => 'touch', 'css' => 'touch-action', 'kind' => 'keyword', 'label' => 'حرکت لمسی', 'group' => 'تعامل'],


        // ── فلکس‌باکس و گرید (کامل) ──
        'flex' => ['prefix' => 'flex', 'css' => 'flex', 'kind' => 'keyword', 'label' => 'flex کوتاه', 'group' => 'فلکس‌باکس', 'css_map' => ['1' => '1 1 0%', 'auto' => '1 1 auto', 'initial' => '0 1 auto', 'none' => 'none']],
        'grid_auto_columns' => ['prefix' => 'auto-cols', 'css' => 'grid-auto-columns', 'kind' => 'scale', 'scale' => 'grid_cols', 'label' => 'ستونهای خودکار گرید', 'group' => 'گرید', 'extra' => ['auto' => 'auto', 'min' => 'min-content', 'max' => 'max-content', 'fr' => 'minmax(0,1fr)']],
        'grid_auto_rows' => ['prefix' => 'auto-rows', 'css' => 'grid-auto-rows', 'kind' => 'scale', 'scale' => 'grid_rows', 'label' => 'سطرهای خودکار گرید', 'group' => 'گرید', 'extra' => ['auto' => 'auto', 'min' => 'min-content', 'max' => 'max-content', 'fr' => 'minmax(0,1fr)']],

        // ── حاشیه و جدول ──
        'border_collapse' => ['prefix' => 'border', 'css' => 'border-collapse', 'kind' => 'keyword', 'label' => 'ادغام حاشیه', 'group' => 'حاشیه'],
        'border_spacing' => ['prefix' => 'border-spacing', 'css' => 'border-spacing', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'فاصله حاشیه جدول', 'group' => 'حاشیه'],
        'table_layout' => ['prefix' => 'table', 'css' => 'table-layout', 'kind' => 'keyword', 'label' => 'چیدمان جدول', 'group' => 'حاشیه'],

        // ── اسکرول ──
        'scroll_margin' => ['prefix' => 'scroll-m', 'css' => 'scroll-margin', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حاشیه اسکرول', 'group' => 'اسکرول'],
        'scroll_margin_top' => ['prefix' => 'scroll-mt', 'css' => 'scroll-margin-top', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حاشیه اسکرول بالا', 'group' => 'اسکرول'],
        'scroll_margin_bottom' => ['prefix' => 'scroll-mb', 'css' => 'scroll-margin-bottom', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حاشیه اسکرول پایین', 'group' => 'اسکرول'],
        'scroll_padding' => ['prefix' => 'scroll-p', 'css' => 'scroll-padding', 'kind' => 'scale', 'scale' => 'spacing', 'label' => 'حاشیه داخلی اسکرول', 'group' => 'اسکرول'],
        'scroll_snap_align' => ['prefix' => 'snap', 'css' => 'scroll-snap-align', 'kind' => 'keyword', 'label' => 'چینش اسنپ اسکرول', 'group' => 'اسکرول', 'map' => ['none' => 'align-none']],
        'scroll_snap_stop' => ['prefix' => 'snap', 'css' => 'scroll-snap-stop', 'kind' => 'keyword', 'label' => 'توقف اسنپ', 'group' => 'اسکرول'],
        'scroll_snap_type' => ['prefix' => 'snap', 'css' => 'scroll-snap-type', 'kind' => 'keyword', 'label' => 'نوع اسنپ اسکرول', 'group' => 'اسکرول'],
        'overscroll' => ['prefix' => 'overscroll', 'css' => 'overscroll-behavior', 'kind' => 'keyword', 'label' => 'پیشریز اسکرول', 'group' => 'اسکرول'],
        'overscroll_x' => ['prefix' => 'overscroll-x', 'css' => 'overscroll-behavior-x', 'kind' => 'keyword', 'label' => 'پیشریز اسکرول افقی', 'group' => 'اسکرول'],
        'overscroll_y' => ['prefix' => 'overscroll-y', 'css' => 'overscroll-behavior-y', 'kind' => 'keyword', 'label' => 'پیشریز اسکرول عمودی', 'group' => 'اسکرول'],

        // ── رسانه و ظاهر ──
        'object_fit' => ['prefix' => 'object', 'css' => 'object-fit', 'kind' => 'keyword', 'label' => 'تناسب محتوا', 'group' => 'رسانه'],
        'object_position' => ['prefix' => 'object', 'css' => 'object-position', 'kind' => 'keyword', 'label' => 'موقعیت محتوا', 'group' => 'رسانه'],
        'appearance' => ['prefix' => 'appearance', 'css' => 'appearance', 'kind' => 'keyword', 'label' => 'ظاهر نیتیو', 'group' => 'تعامل'],

        // ── متن و چندستونی ──
        'line_clamp' => ['prefix' => 'line-clamp', 'css' => '-webkit-line-clamp', 'kind' => 'scale', 'scale' => 'line', 'label' => 'محدودیت سطر', 'group' => 'تایپوگرافی', 'extra' => ['none' => 'none']],
        'hyphens' => ['prefix' => 'hyphens', 'css' => 'hyphens', 'kind' => 'keyword', 'label' => 'خطشکنی', 'group' => 'تایپوگرافی'],
        'text_wrap' => ['prefix' => 'text', 'css' => 'text-wrap', 'kind' => 'keyword', 'label' => 'شکستن متن', 'group' => 'تایپوگرافی'],
        'columns' => ['prefix' => 'columns', 'css' => 'columns', 'kind' => 'scale', 'scale' => 'line', 'label' => 'ستونهای متن', 'group' => 'تایپوگرافی', 'extra' => ['auto' => 'auto']],

        // ── عملکرد ──
        'will_change' => ['prefix' => 'will-change', 'css' => 'will-change', 'kind' => 'keyword', 'label' => 'تغییر قصد', 'group' => 'تعامل'],
        'truncate' => ['prefix' => '', 'css' => '', 'kind' => 'keyword', 'label' => 'بریدن متن بلند (سهنقطه)', 'group' => 'تایپوگرافی', 'map' => ['yes' => 'truncate']],
    ];

    /**
     * Allowed values for every `keyword` property, as they are stored.
     * Any value outside the list is emitted as an arbitrary value, so the
     * property is never boxed in by the list below.
     */
    public const KEYWORDS = [
        'display' => ['block', 'inline', 'inline-block', 'flex', 'inline-flex', 'grid', 'inline-grid', 'table', 'inline-table', 'table-row', 'table-cell', 'table-caption', 'flow-root', 'contents', 'list-item', 'hidden'],
        'position' => ['static', 'relative', 'absolute', 'fixed', 'sticky'],
        'overflow' => ['visible', 'hidden', 'clip', 'auto', 'scroll'],
        'overflow_x' => ['visible', 'hidden', 'clip', 'auto', 'scroll'],
        'overflow_y' => ['visible', 'hidden', 'clip', 'auto', 'scroll'],
        'visibility' => ['visible', 'hidden', 'collapse'],
        'float' => ['left', 'right', 'none'],
        'clear' => ['left', 'right', 'both', 'none'],
        'isolation' => ['auto', 'isolate'],
        'flex_direction' => ['row', 'column', 'row-reverse', 'column-reverse'],
        'flex_wrap' => ['nowrap', 'wrap', 'wrap-reverse'],
        'justify_content' => ['flex-start', 'flex-end', 'start', 'end', 'center', 'space-between', 'space-around', 'space-evenly', 'stretch', 'normal'],
        'justify_items' => ['start', 'end', 'center', 'stretch', 'normal'],
        'align_items' => ['flex-start', 'flex-end', 'start', 'end', 'center', 'stretch', 'baseline'],
        'align_self' => ['auto', 'flex-start', 'flex-end', 'start', 'end', 'center', 'stretch', 'baseline'],
        'align_content' => ['flex-start', 'flex-end', 'start', 'end', 'center', 'space-between', 'space-around', 'space-evenly', 'stretch', 'normal'],
        'grid_auto_flow' => ['row', 'col', 'dense', 'row-dense', 'col-dense'],
        'text_align' => ['left', 'center', 'right', 'justify', 'start', 'end'],
        'text_transform' => ['none', 'uppercase', 'lowercase', 'capitalize'],
        'text_decoration' => ['none', 'underline', 'line-through', 'overline'],
        'text_overflow' => ['ellipsis', 'clip'],
        'white_space' => ['normal', 'nowrap', 'pre', 'pre-line', 'pre-wrap'],
        'word_break' => ['normal', 'words'],
        'list_style' => ['none', 'disc', 'decimal'],
        'background_size' => ['auto', 'cover', 'contain'],
        'background_position' => ['center', 'top', 'right', 'bottom', 'left'],
        'background_repeat' => ['repeat', 'no-repeat', 'repeat-x', 'repeat-y', 'repeat-round', 'repeat-space'],
        'background_attachment' => ['fixed', 'local', 'scroll'],
        'background_clip' => ['border', 'padding', 'content', 'text'],
        'background_origin' => ['border', 'padding', 'content'],
        'background_blend_mode' => ['normal', 'multiply', 'screen', 'overlay', 'darken', 'lighten', 'color-dodge', 'color-burn', 'hard-light', 'soft-light', 'difference', 'exclusion', 'hue', 'saturation', 'color', 'luminosity'],
        'mix_blend_mode' => ['normal', 'multiply', 'screen', 'overlay', 'darken', 'lighten', 'color-dodge', 'color-burn', 'hard-light', 'soft-light', 'difference', 'exclusion', 'hue', 'saturation', 'color', 'luminosity'],
        'border_style' => ['solid', 'dashed', 'dotted', 'double', 'none', 'groove', 'ridge', 'inset', 'outset'],
        'outline_style' => ['none', 'solid', 'dashed', 'dotted', 'double', 'hidden'],
        'font_style' => ['italic', 'normal'],
        'transform_origin' => ['center', 'top', 'right', 'bottom', 'left', 'top-left', 'top-right', 'bottom-left', 'bottom-right'],
        'transition_property' => ['none', 'all', 'colors', 'opacity', 'shadow', 'transform', 'border-color', 'background-color', 'fill', 'stroke'],
        'pointer_events' => ['none', 'auto'],
        'user_select' => ['none', 'text', 'all', 'auto'],
        'resize' => ['none', 'y', 'x', 'both'],
        'scroll_behavior' => ['auto', 'smooth'],
        'touch_action' => ['auto', 'none', 'pan-x', 'pan-y', 'pinch-zoom', 'manipulation'],
        'flex' => ['1', 'auto', 'initial', 'none'],
        'border_collapse' => ['collapse', 'separate'],
        'table_layout' => ['auto', 'fixed'],
        'scroll_snap_align' => ['none', 'start', 'end', 'center'],
        'scroll_snap_stop' => ['normal', 'always'],
        'scroll_snap_type' => ['none', 'x', 'y', 'both'],
        'overscroll' => ['auto', 'contain', 'none'],
        'overscroll_x' => ['auto', 'contain', 'none'],
        'overscroll_y' => ['auto', 'contain', 'none'],
        'object_fit' => ['contain', 'cover', 'fill', 'none', 'scale-down'],
        'object_position' => ['center', 'top', 'right', 'bottom', 'left'],
        'appearance' => ['none', 'auto'],
        'hyphens' => ['none', 'manual', 'auto'],
        'text_wrap' => ['wrap', 'nowrap', 'balance', 'pretty'],
        'will_change' => ['auto', 'scroll-position', 'contents', 'transform'],
        'truncate' => ['yes'],
    ];

    /**
     * Value => CSS value overrides for keyword properties whose CSS spelling
     * differs from the stored value.
     */
    public const KEYWORD_CSS = [
        'background_clip' => ['border' => 'border-box', 'padding' => 'padding-box', 'content' => 'content-box', 'text' => 'text'],
        'background_origin' => ['border' => 'border-box', 'padding' => 'padding-box', 'content' => 'content-box'],
        'transform_origin' => ['top-left' => 'top left', 'top-right' => 'top right', 'bottom-left' => 'bottom left', 'bottom-right' => 'bottom right'],
        'transition_property' => ['colors' => 'color,background-color,border-color,text-decoration-color,fill,stroke'],
        'word_break' => ['words' => 'break-word'],
    ];
}
