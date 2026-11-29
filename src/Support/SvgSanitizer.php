<?php

namespace Elearnac\PageBuilder\Support;

use DOMDocument;
use DOMElement;
use DOMText;

/**
 * Allows a small, static subset of SVG and removes every active or remote
 * construct before the markup reaches the page.
 */
final class SvgSanitizer
{
    private const MAX_LENGTH = 50000;

    private const SVG_NAMESPACE = 'http://www.w3.org/2000/svg';

    private const XLINK_NAMESPACE = 'http://www.w3.org/1999/xlink';

    private const ALLOWED_ELEMENTS = [
        'svg', 'g', 'path', 'circle', 'rect', 'line', 'polyline', 'polygon',
        'ellipse', 'defs', 'lineargradient', 'radialgradient', 'stop', 'clippath',
        'mask', 'symbol', 'use', 'title', 'desc', 'pattern',
    ];

    private const ALLOWED_ATTRIBUTES = [
        'viewbox', 'xmlns', 'xmlns:xlink', 'width', 'height', 'fill', 'fill-opacity',
        'fill-rule', 'stroke', 'stroke-width', 'stroke-linecap', 'stroke-linejoin',
        'stroke-opacity', 'stroke-dasharray', 'stroke-dashoffset', 'd', 'points',
        'cx', 'cy', 'r', 'rx', 'ry', 'x', 'y', 'x1', 'y1', 'x2', 'y2', 'transform',
        'opacity', 'id', 'class', 'clip-path', 'clip-rule', 'mask', 'offset',
        'stop-color', 'stop-opacity', 'gradientunits', 'gradienttransform',
        'preserveaspectratio', 'role', 'aria-hidden', 'aria-label', 'focusable',
        'href', 'xlink:href', 'marker-start', 'marker-mid', 'marker-end',
    ];

    private const PAINT_ATTRIBUTES = [
        'fill', 'stroke', 'filter', 'clip-path', 'mask', 'marker-start',
        'marker-mid', 'marker-end',
    ];

    public function sanitize(mixed $value): string
    {
        $svg = trim((string) $value);

        if ($svg === '' || strlen($svg) > self::MAX_LENGTH || preg_match('/<!(DOCTYPE|ENTITY)/i', $svg)) {
            return '';
        }

        $document = new DOMDocument();
        $previous = libxml_use_internal_errors(true);

        try {
            $loaded = $document->loadXML($svg, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }

        $root = $document->documentElement;
        if (! $loaded || ! $root instanceof DOMElement || strtolower($root->localName) !== 'svg') {
            return '';
        }

        $this->cleanElement($root);
        $this->finalizeRoot($root);

        return $document->saveXML($root) ?: '';
    }

    private function cleanElement(DOMElement $element): void
    {
        if (! in_array(strtolower($element->localName), self::ALLOWED_ELEMENTS, true)) {
            $element->parentNode?->removeChild($element);

            return;
        }

        $this->cleanAttributes($element);

        foreach (iterator_to_array($element->childNodes) as $child) {
            if ($child instanceof DOMElement) {
                $this->cleanElement($child);
            } elseif (! $child instanceof DOMText) {
                $element->removeChild($child);
            }
        }
    }

    private function cleanAttributes(DOMElement $element): void
    {
        foreach (iterator_to_array($element->attributes) as $attribute) {
            $name = strtolower($attribute->nodeName);
            $value = trim($attribute->nodeValue);

            if (str_starts_with($name, 'on') || ! in_array($name, self::ALLOWED_ATTRIBUTES, true)) {
                $element->removeAttributeNode($attribute);
                continue;
            }

            if ($this->isUnsafeValue($name, $value)) {
                $element->removeAttributeNode($attribute);
            }
        }
    }

    private function isUnsafeValue(string $name, string $value): bool
    {
        if (in_array($name, ['href', 'xlink:href'], true)) {
            return ! str_starts_with($value, '#');
        }

        if ($name === 'xmlns') {
            return $value !== self::SVG_NAMESPACE;
        }

        if ($name === 'xmlns:xlink') {
            return $value !== self::XLINK_NAMESPACE;
        }

        if (in_array($name, self::PAINT_ATTRIBUTES, true)) {
            return preg_match('/(url\(\s*[\'"]?(?!#)|javascript:|expression\s*\()/i', $value) === 1;
        }

        if (in_array($name, ['id', 'class'], true)) {
            return preg_match('/^[a-z0-9_\-\s]+$/i', $value) !== 1;
        }

        return false;
    }

    private function finalizeRoot(DOMElement $root): void
    {
        $width = $root->getAttribute('width');
        $height = $root->getAttribute('height');

        if (! $root->hasAttribute('viewBox') && is_numeric($width) && is_numeric($height)) {
            $root->setAttribute('viewBox', '0 0 '.$width.' '.$height);
        }

        $root->setAttribute('width', '100%');
        $root->setAttribute('height', '100%');

        if (! $root->hasAttribute('preserveAspectRatio')) {
            $root->setAttribute('preserveAspectRatio', 'xMidYMid meet');
        }

        $root->setAttribute('focusable', 'false');
        $root->setAttribute('aria-hidden', 'true');
    }
}
