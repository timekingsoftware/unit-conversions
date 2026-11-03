<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Area;

use TimeKing\UnitConversions\Area;
use TimeKing\UnitConversions\Concerns\SymmetricalUnit;

final class SquareFoot extends Area
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'square-foot';

    protected float|int $factor = 0.09290304;

    protected string $symbol = 'ft2';
}
