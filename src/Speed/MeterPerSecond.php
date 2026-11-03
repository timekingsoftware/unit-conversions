<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Speed;

use TimeKing\UnitConversions\Concerns\BaseUnit;
use TimeKing\UnitConversions\Speed;

final class MeterPerSecond extends Speed
{
    use BaseUnit;

    protected const string CLDR_UNIT = 'meter-per-second';

    protected string $symbol = 'm/s';
}
