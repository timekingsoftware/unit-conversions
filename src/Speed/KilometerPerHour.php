<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Speed;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Speed;

final class KilometerPerHour extends Speed
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'kilometer-per-hour';

    protected float|int $factor = 1E3 / 3600;

    protected string $symbol = 'km/h';
}
