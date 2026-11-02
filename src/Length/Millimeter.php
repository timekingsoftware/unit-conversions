<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Length;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Length;

final class Millimeter extends Length
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'millimeter';

    protected float|int $factor = 1E-3;

    protected string $symbol = 'mm';
}
