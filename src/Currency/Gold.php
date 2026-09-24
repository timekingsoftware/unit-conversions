<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Currency;

use TimeKing\UnitConversions\Currency;

/**
 * One troy ounce of gold (31.1034768 g), the amount ISO 4217's XAU stands for.
 */
final class Gold extends Currency
{
    protected string $symbol = 'XAU';

    protected int $precision = 4;

    protected bool $pricedInDollars = true;
}
