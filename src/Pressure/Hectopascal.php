<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Pressure;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Pressure;

final class Hectopascal extends Pressure
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'hectopascal';

    protected float|int $factor = 100;

    protected string $symbol = 'hPa';
}
