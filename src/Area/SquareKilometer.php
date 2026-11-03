<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Area;

use TimeKing\UnitConversions\Area;
use TimeKing\UnitConversions\Concerns\SymmetricalUnit;

final class SquareKilometer extends Area
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'square-kilometer';

    protected float|int $factor = 1E6;

    protected string $symbol = 'km2';
}
