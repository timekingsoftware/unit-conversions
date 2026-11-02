<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Volume;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Volume;

final class CubicCentimeter extends Volume
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'cubic-centimeter';

    protected float|int $factor = 1E-6;

    protected string $symbol = 'cm3';

    protected int $precision = 0;
}
