<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Pressure;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Pressure;

/**
 * Exactly equal to a hectopascal, and the unit weather reports outside aviation still use.
 */
final class Millibar extends Pressure
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'millibar';

    protected float|int $factor = 100;

    protected string $symbol = 'mbar';
}
