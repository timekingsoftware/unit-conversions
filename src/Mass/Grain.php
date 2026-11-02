<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Mass;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Mass;

final class Grain extends Mass
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'grain';

    protected float|int $factor = 0.06479891;

    protected string $symbol = 'gr';
}
