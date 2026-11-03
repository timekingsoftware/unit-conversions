<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Pressure;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Pressure;

final class Kilopascal extends Pressure
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'kilopascal';

    protected float|int $factor = 1E3;

    protected string $symbol = 'kPa';
}
