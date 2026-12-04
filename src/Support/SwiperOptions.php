<?php

namespace Elearnac\PageBuilder\Support;

final class SwiperOptions
{
    public static function defaults(): array
    {
        return [
            'slidesPerView' => 3,
            'spaceBetween' => 16,
            'direction' => 'horizontal',
            'effect' => 'slide',
            'speed' => 600,
            'autoHeight' => false,
            'loop' => false,
            'rewind' => false,
            'centeredSlides' => false,
            'centeredSlidesBounds' => false,
            'slidesPerGroup' => 1,
            'slidesPerGroupAuto' => false,
            'slidesPerGroupSkip' => 0,
            'breakpoints' => [
                0 => ['slidesPerView' => 1, 'spaceBetween' => 12],
                640 => ['slidesPerView' => 2, 'spaceBetween' => 16],
                1024 => ['slidesPerView' => 3, 'spaceBetween' => 16],
            ],
            'autoplay' => ['enabled' => false, 'delay' => 3000, 'pauseOnMouseEnter' => true, 'disableOnInteraction' => false, 'reverseDirection' => false, 'stopOnLastSlide' => false, 'waitForTransition' => true],
            'navigation' => ['enabled' => true, 'hideOnClick' => false],
            'pagination' => ['enabled' => true, 'type' => 'bullets', 'clickable' => true, 'dynamicBullets' => false, 'dynamicMainBullets' => 3],
            'scrollbar' => ['enabled' => false, 'draggable' => true, 'hide' => false],
            'freeMode' => ['enabled' => false, 'sticky' => false, 'momentum' => true, 'momentumRatio' => 1, 'momentumBounce' => true],
            'mousewheel' => false,
            'keyboard' => true,
            'parallax' => false,
            'watchOverflow' => true,
            'grabCursor' => true,
            'resistance' => true,
            'resistanceRatio' => 0.85,
            'touch' => ['allowTouchMove' => true, 'simulateTouch' => true, 'touchRatio' => 1, 'touchAngle' => 45, 'longSwipes' => true, 'threshold' => 5],
            'coverflowEffect' => ['rotate' => 35, 'stretch' => 0, 'depth' => 100, 'modifier' => 1, 'slideShadows' => true],
            'cubeEffect' => ['shadow' => true, 'shadowOffset' => 20, 'shadowScale' => 0.94, 'slideShadows' => true],
            'flipEffect' => ['limitRotation' => true, 'slideShadows' => true],
            'cardsEffect' => ['perSlideOffset' => 8, 'perSlideRotate' => 2, 'rotate' => true, 'slideShadows' => true],
            'creative_style' => 'stack',
            'grid' => ['rows' => 1, 'fill' => 'row'],
            'a11y' => true,
        ];
    }

