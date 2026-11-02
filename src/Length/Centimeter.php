<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Length;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Length;

final class Centimeter extends Length
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'centimeter';

    protected float|int $factor = 1E-2;

    protected string $symbol = 'cm';
}
