<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Volume;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Volume;

final class Deciliter extends Volume
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'deciliter';

    protected float|int $factor = 1E-4;

    protected string $symbol = 'dl';
}