    public static function schema(): array
    {
        $number = static fn (string $path, string $label, int $min, int $max, int|float $step = 1): array => ['path' => $path, 'label' => $label, 'type' => 'number', 'min' => $min, 'max' => $max, 'step' => $step];
        $switch = static fn (string $path, string $label): array => ['path' => $path, 'label' => $label, 'type' => 'switch'];
        $select = static fn (string $path, string $label, array $options): array => ['path' => $path, 'label' => $label, 'type' => 'select', 'options' => $options];

        return [
            'general' => ['label' => 'چیدمان و حرکت', 'fields' => [
                $select('effect', 'نوع اسلایدر', ['slide' => 'معمولی', 'fade' => 'محو', 'cube' => 'مکعب', 'coverflow' => 'روی هم', 'flip' => 'چرخش کارت', 'cards' => 'دسته کارت', 'creative' => 'خلاقانه']),
                $select('direction', 'جهت', ['horizontal' => 'افقی', 'vertical' => 'عمودی']),
                $number('slidesPerView', 'تعداد اسلاید (۰ یعنی خودکار)', 0, 12, 0.5),
                $number('spaceBetween', 'فاصله اسلایدها (پیکسل)', 0, 120),
                $number('speed', 'سرعت حرکت (میلیثانیه)', 0, 5000, 50),
                $number('slidesPerGroup', 'تعداد اسلاید در هر حرکت', 1, 12),
                $number('slidesPerGroupSkip', 'رد کردن اسلاید در حرکت', 0, 11),
                $switch('slidesPerGroupAuto', 'حرکت خودکار گروهی در حالت Auto'),
                $switch('autoHeight', 'ارتفاع خودکار'), $switch('loop', 'چرخش مکرر'), $switch('rewind', 'بازگشت به ابتدا'),
                $switch('centeredSlides', 'اسلاید فعال در مرکز'), $switch('centeredSlidesBounds', 'مرزبندی اسلاید مرکزی'),
            ]],
            'responsive' => ['label' => 'تعداد در موبایل، تبلت و دسکتاپ', 'fields' => [
                $number('breakpoints.0.slidesPerView', 'موبایل — تعداد اسلاید', 0, 12, 0.5),
                $number('breakpoints.0.spaceBetween', 'موبایل — فاصله (پیکسل)', 0, 120),
                $number('breakpoints.640.slidesPerView', 'تبلت — تعداد اسلاید', 0, 12, 0.5),
                $number('breakpoints.640.spaceBetween', 'تبلت — فاصله (پیکسل)', 0, 120),
                $number('breakpoints.1024.slidesPerView', 'دسکتاپ — تعداد اسلاید', 0, 12, 0.5),
                $number('breakpoints.1024.spaceBetween', 'دسکتاپ — فاصله (پیکسل)', 0, 120),
            ]],
            'autoplay' => ['label' => 'پخش خودکار', 'fields' => [
                $switch('autoplay.enabled', 'فعال'), $number('autoplay.delay', 'توقف روی هر اسلاید (میلیثانیه)', 500, 30000, 100),
                $switch('autoplay.pauseOnMouseEnter', 'توقف با ورود ماوس'), $switch('autoplay.disableOnInteraction', 'توقف بعد از لمس'),
                $switch('autoplay.reverseDirection', 'حرکت معکوس'), $switch('autoplay.stopOnLastSlide', 'توقف روی آخرین اسلاید'), $switch('autoplay.waitForTransition', 'انتظار برای پایان حرکت'),
            ]],
            'navigation' => ['label' => 'فلشها', 'fields' => [$switch('navigation.enabled', 'نمایش فلشها'), $switch('navigation.hideOnClick', 'پنهان شدن بعد از کلیک')]],
            'pagination' => ['label' => 'صفحهبندی و نوار', 'fields' => [
                $switch('pagination.enabled', 'نمایش صفحهبندی'),
                $select('pagination.type', 'نوع صفحهبندی', ['bullets' => 'نقطهها', 'fraction' => 'شماره', 'progressbar' => 'نوار پیشرفت']),
                $switch('pagination.clickable', 'قابل کلیک'), $switch('pagination.dynamicBullets', 'نقطههای پویا'), $number('pagination.dynamicMainBullets', 'تعداد نقطه اصلی', 1, 10),
                $switch('scrollbar.enabled', 'نمایش Scrollbar'), $switch('scrollbar.draggable', 'Scrollbar قابل کشیدن'), $switch('scrollbar.hide', 'پنهان شدن خودکار Scrollbar'),
            ]],
            'effects' => ['label' => 'افکتها و شبکه', 'fields' => [
                $select('creative_style', 'حالت افکت خلاقانه', ['stack' => 'دسته سهبعدی', 'cover' => 'روی هم', 'rotate' => 'چرخشی']),
                $number('coverflowEffect.rotate', 'چرخش Coverflow', 0, 90), $number('coverflowEffect.stretch', 'کشش Coverflow', 0, 500), $number('coverflowEffect.depth', 'عمق Coverflow', 0, 500), $number('coverflowEffect.modifier', 'شدت Coverflow', 1, 5),
                $switch('coverflowEffect.slideShadows', 'سایه Coverflow'), $switch('cubeEffect.shadow', 'سایه مکعب'), $switch('cubeEffect.slideShadows', 'سایه اسلاید مکعب'),
                $number('cubeEffect.shadowOffset', 'فاصله سایه مکعب', 0, 100), $number('cubeEffect.shadowScale', 'مقیاس سایه مکعب', 0, 2, 0.01), $switch('flipEffect.limitRotation', 'محدودیت چرخش Flip'), $switch('flipEffect.slideShadows', 'سایه Flip'),
                $number('cardsEffect.perSlideOffset', 'فاصله دسته کارت', 0, 30), $number('cardsEffect.perSlideRotate', 'چرخش دسته کارت', 0, 15), $switch('cardsEffect.rotate', 'چرخش کارتها'), $switch('cardsEffect.slideShadows', 'سایه کارتها'),
                $number('grid.rows', 'تعداد ردیف شبکه', 1, 4), $select('grid.fill', 'پر کردن شبکه', ['row' => 'ردیفی', 'column' => 'ستونی']),
            ]],
            'interaction' => ['label' => 'لمس و تعامل', 'fields' => [
                $switch('grabCursor', 'نشانگر دست'), $switch('freeMode.enabled', 'حرکت آزاد'), $switch('freeMode.sticky', 'چسبندگی حرکت آزاد'),
                $switch('freeMode.momentum', 'اینرسی'), $switch('freeMode.momentumBounce', 'برگشت اینرسی'), $number('freeMode.momentumRatio', 'شدت اینرسی', 0, 5, 0.1), $switch('mousewheel', 'اسکرول ماوس'),
                $switch('keyboard', 'کلیدهای صفحهکلید'), $switch('parallax', 'پارالاکس'), $switch('watchOverflow', 'توقف کنترلها وقتی اسلاید کم است'),
                $switch('touch.allowTouchMove', 'حرکت با لمس'), $switch('touch.simulateTouch', 'شبیهسازی لمس با ماوس'), $switch('touch.longSwipes', 'حرکت طولانی'),
                $number('touch.touchRatio', 'نسبت حرکت لمس', 0, 3), $number('touch.touchAngle', 'زاویه لمس', 0, 90), $number('touch.threshold', 'آستانه حرکت', 0, 30),
                $switch('resistance', 'مقاومت لبهها'), $number('resistanceRatio', 'شدت مقاومت لبهها', 0, 1, 0.05), $switch('a11y', 'دسترسپذیری برای صفحهخوان'),
            ]],
        ];
    }

