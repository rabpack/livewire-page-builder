<?php

namespace Elearnac\PageBuilder\Support;

/**
 * The single catalogue of social networks used by the «شبکه‌های اجتماعی»
 * element: its Persian name, its Font Awesome 5 icon, its official brand
 * colour for the light theme AND for the dark theme (every colour the element
 * ships needs a complete pair), and — where the network publishes one — the
 * web intent URL used by the share mode.
 *
 * The blueprint reads it for its option lists, the view reads it for icons,
 * brand colours and share links, and the tests read it for completeness. One
 * table, never a copy of it.
 *
 * Placeholders in a share template: {url} = the page address, {text} = the
 * share sentence. Both arrive already percent-encoded.
 */
final class SocialNetworks
{
    /**
     * @var array<string, array{
     *   label: string,
     *   icon: string,
     *   brand: string,
     *   brand_dark: string,
     *   share: string|null
     * }>
     */
    private const ALL = [
        'telegram' => ['label' => 'تلگرام', 'icon' => 'fab fa-telegram', 'brand' => '#229ED9', 'brand_dark' => '#229ED9', 'share' => 'https://t.me/share/url?url={url}&text={text}'],
        'whatsapp' => ['label' => 'واتس‌اپ', 'icon' => 'fab fa-whatsapp', 'brand' => '#25D366', 'brand_dark' => '#25D366', 'share' => 'https://wa.me/?text={text}%20{url}'],
        'twitter' => ['label' => 'توییتر', 'icon' => 'fab fa-twitter', 'brand' => '#1DA1F2', 'brand_dark' => '#38BDF8', 'share' => 'https://twitter.com/intent/tweet?url={url}&text={text}'],
        'facebook' => ['label' => 'فیسبوک', 'icon' => 'fab fa-facebook-f', 'brand' => '#1877F2', 'brand_dark' => '#3B82F6', 'share' => 'https://www.facebook.com/sharer/sharer.php?u={url}'],
        'linkedin' => ['label' => 'لینکدین', 'icon' => 'fab fa-linkedin-in', 'brand' => '#0A66C2', 'brand_dark' => '#38BDF8', 'share' => 'https://www.linkedin.com/sharing/share-offsite/?url={url}'],
        'pinterest' => ['label' => 'پینترست', 'icon' => 'fab fa-pinterest-p', 'brand' => '#E60023', 'brand_dark' => '#FB7185', 'share' => 'https://pinterest.com/pin/create/button/?url={url}&description={text}'],
        'reddit' => ['label' => 'ردیت', 'icon' => 'fab fa-reddit-alien', 'brand' => '#FF4500', 'brand_dark' => '#FB923C', 'share' => 'https://www.reddit.com/submit?url={url}&title={text}'],
        'email' => ['label' => 'ایمیل', 'icon' => 'fas fa-envelope', 'brand' => '#64748B', 'brand_dark' => '#94A3B8', 'share' => 'mailto:?subject={text}&body={url}'],
        'copy' => ['label' => 'کپی لینک', 'icon' => 'fas fa-link', 'brand' => '#334155', 'brand_dark' => '#64748B', 'share' => null],

        'instagram' => ['label' => 'اینستاگرام', 'icon' => 'fab fa-instagram', 'brand' => '#E1306C', 'brand_dark' => '#F472B6', 'share' => null],
        'youtube' => ['label' => 'یوتیوب', 'icon' => 'fab fa-youtube', 'brand' => '#FF0000', 'brand_dark' => '#F87171', 'share' => null],
        'tiktok' => ['label' => 'تیک‌تاک', 'icon' => 'fab fa-tiktok', 'brand' => '#010101', 'brand_dark' => '#FE2C55', 'share' => null],
        'github' => ['label' => 'گیت‌هاب', 'icon' => 'fab fa-github', 'brand' => '#333333', 'brand_dark' => '#F0F6FC', 'share' => null],
        'discord' => ['label' => 'دیسکورد', 'icon' => 'fab fa-discord', 'brand' => '#5865F2', 'brand_dark' => '#818CF8', 'share' => null],
        'skype' => ['label' => 'اسکایپ', 'icon' => 'fab fa-skype', 'brand' => '#00AFF0', 'brand_dark' => '#38BDF8', 'share' => null],
        'snapchat' => ['label' => 'اسنپ‌چت', 'icon' => 'fab fa-snapchat', 'brand' => '#FFFC00', 'brand_dark' => '#FDE047', 'share' => null],
        'website' => ['label' => 'وب‌سایت', 'icon' => 'fas fa-globe', 'brand' => '#0F766E', 'brand_dark' => '#2DD4BF', 'share' => null],
        'rss' => ['label' => 'خوراک RSS', 'icon' => 'fas fa-rss', 'brand' => '#F97316', 'brand_dark' => '#FDBA74', 'share' => null],
    ];

