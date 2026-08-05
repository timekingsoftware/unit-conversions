<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Pressure;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Pressure;

final class Megapascal extends Pressure
{
    use SymmetricalUnit;

    protected float|int $factor = 1E6;

    protected string $symbol = 'MPa';
}