    public static function make(array $settings, string $id, int $itemCount): array
    {
        $settings = array_replace(self::defaults(), $settings);
        $id = preg_replace('/[^a-zA-Z0-9_-]/', '', $id) ?: 'pb-dynamic-slider';
        $effect = self::choice($settings['effect'] ?? '', ['slide', 'fade', 'cube', 'coverflow', 'flip', 'cards', 'creative'], 'slide');
        $direction = self::choice($settings['direction'] ?? '', ['horizontal', 'vertical'], 'horizontal');
        $single = in_array($effect, ['fade', 'cube', 'flip', 'cards'], true);
        $slides = $single ? 1 : self::slides($settings['slidesPerView'] ?? 3);
        $maxSlides = $slides === 'auto' ? 1 : $slides;
        $breakpoints = [];

        foreach ((array) ($settings['breakpoints'] ?? []) as $width => $row) {
            if (! is_numeric($width) || (int) $width < 0 || (int) $width > 10000 || ! is_array($row)) {
                continue;
            }
            $clean = ['slidesPerView' => $single ? 1 : self::slides($row['slidesPerView'] ?? $slides), 'spaceBetween' => self::integer($row['spaceBetween'] ?? 16, 0, 120)];
            if (! $single && is_numeric($clean['slidesPerView'])) {
                $maxSlides = max($maxSlides, $clean['slidesPerView']);
            }
            if (isset($row['effect'])) {
                $clean['effect'] = self::choice($row['effect'], ['slide', 'fade', 'cube', 'coverflow', 'flip', 'cards', 'creative'], $effect);
            }
            if (isset($row['direction'])) {
                $clean['direction'] = self::choice($row['direction'], ['horizontal', 'vertical'], $direction);
            }
            if (array_key_exists('centeredSlides', $row)) {
                $clean['centeredSlides'] = self::boolean($row['centeredSlides']);
            }
            $breakpoints[(int) $width] = $clean;
        }
        ksort($breakpoints);

        $nested = self::nestedOptions($settings, $id, $itemCount, $effect);
        $multiRowGrid = $nested['grid']['rows'] > 1 && $nested['grid']['fill'] === 'row';
        $loop = self::boolean($settings['loop'] ?? false) && $effect !== 'cards' && ! $multiRowGrid && $itemCount >= max(2, (int) ceil($maxSlides) * 2);
        $centered = self::boolean($settings['centeredSlides'] ?? false) && ! $loop;
        $config = [
            'slidesPerView' => $slides,
            'spaceBetween' => self::integer($settings['spaceBetween'] ?? 16, 0, 120),
            'direction' => $direction,
            'effect' => $effect,
            'speed' => self::integer($settings['speed'] ?? 600, 0, 10000),
            'autoHeight' => self::boolean($settings['autoHeight'] ?? false),
            'loop' => $loop,
            'rewind' => ! $loop && self::boolean($settings['rewind'] ?? false),
            'centeredSlides' => $centered,
            'centeredSlidesBounds' => self::boolean($settings['centeredSlidesBounds'] ?? false),
            'slidesPerGroup' => self::integer($settings['slidesPerGroup'] ?? 1, 1, 12),
            'slidesPerGroupAuto' => $slides === 'auto' && self::boolean($settings['slidesPerGroupAuto'] ?? false),
            'slidesPerGroupSkip' => self::integer($settings['slidesPerGroupSkip'] ?? 0, 0, 11),
            'breakpoints' => (object) $breakpoints,
            'grabCursor' => self::boolean($settings['grabCursor'] ?? true),
            'watchOverflow' => self::boolean($settings['watchOverflow'] ?? true),
            'parallax' => self::boolean($settings['parallax'] ?? false),
            'resistance' => self::boolean($settings['resistance'] ?? true),
            'resistanceRatio' => self::decimal($settings['resistanceRatio'] ?? 0.85, 0, 1),
            'keyboard' => ['enabled' => self::boolean($settings['keyboard'] ?? true), 'onlyInViewport' => true],
            'mousewheel' => self::boolean($settings['mousewheel'] ?? false) ? ['enabled' => true, 'forceToAxis' => true, 'releaseOnEdges' => true] : false,
            'a11y' => ['enabled' => self::boolean($settings['a11y'] ?? true), 'prevSlideMessage' => 'اسلاید قبلی', 'nextSlideMessage' => 'اسلاید بعدی'],
        ];

        if ($loop) {
            foreach ($breakpoints as &$breakpoint) {
                $breakpoint['centeredSlides'] = false;
            }
            unset($breakpoint);
            $config['breakpoints'] = (object) $breakpoints;
        }

        $config += $nested;

        return $config;
    }

