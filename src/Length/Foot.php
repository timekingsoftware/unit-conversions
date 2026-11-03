<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Length;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Length;

final class Foot extends Length
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'foot';

    protected float|int $factor = 0.3048;

    protected string $symbol = 'ft';
}
