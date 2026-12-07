<?php

namespace Elearnac\PageBuilder\Support;

/**
 * Snippets offered under every code textarea of the «کد سفارشی» element.
 * One catalog per field key; the sidebar inserts the chosen snippet at the
 * caret. Labels are Persian because the builder UI is Persian.
 */
class CodeSuggestions
{
    /**
     * @return array<int, array{label: string, code: string}>
     */
    public function for(string $fieldKey): array
    {
        return match ($fieldKey) {
            'html_code' => self::html(),
            'css_code' => self::css(),
            'alpine_code' => self::alpine(),
            default => [],
        };
    }

    /**
     * Word completions offered while typing (the VSCode-style autocomplete).
     * Plain words only — the sidebar matches them against the word before the
     * caret; the snippets above stay behind the «پیشنهاد کد» button.
     *
     * @return array<int, string>
     */
    public function wordsFor(string $fieldKey): array
    {
        $words = match ($fieldKey) {
            'html_code' => array_merge(self::htmlTags(), self::htmlAttributes(), self::tailwindWords()),
            'css_code' => array_merge(self::cssProperties(), self::cssValues()),
            'alpine_code' => self::alpineWords(),
            default => [],
        };

        return array_values(array_unique($words));
    }

    /**
     * @return array<int, array{label: string, code: string}>
     */
    private static function html(): array
    {
        return [
            ['label' => 'تگ div با کلاس', 'code' => '<div class="">'.PHP_EOL.'    '.PHP_EOL.'</div>'],
            ['label' => 'بخش (section)', 'code' => '<section class="py-12">'.PHP_EOL.'    <h2 class="text-2xl font-bold"></h2>'.PHP_EOL.'</section>'],
            ['label' => 'لینک', 'code' => '<a href="#" class="text-brand-500 hover:underline">متن لینک</a>'],
            ['label' => 'دکمه', 'code' => '<button type="button" class="rounded-lg bg-brand-500 px-6 py-3 text-white">دکمه</button>'],
            ['label' => 'تصویر', 'code' => '<img src="آدرس-تصویر.jpg" alt="توضیح تصویر" class="rounded-lg">'],
            ['label' => 'لیست', 'code' => '<ul class="list-disc ps-6">'.PHP_EOL.'    <li>آیتم</li>'.PHP_EOL.'</ul>'],
            ['label' => 'شبکه واکنش‌گرا', 'code' => '<div class="grid grid-cols-2 gap-4 sm:grid-cols-3">'.PHP_EOL.'    <div></div>'.PHP_EOL.'</div>'],
            ['label' => 'ردیف فلکس', 'code' => '<div class="flex items-center justify-between gap-4">'.PHP_EOL.'    <span></span>'.PHP_EOL.'</div>'],
            ['label' => 'حالت تاریک', 'code' => 'class="bg-white text-slate-800 dark:bg-slate-900 dark:text-white"'],
            ['label' => 'وضعیت الپاین (x-data)', 'code' => 'x-data="{ open: false }"'],
            ['label' => 'کلیک الپاین', 'code' => '@click="open = !open"'],
            ['label' => 'نمایش/مخفی', 'code' => 'x-show="open"'],
            ['label' => 'متن متغیر', 'code' => 'x-text="message"'],
            ['label' => 'ورودی داده', 'code' => 'x-model="name"'],
            ['label' => 'تکرار لیست', 'code' => 'x-for="item in items" :key="item"'],
        ];
    }

    /**
     * @return array<int, array{label: string, code: string}>
     */
    private static function css(): array
    {
        return [
            ['label' => 'قانون جدید', 'code' => '.my-class {'.PHP_EOL.'    '.PHP_EOL.'}'],
            ['label' => 'فلکس چیدمان', 'code' => 'display: flex; align-items: center; justify-content: space-between; gap: 16px;'],
            ['label' => 'شبکه گرید', 'code' => 'display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;'],
            ['label' => 'وسط‌چین', 'code' => 'text-align: center;'],
            ['label' => 'گردی گوشه', 'code' => 'border-radius: 12px;'],
            ['label' => 'سایه', 'code' => 'box-shadow: 0 10px 30px rgba(0, 0, 0, .12);'],
            ['label' => 'حرکت نرم', 'code' => 'transition: all .25s ease;'],
            ['label' => 'حالت هاور', 'code' => '.my-class:hover {'.PHP_EOL.'    opacity: .85;'.PHP_EOL.'}'],
            ['label' => 'واکنش‌گرای موبایل', 'code' => '@media (max-width: 640px) {'.PHP_EOL.'    '.PHP_EOL.'}'],
            ['label' => 'رنگ متغیر', 'code' => '--brand: #18b7a5;'.PHP_EOL.'color: var(--brand);'],
            ['label' => 'مطلق (روی همه‌چیز)', 'code' => 'position: absolute; inset: 0;'],
            ['label' => 'انیمیشن', 'code' => '@keyframes fade-in {'.PHP_EOL.'    from { opacity: 0; }'.PHP_EOL.'    to { opacity: 1; }'.PHP_EOL.'}'],
            ['label' => 'فونت و اندازه', 'code' => 'font-size: 18px; font-weight: 700; line-height: 1.7;'],
        ];
    }

