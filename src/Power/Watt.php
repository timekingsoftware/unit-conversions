<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Power;

use TimeKing\UnitConversions\Concerns\BaseUnit;
use TimeKing\UnitConversions\Power;

final class Watt extends Power
{
    use BaseUnit;

    protected const string CLDR_UNIT = 'watt';

    protected string $symbol = 'W';
}
