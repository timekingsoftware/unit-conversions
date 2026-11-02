<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Mass;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Mass;

final class Tonne extends Mass
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'tonne';

    protected float|int $factor = 1E6;

    protected string $symbol = 't';
}
