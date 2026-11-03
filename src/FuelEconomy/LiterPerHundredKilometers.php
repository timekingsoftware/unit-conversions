<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\FuelEconomy;

use TimeKing\UnitConversions\FuelEconomy;

/**
 * Consumption is the reciprocal of economy, so zero maps to infinity in both directions.
 */
final class LiterPerHundredKilometers extends FuelEconomy
{
    protected const string CLDR_UNIT = 'liter-per-100-kilometer';

    protected string $symbol = 'l/100km';

    // -----------------

    protected function toBaseValue(float|int $value): float
    {
        return (float) $value === 0.0 ? INF : 100 / $value;
    }

    protected function fromBaseValue(float|int $value): float
    {
        return (float) $value === 0.0 ? INF : 100 / $value;
    }
}
