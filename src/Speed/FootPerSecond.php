<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Speed;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Speed;

final class FootPerSecond extends Speed
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'foot-per-second';

    protected float|int $factor = 0.3048;

    protected string $symbol = 'ft/s';
}
