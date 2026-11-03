<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Area;

use TimeKing\UnitConversions\Area;
use TimeKing\UnitConversions\Concerns\SymmetricalUnit;

final class SquareInch extends Area
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'square-inch';

    protected float|int $factor = 0.00064516;

    protected string $symbol = 'in2';
}
