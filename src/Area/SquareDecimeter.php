<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Area;

use TimeKing\UnitConversions\Area;
use TimeKing\UnitConversions\Concerns\SymmetricalUnit;

final class SquareDecimeter extends Area
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'square-decimeter';

    protected float|int $factor = 1E-2;

    protected string $symbol = 'dm2';
}
