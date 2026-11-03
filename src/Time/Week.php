<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Time;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Time;

final class Week extends Time
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'week';

    protected float|int $factor = 604800;

    protected string $symbol = 'w';
}
