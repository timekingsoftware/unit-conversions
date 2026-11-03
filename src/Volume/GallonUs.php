<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Volume;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Volume;

/**
 * The US liquid gallon, defined as exactly 3.785411784 liters. The imperial gallon is Gallon.
 */
final class GallonUs extends Volume
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'gallon';

    protected float|int $factor = 3.785411784E-3;

    protected string $symbol = 'US gal';
}
