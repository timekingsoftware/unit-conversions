<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Currency;

use TimeKing\UnitConversions\Currency;

/**
 * One troy ounce of palladium (31.1034768 g), the amount ISO 4217's XPD stands for.
 */
final class Palladium extends Currency
{
    protected string $symbol = 'XPD';

    protected int $precision = 4;

    protected bool $pricedInDollars = true;
}