    private static function nestedOptions(array $settings, string $id, int $itemCount, string $effect): array
    {
        $autoplay = (array) ($settings['autoplay'] ?? []);
        $navigation = (array) ($settings['navigation'] ?? []);
        $pagination = (array) ($settings['pagination'] ?? []);
        $scrollbar = (array) ($settings['scrollbar'] ?? []);
        $free = (array) ($settings['freeMode'] ?? []);
        $touch = (array) ($settings['touch'] ?? []);
        $grid = (array) ($settings['grid'] ?? []);
        $options = [
            'autoplay' => self::boolean($autoplay['enabled'] ?? false) && $itemCount > 1 ? [
                'delay' => self::integer($autoplay['delay'] ?? 3000, 100, 60000),
                'pauseOnMouseEnter' => self::boolean($autoplay['pauseOnMouseEnter'] ?? true),
                'disableOnInteraction' => self::boolean($autoplay['disableOnInteraction'] ?? false),
                'reverseDirection' => self::boolean($autoplay['reverseDirection'] ?? false),
                'stopOnLastSlide' => self::boolean($autoplay['stopOnLastSlide'] ?? false),
                'waitForTransition' => self::boolean($autoplay['waitForTransition'] ?? true),
            ] : false,
            'freeMode' => ['enabled' => self::boolean($free['enabled'] ?? false), 'sticky' => self::boolean($free['sticky'] ?? false), 'momentum' => self::boolean($free['momentum'] ?? true), 'momentumRatio' => self::decimal($free['momentumRatio'] ?? 1, 0.1, 5), 'momentumBounce' => self::boolean($free['momentumBounce'] ?? true)],
            'allowTouchMove' => self::boolean($touch['allowTouchMove'] ?? true),
            'simulateTouch' => self::boolean($touch['simulateTouch'] ?? true),
            'touchStartPreventDefault' => false,
            'touchRatio' => self::decimal($touch['touchRatio'] ?? 1, 0, 3),
            'touchAngle' => self::integer($touch['touchAngle'] ?? 45, 0, 90),
            'longSwipes' => self::boolean($touch['longSwipes'] ?? true),
            'threshold' => self::integer($touch['threshold'] ?? 5, 0, 30),
            'grid' => ['rows' => self::integer($grid['rows'] ?? 1, 1, 4), 'fill' => self::choice($grid['fill'] ?? '', ['row', 'column'], 'row')],
        ];

        if (self::boolean($navigation['enabled'] ?? true) && $itemCount > 1) {
            $options['navigation'] = ['nextEl' => '#'.$id.'-next', 'prevEl' => '#'.$id.'-prev', 'hideOnClick' => self::boolean($navigation['hideOnClick'] ?? false)];
        }
        if (self::boolean($pagination['enabled'] ?? true) && $itemCount > 1) {
            $type = self::choice($pagination['type'] ?? '', ['bullets', 'fraction', 'progressbar'], 'bullets');
            $options['pagination'] = ['el' => '#'.$id.'-pagination', 'enabled' => true, 'type' => $type, 'clickable' => self::boolean($pagination['clickable'] ?? true), 'dynamicBullets' => $type === 'bullets' && self::boolean($pagination['dynamicBullets'] ?? false), 'dynamicMainBullets' => self::integer($pagination['dynamicMainBullets'] ?? 3, 1, 10)];
        }
        if (self::boolean($scrollbar['enabled'] ?? false) && $itemCount > 1) {
            $options['scrollbar'] = ['el' => '#'.$id.'-scrollbar', 'enabled' => true, 'draggable' => self::boolean($scrollbar['draggable'] ?? true), 'hide' => self::boolean($scrollbar['hide'] ?? false)];
        }
        foreach (['coverflowEffect', 'cubeEffect', 'flipEffect', 'cardsEffect'] as $key) {
            $values = (array) ($settings[$key] ?? []);
            foreach ($values as $name => $value) {
                $boolean = in_array($name, ['slideShadows', 'shadow', 'limitRotation'], true)
                    || ($name === 'rotate' && $key === 'cardsEffect');
                if ($boolean) {
                    $values[$name] = self::boolean($value);
                } elseif (in_array($name, ['rotate', 'stretch', 'depth', 'modifier', 'shadowOffset', 'perSlideOffset', 'perSlideRotate'], true)) {
                    $values[$name] = self::decimal($value, 0, 500);
                } elseif ($name === 'shadowScale') {
                    $values[$name] = self::decimal($value, 0, 2);
                } else {
                    unset($values[$name]);
                }
            }
            $options[$key] = $values;
        }
        $options['creativeEffect'] = self::creative((string) ($settings['creative_style'] ?? 'stack'));

        return $options;
    }

