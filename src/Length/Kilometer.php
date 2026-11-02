<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Length;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Length;

final class Kilometer extends Length
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'kilometer';

    protected float|int $factor = 1E3;

    protected string $symbol = 'km';
}
