<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Energy;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Energy;

final class Kilojoule extends Energy
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'kilojoule';

    protected float|int $factor = 1E3;

    protected string $symbol = 'kJ';
}
