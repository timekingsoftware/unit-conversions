<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Time;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Time;

final class Minute extends Time
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'minute';

    protected float|int $factor = 60;

    protected string $symbol = 'min';
}
