<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Length;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Length;

final class Micrometer extends Length
{
    use SymmetricalUnit;

    protected float|int $factor = 1E-6;

    protected string $symbol = 'μm';

    protected int $precision = 0;
}
