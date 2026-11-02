<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Time;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Time;

final class Millisecond extends Time
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'millisecond';

    protected float|int $factor = 1E-3;

    protected string $symbol = 'ms';
}
