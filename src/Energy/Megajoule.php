<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Energy;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Energy;

final class Megajoule extends Energy
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'megajoule';

    protected float|int $factor = 1E6;

    protected string $symbol = 'MJ';
}
