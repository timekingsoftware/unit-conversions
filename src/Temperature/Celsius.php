<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Temperature;

use TimeKing\UnitConversions\Temperature;

final class Celsius extends Temperature
{
    protected const string CLDR_UNIT = 'celsius';

    protected string $symbol = '°C';

    // -----------------

    protected function toBaseValue(float|int $value): float
    {
        return $value + 273.15;
    }

    protected function fromBaseValue(float|int $value): float
    {
        return $value - 273.15;
    }
}
