<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\FuelEconomy;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\FuelEconomy;

/**
 * Miles per US liquid gallon: 1.609344 kilometers over 3.785411784 liters.
 */
final class MilesPerGallon extends FuelEconomy
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'mile-per-gallon';

    protected float|int $factor = 1.609344 / 3.785411784;

    protected string $symbol = 'mpg';
}
