<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Currency;

use TimeKing\UnitConversions\Currency;

/**
 * Days before 1995-01-03 are quoted in old złoty, ten thousand of which made one new złoty.
 */
final class PolishZloty extends Currency
{
    protected string $symbol = 'PLN';
}
