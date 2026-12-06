<?php

namespace Elearnac\PageBuilder\Support;

/**
 * The «اسلایدر ویژه» inherits the dynamic slider's structure (swiper items,
 * `settings.card` children, item images), so every service that special-cases
 * `dynamic-slider` must treat both types the same. Keeping the list in ONE
 * place means a future slider variant is added with a single edit.
 */
final class SliderTypes
{
    public const DYNAMIC = 'dynamic-slider';

    public const SPECIAL = 'special-slider';

    /** @var list<string> */
    public const ALL = [self::DYNAMIC, self::SPECIAL];

    public static function isSlider(mixed $type): bool
    {
        return is_string($type) && in_array($type, self::ALL, true);
    }
}
