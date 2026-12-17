<?php

define('ABSPATH', __DIR__);
require __DIR__ . '/../plugin/includes/class-price-rule.php';

use SkyndaFynda\PriceRule;

function check(string $name, $actual, $expected): void
{
    if ($actual === $expected) {
        echo "GODKÄNT $name" . PHP_EOL;
    } else {
        echo "Icke godkänt $name - fick " . var_export($actual, true) . ', väntade ' . var_export($expected, true) . PHP_EOL;
    }
}

$twenty = new PriceRule(PriceRule::TYPE_PERCENT, 20);

// Kånken 449 kr, lägsta 299 -> 359 kr
$r = $twenty->apply(449, 299);
check('Vanlig sänkning ger rätt utfall', $r['result'], PriceRule::RESULT_LOWERED);
check('Vanlig sänkning ger 359 kr', $r['new_price'], 359.0);

// Weekday 349 kr, lägsta 299 -> ändrar till 279 men stannar på 299
$r = $twenty->apply(349, 299); 
check('Stannar på lägsta pris', $r['result'], PriceRule::RESULT_CLAMPED);
check('Nya priset blir lägsta pris', $r['new_price'], 299.0);

// Mössan: saknar lägsta pris
$r = $twenty->apply(99, null);
check('Saknas lägsta pris, hoppar över', $r['result'], PriceRule::RESULT_NO_FLOOR);

// Nudie: har redan lägst pris
$r = $twenty->apply(449, 449);
check('Redan på lägsta pris, hoppar över', $r['result'], PriceRule::RESULT_AT_FLOOR);

// COS 249 kr, lägsta 129, sänker med 100 kr som blir 149 kr
$hundred = new PriceRule(PriceRule::TYPE_AMOUNT, 100);
$r = $hundred->apply(249, 129);
check('Sänkning i kronor ger 149 kr', $r['new_price'], 149.0);

// Ogiltiga regler stoppas
try {
    new PriceRule(PriceRule::TYPE_PERCENT, -20);
    check('Negativ procent stoppas', false, true);
} catch (InvalidArgumentException $e) {
    check('Negativ procent stoppas', true, true);
}