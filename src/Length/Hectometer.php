<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Length;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Length;

final class Hectometer extends Length
{
    use SymmetricalUnit;

    protected float|int $factor = 1E2;

    protected string $symbol = 'hm';
}
