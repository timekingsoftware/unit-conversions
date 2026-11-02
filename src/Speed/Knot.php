<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Speed;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Speed;

final class Knot extends Speed
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'knot';

    protected float|int $factor = 1852 / 3600;

    protected string $symbol = 'kn';
}
