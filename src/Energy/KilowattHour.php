<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Energy;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Energy;

final class KilowattHour extends Energy
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'kilowatt-hour';

    protected float|int $factor = 3.6E6;

    protected string $symbol = 'kWh';
}
