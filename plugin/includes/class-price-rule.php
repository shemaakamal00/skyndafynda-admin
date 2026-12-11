<?php

namespace SkyndaFynda;

use InvalidArgumentException;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Räknar ut ett nytt pris utan att gå under lägsta pris.
 */

class PriceRule
{
    // Typer av regler
    public const TYPE_PERCENT = 'percent';
    public const TYPE_AMOUNT = 'amount';

    // Möjliga utfall för ett plagg
    public const RESULT_LOWERED  = 'lowered';
    public const RESULT_CLAMPED  = 'clamped';
    public const RESULT_AT_FLOOR = 'at_floor';
    public const RESULT_NO_FLOOR = 'no_floor';

    private string $type;
    private float $value;

    public function __construct(string $type, float $value)
    {
        if (!in_array($type, [self::TYPE_PERCENT, self::TYPE_AMOUNT], true)) {
            throw new InvalidArgumentException('Okänd typ av sänkning.');
        }

        if ($value <= 0) {
            throw new InvalidArgumentException(('Sänkningen måste vara större än 0.'));
        }

        if ($type === self::TYPE_PERCENT && $value >= 100) {
            throw new InvalidArgumentException(('Procent måste vara under 100.'));
        }

        $this->type = $type;
        $this->value = $value;
    }

    public function apply(float $price, ?float $floor): array
    {
        if ($floor === null) {
            return ['result' => self::RESULT_NO_FLOOR, 'new_price' => null];
        }

        if ($price <= $floor) {
            return ['result' => self::RESULT_AT_FLOOR, 'new_price' => null];
        }

        $new_price = $this->type === self::TYPE_PERCENT
            ? $price * (1 - $this->value / 100)
            : $price - $this->value;

        $new_price = (float) round($new_price);

        if ($new_price <= $floor) {
            return ['result' => self::RESULT_CLAMPED, 'new_price' => $floor];
        }

        return ['result' => self::RESULT_LOWERED, 'new_price' => $new_price];
    }

    public function describe(): string
    {
        $unit = $this->type === self::TYPE_PERCENT ? '%' : 'kr';
        return (string) $this->value . ' ' . $unit;
    }

    public function type(): string
    {
        return $this->type;
    }

    public function value(): float
    {
        return $this->value;
    }

    // Texten som visas för utfallen
    public static function result_label(string $result): string
    {
        $labels = [
            self::RESULT_LOWERED => 'Sänks',
            self::RESULT_CLAMPED => 'Sänks till lägsta pris',
            self::RESULT_AT_FLOOR => 'Hoppas över – ligger redan på lägsta pris',
            self::RESULT_NO_FLOOR => 'Hoppas över – saknar lägsta pris',
        ];

        return $labels[$result] ?? $result;
    }
}
