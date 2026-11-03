<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Pressure;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Pressure;

/**
 * The standard atmosphere, defined as exactly 101325 Pa.
 */
final class Atmosphere extends Pressure
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'atmosphere';

    protected float|int $factor = 101325;

    protected string $symbol = 'atm';
}
