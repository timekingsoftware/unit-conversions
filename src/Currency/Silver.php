<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Currency;

use TimeKing\UnitConversions\Currency;

/**
 * One troy ounce of silver (31.1034768 g), the amount ISO 4217's XAG stands for.
 */
final class Silver extends Currency
{
    protected string $symbol = 'XAG';

    protected int $precision = 4;

    protected bool $pricedInDollars = true;
}
