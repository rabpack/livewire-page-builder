<?php

namespace Elearnac\PageBuilder\Services;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use Throwable;

/**
 * Reads the discount «اسلایدر ویژه» carries: how many percent, when it opens
 * and closes (typed as Jalali date + time by the builder's picker) and which
 * of the three phases the page is in right now. Banner/countdown layout is
 * resolved here too so the view only ever renders, never decides.
 */
final class SliderPromo
{
    /** Every place a banner or a countdown can be dropped, without code. */
    public const POSITIONS = [
        'flow-top' => 'بالای اسلایدر (در جریان)',
        'flow-bottom' => 'زیر اسلایدر (در جریان)',
        'overlay-top' => 'بالای اسلایدر (شناور)',
        'overlay-center' => 'وسط اسلایدر (شناور)',
        'overlay-bottom' => 'زیر اسلایدر (شناور)',
        'overlay-start' => 'گوشه بالا، سمت راست',
        'overlay-end' => 'گوشه بالا، سمت چپ',
        'overlay-bottom-start' => 'گوشه پایین، سمت راست',
        'overlay-bottom-end' => 'گوشه پایین، سمت چپ',
    ];

    public const PHASE_BEFORE = 'before';

    public const PHASE_ACTIVE = 'active';

    public const PHASE_ENDED = 'ended';

    /**
     * @return array<string, mixed>|null null means «no promo at all», which is
     *     what makes a percent of zero render exactly like the plain slider.
     */
    public function resolve(array $settings): ?array
    {
        $percent = $this->percent($settings['discount_percent'] ?? null);

        if ($percent <= 0.0) {
            return null;
        }

        $startsAt = $this->moment($settings['discount_starts_at'] ?? null);
        $endsAt = $this->moment($settings['discount_ends_at'] ?? null);
        $phase = $this->phase($startsAt, $endsAt);

        return [
            'percent' => $percent,
            'phase' => $phase,
            'active' => $phase === self::PHASE_ACTIVE,
            'starts_at' => $startsAt?->getTimestamp(),
            'ends_at' => $endsAt?->getTimestamp(),
            'blur' => $phase === self::PHASE_BEFORE
                ? max(0, min(30, (int) ($settings['blur_cards'] ?? 12)))
                : 0,
            'banner' => $this->banner($settings, $percent),
            'countdown' => $this->countdown($settings),
        ];
    }

    private function phase(?CarbonInterface $startsAt, ?CarbonInterface $endsAt): string
    {
        $now = now();

        if ($endsAt !== null && ! $now->lt($endsAt)) {
            return self::PHASE_ENDED;
        }

        if ($startsAt !== null && $now->lt($startsAt)) {
            return self::PHASE_BEFORE;
        }

        return self::PHASE_ACTIVE;
    }