    /** Networks offered by the share mode (only those with a public intent). */
    private const SHAREABLE = ['telegram', 'whatsapp', 'twitter', 'facebook', 'linkedin', 'pinterest', 'reddit', 'email', 'copy'];

    /** What a fresh share element ticks by default. */
    private const DEFAULT_SHARE = ['telegram', 'whatsapp', 'twitter', 'facebook'];

    /** The two rows a fresh links element starts with. */
    private const DEFAULT_LINKS = [
        ['platform' => 'instagram', 'url' => 'https://instagram.com/', 'label' => '', 'icon' => ''],
        ['platform' => 'telegram', 'url' => 'https://t.me/', 'label' => '', 'icon' => ''],
    ];

    /** @return array<string, string> key => Persian name (every network) */
    public static function options(): array
    {
        $options = [];
        foreach (self::ALL as $key => $network) {
            $options[$key] = $network['label'];
        }

        return $options;
    }

    /** @return array<string, string> key => Persian name (share mode only) */
    public static function shareOptions(): array
    {
        $options = [];
        foreach (self::SHAREABLE as $key) {
            $options[$key] = self::ALL[$key]['label'];
        }

        return $options;
    }

    /** @return array<string, string> key => Persian name (link mode only) */
    public static function linkOptions(): array
    {
        // A profile link exists for every network that has a page — including
        // the ones the share mode also offers. Only «کپی لینک» is an action,
        // never a destination, so it is the one that stays out.
        return array_diff_key(self::options(), ['copy' => true]);
    }

    /** @return list<string> */
    public static function defaultShare(): array
    {
        return self::DEFAULT_SHARE;
    }

    /** @return list<array{platform: string, url: string, label: string, icon: string}> */
    public static function defaultLinks(): array
    {
        return self::DEFAULT_LINKS;
    }

    public static function label(string $key): string
    {
        return self::ALL[$key]['label'] ?? $key;
    }

    public static function icon(string $key): string
    {
        return self::ALL[$key]['icon'] ?? 'fas fa-globe';
    }

    /** Official brand colour of the network, resolved for the active theme. */
    public static function brand(string $key, bool $dark = false): string
    {
        $network = self::ALL[$key] ?? null;
        if ($network === null) {
            return $dark ? '#64748B' : '#334155';
        }

        return $dark ? $network['brand_dark'] : $network['brand'];
    }

    /**
     * The share intent for a network, or null when the network has none
     * (and the element must fall back to a plain link / the copy action).
     */
    public static function shareUrl(string $key, string $url, string $text): ?string
    {
        $template = self::ALL[$key]['share'] ?? null;
        if ($template === null) {
            return null;
        }

        return str_replace(
            ['{url}', '{text}'],
            [rawurlencode($url), rawurlencode($text)],
            $template
        );
    }

    public static function supportsShare(string $key): bool
    {
        return in_array($key, self::SHAREABLE, true);
    }

    public static function isCopy(string $key): bool
    {
        return $key === 'copy';
    }
}
