<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Frequency;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Frequency;

final class RevolutionPerMinute extends Frequency
{
    use SymmetricalUnit;

    protected float|int $factor = 1 / 60;

    protected string $symbol = 'rpm';

    protected int $precision = 0;
}
