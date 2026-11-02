<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Area;

use TimeKing\UnitConversions\Area;
use TimeKing\UnitConversions\Concerns\SymmetricalUnit;

final class SquareMillimeter extends Area
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'square-millimeter';

    protected float|int $factor = 1E-6;

    protected string $symbol = 'mm2';

    protected int $precision = 0;
}
