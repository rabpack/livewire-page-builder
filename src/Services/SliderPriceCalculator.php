<?php

namespace Elearnac\PageBuilder\Services;

final class SliderPriceCalculator
{
    public function calculate(array $raw, array $config): array
    {
        $price = $this->numericValue($raw, $config['price_field'] ?? 'price');
        $discount = $this->numericValue($raw, $config['discount_field'] ?? 'discount') ?? 0.0;
        $discount = max(0.0, $discount);

        if ($price === null) {
            return $this->result(null, null, false);
        }

        $type = $config['discount_type'] ?? 'amount';
        $representation = $config['price_representation'] ?? 'base';

        if ($discount == 0.0) {
            return $this->result($price, max(0.0, $price), true);
        }

        if ($representation === 'final') {
            return $this->fromFinalPrice($price, $discount, $type);
        }

        $original = $price;
        $final = $type === 'percent'
            ? $price * (1 - min(100.0, $discount) / 100)
            : $price - $discount;

        return $this->result($original, max(0.0, $final), true);
    }

    /**
     * «اسلایدر ویژه» takes the price this calculator produced and drops it by
     * the slider's own discount percent, keeping the pre-discount figure as
     * the struck-through original so the badge shows the total saving.
     *
     * @param  array{final: ?float, original: ?float, discount_amount: ?float,
     *     discount_percent: ?float, is_free: bool}  $prices
     * @return array{final: ?float, original: ?float, discount_amount: ?float,
     *     discount_percent: ?float, is_free: bool}
     */
    public function applyPromotion(array $prices, float $percent): array
    {
        if ($percent <= 0.0 || $prices['final'] === null) {
            return $prices;
        }

        $original = $prices['original'] ?? $prices['final'];
        $final = round($prices['final'] * (1 - min(100.0, $percent) / 100), 2);

        return [
            'final' => $final,
            'original' => $original,
            'discount_amount' => round($original - $final, 2),
            'discount_percent' => $this->discountPercent($original, $final),
            'is_free' => $final === 0.0,
        ];
    }

    private function fromFinalPrice(float $price, float $discount, string $type): array
    {
        $final = max(0.0, $price);

        if ($type === 'percent') {
            if ($discount == 100.0) {
                return $this->result(null, $final, true);
            }

            $original = $discount > 0.0 && $discount < 100.0
                ? $price / (1 - $discount / 100)
                : $price;

            return $this->result($original, $final, true);
        }

        return $this->result($price + $discount, $final, true);
    }

    private function result(?float $original, ?float $final, bool $hasPrice): array
    {
        $original = $original === null ? null : round($original, 2);
        $final = $final === null ? null : round(max(0.0, $final), 2);
        $amount = $original === null || $final === null ? null : round($original - $final, 2);
        $percent = $this->discountPercent($original, $final);

        return [
            'final' => $final,
            'original' => $original,
            'discount_amount' => $amount,
            'discount_percent' => $percent,
            'is_free' => $hasPrice && $final === 0.0,
        ];
    }

    private function discountPercent(?float $original, ?float $final): ?float
    {
        if ($original === null || $final === null) {
            return null;
        }
        if ($original <= 0.0) {
            return 0.0;
        }

        return round(($original - $final) / $original * 100, 2);
    }

    private function numericValue(array $raw, mixed $field): ?float
    {
        if (! is_string($field) || $field === '' || ! array_key_exists($field, $raw)) {
            return null;
        }
        if (! is_numeric($raw[$field]) || ! is_finite((float) $raw[$field])) {
            return null;
        }

        return (float) $raw[$field];
    }
}
