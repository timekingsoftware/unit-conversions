<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Currency;

use TimeKing\UnitConversions\Currency;

/**
 * The króna has no minor unit, so amounts are whole. Days before 1981-01-02 are quoted in old
 * krónur, a hundred of which made one new króna.
 */
final class IcelandicKrona extends Currency
{
    protected string $symbol = 'ISK';

    protected int $precision = 0;
}
