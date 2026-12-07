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
    /** HTML elements that never have a closing tag. */
    private const VOID_TAGS = ['area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'param', 'source', 'track', 'wbr'];

    /** Elements whose content is plain text until their own closing tag. */
    private const RAW_TEXT_TAGS = ['script', 'style', 'textarea', 'title'];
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

    /**
     * Balance → strip → balance: an unclosed <script> must first be completed
     * so cleanHtml can remove it, and removing it can leave a stray closer
     * behind, which the second pass drops.
     */
    public function sanitizeHtml(string $html): string
    {
        return $this->balanceHtml($this->cleanHtml($this->balanceHtml($html)));
    }

    /**
     * Make the fragment structurally safe to inline inside the block's own
     * wrapper: an unterminated `<div` would otherwise consume the `>` of the
     * block's closing tag (and the morph comments around it), which breaks
     * Livewire's pairing and crashes the builder. Stray closers are dropped,
     * comments are removed (a typed morph marker would break pairing too)
     * and every tag still open at the end is closed. Runs BEFORE cleanHtml()
     * so an unclosed <script> is completed and then stripped.
     */
    public function balanceHtml(string $html): string
    {
        if (trim($html) === '') {
            return $html;
        }

        $result = '';
        $stack = [];
        $offset = 0;
        $length = strlen($html);

        while ($offset < $length) {
            $next = strpos($html, '<', $offset);

            if ($next === false) {
                $result .= substr($html, $offset);

                break;
            }

            $result .= substr($html, $offset, $next - $offset);
            $offset = $this->consumeTag($html, $next, $result, $stack);
        }

        while ($stack !== []) {
            $result .= '</'.array_pop($stack).'>';
        }

        return $result;
    }

    /** Parse the tag starting at `$at` into `$result`, returning the offset after it. */
    private function consumeTag(string $html, int $at, string &$result, array &$stack): int
    {
        // Comments are dropped: a typed `<!--[if BLOCK]…` would break Livewire's
        // morph pairing, and an unterminated one would swallow the whole page.
        if (substr($html, $at, 4) === '<!--') {
            $end = strpos($html, '-->', $at + 4);

            if ($end === false) {
                $result .= '&lt;';

                return $at + 1;
            }

            return $end + 3;
        }

        if (preg_match('/^<(\/?)([a-zA-Z][a-zA-Z0-9:._-]*)/', substr($html, $at, 128), $match) !== 1) {
            // Not a tag (`<3`, `< div`, `<!doctype…`): keep it as visible text
            // so it can never consume the block's own closing `>`.
            $result .= '&lt;';

            return $at + 1;
        }

        $end = $this->findTagEnd($html, $at);

        if ($end === false) {
            $result .= '&lt;';

            return $at + 1;
        }

        $closing = $match[1] === '/';
        $name = strtolower($match[2]);
        $tag = substr($html, $at, $end + 1 - $at);

        if ($closing) {
            // A closer with no matching opener inside the fragment would close
            // the block's own wrapper — drop it instead of emitting it.
            if ($this->popTo($name, $stack)) {
                $result .= $tag;
            }

            return $end + 1;
        }

        $result .= $tag;

        if (in_array($name, self::VOID_TAGS, true)) {
            return $end + 1;
        }

        if (in_array($name, self::RAW_TEXT_TAGS, true)) {
            return $this->consumeRawText($html, $end + 1, $name, $result, $stack);
        }

        $stack[] = $name;

        return $end + 1;
    }

    /**
     * Copy a raw-text element's content (`<style>…`) verbatim up to its own
     * close tag; when it never closes, the rest becomes content and the tag is
     * closed at the very end of the fragment.
     */
    private function consumeRawText(string $html, int $from, string $name, string &$result, array &$stack): int
    {
        $close = $this->findCloseTag($html, $name, $from);

        if ($close === null) {
            $result .= substr($html, $from);
            $stack[] = $name;

            return strlen($html);
        }

        $result .= substr($html, $from, $close - $from);

        return $close;
    }

    /** Offset just past `</name…>`, or null when the raw element never closes. */
    private function findCloseTag(string $html, string $name, int $from): ?int
    {
        $needle = '</'.$name;
        $search = $from;

        while (true) {
            $pos = stripos($html, $needle, $search);

            if ($pos === false) {
                return null;
            }

            $after = $pos + strlen($needle);

            if (! isset($html[$after])) {
                return null;
            }

            if ($html[$after] === '>') {
                return $after + 1;
            }

            if (ctype_space($html[$after])) {
                $gt = strpos($html, '>', $after);

                if ($gt !== false) {
                    return $gt + 1;
                }

                return null;
            }

            // `</stylex` is not a close tag — keep looking.
            $search = $pos + 1;
        }
    }

    /** Remove `$name` and everything nested above it; false when not open. */
    private function popTo(string $name, array &$stack): bool
    {
        for ($i = count($stack) - 1; $i >= 0; $i--) {
            if ($stack[$i] === $name) {
                array_splice($stack, $i);

                return true;
            }
        }

        return false;
    }

    /**
     * Position of the `>` that ends the tag opened at `$at`, skipping `>`
     * inside quoted attribute values (the same rule the browser applies);
     * false when the tag never terminates inside the fragment.
     */
    private function findTagEnd(string $html, int $at): int|false
    {
        $quote = null;
        $length = strlen($html);

        for ($i = $at + 1; $i < $length; $i++) {
            $char = $html[$i];

            if ($quote !== null) {
                if ($char === $quote) {
                    $quote = null;
                }

                continue;
            }

            if ($char === '"' || $char === "'") {
                $quote = $char;

                continue;
            }

            // A `<` while an attribute is still open means the tag is broken
            // beyond repair (unclosed quote) — treat it as unterminated.
            if ($char === '<') {
                return false;
            }

            if ($char === '>') {
                return $i;
            }
        }

        return false;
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
