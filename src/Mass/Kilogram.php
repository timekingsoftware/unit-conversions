<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Mass;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Mass;

final class Kilogram extends Mass
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'kilogram';

    protected float|int $factor = 1E3;

    protected string $symbol = 'kg';
}
