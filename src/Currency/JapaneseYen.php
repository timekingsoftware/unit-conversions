<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Currency;

use TimeKing\UnitConversions\Currency;

/**
 * The yen has no minor unit, so amounts are whole.
 */
final class JapaneseYen extends Currency
{
    protected string $symbol = 'JPY';

    protected int $precision = 0;
}
