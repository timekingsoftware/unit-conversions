<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\FuelEconomy;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\FuelEconomy;

/**
 * Miles per imperial gallon: 1.609344 kilometers over 4.54609 liters.
 */
final class MilesPerGallonImperial extends FuelEconomy
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'mile-per-gallon-imperial';

    protected float|int $factor = 1.609344 / 4.54609;

    protected string $symbol = 'mpg (imp)';
}
