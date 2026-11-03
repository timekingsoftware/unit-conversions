<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Volume;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Volume;

/**
 * The imperial fluid ounce, a 160th of an imperial gallon. Not the US fluid ounce.
 */
final class FluidOunce extends Volume
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'fluid-ounce-imperial';

    protected float|int $factor = 2.84130625E-5;

    protected string $symbol = 'fl oz';
}
