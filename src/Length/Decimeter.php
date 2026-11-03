<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Length;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Length;

final class Decimeter extends Length
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'decimeter';

    protected float|int $factor = 1E-1;

    protected string $symbol = 'dm';
}
