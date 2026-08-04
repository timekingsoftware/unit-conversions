<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Time;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Time;

final class Hour extends Time
{
    use SymmetricalUnit;

    protected float|int $factor = 3600;

    protected string $symbol = 'h';
}
