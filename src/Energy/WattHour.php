<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Energy;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Energy;

final class WattHour extends Energy
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'watt-hour';

    protected float|int $factor = 3600;

    protected string $symbol = 'Wh';
}
