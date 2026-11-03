<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Volume;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Volume;

final class Centiliter extends Volume
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'centiliter';

    protected float|int $factor = 1E-5;

    protected string $symbol = 'cl';

    protected int $precision = 0;
}
