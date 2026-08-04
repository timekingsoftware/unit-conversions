<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Volume;

use TimeKing\UnitConversions\Concerns\BaseUnit;
use TimeKing\UnitConversions\Volume;

final class CubicMeter extends Volume
{
    use BaseUnit;

    protected string $symbol = 'm3';
}
