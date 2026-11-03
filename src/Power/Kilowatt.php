<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Power;

use TimeKing\UnitConversions\Concerns\SymmetricalUnit;
use TimeKing\UnitConversions\Power;

final class Kilowatt extends Power
{
    use SymmetricalUnit;

    protected const string CLDR_UNIT = 'kilowatt';

    protected float|int $factor = 1E3;

    protected string $symbol = 'kW';
}
