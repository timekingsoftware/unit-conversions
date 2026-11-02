<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Volume;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Volume;

/**
 * The imperial gallon, defined as exactly 4.54609 liters. Not the US liquid gallon of 3.785411784 liters.
 */
final class Gallon extends Volume
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'gallon-imperial';

    protected float|int $factor = 0.00454609;

    protected string $symbol = 'gal';
}
