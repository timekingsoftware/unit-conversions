<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Mass;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Mass;

final class Ounce extends Mass
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'ounce';

    protected float|int $factor = 28.349523125;

    protected string $symbol = 'oz';
}
