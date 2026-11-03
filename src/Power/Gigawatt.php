<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Power;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Power;

final class Gigawatt extends Power
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'gigawatt';

    protected float|int $factor = 1E9;

    protected string $symbol = 'GW';
}