    /** @return array<string, mixed> */
    private function banner(array $settings, float $percent): array
    {
        $image = null;
        if (filter_var($settings['banner_show_image'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
            $image = app(MediaResolver::class)->url(data_get($settings, 'banner_image.0'));
        }

        return [
            'enabled' => filter_var($settings['banner_enabled'] ?? true, FILTER_VALIDATE_BOOLEAN),
            'position' => $this->position($settings['banner_position'] ?? '', 'flow-top'),
            'offset' => max(0, min(200, (int) ($settings['banner_offset'] ?? 12))),
            'show_title' => filter_var($settings['banner_show_title'] ?? true, FILTER_VALIDATE_BOOLEAN),
            'title' => trim((string) ($settings['banner_title'] ?? '')),
            'text' => trim((string) ($settings['banner_text'] ?? '')),
            'badge' => trim((string) ($settings['banner_badge'] ?? '')),
            'icon' => trim((string) ($settings['banner_icon'] ?? '')) ?: 'fas fa-bolt',
            'percent_text' => $this->persianDigits((string) (int) round($percent)),
            'image' => $image,
            'image_mode' => ($settings['banner_image_mode'] ?? '') === 'bg' ? 'bg' : 'side',
            'url' => trim((string) ($settings['banner_link'] ?? '')),
            'slides' => $this->slides($settings),
            'bg' => $this->hex($settings['banner_bg'] ?? '', '#18181b'),
            'bg2' => $this->hex($settings['banner_bg2'] ?? '', ''),
            'text_color' => $this->hex($settings['banner_text_color'] ?? '', '#ffffff'),
            'accent_color' => $this->hex($settings['banner_accent_color'] ?? '', '#fde047'),
            'radius' => max(0, min(60, (int) ($settings['banner_radius'] ?? 16))),
            'padding' => max(0, min(80, (int) ($settings['banner_padding'] ?? 16))),
            'font_size' => max(10, min(40, (int) ($settings['banner_font_size'] ?? 15))),
            'width' => max(0, min(2000, (int) ($settings['banner_width'] ?? 0))),
            'height' => max(0, min(1000, (int) ($settings['banner_height'] ?? 0))),
        ];
    }

    /** @return list<array{title: string, text: string, badge: string, image: string|null, url: string}> */
    private function slides(array $settings): array
    {
        $slides = [];

        foreach ((array) ($settings['banner_slides'] ?? []) as $slide) {
            if (! is_array($slide)) {
                continue;
            }

            $slides[] = [
                'title' => trim((string) ($slide['title'] ?? '')),
                'text' => trim((string) ($slide['text'] ?? '')),
                'badge' => trim((string) ($slide['badge'] ?? '')),
                'image' => $this->uploadUrl((string) ($slide['image'] ?? '')),
                'url' => trim((string) ($slide['url'] ?? '')),
            ];
        }

        return $slides;
    }

    /** @return array<string, mixed> */
    private function countdown(array $settings): array
    {
        return [
            'show' => filter_var($settings['show_countdown'] ?? true, FILTER_VALIDATE_BOOLEAN),
            'style' => in_array($settings['countdown_style'] ?? '', ['boxes', 'inline', 'big'], true)
                ? (string) $settings['countdown_style']
                : 'boxes',
            'position' => $this->position($settings['countdown_position'] ?? '', 'overlay-bottom'),
            'start_position' => $this->position($settings['start_countdown_position'] ?? '', 'overlay-center'),
            'offset' => max(0, min(200, (int) ($settings['countdown_offset'] ?? 12))),
            'bg' => $this->hex($settings['countdown_bg'] ?? '', ''),
            'text_color' => $this->hex($settings['countdown_text_color'] ?? '', '#ffffff'),
            'accent_color' => $this->hex($settings['countdown_accent_color'] ?? '', '#fde047'),
            'radius' => max(0, min(60, (int) ($settings['countdown_radius'] ?? 14))),
            'size' => max(0, min(90, (int) ($settings['countdown_size'] ?? 0))),
        ];
    }

    private function position(mixed $value, string $fallback): string
    {
        $value = (string) $value;

        return array_key_exists($value, self::POSITIONS) ? $value : $fallback;
    }

    /**
     * The inline geometry for one position: flow slots only need a margin,
     * overlay slots are pinned against the slider box. Offsets are logical
     * (`inset-inline-*`) so right stays right in RTL; only the centred case
     * uses physical `left`, which is direction independent.
     */
    public static function positionStyle(string $position, int $offset): string
    {
        $gap = max(0, $offset).'px';

        return match ($position) {
            'flow-top' => 'margin-bottom:'.$gap,
            'flow-bottom' => 'margin-top:'.$gap,
            'overlay-top' => 'top:0;inset-inline:0;margin:'.$gap.' '.$gap.' 0',
            'overlay-center' => 'top:50%;left:50%;transform:translate(-50%,-50%);max-width:calc(100% - '.$gap.' - '.$gap.')',
            'overlay-bottom' => 'bottom:0;inset-inline:0;margin:0 '.$gap.' '.$gap,
            'overlay-start' => 'top:0;inset-inline-start:'.$gap.';margin-top:'.$gap.';max-width:calc(100% - '.$gap.' - '.$gap.')',
            'overlay-end' => 'top:0;inset-inline-end:'.$gap.';margin-top:'.$gap.';max-width:calc(100% - '.$gap.' - '.$gap.')',
            'overlay-bottom-start' => 'bottom:0;inset-inline-start:'.$gap.';margin-bottom:'.$gap.';max-width:calc(100% - '.$gap.' - '.$gap.')',
            'overlay-bottom-end' => 'bottom:0;inset-inline-end:'.$gap.';margin-bottom:'.$gap.';max-width:calc(100% - '.$gap.' - '.$gap.')',
            default => '',
        };
    }

    private function percent(mixed $value): float
    {
        if (! is_numeric($value)) {
            return 0.0;
        }

        return max(0.0, min(100.0, (float) $value));
    }

    private function hex(mixed $value, string $fallback): string
    {
        $value = trim((string) $value);

        return preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $value) === 1 ? strtolower($value) : $fallback;
    }

    /** همهٔ ارقام لاتین متن درصد به فارسی برمی‌گردد (UI کاملاً فارسی است). */
    private function persianDigits(string $text): string
    {
        return strtr($text, [
            '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
            '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹',
        ]);
    }

    private function moment(mixed $value): ?CarbonInterface
    {
        $text = trim((string) $value);

        if ($text === '') {
            return null;
        }

        try {
            // An ISO stamp is Gregorian and parsed directly; anything else is
            // the Jalali «YYYY/MM/DD HH:mm» the builder's picker writes.
            if (preg_match('/^\d{4}-\d{2}-\d{2}/', $text) === 1) {
                return Carbon::parse($text);
            }

            if (class_exists(\Verta::class)) {
                return \Verta::parse($text)->toCarbon();
            }

            return Carbon::parse($text);
        } catch (Throwable) {
            return null;
        }
    }

    /** Page-builder uploads are stored as paths, not site file ids. */
    private function uploadUrl(string $path): ?string
    {
        $path = trim($path);

        if ($path === '') {
            return null;
        }

        try {
            return app(AssetStorage::class)->url($path);
        } catch (Throwable) {
            return null;
        }
    }
}
