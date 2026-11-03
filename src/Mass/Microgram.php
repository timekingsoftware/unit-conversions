<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Mass;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Mass;

final class Microgram extends Mass
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'microgram';

    protected float|int $factor = 1E-6;

    protected string $symbol = 'μg';

    protected int $precision = 0;
}
