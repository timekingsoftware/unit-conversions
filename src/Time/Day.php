<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Time;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Time;

final class Day extends Time
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'day';

    protected float|int $factor = 86400;

    protected string $symbol = 'd';
}
