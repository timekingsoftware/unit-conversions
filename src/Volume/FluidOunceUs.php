<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Volume;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Volume;

/**
 * The US liquid fluid ounce, a 128th of a US liquid gallon.
 */
final class FluidOunceUs extends Volume
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'fluid-ounce';

    protected float|int $factor = 2.95735295625E-5;

    protected string $symbol = 'US fl oz';
}
