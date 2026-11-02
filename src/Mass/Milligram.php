<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Mass;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Mass;

final class Milligram extends Mass
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'milligram';

    protected float|int $factor = 1E-3;

    protected string $symbol = 'mg';
}
