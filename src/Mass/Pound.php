<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Mass;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Mass;

final class Pound extends Mass
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'pound';

    protected float|int $factor = 453.59237;

    protected string $symbol = 'lb';
}