    /**
     * @return array<int, array{label: string, code: string}>
     */
    private static function alpine(): array
    {
        return [
            ['label' => 'وضعیت ساده', 'code' => '{ count: 0, inc(){ this.count++ } }'],
            ['label' => 'باز/بسته', 'code' => '{ open: false, toggle(){ this.open = !this.open } }'],
            ['label' => 'لیست با افزودن و حذف', 'code' => '{ items: [], add(i){ this.items.push(i) }, remove(n){ this.items.splice(n, 1) } }'],
            ['label' => 'محاسبه خودکار (getter)', 'code' => '{ price: 100, get total(){ return this.price * 2 } }'],
            ['label' => 'شروع با init', 'code' => "init() {\n    \n}"],
            ['label' => 'دنبال‌کردن تغییرات ($watch)', 'code' => "init() {\n    this.\$watch('open', value => console.log(value))\n}"],
            ['label' => 'متن ورودی', 'code' => "{ text: '', get upper(){ return this.text.toUpperCase() } }"],
            ['label' => 'شمارنده زمان', 'code' => '{ seconds: 0, start(){ setInterval(() => this.seconds++, 1000) } }'],
            ['label' => 'دسترسی به المان (x-ref)', 'code' => '{ focus(){ this.$refs.input.focus() } }'],
            ['label' => 'کلاس شرطی', 'code' => ':class="active ? \'bg-brand-500\' : \'bg-slate-200\'"'],
        ];
    }

    /**
     * @return array<int, string>
     */
    private static function htmlTags(): array
    {
        return [
            'div', 'span', 'p', 'a', 'img', 'section', 'header', 'footer', 'nav', 'main',
            'aside', 'article', 'figure', 'figcaption', 'ul', 'ol', 'li', 'dl', 'dt', 'dd',
            'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'button', 'input', 'textarea', 'select',
            'option', 'form', 'label', 'fieldset', 'legend', 'table', 'thead', 'tbody',
            'tfoot', 'tr', 'th', 'td', 'caption', 'video', 'audio', 'source', 'picture',
            'iframe', 'svg', 'path', 'br', 'hr', 'strong', 'em', 'b', 'i', 'u', 'small',
            'code', 'pre', 'blockquote', 'mark', 'time', 'details', 'summary', 'dialog',
            'progress', 'meter', 'sub', 'sup', 'abbr', 'cite', 'del', 'ins', 'kdfn',
        ];
    }

    /**
     * @return array<int, string>
     */
    private static function htmlAttributes(): array
    {
        return [
            'class', 'id', 'style', 'href', 'src', 'alt', 'title', 'dir', 'lang', 'role',
            'type', 'name', 'value', 'placeholder', 'disabled', 'checked', 'selected',
            'readonly', 'required', 'target', 'rel', 'width', 'height', 'colspan', 'rowspan',
            'hidden', 'contenteditable', 'draggable', 'tabindex', 'aria-label', 'aria-hidden',
            'aria-expanded', 'aria-controls', 'for', 'action', 'method', 'autoplay', 'loop',
            'muted', 'playsinline', 'controls', 'loading', 'decoding', 'fetchpriority',
            'x-data', 'x-show', 'x-text', 'x-html', 'x-model', 'x-model.live', 'x-model.number',
            'x-ref', 'x-init', 'x-effect', 'x-cloak', 'x-transition', 'x-for', 'x-if',
            'x-teleport', 'x-ignore', ':class', ':href', ':src', ':disabled', ':value',
            '@click', '@input', '@change', '@keydown', '@keyup', '@submit', '@blur', '@focus',
            '@mouseenter', '@mouseleave', '@click.outside', '@keydown.escape.window',
        ];
    }

    /**
     * A compact set of the utilities used most often inside a code box.
     *
     * @return array<int, string>
     */
    private static function tailwindWords(): array
    {
        return [
            'container', 'mx-auto', 'w-full', 'h-full', 'min-h-screen', 'max-w-3xl',
            'flex', 'inline-flex', 'grid', 'block', 'inline-block', 'hidden', 'flex-col',
            'flex-row', 'flex-wrap', 'items-center', 'items-start', 'justify-center',
            'justify-between', 'justify-end', 'gap-1', 'gap-2', 'gap-4', 'gap-6',
            'grid-cols-1', 'grid-cols-2', 'grid-cols-3', 'grid-cols-12', 'col-span-2',
            'p-2', 'p-4', 'p-6', 'px-4', 'py-2', 'py-6', 'm-0', 'mt-4', 'mb-6', 'ms-2',
            'rounded', 'rounded-lg', 'rounded-full', 'border', 'border-slate-200',
            'shadow', 'shadow-lg', 'bg-white', 'bg-slate-50', 'text-slate-800',
            'text-black', 'text-white', 'text-xs', 'text-sm', 'text-lg', 'text-2xl',
            'font-bold', 'font-mono', 'text-center', 'text-right', 'text-left',
            'dark:bg-slate-900', 'dark:text-white', 'dark:border-slate-700',
            'hover:bg-slate-100', 'hover:text-brand-600', 'hover:underline', 'transition',
            'duration-200', 'opacity-80', 'overflow-hidden', 'overflow-y-auto',
            'relative', 'absolute', 'sticky', 'top-0', 'z-10', 'z-50', 'truncate',
            'min-h-0', 'flex-1', 'shrink-0', 'grow', 'object-cover', 'object-contain',
            'cursor-pointer', 'select-none', 'sr-only', 'aspect-video', 'leading-relaxed',
        ];
    }

