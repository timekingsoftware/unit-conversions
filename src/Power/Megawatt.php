<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Power;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Power;

final class Megawatt extends Power
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'megawatt';

    protected float|int $factor = 1E6;

    protected string $symbol = 'MW';
}
