<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Area;

use TimeKing\UnitConversions\Area;
use TimeKing\UnitConversions\Concerns\SymmetricalUnit;

final class SquareYard extends Area
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'square-yard';

    protected float|int $factor = 0.83612736;

    protected string $symbol = 'yd2';
}