    /**
     * @return array<int, string>
     */
    private static function cssProperties(): array
    {
        return [
            'display', 'position', 'inset', 'top', 'right', 'bottom', 'left', 'z-index',
            'width', 'height', 'min-width', 'max-width', 'min-height', 'max-height',
            'margin', 'margin-top', 'margin-bottom', 'margin-inline', 'padding',
            'padding-top', 'padding-inline', 'gap', 'color', 'background', 'background-color',
            'background-image', 'background-size', 'background-position', 'background-repeat',
            'border', 'border-width', 'border-style', 'border-color', 'border-radius',
            'box-shadow', 'text-shadow', 'font-size', 'font-weight', 'font-family',
            'line-height', 'letter-spacing', 'text-align', 'text-decoration', 'text-transform',
            'white-space', 'word-break', 'opacity', 'transition', 'transition-duration',
            'transition-timing-function', 'transform', 'animation', 'animation-duration',
            'overflow', 'overflow-x', 'overflow-y', 'flex', 'flex-direction', 'flex-wrap',
            'flex-grow', 'flex-shrink', 'align-items', 'align-self', 'justify-content',
            'grid-template-columns', 'grid-gap', 'order', 'object-fit', 'cursor',
            'pointer-events', 'user-select', 'filter', 'backdrop-filter', 'visibility',
            'content', 'float', 'clear', 'clip-path', 'aspect-ratio', 'gap',
        ];
    }

    /**
     * @return array<int, string>
     */
    private static function cssValues(): array
    {
        return [
            'block', 'inline-block', 'inline', 'flex', 'grid', 'none', 'hidden',
            'relative', 'absolute', 'fixed', 'sticky', 'center', 'flex-start', 'flex-end',
            'space-between', 'space-around', 'column', 'row', 'wrap', 'nowrap',
            'auto', 'inherit', 'initial', 'unset', 'important', 'solid', 'dashed', 'dotted',
            'pointer', 'grab', 'not-allowed', 'cover', 'contain', 'scroll', 'visible',
            'hidden', 'ellipsis', 'uppercase', 'capitalize', 'underline', 'border-box',
            'translate', 'rotate', 'scale', 'opacity', 'blur', 'ease', 'ease-in-out',
            'linear', 'infinite', 'forwards', 'backwards', 'start', 'end', 'stretch',
            'baseline', 'middle', 'top', 'bottom', 'left', 'right', '100%', '50%', '0',
            '1px', '2px', '4px', '8px', '12px', '16px', '24px', '32px',
            '14px', '16px', '18px', '20px', '24px', '32px', '48px',
            '0.5', '0.75', '0.9', '1', '1.5', '1.75', '2', '240ms', '300ms',
            '#18b7a5', '#0f3d6e', '#ffffff', '#000000',
        ];
    }

    /**
     * @return array<int, string>
     */
    private static function alpineWords(): array
    {
        return [
            'x-data', 'x-show', 'x-text', 'x-html', 'x-model', 'x-model.live',
            'x-model.number', 'x-model.debounce.300ms', 'x-ref', 'x-init', 'x-effect',
            'x-cloak', 'x-transition', 'x-for', 'x-if', 'x-teleport', 'x-ignore',
            '@click', '@click.prevent', '@click.outside', '@input', '@change', '@keydown',
            '@keydown.escape.window', '@keyup', '@submit.prevent', '@blur', '@focus',
            '@mouseenter', '@mouseleave', ':class', ':href', ':src', ':disabled', ':value',
            'init()', 'this.$refs', 'this.$watch', 'this.$nextTick', 'this.$event',
            'this.$el', 'this.$dispatch', 'this.$store', 'console.log', 'setInterval',
            'clearInterval', 'setTimeout', 'clearTimeout', 'JSON.parse', 'JSON.stringify',
            'Math.round', 'Math.max', 'Math.min', 'fetch(', 'encodeURIComponent',
            'true', 'false', 'null', 'undefined', 'return',
            'open', 'close', 'toggle', 'count', 'items', 'add', 'remove', 'filter',
            'map', 'push', 'splice', 'includes', 'startsWith', 'toLowerCase', 'toUpperCase',
        ];
    }
}
