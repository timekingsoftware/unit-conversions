<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Mass;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Mass;

final class Stone extends Mass
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'stone';

    protected float|int $factor = 6350.29318;

    protected string $symbol = 'st';
}
