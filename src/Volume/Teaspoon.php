<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Volume;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Volume;

/**
 * The US customary teaspoon of a third of a US tablespoon. Not the 5 ml metric teaspoon.
 */
final class Teaspoon extends Volume
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'teaspoon';

    protected float|int $factor = 4.92892159375E-6;

    protected string $symbol = 'tsp';
}
