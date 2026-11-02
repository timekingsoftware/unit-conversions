<?php

declare(strict_types=1);

namespace TimeKing\UnitConversions\Time;

use TimeKing\UnitConversions\Concerns\BaseUnit;
use TimeKing\UnitConversions\Time;

final class Second extends Time
{
    use BaseUnit;

    protected const string CLDR_UNIT = 'second';

    protected string $symbol = 's';
}