    private static function creative(string $style): array
    {
        return match ($style) {
            'cover' => ['limitProgress' => 3, 'perspective' => true, 'shadow' => true, 'prev' => ['translate' => [0, 0, -300], 'opacity' => 0.6], 'next' => ['translate' => [0, 0, 0], 'opacity' => 0]],
            'rotate' => ['limitProgress' => 4, 'perspective' => true, 'shadow' => true, 'prev' => ['translate' => ['-105%', 0, -200], 'rotate' => [0, 0, -8]], 'next' => ['translate' => ['105%', 0, -200], 'rotate' => [0, 0, 8]]],
            default => ['limitProgress' => 4, 'perspective' => true, 'shadow' => true, 'prev' => ['translate' => ['50%', 0, -400], 'rotate' => [0, -8, 0]], 'next' => ['translate' => ['-50%', 0, -400], 'rotate' => [0, 8, 0]]],
        };
    }

    private static function slides(mixed $value): int|float|string
    {
        if ($value === 'auto' || (is_numeric($value) && (float) $value == 0.0)) {
            return 'auto';
        }
        $value = is_numeric($value) ? max(1, min(12, (float) $value)) : 1;
        return floor($value) === $value ? (int) $value : round($value * 2) / 2;
    }

    private static function boolean(mixed $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }

    private static function integer(mixed $value, int $min, int $max): int
    {
        return is_numeric($value) ? max($min, min($max, (int) $value)) : $min;
    }

    private static function decimal(mixed $value, float $min, float $max): float
    {
        return is_numeric($value) ? max($min, min($max, (float) $value)) : $min;
    }

    private static function choice(mixed $value, array $allowed, string $fallback): string
    {
        return in_array($value, $allowed, true) ? $value : $fallback;
    }
}
