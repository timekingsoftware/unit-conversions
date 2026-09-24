<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Currency;

use TimeKing\UnitConversions\Currency;

/**
 * The won has no minor unit, so amounts are whole.
 */
final class SouthKoreanWon extends Currency
{
    protected string $symbol = 'KRW';

    protected int $precision = 0;
}
