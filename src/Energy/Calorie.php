<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Energy;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Energy;

/**
 * The thermochemical calorie of exactly 4.184 J, not the 4.1868 J international steam table calorie.
 */
final class Calorie extends Energy
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'calorie';

    protected float|int $factor = 4.184;

    protected string $symbol = 'cal';
}
