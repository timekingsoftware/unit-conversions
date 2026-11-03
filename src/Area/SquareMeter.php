<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Area;

use TimeKing\UnitConversions\Area;
use TimeKing\UnitConversions\Concerns\BaseUnit;

final class SquareMeter extends Area
{
    use BaseUnit;

    protected const string CLDR_UNIT = 'square-meter';

    protected string $symbol = 'm2';
}
