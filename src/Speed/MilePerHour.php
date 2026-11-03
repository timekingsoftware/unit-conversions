<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Speed;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Speed;

final class MilePerHour extends Speed
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'mile-per-hour';

    protected float|int $factor = 1609.344 / 3600;

    protected string $symbol = 'mph';
}
