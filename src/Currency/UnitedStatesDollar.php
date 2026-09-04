<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Currency;

use TimeKing\UnitConversions\Concerns\BaseUnit;
use TimeKing\UnitConversions\Currency;

/**
 * The family base unit. Every rate is fetched relative to the dollar, so it needs none of its own.
 */
final class UnitedStatesDollar extends Currency
{
    use BaseUnit;

    protected string $symbol = 'USD';
}
