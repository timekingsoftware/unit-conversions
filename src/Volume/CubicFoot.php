<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Volume;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Volume;

final class CubicFoot extends Volume
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'cubic-foot';

    protected float|int $factor = 0.028316846592;

    protected string $symbol = 'ft3';
}
