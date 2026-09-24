<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Currency;

use TimeKing\UnitConversions\Currency;

/**
 * One troy ounce of platinum (31.1034768 g), the amount ISO 4217's XPT stands for.
 */
final class Platinum extends Currency
{
    protected string $symbol = 'XPT';

    protected int $precision = 4;

    protected bool $pricedInDollars = true;
}
