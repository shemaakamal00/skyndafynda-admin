<?php

namespace SkyndaFynda;

use DateTimeImmutable;
use WC_Product;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Läser SkyndaFyndas egna uppgifter från en produkt.
 * Meta nycklarna finns bara här, för att det enkelt ska gå att ändra.
 */

class ProductData
{
    public const INTAKTE_DATE = '_sf_intake_date';
    public const FLOOR_PRICE = '_sf_floor_price';

    public static function intake_date(WC_Product $product): ?string
    {
        $date = $product->get_meta(self::INTAKTE_DATE);
        return $date !== '' ? $date : null;
    }

    public static function floor_price(WC_Product $product): ?float
    {
        $floor = $product->get_meta(self::FLOOR_PRICE);
        return $floor !== '' ? (float) $floor : null;
    }

    public static function days_since_intake(WC_Product $product): ?int
    {
        $date = self::intake_date($product);

        if ($date === null) {
            return null;
        }

        $intake = new DateTimeImmutable($date, wp_timezone());
        $today  = new DateTimeImmutable('today', wp_timezone());

        return $intake->diff($today)->days;
    }
}
