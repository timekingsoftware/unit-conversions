<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Volume;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Volume;

/**
 * The US customary cup of 8 US fluid ounces. Not the 240 ml US legal cup, nor the 250 ml metric cup.
 */
final class Cup extends Volume
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'cup';

    protected float|int $factor = 2.365882365E-4;

    protected string $symbol = 'cup';
}
