<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Length;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Length;

final class Yard extends Length
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'yard';

    protected float|int $factor = 0.9144;

    protected string $symbol = 'yd';
}
