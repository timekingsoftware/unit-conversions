<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Time;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Time;

final class Microsecond extends Time
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'microsecond';

    protected float|int $factor = 1E-6;

    protected string $symbol = 'μs';

    protected int $precision = 0;
}
