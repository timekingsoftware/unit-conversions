<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Length;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Length;

final class Nanometer extends Length
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'nanometer';

    protected float|int $factor = 1E-9;

    protected string $symbol = 'nm';

    protected int $precision = 0;
}
