<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Volume;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Volume;

final class CubicMillimeter extends Volume
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'cubic-millimeter';

    protected float|int $factor = 1E-9;

    protected string $symbol = 'mm3';

    protected int $precision = 0;
}
