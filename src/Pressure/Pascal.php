<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Pressure;

use TimeKing\UnitConversions\Concerns\BaseUnit;
use TimeKing\UnitConversions\Pressure;

final class Pascal extends Pressure
{
    use BaseUnit;

    protected string $symbol = 'Pa';

    protected int $precision = 0;
}
