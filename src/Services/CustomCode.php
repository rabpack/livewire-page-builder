<?php

namespace Elearnac\PageBuilder\Services;

/**
 * The «کد سفارشی» element: what the owner types must never leak past its own
 * block. CSS is prefixed with the block's scope class so one element's styles
 * cannot restyle the page, and plain JavaScript is stripped from the HTML —
 * interactivity belongs to Alpine.
 */
final class CustomCode
{
    /**
     * Prefix every top-level selector with `.scope`, recursing into
     * @media/@supports/@layer blocks and leaving @keyframes/@font-face alone.
     */
    public function scopeCss(string $css, string $scope): string
    {
        $css = trim($css);

        if ($css === '') {
            return '';
        }

        $css = preg_replace('!/\*.*?\*/!s', '', $css) ?? $css;

        return $this->scopeRules($css, '.'.$scope);
    }

    /**
     * Remove everything that would run plain JavaScript; Alpine directives
     * (`x-*`, `@click`) are attributes, never `on*` handlers, so they survive.
     */
    public function cleanHtml(string $html): string
    {
        $html = preg_replace('#<script\b[^>]*>.*?</script>#is', '', $html) ?? $html;

        return preg_replace('/\son[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html) ?? $html;
    }

    /** Walk a rule body, scoping each `prelude { … }` chunk it contains. */
    private function scopeRules(string $body, string $prefix): string
    {
        $result = '';
        $offset = 0;
        $length = strlen($body);

        while ($offset < $length) {
            $open = strpos($body, '{', $offset);

            if ($open === false) {
                break;
            }

            $prelude = trim(substr($body, $offset, $open - $offset));
            [$inner, $next] = $this->readBlock($body, $open);
            $result .= $this->scopeRule($prelude, $inner, $prefix);
            $offset = $next;
        }

        return $result;
    }

    /** @return array{string, int} the block's inner CSS and the offset after `}` */
    private function readBlock(string $body, int $open): array
    {
        $depth = 1;
        $i = $open + 1;
        $length = strlen($body);

        while ($i < $length && $depth > 0) {
            if ($body[$i] === '{') {
                $depth++;
            } elseif ($body[$i] === '}') {
                $depth--;
            }
            $i++;
        }

        return [substr($body, $open + 1, max(0, $i - $open - 2)), $i];
    }

    private function scopeRule(string $prelude, string $inner, string $prefix): string
    {
        if ($prelude === '') {
            return '';
        }

        if ($prelude[0] === '@') {
            return $this->scopeAtRule($prelude, $inner, $prefix);
        }

        $selectors = array_map(
            fn (string $selector): string => $this->prefixSelector($selector, $prefix),
            explode(',', $prelude)
        );

        return implode(', ', $selectors).'{'.$inner.'}';
    }

    private function scopeAtRule(string $prelude, string $inner, string $prefix): string
    {
        $name = strtolower(strtok($prelude, " \t(") ?: $prelude);

        if (in_array($name, ['@keyframes', '@-webkit-keyframes', '@font-face', '@page', '@charset', '@import', '@namespace'], true)) {
            return $prelude.'{'.$inner.'}';
        }

        // Conditional blocks (@media, @supports, @layer, @container) recurse so
        // the rules inside them are scoped too.
        if (str_contains($inner, '{')) {
            return $prelude.'{'.$this->scopeRules($inner, $prefix).'}';
        }

        return $prelude.'{'.$inner.'}';
    }

    private function prefixSelector(string $selector, string $prefix): string
    {
        $selector = trim($selector);

        if ($selector === '') {
            return $prefix;
        }

        // `body`, `html` and `:root` are the page itself — the scope replaces
        // them so a reset inside the element can never restyle the document.
        if (preg_match('/^(:root|html|body)\b/i', $selector) === 1) {
            return (string) preg_replace('/^(:root|html|body)/i', $prefix, $selector, 1);
        }

        return $prefix.' '.$selector;
    }
}
