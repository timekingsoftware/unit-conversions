<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Temperature;

use TimeKing\UnitConversions\Temperature;

final class Fahrenheit extends Temperature
{
    protected const string CLDR_UNIT = 'fahrenheit';

    protected string $symbol = '°F';

    // -----------------

    protected function toBaseValue(float|int $value): float
    {
        return ($value - 32) * (5 / 9) + 273.15;
    }

    protected function fromBaseValue(float|int $value): float
    {
        return ($value - 273.15) * (9 / 5) + 32;
    }
}
