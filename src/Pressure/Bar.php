<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Pressure;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Pressure;

final class Bar extends Pressure
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'bar';

    protected float|int $factor = 1E5;

    protected string $symbol = 'bar';
}
