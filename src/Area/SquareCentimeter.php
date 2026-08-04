<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Area;

use TimeKing\UnitConversions\Area;
use TimeKing\UnitConversions\Concerns\SymmetricalUnit;

final class SquareCentimeter extends Area
{
    use SymmetricalUnit;

    protected float|int $factor = 1E-4;

    protected string $symbol = 'cm2';
}
