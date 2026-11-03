<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Length;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Length;

final class NauticalMile extends Length
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'nautical-mile';

    protected float|int $factor = 1852;

    protected string $symbol = 'nmi';
}
