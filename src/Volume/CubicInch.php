<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Volume;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Volume;

final class CubicInch extends Volume
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'cubic-inch';

    protected float|int $factor = 1.6387064E-5;

    protected string $symbol = 'in3';
}
