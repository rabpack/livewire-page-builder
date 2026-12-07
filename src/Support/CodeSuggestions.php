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
}
