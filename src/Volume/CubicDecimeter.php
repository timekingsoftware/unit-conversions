<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Volume;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Volume;

final class CubicDecimeter extends Volume
{
    use SymmetricalUnit;

    protected float|int $factor = 1E-3;

    protected string $symbol = 'dm3';
}
