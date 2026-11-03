<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Area;

use TimeKing\UnitConversions\Area;
use TimeKing\UnitConversions\Concerns\SymmetricalUnit;

final class Hectare extends Area
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'hectare';

    protected float|int $factor = 1E4;

    protected string $symbol = 'ha';
}
